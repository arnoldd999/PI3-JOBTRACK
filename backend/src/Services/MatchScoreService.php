<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\ProfileRepository;
use RuntimeException;

final class MatchScoreService
{
    public function __construct(
        private readonly ApplicationRepository $applications,
        private readonly ProfileRepository $profiles,
    ) {
    }

    /**
     * @return array{score: int, details: array<string, mixed>, cached: bool}
     */
    public function getScore(int $userId, int $applicationId, bool $forceRefresh = false): array
    {
        $app = $this->applications->findByIdAndUserId($applicationId, $userId);

        if ($app === null) {
            throw new RuntimeException('Application not found');
        }

        $profile = $this->profiles->findByUserId($userId);

        if (!$forceRefresh && $this->isCacheValid($app, $profile)) {
            return [
                'score' => (int) $app['match_score'],
                'details' => is_array($app['match_details']) ? $app['match_details'] : [],
                'cached' => true,
            ];
        }

        $result = $this->compute($app, $profile);
        $this->applications->updateMatchCache($applicationId, $userId, $result['score'], $result['details']);

        return [
            'score' => $result['score'],
            'details' => $result['details'],
            'cached' => false,
        ];
    }

    /**
     * @param array<string, mixed>|null $profile
     */
    private function isCacheValid(array $app, ?array $profile): bool
    {
        if ($app['match_score'] === null || $app['match_computed_at'] === null) {
            return false;
        }

        $computedAt = strtotime((string) $app['match_computed_at']);
        $appUpdated = strtotime((string) ($app['updated_at'] ?? ''));
        $profileUpdated = $profile !== null ? strtotime((string) ($profile['updated_at'] ?? '')) : 0;

        return $computedAt >= max($appUpdated, $profileUpdated);
    }

    /**
     * @param array<string, mixed> $app
     * @param array<string, mixed>|null $profile
     * @return array{score: int, details: array<string, mixed>}
     */
    private function compute(array $app, ?array $profile): array
    {
        if ($profile === null) {
            return [
                'score' => 0,
                'details' => [
                    'profile_incomplete' => true,
                    'message' => 'Completa tu perfil para calcular el encaje.',
                    'computed_at' => gmdate('c'),
                ],
            ];
        }

        $skillsResult = $this->scoreSkills($profile, $app);
        $experienceResult = $this->scoreExperience($profile, $app);
        $remoteResult = $this->scoreRemote($profile, $app);
        $salaryResult = $this->scoreSalary($profile, $app);

        $weights = [
            'skills' => 0.40,
            'experience' => 0.25,
            'remote' => 0.20,
            'salary' => 0.15,
        ];

        $weighted = ($skillsResult['score'] * $weights['skills'])
            + ($experienceResult['score'] * $weights['experience'])
            + ($remoteResult['score'] * $weights['remote'])
            + ($salaryResult['score'] * $weights['salary']);

        $score = (int) round(min(100, max(0, $weighted)));

        return [
            'score' => $score,
            'details' => [
                'skills' => $skillsResult,
                'experience' => $experienceResult,
                'remote' => $remoteResult,
                'salary' => $salaryResult,
                'weights' => $weights,
                'computed_at' => gmdate('c'),
            ],
        ];
    }

    /**
     * @param array<string, mixed> $profile
     * @param array<string, mixed> $app
     * @return array<string, mixed>
     */
    private function scoreSkills(array $profile, array $app): array
    {
        $userSkills = $this->normalizeSkillList($profile['skills'] ?? []);
        $jobSkills = $this->normalizeSkillList($app['skills'] ?? []);

        if ($jobSkills === []) {
            return [
                'score' => $userSkills === [] ? 50 : 70,
                'matched' => [],
                'missing' => [],
                'note' => 'La oferta no especifica skills; puntuación neutra.',
            ];
        }

        if ($userSkills === []) {
            return [
                'score' => 0,
                'matched' => [],
                'missing' => array_values($jobSkills),
                'note' => 'Añade skills a tu perfil.',
            ];
        }

        $matched = array_values(array_intersect($userSkills, $jobSkills));
        $missing = array_values(array_diff($jobSkills, $matched));
        $ratio = count($matched) / count($jobSkills);

        return [
            'score' => (int) round($ratio * 100),
            'matched' => $matched,
            'missing' => $missing,
        ];
    }

