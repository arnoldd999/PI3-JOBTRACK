<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\ProfileRepository;
use RuntimeException;

final class AiFollowUpService
{
    public function __construct(
        private readonly ApplicationRepository $applications,
        private readonly ProfileRepository $profiles,
        private readonly ?AiService $ai,
    ) {
    }

    /**
     * @return array{message: string, application_id: int}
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
        $skills = is_array($profile['skills'] ?? null) ? implode(', ', $profile['skills']) : '';

        $details = $this->applications->findByIdsForUser($userId, [$applicationId]);
        $detail = $details[0] ?? $app;

        $title = $detail['title'] ?? $detail['job_title'] ?? 'la oferta';
        $company = $detail['company'] ?? $detail['job_company'] ?? 'la empresa';

        $system = <<<'PROMPT'
Eres un asistente de búsqueda de empleo. Redactas mensajes breves de seguimiento (email o LinkedIn)
profesionales, cordiales y en español. Máximo 150 palabras. Sin placeholders tipo [Nombre].
PROMPT;

        $user = sprintf(
            "Redacta un mensaje de seguimiento para la candidatura:\n- Puesto: %s\n- Empresa: %s\n- Estado: %s\n- Skills del candidato: %s\n\nEl tono debe ser profesional pero cercano.",
            $title,
            $company,
            $app['status'],
            $skills ?: 'no especificadas'
        );

        $message = $this->ai->chat($system, $user);

        return [
            'application_id' => $applicationId,
            'message' => $message,
        ];
    }
}
