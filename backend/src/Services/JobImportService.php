<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Clients\ScraperClient;
use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\JobPostingRepository;
use JobTrack\Support\ApplicationFieldMapper;
use RuntimeException;

final class JobImportService
{
    public function __construct(
        private readonly JobPostingRepository $jobPostings,
        private readonly ApplicationRepository $applications,
        private readonly ScraperClient $scraper,
        private readonly AiJobEnrichmentService $enrichment,
    ) {
    }

    /**
     * @return array{
     *     job_posting: array<string, mixed>,
     *     application: array<string, mixed>,
     *     cached: bool,
     *     enriched_by_ai: bool,
     *     duplicate: ?array{type: string, existing_application: array<string, mixed>}
     * }
     */
    public function import(int $userId, string $url): array
    {
        $url = trim($url);

        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('Invalid URL');
        }

        $cached = false;
        $duplicate = null;
        $jobPosting = $this->jobPostings->findByJobUrl($url);

        if ($jobPosting === null) {
            $scraped = $this->scraper->import($url);
            $canonicalUrl = $scraped['job_url'] ?? $url;

            $jobPosting = $this->jobPostings->findByJobUrl($canonicalUrl);

            if ($jobPosting === null) {
                $jobPosting = $this->jobPostings->createFromScrape($scraped);
            } else {
                $cached = true;
            }
        } else {
            $cached = true;
        }

        $application = $this->applications->findByUserAndJobPosting($userId, (int) $jobPosting['id']);

        if ($application !== null) {
            $duplicate = [
                'type' => 'url',
                'existing_application' => $application,
            ];
        } else {
            $companyTitleMatch = $this->applications->findByUserCompanyTitle(
                $userId,
                (string) ($jobPosting['company'] ?? ''),
                (string) ($jobPosting['title'] ?? ''),
            );

            if ($companyTitleMatch !== null) {
                $duplicate = [
                    'type' => 'company_title',
                    'existing_application' => $companyTitleMatch,
                ];
            }

            $application = $this->applications->create($userId, array_merge([
                'job_posting_id' => (int) $jobPosting['id'],
                'status' => 'to_apply',
                'title' => $jobPosting['title'],
                'company' => $jobPosting['company'],
            ], ApplicationFieldMapper::fromJobPosting($jobPosting)));
        }

        $enrichedByAi = false;
        if ($this->needsAiEnrichment($application)) {
            $extracted = $this->enrichment->extractFromPosting($jobPosting);
            $patch = $this->buildEnrichmentPatch($application, $extracted);

            if ($patch !== []) {
                $updated = $this->applications->update((int) $application['id'], $userId, $patch);
                if ($updated !== null) {
                    $application = $updated;
                    $enrichedByAi = true;
                }
            }
        }

        return [
            'job_posting' => $jobPosting,
            'application' => $application,
            'cached' => $cached,
            'enriched_by_ai' => $enrichedByAi,
            'duplicate' => $duplicate,
        ];
    }

    /**
     * @param array<string, mixed> $application
     */
    private function needsAiEnrichment(array $application): bool
    {
        $skillsEmpty = empty($application['skills']);
        $experienceEmpty = ($application['experience_years'] ?? null) === null;

        return $skillsEmpty || $experienceEmpty;
    }

    /**
     * @param array<string, mixed> $application
     * @param array{skills: list<string>, experience_years: ?int} $extracted
     * @return array<string, mixed>
     */
    private function buildEnrichmentPatch(array $application, array $extracted): array
    {
        $patch = [];

        if (empty($application['skills']) && $extracted['skills'] !== []) {
            $patch['skills'] = $extracted['skills'];
        }

        if (($application['experience_years'] ?? null) === null && $extracted['experience_years'] !== null) {
            $patch['experience_years'] = $extracted['experience_years'];
        }

        return $patch;
    }
}
