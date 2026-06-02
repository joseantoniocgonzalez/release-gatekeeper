const presets = {
    "payments-ready": {
        title: "Desplegar API de pagos",
        service_name: "payments-api",
        environment: "production",
        version: "1.2.0",
        description: "Solicitud de despliegue de la nueva versión del servicio de pagos.",
        rollback_plan: "Restaurar la imagen payments-api:1.1.9 y reiniciar el servicio.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "customer-blocked": {
        title: "Desplegar hotfix del portal de clientes",
        service_name: "customer-portal",
        environment: "production",
        version: "2.8.4",
        description: "Hotfix urgente del portal de clientes pendiente de completar controles críticos.",
        rollback_plan: "",
        tests_passed: false,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "worker-ready": {
        title: "Publicar inventory worker",
        service_name: "inventory-worker",
        environment: "production",
        version: "3.2.0",
        description: "Despliegue del worker de inventario con los controles técnicos principales completados.",
        rollback_plan: "Redesplegar inventory-worker:3.1.0 y reiniciar la cola de trabajos.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "migration-pending": {
        title: "Actualizar billing API con migración pendiente",
        service_name: "billing-api",
        environment: "production",
        version: "1.5.0",
        description: "Despliegue con migración de base de datos pendiente de revisión técnica.",
        rollback_plan: "Restaurar billing-api:1.4.0 y revertir la migración mediante script rollback_1_5_0.sql.",
        tests_passed: true,
        database_migration_required: true,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "config-pending": {
        title: "Actualizar notification service",
        service_name: "notification-service",
        environment: "staging",
        version: "0.9.0",
        description: "Despliegue con cambios de configuración pendientes de revisión.",
        rollback_plan: "Restaurar notification-service:0.8.7 y recuperar la configuración anterior.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: true,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "auth-ready": {
        title: "Desplegar authentication service",
        service_name: "authentication-service",
        environment: "production",
        version: "4.4.1",
        description: "Despliegue del servicio de autenticación con tests, rollback y monitorización revisados.",
        rollback_plan: "Restaurar authentication-service:4.4.0 y reiniciar los pods del servicio.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: true,
        config_changes_reviewed: true,
        monitoring_checked: true
    },
    "reporting-staging": {
        title: "Desplegar panel de reporting en staging",
        service_name: "reporting-dashboard",
        environment: "staging",
        version: "5.3.0",
        description: "Validación previa del panel de reporting en entorno de staging.",
        rollback_plan: "Volver a reporting-dashboard:5.2.1 y limpiar la caché de assets.",
        tests_passed: true,
        database_migration_required: false,
        database_migration_reviewed: false,
        config_changes_required: false,
        config_changes_reviewed: false,
        monitoring_checked: true
    },
    "search-incomplete": {
        title: "Preparar despliegue de search service",
        service_name: "search-service",
        environment: "production",
        version: "4.1.0",
        description: "Solicitud incompleta para comprobar cómo la aplicación bloquea un despliegue sin controles suficientes.",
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
