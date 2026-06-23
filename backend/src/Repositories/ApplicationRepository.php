<?php

declare(strict_types=1);

namespace JobTrack\Repositories;

use InvalidArgumentException;
use PDO;

final class ApplicationRepository
{
    public const STATUSES = ['to_apply', 'applied', 'interview', 'offer', 'rejected'];

    /** @var list<array{id: string, text: string, done: bool}> */
    public const DEFAULT_CHECKLIST = [
        ['id' => 'review', 'text' => 'Revisar descripción de la oferta', 'done' => false],
        ['id' => 'cv', 'text' => 'Adaptar CV', 'done' => false],
        ['id' => 'cover', 'text' => 'Preparar carta de presentación', 'done' => false],
        ['id' => 'research', 'text' => 'Investigar la empresa', 'done' => false],
        ['id' => 'apply', 'text' => 'Enviar candidatura', 'done' => false],
    ];

    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findAllByUserId(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*,
                    COALESCE(array_to_json(a.skills), \'[]\'::json) AS skills,
                    jp.job_url AS job_posting_url,
                    jp.source AS job_posting_source,
                    jp.company_logo AS job_posting_logo
             FROM applications a
             LEFT JOIN job_postings jp ON jp.id = a.job_posting_id
             WHERE a.user_id = :user_id
             ORDER BY a.status, a.position_in_column, a.created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map([$this, 'format'], $stmt->fetchAll());
    }

    public function findByIdAndUserId(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*,
                    COALESCE(array_to_json(a.skills), \'[]\'::json) AS skills,
                    jp.job_url AS job_posting_url,
                    jp.source AS job_posting_source,
                    jp.company_logo AS job_posting_logo,
                    jp.description AS job_description
             FROM applications a
             LEFT JOIN job_postings jp ON jp.id = a.job_posting_id
             WHERE a.id = :id AND a.user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ? $this->format($row) : null;
    }

    public function findByUserAndJobPosting(int $userId, int $jobPostingId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*,
                    COALESCE(array_to_json(a.skills), \'[]\'::json) AS skills
             FROM applications a
             WHERE a.user_id = :user_id AND a.job_posting_id = :job_posting_id'
        );
        $stmt->execute(['user_id' => $userId, 'job_posting_id' => $jobPostingId]);
        $row = $stmt->fetch();

        return $row ? $this->format($row) : null;
    }

    public function findByUserCompanyTitle(int $userId, string $company, string $title, ?int $excludeId = null): ?array
    {
        $company = trim($company);
        $title = trim($title);

        if ($company === '' || $title === '') {
            return null;
        }

        $sql = 'SELECT a.*,
                       COALESCE(array_to_json(a.skills), \'[]\'::json) AS skills,
                       jp.job_url AS job_posting_url
                FROM applications a
                LEFT JOIN job_postings jp ON jp.id = a.job_posting_id
                WHERE a.user_id = :user_id
                  AND LOWER(TRIM(a.company)) = LOWER(:company)
                  AND LOWER(TRIM(a.title)) = LOWER(:title)';

        $params = ['user_id' => $userId, 'company' => $company, 'title' => $title];

        if ($excludeId !== null) {
            $sql .= ' AND a.id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $sql .= ' ORDER BY a.created_at DESC LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        return $row ? $this->format($row) : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findTopMatch(int $userId, int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*,
                    COALESCE(array_to_json(a.skills), \'[]\'::json) AS skills,
                    jp.job_url AS job_posting_url
             FROM applications a
             LEFT JOIN job_postings jp ON jp.id = a.job_posting_id
             WHERE a.user_id = :user_id
               AND a.match_score IS NOT NULL
             ORDER BY a.match_score DESC, a.updated_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue('user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'format'], $stmt->fetchAll());
    }

    /**
     * @return list<array{week_start: string, applications: int, status_changes: int}>
     */
    public function countCreatedByWeek(int $userId, int $weeks = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT date_trunc(\'week\', created_at)::date AS week_start, COUNT(*) AS count
             FROM applications
             WHERE user_id = :user_id
               AND created_at >= date_trunc(\'week\', NOW()) - (:weeks || \' weeks\')::interval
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

    /**
     * @param list<int> $ids
     * @return list<array<string, mixed>>
     */
    public function findByIdsForUser(int $userId, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT a.*,
                       COALESCE(array_to_json(a.skills), '[]'::json) AS skills,
                       jp.title AS job_title,
                       jp.company AS job_company,
                       jp.location AS job_location,
                       jp.description AS job_description,
                       jp.job_url AS job_posting_url
                FROM applications a
                LEFT JOIN job_postings jp ON jp.id = a.job_posting_id
                WHERE a.user_id = ? AND a.id IN ({$placeholders})";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_merge([$userId], $ids));

        return array_map([$this, 'format'], $stmt->fetchAll());
    }

    /**
     * @return array<string, int>
     */
    public function countByStatus(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT status, COUNT(*) AS count FROM applications WHERE user_id = :user_id GROUP BY status'
        );
        $stmt->execute(['user_id' => $userId]);

        $counts = array_fill_keys(self::STATUSES, 0);
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['count'];
        }

        return $counts;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findDueFollowups(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*,
                    jp.job_url AS job_posting_url
             FROM applications a
             LEFT JOIN job_postings jp ON jp.id = a.job_posting_id
             WHERE a.user_id = :user_id
               AND a.next_followup_at IS NOT NULL
               AND a.next_followup_at <= NOW()
             ORDER BY a.next_followup_at ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_map([$this, 'format'], $stmt->fetchAll());
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findUpcomingInterviews(int $userId, int $limit = 20): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*,
                    COALESCE(array_to_json(a.skills), \'[]\'::json) AS skills,
                    jp.job_url AS job_posting_url
             FROM applications a
             LEFT JOIN job_postings jp ON jp.id = a.job_posting_id
             WHERE a.user_id = :user_id
               AND a.interview_at IS NOT NULL
               AND a.interview_at >= NOW()
             ORDER BY a.interview_at ASC
             LIMIT :limit'
        );
        $stmt->bindValue('user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'format'], $stmt->fetchAll());
    }

    /**
     * @param array<string, mixed> $details
     */
    public function updateMatchCache(int $id, int $userId, int $score, array $details): void
    {
        $stmt = $this->db->prepare(
            'UPDATE applications
             SET match_score = :score,
                 match_details = CAST(:details AS jsonb),
                 match_computed_at = NOW(),
                 updated_at = updated_at
             WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'score' => $score,
            'details' => json_encode($details, JSON_THROW_ON_ERROR),
        ]);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(int $userId, array $data): array
    {
        $status = $data['status'] ?? 'to_apply';
        $this->assertStatus($status);

        $position = $data['position_in_column'] ?? $this->nextPosition($userId, $status);
        $skillsJson = json_encode($this->normalizeSkills($data['skills'] ?? []), JSON_THROW_ON_ERROR);
        $checklistJson = json_encode(
            $this->normalizeChecklist($data['checklist'] ?? self::DEFAULT_CHECKLIST),
            JSON_THROW_ON_ERROR
        );

        $stmt = $this->db->prepare(
            'INSERT INTO applications (
                user_id, job_posting_id, status, title, company, notes,
                applied_at, next_followup_at, position_in_column,
                location, employment_type, is_remote, experience_years, skills,
                qualifications, salary_min, salary_max, salary_currency, date_posted,
                checklist
             ) VALUES (
                :user_id, :job_posting_id, :status, :title, :company, :notes,
                :applied_at, :next_followup_at, :position_in_column,
                :location, :employment_type, :is_remote, :experience_years,
                COALESCE(
                    (SELECT array_agg(value) FROM json_array_elements_text(CAST(:skills_json AS json))),
                    \'{}\'
                ),
                :qualifications, :salary_min, :salary_max, :salary_currency, :date_posted,
                CAST(:checklist_json AS jsonb)
             )
             RETURNING *,
                       COALESCE(array_to_json(skills), \'[]\'::json) AS skills'
        );

        $this->executeStatement($stmt, [
            'user_id' => $userId,
            'job_posting_id' => $data['job_posting_id'] ?? null,
            'status' => $status,
            'title' => $this->emptyToNull($data['title'] ?? null),
            'company' => $this->emptyToNull($data['company'] ?? null),
            'notes' => $this->emptyToNull($data['notes'] ?? null),
            'applied_at' => $data['applied_at'] ?? null,
            'next_followup_at' => $data['next_followup_at'] ?? null,
            'position_in_column' => $position,
            'location' => $this->emptyToNull($data['location'] ?? null),
            'employment_type' => $this->emptyToNull($data['employment_type'] ?? null),
            'is_remote' => $this->normalizeNullableBool($data['is_remote'] ?? null),
            'experience_years' => $this->normalizeNullableInt($data['experience_years'] ?? null),
            'skills_json' => $skillsJson,
            'qualifications' => $this->emptyToNull($data['qualifications'] ?? null),
            'salary_min' => $this->normalizeNullableFloat($data['salary_min'] ?? null),
            'salary_max' => $this->normalizeNullableFloat($data['salary_max'] ?? null),
            'salary_currency' => $this->emptyToNull($data['salary_currency'] ?? null),
            'date_posted' => $this->emptyToNull($data['date_posted'] ?? null),
            'checklist_json' => $checklistJson,
        ]);

        return $this->format($stmt->fetch());
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, int $userId, array $data): ?array
    {
        $current = $this->findByIdAndUserId($id, $userId);
        if ($current === null) {
            return null;
        }

        if (isset($data['status'])) {
            $this->assertStatus($data['status']);
        }

        $fields = [];
        $params = ['id' => $id, 'user_id' => $userId];

        foreach ([
            'status', 'title', 'company', 'notes', 'applied_at', 'next_followup_at',
            'position_in_column', 'job_posting_id', 'location', 'employment_type',
            'experience_years', 'qualifications', 'salary_min', 'salary_max',
            'salary_currency', 'date_posted', 'interview_at',
            'recruiter_name', 'recruiter_email', 'recruiter_phone',
        ] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[$field] = $this->normalizeFieldValue($field, $data[$field]);
            }
        }

        if (array_key_exists('is_remote', $data)) {
            $fields[] = 'is_remote = :is_remote';
            $params['is_remote'] = $this->normalizeNullableBool($data['is_remote']);
        }

        if (array_key_exists('skills', $data)) {
            $fields[] = 'skills = COALESCE(
                (SELECT array_agg(value) FROM json_array_elements_text(CAST(:skills_json AS json))),
                \'{}\'
            )';
            $params['skills_json'] = json_encode($this->normalizeSkills($data['skills']), JSON_THROW_ON_ERROR);
        }

        if (array_key_exists('checklist', $data)) {
            $fields[] = 'checklist = CAST(:checklist_json AS jsonb)';
            $params['checklist_json'] = json_encode(
                $this->normalizeChecklist($data['checklist']),
                JSON_THROW_ON_ERROR
            );
        }

        if ($fields === []) {
            return $current;
        }

        $fields[] = 'updated_at = NOW()';

        $sql = 'UPDATE applications SET ' . implode(', ', $fields)
            . ' WHERE id = :id AND user_id = :user_id RETURNING id';

        $stmt = $this->db->prepare($sql);
        $this->executeStatement($stmt, $params);

        if ($stmt->fetch() === false) {
            return null;
        }

        return $this->findByIdAndUserId($id, $userId);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM applications WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }

    private function nextPosition(int $userId, string $status): int
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(MAX(position_in_column), -1) + 1 AS next_pos
             FROM applications WHERE user_id = :user_id AND status = :status'
        );
        $stmt->execute(['user_id' => $userId, 'status' => $status]);
        $row = $stmt->fetch();

        return (int) ($row['next_pos'] ?? 0);
    }

    private function assertStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid status: ' . $status);
        }
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function format(array $row): array
    {
        $row['id'] = (int) $row['id'];
        $row['user_id'] = (int) $row['user_id'];
        $row['position_in_column'] = (int) $row['position_in_column'];

        if ($row['job_posting_id'] !== null) {
            $row['job_posting_id'] = (int) $row['job_posting_id'];
        }

        if (isset($row['skills']) && is_string($row['skills'])) {
            $row['skills'] = json_decode($row['skills'], true) ?: [];
        }

        if (array_key_exists('experience_years', $row) && $row['experience_years'] !== null) {
            $row['experience_years'] = (int) $row['experience_years'];
        }

        if (array_key_exists('is_remote', $row) && $row['is_remote'] !== null) {
            $row['is_remote'] = (bool) $row['is_remote'];
        }

        foreach (['salary_min', 'salary_max'] as $field) {
            if (array_key_exists($field, $row) && $row[$field] !== null) {
                $row[$field] = (float) $row[$field];
            }
        }

        if (array_key_exists('match_score', $row) && $row['match_score'] !== null) {
            $row['match_score'] = (int) $row['match_score'];
        }

        if (array_key_exists('match_details', $row) && is_string($row['match_details'])) {
            $row['match_details'] = json_decode($row['match_details'], true) ?: null;
        }

        if (array_key_exists('checklist', $row)) {
            if (is_string($row['checklist'])) {
                $row['checklist'] = json_decode($row['checklist'], true) ?: [];
            }
        }

        return $row;
    }

    /**
     * @return list<array{id: string, text: string, done: bool}>
     */
    private function normalizeChecklist(mixed $checklist): array
    {
        if (!is_array($checklist)) {
            return self::DEFAULT_CHECKLIST;
        }

        $normalized = [];
        foreach ($checklist as $item) {
            if (!is_array($item)) {
                continue;
            }
            $text = trim((string) ($item['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $id = trim((string) ($item['id'] ?? ''));
            if ($id === '') {
                $id = 'task_' . substr(md5($text), 0, 8);
            }
            $normalized[] = [
                'id' => $id,
                'text' => $text,
                'done' => (bool) ($item['done'] ?? false),
            ];
        }

        return $normalized !== [] ? $normalized : self::DEFAULT_CHECKLIST;
    }

    /**
     * @return list<string>
     */
    private function normalizeSkills(mixed $skills): array
    {
        if (is_string($skills)) {
            $skills = array_values(array_filter(array_map('trim', explode(',', $skills))));
        }

        if (!is_array($skills)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn ($skill) => is_string($skill) ? trim($skill) : '',
            $skills
        )));
    }

    private function normalizeNullableBool(mixed $value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            $lower = strtolower(trim($value));
            if (in_array($lower, ['true', '1', 'yes', 'si', 'sí'], true)) {
                return true;
            }
            if (in_array($lower, ['false', '0', 'no'], true)) {
                return false;
            }

            return null;
        }

        return (bool) $value;
    }

    private function normalizeNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private function normalizeNullableFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    private function emptyToNull(mixed $value): mixed
    {
        return $value === '' ? null : $value;
    }

    private function normalizeFieldValue(string $field, mixed $value): mixed
    {
        return match ($field) {
            'experience_years' => $this->normalizeNullableInt($value),
            'salary_min', 'salary_max' => $this->normalizeNullableFloat($value),
            'location', 'employment_type', 'qualifications', 'salary_currency',
            'date_posted', 'title', 'company', 'notes',
            'recruiter_name', 'recruiter_email', 'recruiter_phone' => $this->emptyToNull($value),
            default => $value,
        };
    }

    /**
     * @param array<string, mixed> $params
     */
    private function executeStatement(\PDOStatement $stmt, array $params): void
    {
        foreach ($params as $name => $value) {
            if ($value === null) {
                $stmt->bindValue(':' . $name, null, PDO::PARAM_NULL);
            } elseif (is_bool($value)) {
                $stmt->bindValue(':' . $name, $value, PDO::PARAM_BOOL);
            } else {
                $stmt->bindValue(':' . $name, $value);
            }
        }

        $stmt->execute();
    }
}
