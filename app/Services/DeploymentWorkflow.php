<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\DeploymentRequest;
use App\Domain\InvalidDeploymentTransition;
use App\Repositories\DeploymentRequestRepository;
use RuntimeException;

final class DeploymentWorkflow
{
    public function __construct(
        private readonly DeploymentRequestRepository $repository,
        private readonly ReleaseGatekeeper $gatekeeper,
    ) {
    }

    public function review(int $id): DeploymentRequest
    {
        $deployment = $this->loadDeployment($id);
        $status = $this->gatekeeper->approvalStatus($deployment);

        $this->repository->updateStatus($id, $status);

        return $this->loadDeployment($id);
    }

    public function deploy(int $id): DeploymentRequest
    {
        $deployment = $this->loadDeployment($id);
        $errors = $this->gatekeeper->deploymentErrors($deployment);

        if ($errors !== []) {
            throw new InvalidDeploymentTransition($errors);
        }

        $this->repository->markAsDeployed($id);

        return $this->loadDeployment($id);
    }

    public function rollback(int $id): DeploymentRequest
    {
        $deployment = $this->loadDeployment($id);
        $errors = $this->gatekeeper->rollbackErrors($deployment);

        if ($errors !== []) {
            throw new InvalidDeploymentTransition($errors);
        }

        $this->repository->markAsRolledBack($id);

        return $this->loadDeployment($id);
    }

    private function loadDeployment(int $id): DeploymentRequest
    {
        $deployment = $this->repository->findById($id);

        if ($deployment === null) {
            throw new RuntimeException('Deployment request not found.');
        }

        return $deployment;
    }
}
