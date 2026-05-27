<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\DeploymentRequest;
use App\Domain\DeploymentStatus;

final class ReleaseGatekeeper
{
    /**
     * @return list<string>
     */
    public function approvalErrors(DeploymentRequest $deployment): array
    {
        $errors = [];

        if (!$deployment->testsPassed) {
            $errors[] = 'Tests must be passed before approving the deployment.';
        }

        if (trim($deployment->rollbackPlan) === '') {
            $errors[] = 'Rollback plan must be defined before approving the deployment.';
        }

        if ($deployment->databaseMigrationRequired && !$deployment->databaseMigrationReviewed) {
            $errors[] = 'Database migration must be reviewed before approving the deployment.';
        }

        if ($deployment->configChangesRequired && !$deployment->configChangesReviewed) {
            $errors[] = 'Configuration changes must be reviewed before approving the deployment.';
        }

        if (!$deployment->monitoringChecked) {
            $errors[] = 'Monitoring must be checked before approving the deployment.';
        }

        return $errors;
    }

    public function approvalStatus(DeploymentRequest $deployment): DeploymentStatus
    {
        return $this->approvalErrors($deployment) === []
            ? DeploymentStatus::READY
            : DeploymentStatus::BLOCKED;
    }

    /**
     * @return list<string>
     */
    public function deploymentErrors(DeploymentRequest $deployment): array
    {
        if ($deployment->status !== DeploymentStatus::READY) {
            return ['Deployment can only be executed when the request is READY.'];
        }

        return [];
    }

    /**
     * @return list<string>
     */
    public function rollbackErrors(DeploymentRequest $deployment): array
    {
        if ($deployment->status !== DeploymentStatus::DEPLOYED) {
            return ['Rollback can only be executed after a deployment has been completed.'];
        }

        return [];
    }

    public function canApprove(DeploymentRequest $deployment): bool
    {
        return $this->approvalErrors($deployment) === [];
    }

    public function canDeploy(DeploymentRequest $deployment): bool
    {
        return $this->deploymentErrors($deployment) === [];
    }

    public function canRollback(DeploymentRequest $deployment): bool
    {
        return $this->rollbackErrors($deployment) === [];
    }
}
