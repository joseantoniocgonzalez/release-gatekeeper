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
            $errors[] = 'Los tests deben estar superados antes de aprobar el despliegue.';
        }

        if (trim($deployment->rollbackPlan) === '') {
            $errors[] = 'Debe existir un plan de rollback antes de aprobar el despliegue.';
        }

        if ($deployment->databaseMigrationRequired && !$deployment->databaseMigrationReviewed) {
            $errors[] = 'La migración de base de datos debe estar revisada antes de aprobar el despliegue.';
        }

        if ($deployment->configChangesRequired && !$deployment->configChangesReviewed) {
            $errors[] = 'Los cambios de configuración deben estar revisados antes de aprobar el despliegue.';
        }

        if (!$deployment->monitoringChecked) {
            $errors[] = 'La monitorización debe estar comprobada antes de aprobar el despliegue.';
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
            return ['El despliegue solo puede ejecutarse cuando la solicitud está en estado READY.'];
        }

        return [];
    }

    /**
     * @return list<string>
     */
    public function rollbackErrors(DeploymentRequest $deployment): array
    {
        if ($deployment->status !== DeploymentStatus::DEPLOYED) {
            return ['Solo se puede hacer rollback después de un despliegue completado.'];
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
