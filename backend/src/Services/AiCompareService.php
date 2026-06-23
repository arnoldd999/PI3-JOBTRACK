<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\ProfileRepository;
use RuntimeException;

final class AiCompareService
{
    public function __construct(
        private readonly ProfileRepository $profiles,
        private readonly ApplicationRepository $applications,
        private readonly MatchScoreService $matchScores,
        private readonly ?AiService $ai,
    ) {
    }

    /**
     * @param list<int> $applicationIds
     * @return array<string, mixed>
     */
    public function compare(int $userId, array $applicationIds): array
    {
        if ($this->ai === null) {
            throw new RuntimeException('DEEPSEEK_API_KEY is not configured');
        }

        $profile = $this->profiles->findByUserId($userId);

        if ($profile === null || !$this->isProfileComplete($profile)) {
            throw new RuntimeException('Profile incomplete for AI compare', 422);
        }

        $applicationIds = array_values(array_unique(array_map('intval', $applicationIds)));

        if (count($applicationIds) < 2 || count($applicationIds) > 4) {
            throw new RuntimeException('Select between 2 and 4 applications');
        }

        $apps = $this->applications->findByIdsForUser($userId, $applicationIds);

        if (count($apps) !== count($applicationIds)) {
            throw new RuntimeException('One or more applications not found');
        }

        $matchByAppId = [];
        foreach ($apps as $app) {
            $matchByAppId[$app['id']] = $this->matchScores->getScore($userId, (int) $app['id'], false);
        }

        $offersText = $this->buildOffersText($apps, $matchByAppId);
        $profileText = $this->buildProfileText($profile);

        $system = <<<'PROMPT'
Eres un asesor de carrera senior especializado en tecnología. Comparas ofertas con el perfil del candidato.

Responde SOLO con JSON válido, sin markdown ni texto fuera del JSON.

El campo fit_score NO lo incluyas: el sistema lo asigna desde un score determinista. Basa pros, cons y verdict en los datos de match proporcionados.

Estructura exacta:
{
  "summary": "2-4 frases: panorama general y criterio de priorización",
  "offers": [
    {
      "application_id": number,
      "pros": ["máx 4 puntos concretos"],
      "cons": ["máx 4 puntos concretos"],
      "salary_fit": "una frase sobre encaje salarial",
      "remote_fit": "una frase sobre modalidad remota/presencial",
      "verdict": "una frase de síntesis para esta oferta"
    }
  ],
  "recommendation": {
    "application_id": number,
    "title": "título de la oferta recomendada",
    "reason": "2-3 frases justificando la elección frente al resto",
    "priority_order": [ids de mayor a menor prioridad, todos los comparados]
  }
}

Reglas:
- Español claro y específico (menciona skills, experiencia, remoto o salario cuando aplique).
- priority_order debe incluir todos los application_id comparados, sin duplicados.
- recommendation.application_id debe ser el primero de priority_order.
PROMPT;

        $user = "PERFIL DEL CANDIDATO:\n{$profileText}\n\n"
            . "OFERTAS A COMPARAR (incluyen match score objetivo calculado por el sistema):\n{$offersText}\n\n"
            . 'Analiza encaje con el perfil. Usa los match scores como referencia objetiva; explica el porqué en pros/cons.';

        $raw = $this->ai->chat($system, $user);
        $parsed = $this->parseStructuredResponse($raw, $apps, $matchByAppId);

        return [
            'summary' => $parsed['summary'],
            'offers' => $parsed['offers'],
            'recommendation' => $parsed['recommendation'],
            'application_ids' => $applicationIds,
            'analysis' => $parsed['analysis'],
        ];
    }

    /**
     * @param array<string, mixed> $profile
     */
    public function isProfileComplete(array $profile): bool
    {
        $skills = $profile['skills'] ?? [];
        if (!is_array($skills) || count($skills) === 0) {
            return false;
        }

        if ($profile['experience_years'] === null) {
            return false;
        }

        if (empty($profile['remote_preference'])) {
            return false;
        }

        return true;
    }

