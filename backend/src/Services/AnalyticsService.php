<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\StatusHistoryRepository;

final class AnalyticsService
{
    public function __construct(
        private readonly ApplicationRepository $applications,
        private readonly StatusHistoryRepository $history,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(int $userId): array
    {
        $funnel = $this->applications->countByStatus($userId);
        $total = array_sum($funnel);
        $followupsDue = $this->applications->findDueFollowups($userId);

        return [
            'funnel' => $funnel,
            'total' => $total,
            'followups_due' => $followupsDue,
            'upcoming_interviews' => $this->applications->findUpcomingInterviews($userId),
            'avg_days_per_stage' => $this->computeAvgDaysPerStage($userId),
            'top_match' => $this->applications->findTopMatch($userId),
            'weekly_activity' => $this->buildWeeklyActivity($userId),
        ];
    }

    /**
     * @return array<string, float|null>
     */
    private function computeAvgDaysPerStage(int $userId): array
    {
        $apps = $this->applications->findAllByUserId($userId);
        $historyByApp = [];

        foreach ($this->history->findByUserId($userId) as $entry) {
            $appId = (int) $entry['application_id'];
            $historyByApp[$appId][] = $entry;
        }

        /** @var array<string, list<float>> $durations */
        $durations = array_fill_keys(ApplicationRepository::STATUSES, []);

        foreach ($apps as $app) {
            $appId = (int) $app['id'];
            $entries = $historyByApp[$appId] ?? [];
            $createdAt = strtotime((string) $app['created_at']);
            $cursor = $createdAt;
            $currentStatus = 'to_apply';

            foreach ($entries as $entry) {
                $changedAt = strtotime((string) $entry['changed_at']);
                $fromStatus = $entry['from_status'] ?? $currentStatus;

                if ($fromStatus !== null && $changedAt > $cursor) {
                    $days = ($changedAt - $cursor) / 86400;
                    if ($days >= 0 && in_array($fromStatus, ApplicationRepository::STATUSES, true)) {
                        $durations[$fromStatus][] = $days;
                    }
                }

                $cursor = $changedAt;
                $currentStatus = (string) $entry['to_status'];
            }

            $endAt = time();
            if ($endAt > $cursor && in_array($currentStatus, ApplicationRepository::STATUSES, true)) {
                $durations[$currentStatus][] = ($endAt - $cursor) / 86400;
            }
        }

        $result = [];
        foreach (ApplicationRepository::STATUSES as $status) {
            $values = $durations[$status];
            $result[$status] = $values !== []
                ? round(array_sum($values) / count($values), 1)
                : null;
        }

        return $result;
    }

    /**
     * @return list<array{week_start: string, applications: int, status_changes: int}>
     */
    private function buildWeeklyActivity(int $userId, int $weeks = 8): array
    {
        $created = [];
        foreach ($this->applications->countCreatedByWeek($userId, $weeks) as $row) {
            $created[$row['week_start']] = $row['count'];
        }

        $changes = [];
        foreach ($this->history->countChangesByWeek($userId, $weeks) as $row) {
            $changes[$row['week_start']] = $row['count'];
        }

        $activity = [];
        $now = new \DateTimeImmutable('now');
        $start = $now->modify('-' . ($weeks - 1) . ' weeks')->modify('monday this week');

        for ($i = 0; $i < $weeks; $i++) {
            $weekStart = $start->modify('+' . $i . ' weeks')->format('Y-m-d');
            $activity[] = [
                'week_start' => $weekStart,
                'applications' => $created[$weekStart] ?? 0,
                'status_changes' => $changes[$weekStart] ?? 0,
            ];
        }

        return $activity;
    }
}
