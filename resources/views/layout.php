<?php

declare(strict_types=1);

/** @var string $content */
/** @var string $pageTitle */

$title = $pageTitle ?? 'Release Gatekeeper';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Release Gatekeeper</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
    <header class="site-header">
        <div>
            <p class="eyebrow">Release Gatekeeper</p>
            <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
        </div>
        <p class="site-header__summary">
            Controles técnicos para solicitudes de despliegue.
        </p>
    </header>

    <main class="page">
        <?= $content ?>
    </main>
</body>
</html>
