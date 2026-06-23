<?php

declare(strict_types=1);

namespace JobTrack\Services;

final class AiJobEnrichmentService
{
    public function __construct(private readonly ?AiService $ai)
    {
    }

    /**
     * @param array<string, mixed> $jobPosting
     * @return array{skills: list<string>, experience_years: ?int}
     */
    public function extractFromPosting(array $jobPosting): array
    {
        if ($this->ai === null) {
            return ['skills' => [], 'experience_years' => null];
        }

        $description = trim((string) ($jobPosting['description'] ?? ''));
        if ($description === '') {
            return ['skills' => [], 'experience_years' => null];
        }

        $title = (string) ($jobPosting['title'] ?? 'Oferta');
        $truncated = mb_substr($description, 0, 4000);

        try {
            $system = 'Eres un asistente que analiza ofertas de empleo IT. '
                . 'Responde SOLO con JSON válido, sin markdown ni texto extra.';
            $user = sprintf(
                "Analiza la oferta y devuelve JSON con:\n"
                . "- skills: array de strings (tecnologías/habilidades técnicas concretas, máx 12, sin duplicados)\n"
                . "- experience_years: entero de años de experiencia requeridos, o null si no se indica\n\n"
                . "Título: %s\n\nDescripción:\n%s",
                $title,
                $truncated
            );

            return $this->parseResponse($this->ai->chat($system, $user));
        } catch (\Throwable) {
            return ['skills' => [], 'experience_years' => null];
        }
    }

    /**
     * @return array{skills: list<string>, experience_years: ?int}
     */
    private function parseResponse(string $raw): array
    {
        $raw = trim($raw);
        $raw = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $raw) ?? $raw;

        $data = json_decode($raw, true);
        if (!is_array($data)) {
            if (preg_match('/\{.*\}/s', $raw, $matches)) {
                $data = json_decode($matches[0], true);
            }
        }

        if (!is_array($data)) {
            return ['skills' => [], 'experience_years' => null];
        }

        $skills = [];
        if (isset($data['skills']) && is_array($data['skills'])) {
            foreach ($data['skills'] as $skill) {
                if (!is_string($skill)) {
                    continue;
                }
                $skill = trim($skill);
                if ($skill !== '') {
                    $skills[] = $skill;
                }
            }
            $skills = array_values(array_unique(array_slice($skills, 0, 12)));
        }

        $years = null;
        if (isset($data['experience_years']) && is_numeric($data['experience_years'])) {
            $years = max(0, min(40, (int) $data['experience_years']));
        }

        return ['skills' => $skills, 'experience_years' => $years];
    }
}