    /**
     * @param list<array<string, mixed>> $apps
     * @param array<int, array{score: int, details: array<string, mixed>, cached: bool}> $matchByAppId
     */
    private function buildOffersText(array $apps, array $matchByAppId): string
    {
        $parts = [];

        foreach ($apps as $app) {
            $id = (int) $app['id'];
            $title = $app['title'] ?? $app['job_title'] ?? 'Sin título';
            $company = $app['company'] ?? $app['job_company'] ?? 'Desconocida';
            $location = $app['location'] ?? $app['job_location'] ?? 'N/D';
            $skills = is_array($app['skills'] ?? null) ? implode(', ', $app['skills']) : '';
            $remote = array_key_exists('is_remote', $app) && $app['is_remote'] !== null
                ? ($app['is_remote'] ? 'Sí' : 'No')
                : 'N/D';
            $salary = $this->formatSalaryRange($app);
            $description = $app['job_description'] ?? $app['notes'] ?? '';
            $description = mb_substr((string) $description, 0, 3500);
            $matchBlock = $this->formatMatchBlock($matchByAppId[$id] ?? null);

            $parts[] = sprintf(
                "--- Oferta ID %d ---\nTítulo: %s\nEmpresa: %s\nUbicación: %s\nTipo empleo: %s\nRemoto: %s\nExperiencia req.: %s años\nSkills oferta: %s\nCalificaciones: %s\nSalario: %s\nEstado kanban: %s\n%s\nDescripción:\n%s",
                $id,
                $title,
                $company,
                $location,
                $app['employment_type'] ?? 'N/D',
                $remote,
                $app['experience_years'] ?? 'N/D',
                $skills ?: 'N/D',
                $app['qualifications'] ?? 'N/D',
                $salary,
                $app['status'],
                $matchBlock,
                $description ?: '(sin descripción)'
            );
        }

        return implode("\n\n", $parts);
    }

    /**
     * @param array{score: int, details: array<string, mixed>, cached: bool}|null $match
     */
    private function formatMatchBlock(?array $match): string
    {
        if ($match === null) {
            return "Match score (sistema): N/D";
        }

        $lines = ['Match score (sistema, base objetiva): ' . $match['score'] . '/100'];
        $details = $match['details'];

        if (isset($details['skills']) && is_array($details['skills'])) {
            $skills = $details['skills'];
            $matched = is_array($skills['matched'] ?? null) ? implode(', ', $skills['matched']) : '';
            $missing = is_array($skills['missing'] ?? null) ? implode(', ', $skills['missing']) : '';
            $lines[] = sprintf(
                '  Skills (%s%%): coinciden [%s]; faltan [%s]',
                $skills['score'] ?? '?',
                $matched ?: '—',
                $missing ?: '—'
            );
        }

        if (isset($details['experience']) && is_array($details['experience'])) {
            $exp = $details['experience'];
            $lines[] = sprintf(
                '  Experiencia (%s%%): candidato %s años, requiere %s',
                $exp['score'] ?? '?',
                $exp['user_years'] ?? 'N/D',
                $exp['required_years'] ?? 'N/D'
            );
        }

        if (isset($details['remote']) && is_array($details['remote'])) {
            $remote = $details['remote'];
            $lines[] = sprintf(
                '  Remoto (%s%%): preferencia %s, oferta remota %s',
                $remote['score'] ?? '?',
                $remote['preference'] ?? 'N/D',
                isset($remote['is_remote']) ? ($remote['is_remote'] ? 'sí' : 'no') : 'N/D'
            );
        }

        if (isset($details['salary']) && is_array($details['salary'])) {
            $salary = $details['salary'];
            $lines[] = sprintf(
                '  Salario (%s%%): mínimo esperado %s',
                $salary['score'] ?? '?',
                $salary['min_expected'] ?? 'N/D'
            );
        }

        return implode("\n", $lines);
    }

