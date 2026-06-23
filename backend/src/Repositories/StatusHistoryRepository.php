<?php

declare(strict_types=1);

namespace JobTrack\Repositories;

use PDO;

final class StatusHistoryRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function create(int $applicationId, ?string $fromStatus, string $toStatus): array
    {
        $stmt = $this->db->prepare(
            'INSERT INTO application_status_history (application_id, from_status, to_status)
             VALUES (:application_id, :from_status, :to_status)
             RETURNING id, application_id, from_status, to_status, changed_at'
        );
        $stmt->execute([
            'application_id' => $applicationId,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
        ]);

        return $stmt->fetch();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findByApplicationId(int $applicationId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, application_id, from_status, to_status, changed_at
             FROM application_status_history
             WHERE application_id = :application_id
             ORDER BY changed_at ASC'
        );
        $stmt->execute(['application_id' => $applicationId]);

        return $stmt->fetchAll();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findByUserId(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT h.id, h.application_id, h.from_status, h.to_status, h.changed_at,
                    a.created_at AS application_created_at, a.status AS current_status
             FROM application_status_history h
             JOIN applications a ON a.id = h.application_id
             WHERE a.user_id = :user_id
             ORDER BY h.application_id ASC, h.changed_at ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    /**
     * @return list<array{week_start: string, count: int}>
     */
    public function countChangesByWeek(int $userId, int $weeks = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT date_trunc(\'week\', h.changed_at)::date AS week_start, COUNT(*) AS count
             FROM application_status_history h
             JOIN applications a ON a.id = h.application_id
             WHERE a.user_id = :user_id
               AND h.changed_at >= date_trunc(\'week\', NOW()) - (:weeks || \' weeks\')::interval
             GROUP BY 1
             ORDER BY 1 ASC'
        );
        $stmt->execute(['user_id' => $userId, 'weeks' => $weeks]);

        return array_map(
            static fn (array $row): array => [
                'week_start' => (string) $row['week_start'],
                'count' => (int) $row['count'],
            ],
            $stmt->fetchAll()
        );
    }
}
