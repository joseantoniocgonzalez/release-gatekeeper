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
            rollbackPlan: 'Restore the previous version.',
            monitoringChecked: true,
        );

        $gatekeeper = new ReleaseGatekeeper();

        self::assertFalse($gatekeeper->canApprove($deployment));
        self::assertSame(DeploymentStatus::BLOCKED, $gatekeeper->approvalStatus($deployment));
        self::assertContains(
            'Tests must be passed before approving the deployment.',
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
            'Rollback plan must be defined before approving the deployment.',
            $gatekeeper->approvalErrors($deployment)
        );
    }

    public function testItMarksDeploymentAsReadyWhenAllApprovalGatesAreSatisfied(): void
    {
        $deployment = $this->deployment(
            testsPassed: true,
            rollbackPlan: 'Restore the previous image and restart the service.',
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
        string $rollbackPlan = 'Restore the previous version.',
        bool $databaseMigrationRequired = false,
        bool $databaseMigrationReviewed = false,
        bool $configChangesRequired = false,
        bool $configChangesReviewed = false,
        bool $monitoringChecked = true,
    ): DeploymentRequest {
        return new DeploymentRequest(
            id: 1,
            title: 'Test deployment request',
            serviceName: 'test-service',
            environment: 'production',
            version: '1.0.0',
            description: 'Deployment request used in automated tests.',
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
