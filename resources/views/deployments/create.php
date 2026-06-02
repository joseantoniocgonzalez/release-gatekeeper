<?php

declare(strict_types=1);

/** @var string|null $error */
/** @var array<string, mixed> $old */

$value = static fn (string $key): string => htmlspecialchars((string) ($old[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$checked = static fn (string $key): string => isset($old[$key]) ? 'checked' : '';
?>

<p class="back-link">
    <a href="/">← Volver a la cola de despliegues</a>
</p>

<?php if ($error !== null): ?>
    <div class="notice notice--error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel__header">
        <div>
            <h2>Nueva solicitud</h2>
            <p>Elige una plantilla para probar la aplicación o rellena los campos manualmente.</p>
        </div>
    </div>

    <div class="preset-box">
        <p class="form-help">
            Las plantillas son escenarios de prueba para comprobar el flujo de revisión, despliegue y rollback.
        </p>

        <label>
            <span>Plantilla de prueba</span>
            <select data-preset-select>
                <option value="">Selecciona una plantilla</option>
                <option value="payments-ready">Despliegue correcto de API de pagos</option>
                <option value="customer-blocked">Hotfix bloqueado sin rollback</option>
                <option value="worker-ready">Worker listo para producción</option>
                <option value="migration-pending">Despliegue con migración pendiente</option>
                <option value="config-pending">Despliegue con configuración pendiente</option>
                <option value="auth-ready">Servicio de autenticación listo</option>
                <option value="reporting-staging">Panel de reporting en staging</option>
                <option value="search-incomplete">Despliegue incompleto para pruebas</option>
            </select>
        </label>
    </div>

    <form class="form" method="post" action="/deployments">
        <div class="form-grid">
            <label>
                <span>Título</span>
                <input type="text" name="title" value="<?= $value('title') ?>" required>
            </label>

            <label>
                <span>Servicio</span>
                <select name="service_name" required>
                    <option value="">Selecciona un servicio</option>
                    <?php foreach ([
                        'billing-api',
                        'customer-portal',
                        'inventory-worker',
                        'reporting-dashboard',
                        'search-service',
                        'payments-api',
                        'notification-service',
                        'authentication-service',
                    ] as $service): ?>
                        <option value="<?= htmlspecialchars($service, ENT_QUOTES, 'UTF-8') ?>" <?= ($old['service_name'] ?? '') === $service ? 'selected' : '' ?>>
                            <?= htmlspecialchars($service, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span>Entorno</span>
                <select name="environment" required>
                    <option value="">Selecciona un entorno</option>
                    <option value="staging" <?= ($old['environment'] ?? '') === 'staging' ? 'selected' : '' ?>>staging</option>
                    <option value="production" <?= ($old['environment'] ?? '') === 'production' ? 'selected' : '' ?>>production</option>
                </select>
            </label>

            <label>
                <span>Versión</span>
                <input type="text" name="version" value="<?= $value('version') ?>" placeholder="1.0.0" required>
            </label>
        </div>

        <label>
            <span>Descripción</span>
            <textarea name="description" rows="4" required><?= $value('description') ?></textarea>
        </label>

        <label>
            <span>Plan de rollback</span>
            <textarea name="rollback_plan" rows="4"><?= $value('rollback_plan') ?></textarea>
        </label>

        <fieldset class="fieldset">
            <legend>Checklist técnico</legend>

            <label class="checkbox">
                <input type="checkbox" name="tests_passed" <?= $checked('tests_passed') ?>>
                <span>Tests superados</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="database_migration_required" <?= $checked('database_migration_required') ?>>
                <span>Requiere migración de base de datos</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="database_migration_reviewed" <?= $checked('database_migration_reviewed') ?>>
                <span>Migración de base de datos revisada</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="config_changes_required" <?= $checked('config_changes_required') ?>>
                <span>Requiere cambios de configuración</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="config_changes_reviewed" <?= $checked('config_changes_reviewed') ?>>
                <span>Cambios de configuración revisados</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="monitoring_checked" <?= $checked('monitoring_checked') ?>>
                <span>Monitorización comprobada</span>
            </label>
        </fieldset>

        <div class="form-actions">
            <button class="button" type="submit">Crear solicitud</button>
            <a class="button button--secondary" href="/">Cancelar</a>
        </div>
    </form>
</section>

<script src="/assets/js/deployment-presets.js"></script>
