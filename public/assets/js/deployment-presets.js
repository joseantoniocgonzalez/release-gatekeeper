const presets = {
    "payments-ready": {
        title: "Deploy payments API",
        service_name: "payments-api",
        environment: "production",
        version: "1.2.0",
        description: "Deployment request for the new version of the payments service.",
        rollback_plan: "Restore payments-api:1.1.9 and restart the service.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "customer-blocked": {
        title: "Deploy customer portal hotfix",
        service_name: "customer-portal",
        environment: "production",
        version: "2.8.4",
        description: "Urgent customer portal hotfix pending critical release checks.",
        rollback_plan: "",
        tests_passed: false,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "worker-ready": {
        title: "Release inventory worker",
        service_name: "inventory-worker",
        environment: "production",
        version: "3.2.0",
        description: "Inventory worker release with the main technical checks completed.",
        rollback_plan: "Redeploy inventory-worker:3.1.0 and restart the job queue.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "migration-pending": {
        title: "Update billing API with pending migration",
        service_name: "billing-api",
        environment: "production",
        version: "1.5.0",
        description: "Deployment with a database migration pending technical review.",
        rollback_plan: "Restore billing-api:1.4.0 and revert the migration using rollback_1_5_0.sql.",
        tests_passed: true,
        database_migration_required: true,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "config-pending": {
        title: "Update notification service",
        service_name: "notification-service",
        environment: "staging",
        version: "0.9.0",
        description: "Deployment with configuration changes pending review.",
        rollback_plan: "Restore notification-service:0.8.7 and recover the previous configuration.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: true,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "auth-ready": {
        title: "Deploy authentication service",
        service_name: "authentication-service",
        environment: "production",
        version: "4.4.1",
        description: "Authentication service deployment with tests, rollback and monitoring reviewed.",
        rollback_plan: "Restore authentication-service:4.4.0 and restart the service pods.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: true,
        config_changes_reviewed: true,
        monitoring_checked: true
    },
    "reporting-staging": {
        title: "Deploy reporting dashboard to staging",
        service_name: "reporting-dashboard",
        environment: "staging",
        version: "5.3.0",
        description: "Pre-release validation of the reporting dashboard in staging.",
        rollback_plan: "Return to reporting-dashboard:5.2.1 and clear the asset cache.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "search-incomplete": {
        title: "Prepare search service deployment",
        service_name: "search-service",
        environment: "production",
        version: "4.1.0",
        description: "Incomplete request used to check how the application blocks a deployment without enough release checks.",
        rollback_plan: "",
        tests_passed: false,
        database_migration_required: true,
        database_migration_reviewed: false,
        config_changes_required: true,
        config_changes_reviewed: false,
        monitoring_checked: false
    }
};

const presetSelect = document.querySelector("[data-preset-select]");

if (presetSelect) {
    presetSelect.addEventListener("change", (event) => {
        const selectedPreset = presets[event.target.value];

        if (!selectedPreset) {
            return;
        }

        for (const [field, value] of Object.entries(selectedPreset)) {
            const input = document.querySelector(`[name="${field}"]`);

            if (!input) {
                continue;
            }

            if (input.type === "checkbox") {
                input.checked = Boolean(value);
            } else {
                input.value = value;
            }
        }
    });
}
