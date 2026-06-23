<?php

declare(strict_types=1);

use JobTrack\Clients\ScraperClient;
use JobTrack\Controllers\AiController;
use JobTrack\Controllers\AnalyticsController;
use JobTrack\Controllers\ApplicationController;
use JobTrack\Controllers\AccountController;
use JobTrack\Controllers\AuthController;
use JobTrack\Controllers\JobImportController;
use JobTrack\Controllers\ProfileController;
use JobTrack\Database\Connection;
use JobTrack\Middleware\JwtMiddleware;
use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\JobPostingRepository;
use JobTrack\Repositories\ProfileRepository;
use JobTrack\Repositories\StatusHistoryRepository;
use JobTrack\Repositories\UserRepository;
use JobTrack\Services\AiCompareService;
use JobTrack\Services\AiCoverLetterService;
use JobTrack\Services\AiFollowUpService;
use JobTrack\Services\AiJobEnrichmentService;
use JobTrack\Services\AiService;
use JobTrack\Services\AnalyticsService;
use JobTrack\Services\ApplicationService;
use JobTrack\Services\AccountService;
use JobTrack\Services\AuthService;
use JobTrack\Services\JobImportService;
use JobTrack\Services\CvStorageService;
use JobTrack\Services\MatchScoreService;
use JobTrack\Services\ProfileService;
use JobTrack\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return static function (App $app): void {
    $db = Connection::fromEnv();

    $userRepo = new UserRepository($db);
    $profileRepo = new ProfileRepository($db);
    $applicationRepo = new ApplicationRepository($db);
    $jobPostingRepo = new JobPostingRepository($db);
    $historyRepo = new StatusHistoryRepository($db);

    $aiService = null;
    try {
        $aiService = AiService::fromEnv();
    } catch (\RuntimeException) {
        // AI endpoints return 503 until DEEPSEEK_API_KEY is configured
    }

    $matchScoreService = new MatchScoreService($applicationRepo, $profileRepo);

    $aiCompareService = new AiCompareService($profileRepo, $applicationRepo, $matchScoreService, $aiService);
    $aiFollowUpService = new AiFollowUpService($applicationRepo, $profileRepo, $aiService);
    $aiCoverLetterService = new AiCoverLetterService($applicationRepo, $profileRepo, $aiService);
    $aiJobEnrichmentService = new AiJobEnrichmentService($aiService);

    $cvStorage = CvStorageService::fromEnv();
    $accountService = new AccountService($userRepo, $profileRepo, $applicationRepo, $cvStorage);
    $authController = new AuthController(new AuthService($userRepo), $accountService);
    $accountController = new AccountController($accountService);
    $profileController = new ProfileController(
        new ProfileService($profileRepo, $cvStorage),
    );
    $applicationController = new ApplicationController(
        new ApplicationService($applicationRepo, $historyRepo),
        $matchScoreService,
    );
    $jobImportController = new JobImportController(
        new JobImportService(
            $jobPostingRepo,
            $applicationRepo,
            ScraperClient::fromEnv(),
            $aiJobEnrichmentService,
        )
    );
    $aiController = new AiController($aiCompareService, $aiFollowUpService, $aiCoverLetterService);
    $analyticsController = new AnalyticsController(new AnalyticsService($applicationRepo, $historyRepo));

    $jwtMiddleware = new JwtMiddleware();

    $app->get('/health', function (Request $request, Response $response): Response {
        return JsonResponse::ok([
            'status' => 'ok',
            'service' => 'jobtrack-api',
        ]);
    });

    $app->post('/auth/register', [$authController, 'register']);
    $app->post('/auth/login', [$authController, 'login']);
    $app->post('/auth/google', [$authController, 'google']);
    $app->get('/auth/me', [$authController, 'me'])->add($jwtMiddleware);
    $app->patch('/auth/password', [$authController, 'changePassword'])->add($jwtMiddleware);
    $app->delete('/auth/account', [$authController, 'deleteAccount'])->add($jwtMiddleware);

    $app->group('/api', function (RouteCollectorProxy $group) use (
        $profileController,
        $applicationController,
        $jobImportController,
        $aiController,
        $analyticsController,
        $accountController,
    ): void {
        $group->get('/account/export', [$accountController, 'export']);
        $group->get('/profile', [$profileController, 'show']);
        $group->put('/profile', [$profileController, 'update']);
        $group->post('/profile/cv', [$profileController, 'uploadCv']);
        $group->get('/profile/cv', [$profileController, 'downloadCv']);
        $group->delete('/profile/cv', [$profileController, 'deleteCv']);

        $group->get('/applications', [$applicationController, 'index']);
        $group->get('/applications/{id}', [$applicationController, 'show']);
        $group->post('/applications', [$applicationController, 'create']);
        $group->patch('/applications/{id}', [$applicationController, 'update']);
        $group->delete('/applications/{id}', [$applicationController, 'delete']);
        $group->get('/applications/{id}/history', [$applicationController, 'history']);
        $group->get('/applications/{id}/match-score', [$applicationController, 'matchScore']);

        $group->post('/jobs/import', [$jobImportController, 'import']);

        $group->post('/ai/compare-offers', [$aiController, 'compareOffers']);
        $group->post('/ai/follow-up-message', [$aiController, 'followUpMessage']);
        $group->post('/ai/cover-letter', [$aiController, 'coverLetter']);

        $group->get('/analytics/summary', [$analyticsController, 'summary']);
    })->add($jwtMiddleware);
};
