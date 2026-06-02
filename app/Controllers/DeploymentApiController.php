<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Domain\DeploymentRequest;
use App\Domain\InvalidDeploymentTransition;
use App\Repositories\DeploymentRequestRepository;
use App\Services\DeploymentWorkflow;
use App\Services\ReleaseGatekeeper;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class DeploymentApiController
{
    public function __construct(
        private readonly DeploymentRequestRepository $repository,
        private readonly ReleaseGatekeeper $gatekeeper,
        private readonly DeploymentWorkflow $workflow,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $deployments = array_map(
            fn (DeploymentRequest $deployment): array => $this->toArray($deployment),
            $this->repository->findAll()
        );

        return $this->json($response, [
            'data' => $deployments,
            'count' => count($deployments),
        ]);
    }

    /**
     * @param array<string, string> $args
     */
    public function show(Request $request, Response $response, array $args): Response
    {
        $deployment = $this->repository->findById((int) $args['id']);

        if ($deployment === null) {
            return $this->json($response, [
                'error' => 'Deployment request not found.',
            ], 404);
        }

        return $this->json($response, [
            'data' => $this->toArray($deployment),
        ]);
    }

    /**
     * @param array<string, string> $args
     */
    public function review(Request $request, Response $response, array $args): Response
    {
        $deployment = $this->workflow->review((int) $args['id']);

        return $this->json($response, [
            'data' => $this->toArray($deployment),
            'message' => 'Deployment gates reviewed.',
        ]);
    }

    /**
     * @param array<string, string> $args
     */
    public function deploy(Request $request, Response $response, array $args): Response
    {
        try {
            $deployment = $this->workflow->deploy((int) $args['id']);

            return $this->json($response, [
                'data' => $this->toArray($deployment),
                'message' => 'Deployment completed.',
            ]);
        } catch (InvalidDeploymentTransition $exception) {
            return $this->json($response, [
                'error' => 'Invalid deployment transition.',
                'details' => $exception->errors(),
            ], 409);
        }
    }

    /**
     * @param array<string, string> $args
     */
    public function rollback(Request $request, Response $response, array $args): Response
    {
        try {
            $deployment = $this->workflow->rollback((int) $args['id']);

            return $this->json($response, [
                'data' => $this->toArray($deployment),
                'message' => 'Rollback completed.',
            ]);
        } catch (InvalidDeploymentTransition $exception) {
            return $this->json($response, [
                'error' => 'Invalid deployment transition.',
                'details' => $exception->errors(),
            ], 409);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function toArray(DeploymentRequest $deployment): array
    {
        return [
            'id' => $deployment->id,
            'title' => $deployment->title,
            'service_name' => $deployment->serviceName,
            'environment' => $deployment->environment,
            'version' => $deployment->version,
            'description' => $deployment->description,
            'status' => $deployment->status->value,
            'checks' => [
                'tests_passed' => $deployment->testsPassed,
                'rollback_plan_defined' => trim($deployment->rollbackPlan) !== '',
                'database_migration_required' => $deployment->databaseMigrationRequired,
                'database_migration_reviewed' => $deployment->databaseMigrationReviewed,
                'config_changes_required' => $deployment->configChangesRequired,
                'config_changes_reviewed' => $deployment->configChangesReviewed,
                'monitoring_checked' => $deployment->monitoringChecked,
            ],
            'rollback_plan' => $deployment->rollbackPlan,
            'approval_errors' => $this->gatekeeper->approvalErrors($deployment),
            'deployment_errors' => $this->gatekeeper->deploymentErrors($deployment),
            'rollback_errors' => $this->gatekeeper->rollbackErrors($deployment),
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function json(Response $response, array $payload, int $status = 200): Response
    {
        $response->getBody()->write(
            json_encode($payload, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }
}
