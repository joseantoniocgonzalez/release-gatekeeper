<?php

declare(strict_types=1);

use App\Domain\DeploymentRequest;
use App\Services\ReleaseGatekeeper;

/** @var list<DeploymentRequest> $deployments */
/** @var ReleaseGatekeeper $gatekeeper */
?>

<section class="panel">
    <div class="panel__header">
        <div>
            <h2>Deployment queue</h2>
            <p>Current deployment requests and their technical gate status.</p>
        </div>
        <div class="panel-actions">
            <a class="button" href="/deployments/new">New request</a>
            <span class="counter"><?= count($deployments) ?> requests</span>
        </div>
    </div>

    <div class="deployment-list">
        <?php foreach ($deployments as $deployment): ?>
            <?php $approvalErrors = $gatekeeper->approvalErrors($deployment); ?>

            <article class="deployment-card">
                <div class="deployment-card__main">
                    <div>
                        <h3><?= htmlspecialchars($deployment->title, ENT_QUOTES, 'UTF-8') ?></h3>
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

                <p><?= htmlspecialchars($deployment->description, ENT_QUOTES, 'UTF-8') ?></p>

                <?php if ($approvalErrors !== []): ?>
                    <ul class="gate-list">
                        <?php foreach ($approvalErrors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="success">All approval gates are satisfied.</p>
                <?php endif; ?>

                <p class="card-actions">
                    <a class="button" href="/deployments/<?= (int) $deployment->id ?>">View details</a>
                </p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
