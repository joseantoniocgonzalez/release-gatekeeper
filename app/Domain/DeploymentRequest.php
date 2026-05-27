<?php

declare(strict_types=1);

namespace App\Domain;

final class DeploymentRequest
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $title,
        public readonly string $serviceName,
        public readonly string $environment,
        public readonly string $version,
        public readonly string $description,
        public readonly DeploymentStatus $status,
        public readonly bool $testsPassed,
        public readonly string $rollbackPlan,
        public readonly bool $databaseMigrationRequired,
        public readonly bool $databaseMigrationReviewed,
        public readonly bool $configChangesRequired,
        public readonly bool $configChangesReviewed,
        public readonly bool $monitoringChecked,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromDatabaseRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            title: (string) $row['title'],
            serviceName: (string) $row['service_name'],
            environment: (string) $row['environment'],
            version: (string) $row['version'],
            description: (string) $row['description'],
            status: DeploymentStatus::from((string) $row['status']),
            testsPassed: (bool) $row['tests_passed'],
            rollbackPlan: (string) $row['rollback_plan'],
            databaseMigrationRequired: (bool) $row['database_migration_required'],
            databaseMigrationReviewed: (bool) $row['database_migration_reviewed'],
            configChangesRequired: (bool) $row['config_changes_required'],
            configChangesReviewed: (bool) $row['config_changes_reviewed'],
            monitoringChecked: (bool) $row['monitoring_checked'],
        );
    }
}
