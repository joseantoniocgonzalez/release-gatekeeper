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
            <h2>Cola de despliegues</h2>
            <p>Solicitudes actuales y estado de sus controles técnicos.</p>
        </div>
        <div class="panel-actions">
            <a class="button" href="/deployments/new">Nueva solicitud</a>
            <span class="counter"><?= count($deployments) ?> solicitudes</span>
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
                            versión <?= htmlspecialchars($deployment->version, ENT_QUOTES, 'UTF-8') ?>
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
                    <p class="success">Todos los controles de aprobación están cumplidos.</p>
                <?php endif; ?>

                <p class="card-actions">
                    <a class="button" href="/deployments/<?= (int) $deployment->id ?>">Ver detalle</a>
                </p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
