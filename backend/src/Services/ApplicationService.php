<?php

declare(strict_types=1);

namespace JobTrack\Services;

use InvalidArgumentException;
use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\StatusHistoryRepository;
use RuntimeException;

final class ApplicationService
{
    public function __construct(
        private readonly ApplicationRepository $applications,
        private readonly StatusHistoryRepository $history,
    ) {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function list(int $userId): array
    {
        return $this->applications->findAllByUserId($userId);
    }

    /**
     * @return array<string, mixed>
     */
    public function get(int $userId, int $id): array
    {
        $application = $this->applications->findByIdAndUserId($id, $userId);

        if ($application === null) {
            throw new RuntimeException('Application not found');
        }

        return $application;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function create(int $userId, array $data): array
    {
        try {
            return $this->applications->create($userId, $data);
        } catch (InvalidArgumentException $e) {
            throw new RuntimeException($e->getMessage());
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function update(int $userId, int $id, array $data): array
    {
        $current = $this->applications->findByIdAndUserId($id, $userId);

        if ($current === null) {
            throw new RuntimeException('Application not found');
        }

        try {
            $updated = $this->applications->update($id, $userId, $data);
        } catch (InvalidArgumentException $e) {
            throw new RuntimeException($e->getMessage());
        }

        if ($updated === null) {
            throw new RuntimeException('Application not found');
        }

        if (isset($data['status']) && $data['status'] !== $current['status']) {
            $this->history->create($id, $current['status'], $data['status']);
        }

        return $updated;
    }

    public function delete(int $userId, int $id): void
    {
        if (!$this->applications->delete($id, $userId)) {
            throw new RuntimeException('Application not found');
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function history(int $userId, int $applicationId): array
    {
        $app = $this->applications->findByIdAndUserId($applicationId, $userId);

        if ($app === null) {
            throw new RuntimeException('Application not found');
        }

        return $this->buildTimeline($app, $this->history->findByApplicationId($applicationId));
    }

    /**
     * @param array<string, mixed> $app
     * @param list<array<string, mixed>> $statusHistory
     * @return list<array<string, mixed>>
     */
    private function buildTimeline(array $app, array $statusHistory): array
    {
        $events = [];

        $events[] = [
            'type' => 'created',
            'at' => $app['created_at'],
            'label' => 'Candidatura creada',
            'status' => null,
        ];

        if (!empty($app['applied_at'])) {
            $events[] = [
                'type' => 'applied',
                'at' => $app['applied_at'],
                'label' => 'Marcada como aplicada',
                'status' => 'applied',
            ];
        }

        foreach ($statusHistory as $entry) {
            $from = $entry['from_status'];
            $to = $entry['to_status'];
            $events[] = [
                'type' => 'status_change',
                'at' => $entry['changed_at'],
                'label' => $this->statusChangeLabel($from, $to),
                'from_status' => $from,
                'to_status' => $to,
            ];
        }

        if (!empty($app['interview_at'])) {
            $events[] = [
                'type' => 'interview',
                'at' => $app['interview_at'],
                'label' => 'Entrevista programada',
                'status' => 'interview',
            ];
        }

        usort($events, static fn (array $a, array $b): int => strcmp((string) $a['at'], (string) $b['at']));

        return $events;
    }

    private function statusChangeLabel(?string $from, string $to): string
    {
        $labels = [
            'to_apply' => 'Por aplicar',
            'applied' => 'Aplicada',
            'interview' => 'Entrevista',
            'offer' => 'Oferta',
            'rejected' => 'Rechazada',
        ];

        $fromLabel = $from !== null ? ($labels[$from] ?? $from) : 'inicio';
        $toLabel = $labels[$to] ?? $to;

        return sprintf('Estado: %s → %s', $fromLabel, $toLabel);
    }
}
