<?php

declare(strict_types=1);

/** @var string|null $error */
/** @var array<string, mixed> $old */

$value = static fn (string $key): string => htmlspecialchars((string) ($old[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$checked = static fn (string $key): string => isset($old[$key]) ? 'checked' : '';
?>

<p class="back-link">
    <a href="/">← Back to deployment queue</a>
</p>

<?php if ($error !== null): ?>
    <div class="notice notice--error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel__header">
        <div>
            <h2>New request</h2>
            <p>Choose a test preset or fill in the fields manually.</p>
        </div>
    </div>

    <div class="preset-box">
        <p class="form-help">
            Presets are test scenarios used to check the review, deployment and rollback flow.
        </p>

        <label>
            <span>Test preset</span>
            <select data-preset-select>
                <option value="">Select a preset</option>
                <option value="payments-ready">Successful payments API deployment</option>
                <option value="customer-blocked">Blocked hotfix without rollback</option>
                <option value="worker-ready">Worker ready for production</option>
                <option value="migration-pending">Deployment with pending migration</option>
                <option value="config-pending">Deployment with pending configuration</option>
                <option value="auth-ready">Authentication service ready</option>
                <option value="reporting-staging">Reporting dashboard in staging</option>
                <option value="search-incomplete">Incomplete deployment for testing</option>
            </select>
        </label>
    </div>

    <form class="form" method="post" action="/deployments">
        <div class="form-grid">
            <label>
                <span>Title</span>
                <input type="text" name="title" value="<?= $value('title') ?>" required>
            </label>

            <label>
                <span>Service</span>
                <select name="service_name" required>
                    <option value="">Select a service</option>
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
                <span>Environment</span>
                <select name="environment" required>
                    <option value="">Select an environment</option>
                    <option value="staging" <?= ($old['environment'] ?? '') === 'staging' ? 'selected' : '' ?>>staging</option>
                    <option value="production" <?= ($old['environment'] ?? '') === 'production' ? 'selected' : '' ?>>production</option>
                </select>
            </label>

            <label>
                <span>Version</span>
                <input type="text" name="version" value="<?= $value('version') ?>" placeholder="1.0.0" required>
            </label>
        </div>

        <label>
            <span>Description</span>
            <textarea name="description" rows="4" required><?= $value('description') ?></textarea>
        </label>

        <label>
            <span>Rollback plan</span>
            <textarea name="rollback_plan" rows="4"><?= $value('rollback_plan') ?></textarea>
        </label>

        <fieldset class="fieldset">
            <legend>Technical checklist</legend>

            <label class="checkbox">
                <input type="checkbox" name="tests_passed" <?= $checked('tests_passed') ?>>
                <span>Tests passed</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="database_migration_required" <?= $checked('database_migration_required') ?>>
                <span>Requires database migration</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="database_migration_reviewed" <?= $checked('database_migration_reviewed') ?>>
                <span>Database migration reviewed</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="config_changes_required" <?= $checked('config_changes_required') ?>>
                <span>Requires configuration changes</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="config_changes_reviewed" <?= $checked('config_changes_reviewed') ?>>
                <span>Configuration changes reviewed</span>
            </label>

            <label class="checkbox">
                <input type="checkbox" name="monitoring_checked" <?= $checked('monitoring_checked') ?>>
                <span>Monitoring checked</span>
            </label>
        </fieldset>

        <div class="form-actions">
            <button class="button" type="submit">Create request</button>
            <a class="button button--secondary" href="/">Cancel</a>
        </div>
    </form>
</section>

<script src="/assets/js/deployment-presets.js"></script>
