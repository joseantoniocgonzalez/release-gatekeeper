<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\DeploymentRequest;
use App\Domain\DeploymentStatus;
use App\Services\ReleaseGatekeeper;
use PHPUnit\Framework\TestCase;

final class ReleaseGatekeeperTest extends TestCase
{
    public function testItBlocksApprovalWhenTestsAreMissing(): void
    {
        $deployment = $this->deployment(
            testsPassed: false,
            rollbackPlan: 'Restaurar la versión anterior.',
            monitoringChecked: true,
        );

        $gatekeeper = new ReleaseGatekeeper();

        self::assertFalse($gatekeeper->canApprove($deployment));
        self::assertSame(DeploymentStatus::BLOCKED, $gatekeeper->approvalStatus($deployment));
        self::assertContains(
            'Los tests deben estar superados antes de aprobar el despliegue.',
            $gatekeeper->approvalErrors($deployment)
        );
    }

    public function testItBlocksApprovalWhenRollbackPlanIsMissing(): void
    {
        $deployment = $this->deployment(
            testsPassed: true,
            rollbackPlan: '',
            monitoringChecked: true,
        );

        $gatekeeper = new ReleaseGatekeeper();

        self::assertFalse($gatekeeper->canApprove($deployment));
        self::assertSame(DeploymentStatus::BLOCKED, $gatekeeper->approvalStatus($deployment));
        self::assertContains(
            'Debe existir un plan de rollback antes de aprobar el despliegue.',
            $gatekeeper->approvalErrors($deployment)
        );
    }

    public function testItMarksDeploymentAsReadyWhenAllApprovalGatesAreSatisfied(): void
    {
        $deployment = $this->deployment(
            testsPassed: true,
            rollbackPlan: 'Restaurar la imagen anterior y reiniciar el servicio.',
            databaseMigrationRequired: true,
            databaseMigrationReviewed: true,
            configChangesRequired: true,
            configChangesReviewed: true,
            monitoringChecked: true,
        );

        $gatekeeper = new ReleaseGatekeeper();

        self::assertTrue($gatekeeper->canApprove($deployment));
        self::assertSame([], $gatekeeper->approvalErrors($deployment));
        self::assertSame(DeploymentStatus::READY, $gatekeeper->approvalStatus($deployment));
    }

    public function testItOnlyAllowsDeploymentWhenRequestIsReady(): void
    {
        $gatekeeper = new ReleaseGatekeeper();

        $draftDeployment = $this->deployment(status: DeploymentStatus::DRAFT);
        $readyDeployment = $this->deployment(status: DeploymentStatus::READY);

        self::assertFalse($gatekeeper->canDeploy($draftDeployment));
        self::assertTrue($gatekeeper->canDeploy($readyDeployment));
    }

    public function testItOnlyAllowsRollbackAfterDeploymentWasCompleted(): void
    {
        $gatekeeper = new ReleaseGatekeeper();

        $readyDeployment = $this->deployment(status: DeploymentStatus::READY);
        $deployedDeployment = $this->deployment(status: DeploymentStatus::DEPLOYED);

        self::assertFalse($gatekeeper->canRollback($readyDeployment));
        self::assertTrue($gatekeeper->canRollback($deployedDeployment));
    }

    private function deployment(
        DeploymentStatus $status = DeploymentStatus::DRAFT,
        bool $testsPassed = true,
        string $rollbackPlan = 'Restaurar la versión anterior.',
        bool $databaseMigrationRequired = false,
        bool $databaseMigrationReviewed = false,
        bool $configChangesRequired = false,
        bool $configChangesReviewed = false,
        bool $monitoringChecked = true,
    ): DeploymentRequest {
        return new DeploymentRequest(
            id: 1,
            title: 'Solicitud de prueba',
            serviceName: 'test-service',
            environment: 'production',
            version: '1.0.0',
            description: 'Solicitud usada en tests automatizados.',
            status: $status,
            testsPassed: $testsPassed,
            rollbackPlan: $rollbackPlan,
            databaseMigrationRequired: $databaseMigrationRequired,
            databaseMigrationReviewed: $databaseMigrationReviewed,
            configChangesRequired: $configChangesRequired,
            configChangesReviewed: $configChangesReviewed,
            monitoringChecked: $monitoringChecked,
        );
    }
}
