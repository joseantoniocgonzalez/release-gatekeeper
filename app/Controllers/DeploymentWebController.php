<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Domain\InvalidDeploymentTransition;
use App\Repositories\DeploymentRequestRepository;
use App\Services\DeploymentWorkflow;
use App\Services\ReleaseGatekeeper;
use App\Support\View;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class DeploymentWebController
{
    public function __construct(
        private readonly DeploymentRequestRepository $repository,
        private readonly ReleaseGatekeeper $gatekeeper,
        private readonly DeploymentWorkflow $workflow,
        private readonly View $view,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $deployments = $this->repository->findAll();

        $html = $this->view->render('deployments/index', [
            'deployments' => $deployments,
            'gatekeeper' => $this->gatekeeper,
            'pageTitle' => 'Solicitudes de despliegue',
        ]);

        $response->getBody()->write($html);

        return $response;
    }

    public function create(Request $request, Response $response): Response
    {
        $html = $this->view->render('deployments/create', [
            'pageTitle' => 'Nueva solicitud de despliegue',
            'error' => null,
            'old' => [],
        ]);

        $response->getBody()->write($html);

        return $response;
    }

    public function store(Request $request, Response $response): Response
    {
        $data = (array) $request->getParsedBody();

        $title = trim((string) ($data['title'] ?? ''));
        $serviceName = trim((string) ($data['service_name'] ?? ''));
        $environment = trim((string) ($data['environment'] ?? ''));
        $version = trim((string) ($data['version'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $rollbackPlan = trim((string) ($data['rollback_plan'] ?? ''));

        if ($title === '' || $serviceName === '' || $environment === '' || $version === '' || $description === '') {
            $html = $this->view->render('deployments/create', [
                'pageTitle' => 'Nueva solicitud de despliegue',
                'error' => 'Título, servicio, entorno, versión y descripción son obligatorios.',
                'old' => $data,
            ]);

            $response->getBody()->write($html);

            return $response->withStatus(422);
        }

        $id = $this->repository->create([
            'title' => $title,
            'service_name' => $serviceName,
            'environment' => $environment,
            'version' => $version,
            'description' => $description,
            'tests_passed' => isset($data['tests_passed']) ? 1 : 0,
            'rollback_plan' => $rollbackPlan,
            'database_migration_required' => isset($data['database_migration_required']) ? 1 : 0,
            'database_migration_reviewed' => isset($data['database_migration_reviewed']) ? 1 : 0,
            'config_changes_required' => isset($data['config_changes_required']) ? 1 : 0,
            'config_changes_reviewed' => isset($data['config_changes_reviewed']) ? 1 : 0,
            'monitoring_checked' => isset($data['monitoring_checked']) ? 1 : 0,
        ]);

        return $response
            ->withHeader('Location', '/deployments/' . $id . '?notice=Solicitud creada')
            ->withStatus(302);
    }

    /**
     * @param array<string, string> $args
     */
    public function show(Request $request, Response $response, array $args): Response
    {
        $deployment = $this->repository->findById((int) $args['id']);

        if ($deployment === null) {
            $response->getBody()->write(
                $this->view->render('not-found', [
                    'pageTitle' => 'Solicitud no encontrada',
                ])
            );

            return $response->withStatus(404);
        }

        $queryParams = $request->getQueryParams();

        $html = $this->view->render('deployments/show', [
            'deployment' => $deployment,
            'approvalErrors' => $this->gatekeeper->approvalErrors($deployment),
            'deploymentErrors' => $this->gatekeeper->deploymentErrors($deployment),
            'rollbackErrors' => $this->gatekeeper->rollbackErrors($deployment),
            'notice' => isset($queryParams['notice']) ? (string) $queryParams['notice'] : null,
            'error' => isset($queryParams['error']) ? (string) $queryParams['error'] : null,
            'pageTitle' => $deployment->title,
        ]);

        $response->getBody()->write($html);

        return $response;
    }

    /**
     * @param array<string, string> $args
     */
    public function review(Request $request, Response $response, array $args): Response
    {
        $deployment = $this->workflow->review((int) $args['id']);

        return $response
            ->withHeader('Location', '/deployments/' . $deployment->id . '?notice=Controles revisados')
            ->withStatus(302);
    }

    /**
     * @param array<string, string> $args
     */
    public function deploy(Request $request, Response $response, array $args): Response
    {
        try {
            $deployment = $this->workflow->deploy((int) $args['id']);

            return $response
                ->withHeader('Location', '/deployments/' . $deployment->id . '?notice=Despliegue completado')
                ->withStatus(302);
        } catch (InvalidDeploymentTransition $exception) {
            return $response
                ->withHeader('Location', '/deployments/' . (int) $args['id'] . '?error=' . urlencode($exception->getMessage()))
                ->withStatus(302);
        }
    }

    /**
     * @param array<string, string> $args
     */
    public function rollback(Request $request, Response $response, array $args): Response
    {
        try {
            $deployment = $this->workflow->rollback((int) $args['id']);

            return $response
                ->withHeader('Location', '/deployments/' . $deployment->id . '?notice=Rollback completado')
                ->withStatus(302);
        } catch (InvalidDeploymentTransition $exception) {
            return $response
                ->withHeader('Location', '/deployments/' . (int) $args['id'] . '?error=' . urlencode($exception->getMessage()))
                ->withStatus(302);
        }
    }
}
