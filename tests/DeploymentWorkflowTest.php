<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\DeploymentStatus;
use App\Domain\InvalidDeploymentTransition;
use App\Repositories\DeploymentRequestRepository;
use App\Services\DeploymentWorkflow;
use App\Services\ReleaseGatekeeper;
use PDO;
use PHPUnit\Framework\TestCase;

final class DeploymentWorkflowTest extends TestCase
{
    public function testItReviewsIncompleteDeploymentAsBlocked(): void
    {
        $pdo = $this->pdo();

        $id = $this->insertDeployment($pdo, [
            'tests_passed' => 0,
            'rollback_plan' => '',
            'monitoring_checked' => 0,
        ]);

        $workflow = new DeploymentWorkflow(
            new DeploymentRequestRepository($pdo),
            new ReleaseGatekeeper()
        );

        $deployment = $workflow->review($id);

        self::assertSame(DeploymentStatus::BLOCKED, $deployment->status);
    }

    public function testItReviewsCompleteDeploymentAsReady(): void
    {
        $pdo = $this->pdo();
        $id = $this->insertDeployment($pdo);

        $workflow = new DeploymentWorkflow(
            new DeploymentRequestRepository($pdo),
            new ReleaseGatekeeper()
        );

        $deployment = $workflow->review($id);

        self::assertSame(DeploymentStatus::READY, $deployment->status);
    }

    public function testItDeploysReadyDeployment(): void
    {
        $pdo = $this->pdo();
        $id = $this->insertDeployment($pdo, [
            'status' => DeploymentStatus::READY->value,
        ]);

        $workflow = new DeploymentWorkflow(
            new DeploymentRequestRepository($pdo),
            new ReleaseGatekeeper()
        );

        $deployment = $workflow->deploy($id);

        self::assertSame(DeploymentStatus::DEPLOYED, $deployment->status);
    }

    public function testItBlocksDeploymentWhenRequestIsNotReady(): void
    {
        $pdo = $this->pdo();
        $id = $this->insertDeployment($pdo, [
            'status' => DeploymentStatus::DRAFT->value,
        ]);

        $workflow = new DeploymentWorkflow(
            new DeploymentRequestRepository($pdo),
            new ReleaseGatekeeper()
        );

        $this->expectException(InvalidDeploymentTransition::class);

        $workflow->deploy($id);
    }

    public function testItRollsBackDeployedDeployment(): void
    {
        $pdo = $this->pdo();
        $id = $this->insertDeployment($pdo, [
            'status' => DeploymentStatus::DEPLOYED->value,
        ]);

        $workflow = new DeploymentWorkflow(
            new DeploymentRequestRepository($pdo),
            new ReleaseGatekeeper()
        );

        $deployment = $workflow->rollback($id);

        self::assertSame(DeploymentStatus::ROLLED_BACK, $deployment->status);
    }

    public function testItBlocksRollbackWhenDeploymentWasNotCompleted(): void
    {
        $pdo = $this->pdo();
        $id = $this->insertDeployment($pdo, [
            'status' => DeploymentStatus::READY->value,
        ]);

        $workflow = new DeploymentWorkflow(
            new DeploymentRequestRepository($pdo),
            new ReleaseGatekeeper()
        );

        $this->expectException(InvalidDeploymentTransition::class);

        $workflow->rollback($id);
    }

    private function pdo(): PDO
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $schema = file_get_contents(__DIR__ . '/../database/schema.sql');

        if ($schema === false) {
            self::fail('Could not read database schema.');
        }

        $pdo->exec($schema);

        return $pdo;
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function insertDeployment(PDO $pdo, array $overrides = []): int
    {
        $data = array_merge([
            'title' => 'Workflow test deployment request',
            'service_name' => 'workflow-service',
            'environment' => 'production',
            'version' => '1.0.0',
            'description' => 'Deployment request used to test state transitions.',
            'status' => DeploymentStatus::DRAFT->value,
            'tests_passed' => 1,
            'rollback_plan' => 'Restore the previous version and restart the service.',
            'database_migration_required' => 0,
            'database_migration_reviewed' => 0,
            'config_changes_required' => 0,
            'config_changes_reviewed' => 0,
            'monitoring_checked' => 1,
            'deployed_at' => null,
            'rolled_back_at' => null,
        ], $overrides);

        $statement = $pdo->prepare(
            "INSERT INTO deployment_requests (
                title,
                service_name,
                environment,
                version,
                description,
                status,
                tests_passed,
                rollback_plan,
                database_migration_required,
                database_migration_reviewed,
                config_changes_required,
                config_changes_reviewed,
                monitoring_checked,
                created_at,
                updated_at,
                deployed_at,
                rolled_back_at
            ) VALUES (
                :title,
                :service_name,
                :environment,
                :version,
                :description,
                :status,
                :tests_passed,
                :rollback_plan,
                :database_migration_required,
                :database_migration_reviewed,
                :config_changes_required,
                :config_changes_reviewed,
                :monitoring_checked,
                datetime('now'),
                datetime('now'),
                :deployed_at,
                :rolled_back_at
            )"
        );

        $statement->execute($data);

        return (int) $pdo->lastInsertId();
    }
}
