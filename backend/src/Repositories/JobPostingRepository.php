<?php

declare(strict_types=1);

namespace JobTrack\Repositories;

use PDO;

final class JobPostingRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function findByJobUrl(string $jobUrl): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM job_postings WHERE job_url = :job_url');
        $stmt->execute(['job_url' => $jobUrl]);
        $row = $stmt->fetch();

        return $row ? $this->format($row) : null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM job_postings WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->format($row) : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createFromScrape(array $data): array
    {
        $stmt = $this->db->prepare(
            'INSERT INTO job_postings (
                job_url, source, external_id, title, company, location, description,
                raw_json, salary_min, salary_max, salary_currency, company_logo
             ) VALUES (
                :job_url, :source, :external_id, :title, :company, :location, :description,
                :raw_json::jsonb, :salary_min, :salary_max, :salary_currency, :company_logo
             )
             RETURNING *'
        );

        $stmt->execute([
            'job_url' => $data['job_url'],
            'source' => $data['site'],
            'external_id' => $data['id'] ?? null,
            'title' => $data['title'] ?? null,
            'company' => $data['company'] ?? null,
            'location' => $data['location'] ?? null,
            'description' => $data['description'] ?? null,
            'raw_json' => json_encode($data, JSON_THROW_ON_ERROR),
            'salary_min' => $data['min_amount'] ?? null,
            'salary_max' => $data['max_amount'] ?? null,
            'salary_currency' => $data['currency'] ?? null,
            'company_logo' => $data['company_logo'] ?? null,
        ]);

        return $this->format($stmt->fetch());
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function format(array $row): array
    {
        if (isset($row['raw_json']) && is_string($row['raw_json'])) {
            $row['raw_json'] = json_decode($row['raw_json'], true);
        }

        foreach (['salary_min', 'salary_max'] as $field) {
            if ($row[$field] !== null) {
                $row[$field] = (float) $row[$field];
            }
        }

        return $row;
    }
}
