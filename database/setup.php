<?php

declare(strict_types=1);

$rootPath = dirname(__DIR__);
$dataPath = $rootPath . '/data';
$databasePath = $dataPath . '/release_gatekeeper.sqlite';

if (!is_dir($dataPath)) {
    mkdir($dataPath, 0775, true);
}

$pdo = new PDO('sqlite:' . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$schema = file_get_contents($rootPath . '/database/schema.sql');
$seedData = file_get_contents($rootPath . '/database/seeders/sample_data.sql');

if ($schema === false || $seedData === false) {
    throw new RuntimeException('Could not read database SQL files.');
}

$pdo->exec($schema);
$pdo->exec($seedData);

$count = (int) $pdo->query('SELECT COUNT(*) FROM deployment_requests')->fetchColumn();

echo "Database created: {$databasePath}\n";
echo "Deployment requests inserted: {$count}\n";