    /**
     * @param array<string, mixed> $app
     */
    private function formatSalaryRange(array $app): string
    {
        $min = $app['salary_min'] ?? null;
        $max = $app['salary_max'] ?? null;
        $currency = $app['salary_currency'] ?? '';

        if ($min === null && $max === null) {
            return 'N/D';
        }

        if ($min !== null && $max !== null && (float) $min !== (float) $max) {
            return sprintf('%s %s–%s', $currency, $min, $max);
        }

        $amount = $max ?? $min;

        return trim(sprintf('%s %s', $currency, $amount));
    }

    /**
     * @param array<string, mixed> $profile
     */
    private function buildProfileText(array $profile): string
    {
        $skills = is_array($profile['skills']) ? implode(', ', $profile['skills']) : '';

        return sprintf(
            "Rol objetivo: %s\nSkills: %s\nExperiencia: %s años\nPreferencia remoto: %s\nSalario mínimo: %s\nBio: %s",
            $profile['target_role'] ?? 'N/D',
            $skills,
            $profile['experience_years'] ?? 'N/D',
            $profile['remote_preference'] ?? 'N/D',
            $profile['min_salary'] ?? 'N/D',
            $profile['bio'] ?? ''
        );
    }

    /**
     * @param list<array<string, mixed>> $apps
     * @param array<int, array{score: int, details: array<string, mixed>, cached: bool}> $matchByAppId
     * @return array{summary: string, offers: list<array<string, mixed>>, recommendation: array<string, mixed>|null, analysis: string}
     */
    private function parseStructuredResponse(string $raw, array $apps, array $matchByAppId): array
    {
        $data = $this->decodeJson($raw);

        if ($data === null) {
            return $this->fallbackFromLegacyText($raw, $apps, $matchByAppId);
        }

        $appsById = [];
        foreach ($apps as $app) {
            $appsById[(int) $app['id']] = $app;
        }

        $summary = trim((string) ($data['summary'] ?? ''));
        if ($summary === '') {
            $summary = 'Comparación de ofertas según tu perfil y los match scores calculados.';
        }

        $offers = [];
        $aiOffers = is_array($data['offers'] ?? null) ? $data['offers'] : [];

        foreach ($aiOffers as $item) {
            if (!is_array($item)) {
                continue;
            }
            $id = (int) ($item['application_id'] ?? 0);
            if ($id <= 0 || !isset($appsById[$id])) {
                continue;
            }

            $app = $appsById[$id];
            $match = $matchByAppId[$id] ?? ['score' => 0, 'details' => [], 'cached' => false];
            $skillsDetail = is_array($match['details']['skills'] ?? null) ? $match['details']['skills'] : [];

            $offers[] = [
                'application_id' => $id,
                'title' => $app['title'] ?? $app['job_title'] ?? 'Sin título',
                'company' => $app['company'] ?? $app['job_company'] ?? '',
                'fit_score' => $match['score'],
                'match_details' => $match['details'],
                'pros' => $this->stringList($item['pros'] ?? [], 4),
                'cons' => $this->stringList($item['cons'] ?? [], 4),
                'skills_match' => is_array($skillsDetail['matched'] ?? null) ? $skillsDetail['matched'] : [],
                'skills_gap' => is_array($skillsDetail['missing'] ?? null) ? $skillsDetail['missing'] : [],
                'salary_fit' => trim((string) ($item['salary_fit'] ?? '')),
                'remote_fit' => trim((string) ($item['remote_fit'] ?? '')),
                'verdict' => trim((string) ($item['verdict'] ?? '')),
            ];
        }

        if ($offers === []) {
            $offers = $this->buildOffersFromMatchOnly($apps, $matchByAppId);
        }

        usort($offers, static fn (array $a, array $b): int => $b['fit_score'] <=> $a['fit_score']);

        $recommendation = $this->normalizeRecommendation($data['recommendation'] ?? null, $appsById, $offers);

        return [
            'summary' => $summary,
            'offers' => $offers,
            'recommendation' => $recommendation,
            'analysis' => $this->buildAnalysisText($summary, $offers, $recommendation),
        ];
    }

