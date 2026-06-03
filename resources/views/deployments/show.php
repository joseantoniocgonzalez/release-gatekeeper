<?php

declare(strict_types=1);

use App\Domain\DeploymentRequest;
use App\Domain\DeploymentStatus;

/** @var DeploymentRequest $deployment */
/** @var list<string> $approvalErrors */
/** @var list<string> $deploymentErrors */
/** @var list<string> $rollbackErrors */
/** @var string|null $notice */
/** @var string|null $error */

$checkItemClass = static fn (bool $passed): string => $passed ? 'check-item check-item--ok' : 'check-item check-item--missing';
$checkText = static fn (bool $passed): string => $passed ? 'OK' : 'Missing';
?>

<p class="back-link">
    <a href="/">← Back to deployment queue</a>
</p>

<?php if ($notice !== null): ?>
    <div class="notice notice--success"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if ($error !== null): ?>
    <div class="notice notice--error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="panel">
    <div class="detail-header">
        <div>
            <p class="eyebrow">Deployment request #<?= (int) $deployment->id ?></p>
            <h2><?= htmlspecialchars($deployment->title, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="muted">
                <?= htmlspecialchars($deployment->serviceName, ENT_QUOTES, 'UTF-8') ?>
                ·
                <?= htmlspecialchars($deployment->environment, ENT_QUOTES, 'UTF-8') ?>
                ·
                version <?= htmlspecialchars($deployment->version, ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>

        <span class="status status--<?= strtolower($deployment->status->value) ?>">
            <?= htmlspecialchars($deployment->status->value, ENT_QUOTES, 'UTF-8') ?>
        </span>
    </div>

    <div class="action-bar">
        <form method="post" action="/deployments/<?= (int) $deployment->id ?>/review">
            <button class="button" type="submit">Review gates</button>
        </form>

        <form method="post" action="/deployments/<?= (int) $deployment->id ?>/deploy">
            <button class="button button--success" type="submit" <?= $deployment->status !== DeploymentStatus::READY ? 'disabled' : '' ?>>
                Deploy
            </button>
        </form>

        <form method="post" action="/deployments/<?= (int) $deployment->id ?>/rollback">
            <button class="button button--danger" type="submit" <?= $deployment->status !== DeploymentStatus::DEPLOYED ? 'disabled' : '' ?>>
                Rollback
            </button>
        </form>
    </div>

    <div class="detail-grid">
        <section>
            <h3>Description</h3>
            <p><?= htmlspecialchars($deployment->description, ENT_QUOTES, 'UTF-8') ?></p>

            <h3>Rollback plan</h3>
            <?php if (trim($deployment->rollbackPlan) !== ''): ?>
                <p><?= htmlspecialchars($deployment->rollbackPlan, ENT_QUOTES, 'UTF-8') ?></p>
            <?php else: ?>
                <p class="danger">No rollback plan defined.</p>
            <?php endif; ?>
        </section>

        <section>
            <h3>Technical checklist</h3>

            <ul class="checklist">
                <li class="<?= $checkItemClass($deployment->testsPassed) ?>">
                    <span>Tests passed</span>
                    <strong><?= $checkText($deployment->testsPassed) ?></strong>
                </li>

                <li class="<?= $checkItemClass(trim($deployment->rollbackPlan) !== '') ?>">
                    <span>Rollback plan definido</span>
                    <strong><?= $checkText(trim($deployment->rollbackPlan) !== '') ?></strong>
                </li>

                <li class="<?= $checkItemClass(!$deployment->databaseMigrationRequired || $deployment->databaseMigrationReviewed) ?>">
                    <span>Database migration reviewed</span>
                    <strong>
                        <?php if (!$deployment->databaseMigrationRequired): ?>
                            Not required
                        <?php else: ?>
                            <?= $checkText($deployment->databaseMigrationReviewed) ?>
                        <?php endif; ?>
                    </strong>
                </li>

                <li class="<?= $checkItemClass(!$deployment->configChangesRequired || $deployment->configChangesReviewed) ?>">
                    <span>Configuration changes reviewed</span>
                    <strong>
                        <?php if (!$deployment->configChangesRequired): ?>
                            Not required
                        <?php else: ?>
                            <?= $checkText($deployment->configChangesReviewed) ?>
                        <?php endif; ?>
                    </strong>
                </li>

                <li class="<?= $checkItemClass($deployment->monitoringChecked) ?>">
                    <span>Monitoring checked</span>
                    <strong><?= $checkText($deployment->monitoringChecked) ?></strong>
                </li>
            </ul>
        </section>
    </div>

    <section class="rule-summary">
        <h3>Gatekeeper result</h3>

        <?php if ($approvalErrors === []): ?>
            <p class="success">This request satisfies all approval gates.</p>
        <?php else: ?>
            <ul class="gate-list">
                <?php foreach ($approvalErrors as $approvalError): ?>
                    <li><?= htmlspecialchars($approvalError, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($deploymentErrors !== []): ?>
            <h4>Deployment restrictions</h4>
            <ul class="gate-list">
                <?php foreach ($deploymentErrors as $deploymentError): ?>
                    <li><?= htmlspecialchars($deploymentError, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($rollbackErrors !== []): ?>
            <h4>Rollback restrictions</h4>
            <ul class="gate-list">
                <?php foreach ($rollbackErrors as $rollbackError): ?>
                    <li><?= htmlspecialchars($rollbackError, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</section>
