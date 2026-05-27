<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Domain\DeploymentRequest;
use App\Domain\DeploymentStatus;
use PDO;
use RuntimeException;

final class DeploymentRequestRepository
{
    public function __construct(
        private readonly PDO $pdo,
    ) {
    }

    /**
     * @return list<DeploymentRequest>
     */
    public function findAll(): array
    {
        $statement = $this->pdo->query(
            'SELECT * FROM deployment_requests ORDER BY id DESC'
        );

        if ($statement === false) {
            throw new RuntimeException('Could not load deployment requests.');
        }

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        return array_map(
            static fn (array $row): DeploymentRequest => DeploymentRequest::fromDatabaseRow($row),
            $rows
        );
    }

    public function findById(int $id): ?DeploymentRequest
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM deployment_requests WHERE id = :id LIMIT 1'
        );

        $statement->execute(['id' => $id]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return DeploymentRequest::fromDatabaseRow($row);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $statement = $this->pdo->prepare(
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
                NULL,
                NULL
            )"
        );

        $statement->execute([
            'title' => $data['title'],
            'service_name' => $data['service_name'],
            'environment' => $data['environment'],
            'version' => $data['version'],
            'description' => $data['description'],
            'status' => DeploymentStatus::DRAFT->value,
            'tests_passed' => $data['tests_passed'],
            'rollback_plan' => $data['rollback_plan'],
            'database_migration_required' => $data['database_migration_required'],
            'database_migration_reviewed' => $data['database_migration_reviewed'],
            'config_changes_required' => $data['config_changes_required'],
            'config_changes_reviewed' => $data['config_changes_reviewed'],
            'monitoring_checked' => $data['monitoring_checked'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateStatus(int $id, DeploymentStatus $status): void
    {
        $statement = $this->pdo->prepare(
            "UPDATE deployment_requests
             SET status = :status,
                 updated_at = datetime('now')
             WHERE id = :id"
        );

        $statement->execute([
            'id' => $id,
            'status' => $status->value,
        ]);
    }

    public function markAsDeployed(int $id): void
    {
        $statement = $this->pdo->prepare(
            "UPDATE deployment_requests
             SET status = :status,
                 deployed_at = datetime('now'),
                 updated_at = datetime('now')
             WHERE id = :id"
        );

        $statement->execute([
            'id' => $id,
            'status' => DeploymentStatus::DEPLOYED->value,
        ]);
    }

    public function markAsRolledBack(int $id): void
    {
        $statement = $this->pdo->prepare(
            "UPDATE deployment_requests
             SET status = :status,
                 rolled_back_at = datetime('now'),
                 updated_at = datetime('now')
             WHERE id = :id"
        );

        $statement->execute([
            'id' => $id,
            'status' => DeploymentStatus::ROLLED_BACK->value,
        ]);
    }
}
