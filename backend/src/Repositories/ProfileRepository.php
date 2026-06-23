<?php

declare(strict_types=1);

namespace JobTrack\Repositories;

use PDO;

final class ProfileRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, user_id,
                    COALESCE(array_to_json(skills), \'[]\'::json) AS skills,
                    experience_years, remote_preference, min_salary, bio,
                    target_role, onboarding_completed,
                    cv_filename, cv_uploaded_at,
                    created_at, updated_at
             FROM user_profiles WHERE user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ? $this->format($row) : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $userId, array $data): array
    {
        $skills = $data['skills'] ?? [];
        if (is_string($skills)) {
            $skills = array_values(array_filter(array_map('trim', explode(',', $skills))));
        }
        if (!is_array($skills)) {
            $skills = [];
        }

        $fields = [
            'skills = COALESCE(
                    (SELECT array_agg(value) FROM json_array_elements_text(CAST(:skills_json AS json))),
                    \'{}\'
                )',
            'experience_years = :experience_years',
            'remote_preference = :remote_preference',
            'min_salary = :min_salary',
            'bio = :bio',
            'updated_at = NOW()',
        ];
        $params = [
            'user_id' => $userId,
            'skills_json' => json_encode(array_values($skills), JSON_THROW_ON_ERROR),
            'experience_years' => $data['experience_years'] ?? null,
            'remote_preference' => $data['remote_preference'] ?? null,
            'min_salary' => $data['min_salary'] ?? null,
            'bio' => $data['bio'] ?? null,
        ];

        if (array_key_exists('target_role', $data)) {
            $fields[] = 'target_role = :target_role';
            $params['target_role'] = $data['target_role'] !== '' ? $data['target_role'] : null;
        }

        if (array_key_exists('onboarding_completed', $data)) {
            $fields[] = 'onboarding_completed = :onboarding_completed';
            $params['onboarding_completed'] = filter_var($data['onboarding_completed'], FILTER_VALIDATE_BOOLEAN)
                ? 'true'
                : 'false';
        }

        $sql = 'UPDATE user_profiles SET ' . implode(', ', $fields) . '
             WHERE user_id = :user_id
             RETURNING id, user_id,
                       COALESCE(array_to_json(skills), \'[]\'::json) AS skills,
                       experience_years, remote_preference, min_salary, bio,
                       target_role, onboarding_completed,
                       cv_filename, cv_uploaded_at,
                       created_at, updated_at';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $this->format($stmt->fetch());
    }

    /**
     * @return array<string, mixed>
     */
    public function updateCvMetadata(int $userId, string $filename, string $mimeType): array
    {
        $stmt = $this->db->prepare(
            'UPDATE user_profiles
             SET cv_filename = :cv_filename,
                 cv_mime_type = :cv_mime_type,
                 cv_uploaded_at = NOW(),
                 updated_at = NOW()
             WHERE user_id = :user_id
             RETURNING id, user_id,
                       COALESCE(array_to_json(skills), \'[]\'::json) AS skills,
                       experience_years, remote_preference, min_salary, bio,
                       target_role, onboarding_completed,
                       cv_filename, cv_uploaded_at,
                       created_at, updated_at'
        );
        $stmt->execute([
            'user_id' => $userId,
            'cv_filename' => $filename,
            'cv_mime_type' => $mimeType,
        ]);

        return $this->format($stmt->fetch());
    }

    /**
     * @return array<string, mixed>
     */
    public function clearCvMetadata(int $userId): array
    {
        $stmt = $this->db->prepare(
            'UPDATE user_profiles
             SET cv_filename = NULL,
                 cv_mime_type = NULL,
                 cv_uploaded_at = NULL,
                 updated_at = NOW()
             WHERE user_id = :user_id
             RETURNING id, user_id,
                       COALESCE(array_to_json(skills), \'[]\'::json) AS skills,
                       experience_years, remote_preference, min_salary, bio,
                       target_role, onboarding_completed,
                       cv_filename, cv_uploaded_at,
                       created_at, updated_at'
        );
        $stmt->execute(['user_id' => $userId]);

        return $this->format($stmt->fetch());
    }

    /**
     * @return array{filename: string, mime_type: string}|null
     */
    public function getCvMetadata(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT cv_filename, cv_mime_type
             FROM user_profiles
             WHERE user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        if ($row === false || empty($row['cv_filename']) || empty($row['cv_mime_type'])) {
            return null;
        }

        return [
            'filename' => (string) $row['cv_filename'],
            'mime_type' => (string) $row['cv_mime_type'],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function format(array $row): array
    {
        if (isset($row['skills']) && is_string($row['skills'])) {
            $row['skills'] = json_decode($row['skills'], true) ?: [];
        }

        if ($row['min_salary'] !== null) {
            $row['min_salary'] = (float) $row['min_salary'];
        }

        if (array_key_exists('onboarding_completed', $row)) {
            $row['onboarding_completed'] = filter_var($row['onboarding_completed'], FILTER_VALIDATE_BOOLEAN);
        }

        if (array_key_exists('cv_filename', $row) && $row['cv_filename'] === null) {
            unset($row['cv_filename']);
        }

        if (array_key_exists('cv_uploaded_at', $row) && $row['cv_uploaded_at'] === null) {
            unset($row['cv_uploaded_at']);
        }

        return $row;
    }
}