    /**
     * @param list<array<string, mixed>> $apps
     * @param array<int, array{score: int, details: array<string, mixed>, cached: bool}> $matchByAppId
     * @return array{summary: string, offers: list<array<string, mixed>>, recommendation: array<string, mixed>|null, analysis: string}
     */
    private function fallbackFromLegacyText(string $raw, array $apps, array $matchByAppId): array
    {
        $offers = $this->buildOffersFromMatchOnly($apps, $matchByAppId);
        $legacyRec = $this->parseLegacyRecommendation($raw, $apps);

        $recommendation = $legacyRec;
        if ($recommendation === null && $offers !== []) {
            $top = $offers[0];
            $recommendation = [
                'application_id' => $top['application_id'],
                'title' => $top['title'],
                'reason' => 'Mayor match score objetivo entre las ofertas comparadas.',
                'priority_order' => array_map(static fn (array $o): int => (int) $o['application_id'], $offers),
            ];
        }

        $summary = 'No se pudo estructurar la respuesta de la IA; se muestra el análisis en texto y scores objetivos.';

        return [
            'summary' => $summary,
            'offers' => $offers,
            'recommendation' => $recommendation,
            'analysis' => trim($raw),
        ];
    }

    /**
     * @param list<array<string, mixed>> $apps
     * @param array<int, array{score: int, details: array<string, mixed>, cached: bool}> $matchByAppId
     * @return list<array<string, mixed>>
     */
    private function buildOffersFromMatchOnly(array $apps, array $matchByAppId): array
    {
        $offers = [];

        foreach ($apps as $app) {
            $id = (int) $app['id'];
            $match = $matchByAppId[$id] ?? ['score' => 0, 'details' => [], 'cached' => false];
            $skillsDetail = is_array($match['details']['skills'] ?? null) ? $match['details']['skills'] : [];
            $matched = is_array($skillsDetail['matched'] ?? null) ? $skillsDetail['matched'] : [];
            $missing = is_array($skillsDetail['missing'] ?? null) ? $skillsDetail['missing'] : [];

            $offers[] = [
                'application_id' => $id,
                'title' => $app['title'] ?? $app['job_title'] ?? 'Sin título',
                'company' => $app['company'] ?? $app['job_company'] ?? '',
                'fit_score' => $match['score'],
                'match_details' => $match['details'],
                'pros' => $matched !== [] ? ['Skills alineadas: ' . implode(', ', array_slice($matched, 0, 4))] : [],
                'cons' => $missing !== [] ? ['Skills a reforzar: ' . implode(', ', array_slice($missing, 0, 4))] : [],
                'skills_match' => $matched,
                'skills_gap' => $missing,
                'salary_fit' => '',
                'remote_fit' => '',
                'verdict' => 'Match score objetivo: ' . $match['score'] . '/100',
            ];
        }

        usort($offers, static fn (array $a, array $b): int => $b['fit_score'] <=> $a['fit_score']);

        return $offers;
    }