    /**
     * @param array<string, mixed> $profile
     * @param array<string, mixed> $app
     * @return array<string, mixed>
     */
    private function scoreExperience(array $profile, array $app): array
    {
        $userYears = $profile['experience_years'] ?? null;
        $requiredYears = $app['experience_years'] ?? null;

        if ($requiredYears === null) {
            return [
                'score' => 70,
                'user_years' => $userYears,
                'required_years' => null,
                'note' => 'Experiencia requerida no especificada.',
            ];
        }

        if ($userYears === null) {
            return [
                'score' => 0,
                'user_years' => null,
                'required_years' => $requiredYears,
                'note' => 'Indica tus años de experiencia en el perfil.',
            ];
        }

        $userYears = (int) $userYears;
        $requiredYears = (int) $requiredYears;

        if ($userYears >= $requiredYears) {
            $score = 100;
        } elseif ($requiredYears === 0) {
            $score = 100;
        } else {
            $score = (int) round(($userYears / $requiredYears) * 100);
        }

        return [
            'score' => min(100, max(0, $score)),
            'user_years' => $userYears,
            'required_years' => $requiredYears,
        ];
    }

    /**
     * @param array<string, mixed> $profile
     * @param array<string, mixed> $app
     * @return array<string, mixed>
     */
    private function scoreRemote(array $profile, array $app): array
    {
        $preference = $profile['remote_preference'] ?? null;
        $isRemote = $app['is_remote'] ?? null;

        if ($preference === null) {
            return [
                'score' => 50,
                'preference' => null,
                'is_remote' => $isRemote,
                'note' => 'Preferencia remota no definida en perfil.',
            ];
        }

        if ($isRemote === null) {
            return [
                'score' => 70,
                'preference' => $preference,
                'is_remote' => null,
                'note' => 'Modalidad de la oferta desconocida.',
            ];
        }

        $score = match ($preference) {
            'remote' => $isRemote ? 100 : 30,
            'onsite' => $isRemote ? 40 : 100,
            'hybrid' => $isRemote ? 90 : 80,
            default => 50,
        };

        return [
            'score' => $score,
            'preference' => $preference,
            'is_remote' => (bool) $isRemote,
        ];
    }

    /**
     * @param array<string, mixed> $profile
     * @param array<string, mixed> $app
     * @return array<string, mixed>
     */
    private function scoreSalary(array $profile, array $app): array
    {
        $minExpected = $profile['min_salary'] ?? null;
        $offerMin = $app['salary_min'] ?? null;
        $offerMax = $app['salary_max'] ?? null;

        if ($minExpected === null) {
            return [
                'score' => 70,
                'min_expected' => null,
                'offer_min' => $offerMin,
                'offer_max' => $offerMax,
                'note' => 'Salario mínimo no definido en perfil.',
            ];
        }

        if ($offerMin === null && $offerMax === null) {
            return [
                'score' => 60,
                'min_expected' => (float) $minExpected,
                'offer_min' => null,
                'offer_max' => null,
                'note' => 'Salario de la oferta no disponible.',
            ];
        }

        $minExpected = (float) $minExpected;
        $reference = $offerMax !== null ? (float) $offerMax : (float) $offerMin;

        if ($reference >= $minExpected) {
            $score = 100;
        } elseif ($minExpected <= 0) {
            $score = 100;
        } else {
            $score = (int) round(($reference / $minExpected) * 100);
        }

        return [
            'score' => min(100, max(0, $score)),
            'min_expected' => $minExpected,
            'offer_min' => $offerMin !== null ? (float) $offerMin : null,
            'offer_max' => $offerMax !== null ? (float) $offerMax : null,
        ];
    }

    /**
     * @return list<string>
     */
    private function normalizeSkillList(mixed $skills): array
    {
        if (!is_array($skills)) {
            return [];
        }

        $normalized = [];
        foreach ($skills as $skill) {
            if (!is_string($skill)) {
                continue;
            }
            $key = mb_strtolower(trim($skill));
            if ($key !== '') {
                $normalized[$key] = true;
            }
        }

        return array_keys($normalized);
    }
}
