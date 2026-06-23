<?php

declare(strict_types=1);

namespace JobTrack\Support;

final class ApplicationFieldMapper
{
    /**
     * @param array<string, mixed> $jobPosting Row from job_postings (with raw_json)
     * @return array<string, mixed>
     */
    public static function fromJobPosting(array $jobPosting): array
    {
        $raw = $jobPosting['raw_json'] ?? [];
        if (is_string($raw)) {
            $raw = json_decode($raw, true) ?: [];
        }

        return [
            'location' => $jobPosting['location'] ?? $raw['location'] ?? null,
            'employment_type' => self::normalizeEmploymentType($raw['job_type'] ?? null),
            'is_remote' => self::parseRemote($raw),
            'experience_years' => self::experienceFromLevel($raw['job_level'] ?? null),
            'skills' => [],
            'qualifications' => self::buildQualifications($raw),
            'salary_min' => $jobPosting['salary_min'] ?? $raw['min_amount'] ?? null,
            'salary_max' => $jobPosting['salary_max'] ?? $raw['max_amount'] ?? null,
            'salary_currency' => $jobPosting['salary_currency'] ?? $raw['currency'] ?? null,
            'date_posted' => self::parseDate($raw['date_posted'] ?? null),
        ];
    }

    private static function normalizeEmploymentType(mixed $jobType): ?string
    {
        if ($jobType === null || $jobType === '') {
            return null;
        }

        if (is_array($jobType)) {
            $jobType = implode(',', $jobType);
        }

        $value = strtolower(trim((string) $jobType));
        $value = str_replace([' ', '-'], ['', ''], $value);

        $map = [
            'fulltime' => 'fulltime',
            'full' => 'fulltime',
            'parttime' => 'parttime',
            'part' => 'parttime',
            'contract' => 'contract',
            'contractor' => 'contract',
            'internship' => 'internship',
            'intern' => 'internship',
            'temporary' => 'temporary',
            'temp' => 'temporary',
            'volunteer' => 'volunteer',
        ];

        foreach ($map as $needle => $normalized) {
            if (str_contains($value, $needle)) {
                return $normalized;
            }
        }

        return strlen($value) <= 50 ? $value : null;
    }

    /**
     * @param array<string, mixed> $raw
     */
    private static function parseRemote(array $raw): ?bool
    {
        if (array_key_exists('is_remote', $raw) && $raw['is_remote'] !== null) {
            return (bool) $raw['is_remote'];
        }

        $location = strtolower((string) ($raw['location'] ?? ''));

        if ($location === '') {
            return null;
        }

        if (str_contains($location, 'remote') || str_contains($location, 'remoto')) {
            return true;
        }

        if (str_contains($location, 'hybrid') || str_contains($location, 'híbrido') || str_contains($location, 'hibrido')) {
            return null;
        }

        return false;
    }

    private static function experienceFromLevel(?string $level): ?int
    {
        if ($level === null || $level === '' || strcasecmp($level, 'Not Applicable') === 0) {
            return null;
        }

        $l = strtolower($level);

        if (str_contains($l, 'intern') || str_contains($l, 'entry') || str_contains($l, 'junior')) {
            return 0;
        }
        if (str_contains($l, 'associate') || str_contains($l, 'mid')) {
            return 3;
        }
        if (str_contains($l, 'senior') || str_contains($l, 'sr')) {
            return 5;
        }
        if (str_contains($l, 'lead') || str_contains($l, 'staff') || str_contains($l, 'principal')) {
            return 7;
        }
        if (str_contains($l, 'director') || str_contains($l, 'executive')) {
            return 10;
        }

        return null;
    }

    /**
     * @param array<string, mixed> $raw
     */
    private static function buildQualifications(array $raw): ?string
    {
        $parts = [];

        if (!empty($raw['job_level']) && strcasecmp((string) $raw['job_level'], 'Not Applicable') !== 0) {
            $parts[] = 'Nivel: ' . $raw['job_level'];
        }
        if (!empty($raw['job_function'])) {
            $parts[] = 'Función: ' . $raw['job_function'];
        }
        if (!empty($raw['company_industry'])) {
            $parts[] = 'Sector: ' . $raw['company_industry'];
        }

        return $parts === [] ? null : implode(' · ', $parts);
    }

    private static function parseDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $timestamp = strtotime((string) $value);

        return $timestamp !== false ? date('Y-m-d', $timestamp) : null;
    }
}