    /**
     * @param array<int, array<string, mixed>> $appsById
     * @param list<array<string, mixed>> $offers
     * @return array<string, mixed>|null
     */
    private function normalizeRecommendation(mixed $rec, array $appsById, array $offers): ?array
    {
        if (!is_array($rec)) {
            if ($offers === []) {
                return null;
            }
            $top = $offers[0];

            return [
                'application_id' => $top['application_id'],
                'title' => $top['title'],
                'reason' => 'Prioridad según match score objetivo.',
                'priority_order' => array_map(static fn (array $o): int => (int) $o['application_id'], $offers),
            ];
        }

        $id = (int) ($rec['application_id'] ?? 0);
        $title = trim((string) ($rec['title'] ?? ''));
        $reason = trim((string) ($rec['reason'] ?? ''));
        $order = [];

        if (is_array($rec['priority_order'] ?? null)) {
            foreach ($rec['priority_order'] as $item) {
                $orderId = (int) $item;
                if ($orderId > 0 && isset($appsById[$orderId]) && !in_array($orderId, $order, true)) {
                    $order[] = $orderId;
                }
            }
        }

        foreach ($offers as $offer) {
            $oid = (int) $offer['application_id'];
            if (!in_array($oid, $order, true)) {
                $order[] = $oid;
            }
        }

        if ($id <= 0 || !isset($appsById[$id])) {
            $id = $order[0] ?? 0;
        }

        if ($id <= 0) {
            return null;
        }

        if ($title === '') {
            $title = (string) ($appsById[$id]['title'] ?? $appsById[$id]['job_title'] ?? 'Oferta');
        }

        if ($reason === '') {
            $reason = 'Mejor equilibrio entre encaje técnico, modalidad y expectativas según el análisis.';
        }

        return [
            'application_id' => $id,
            'title' => $title,
            'reason' => $reason,
            'priority_order' => $order,
        ];
    }

    /**
     * @param list<array<string, mixed>> $offers
     * @return list<string>
     */
    private function stringList(mixed $items, int $max): array
    {
        if (!is_array($items)) {
            return [];
        }

        $out = [];
        foreach ($items as $item) {
            if (!is_string($item)) {
                continue;
            }
            $item = trim($item);
            if ($item !== '') {
                $out[] = $item;
            }
            if (count($out) >= $max) {
                break;
            }
        }

        return $out;
    }

    /**
     * @param list<array<string, mixed>> $offers
     * @param array<string, mixed>|null $recommendation
     */
    private function buildAnalysisText(string $summary, array $offers, ?array $recommendation): string
    {
        $parts = [$summary, ''];

        foreach ($offers as $offer) {
            $parts[] = sprintf(
                '## %s (%s) — Match %d/100',
                $offer['title'],
                $offer['company'] !== '' ? $offer['company'] : 'empresa N/D',
                $offer['fit_score']
            );
            if ($offer['verdict'] !== '') {
                $parts[] = $offer['verdict'];
            }
            if ($offer['pros'] !== []) {
                $parts[] = 'Pros: ' . implode(' · ', $offer['pros']);
            }
            if ($offer['cons'] !== []) {
                $parts[] = 'Contras: ' . implode(' · ', $offer['cons']);
            }
            $parts[] = '';
        }

        if ($recommendation !== null) {
            $parts[] = sprintf(
                'Recomendación: %s — %s',
                $recommendation['title'],
                $recommendation['reason']
            );
        }

        return trim(implode("\n", $parts));
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeJson(string $raw): ?array
    {
        $raw = trim($raw);
        $raw = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $raw) ?? $raw;

        $data = json_decode($raw, true);
        if (is_array($data)) {
            return $data;
        }

        if (preg_match('/\{.*\}/s', $raw, $matches)) {
            $data = json_decode($matches[0], true);
            if (is_array($data)) {
                return $data;
            }
        }

        return null;
    }

    /**
     * @param list<array<string, mixed>> $apps
     * @return array<string, mixed>|null
     */
    private function parseLegacyRecommendation(string $analysis, array $apps): ?array
    {
        if (!preg_match('/RECOMENDACI[ÓO]N:\s*(\d+)\s*-\s*(.+?)\s*[—–-]\s*(.+)$/ium', $analysis, $matches)) {
            return null;
        }

        $id = (int) $matches[1];

        return [
            'application_id' => $id,
            'title' => trim($matches[2]),
            'reason' => trim($matches[3]),
            'priority_order' => array_map(static fn (array $a): int => (int) $a['id'], $apps),
        ];
    }
}
