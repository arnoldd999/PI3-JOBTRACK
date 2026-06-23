<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\ProfileRepository;
use RuntimeException;

final class AiCoverLetterService
{
    public function __construct(
        private readonly ApplicationRepository $applications,
        private readonly ProfileRepository $profiles,
        private readonly ?AiService $ai,
    ) {
    }

    /**
     * @return array{cover_letter: string, application_id: int}
     */
    public function generate(int $userId, int $applicationId): array
    {
        if ($this->ai === null) {
            throw new RuntimeException('DEEPSEEK_API_KEY is not configured');
        }

        $app = $this->applications->findByIdAndUserId($applicationId, $userId);

        if ($app === null) {
            throw new RuntimeException('Application not found');
        }

        $profile = $this->profiles->findByUserId($userId);
        $details = $this->applications->findByIdsForUser($userId, [$applicationId]);
        $detail = $details[0] ?? $app;

        $title = $detail['title'] ?? $detail['job_title'] ?? 'el puesto';
        $company = $detail['company'] ?? $detail['job_company'] ?? 'la empresa';
        $skills = is_array($profile['skills'] ?? null) ? implode(', ', $profile['skills']) : '';
        $experience = $profile['experience_years'] ?? 'N/D';
        $bio = $profile['bio'] ?? '';
        $description = mb_substr((string) ($detail['job_description'] ?? $detail['notes'] ?? ''), 0, 2000);

        $system = <<<'PROMPT'
Eres un asistente de búsqueda de empleo. Redactas cartas de presentación breves y profesionales en español.
Máximo 250 palabras. Tono cordial y directo. Sin placeholders tipo [Nombre] ni [Empresa].
Estructura: saludo, motivación, encaje con el puesto (skills/experiencia), cierre con disponibilidad.
PROMPT;

        $user = sprintf(
            "Redacta una carta de presentación para:\n- Puesto: %s\n- Empresa: %s\n- Skills del candidato: %s\n- Años experiencia: %s\n- Bio: %s\n\nDescripción oferta (extracto):\n%s",
            $title,
            $company,
            $skills ?: 'no especificadas',
            $experience,
            $bio ?: '(sin bio)',
            $description ?: '(sin descripción)'
        );

        $coverLetter = $this->ai->chat($system, $user);

        return [
            'application_id' => $applicationId,
            'cover_letter' => $coverLetter,
        ];
    }
}
