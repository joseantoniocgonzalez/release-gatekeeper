DROP TABLE IF EXISTS deployment_requests;

CREATE TABLE deployment_requests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    service_name TEXT NOT NULL,
    environment TEXT NOT NULL,
    version TEXT NOT NULL,
    description TEXT NOT NULL,
    status TEXT NOT NULL CHECK (
        status IN ('DRAFT', 'BLOCKED', 'READY', 'DEPLOYED', 'ROLLED_BACK')
    ),

    tests_passed INTEGER NOT NULL DEFAULT 0,
    rollback_plan TEXT NOT NULL DEFAULT '',
    database_migration_required INTEGER NOT NULL DEFAULT 0,
    database_migration_reviewed INTEGER NOT NULL DEFAULT 0,
    config_changes_required INTEGER NOT NULL DEFAULT 0,
    config_changes_reviewed INTEGER NOT NULL DEFAULT 0,
    monitoring_checked INTEGER NOT NULL DEFAULT 0,

    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    deployed_at TEXT,
    rolled_back_at TEXT
);
