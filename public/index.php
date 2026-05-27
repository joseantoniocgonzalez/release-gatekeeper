<?php

declare(strict_types=1);

use App\Controllers\DeploymentWebController;
use App\Repositories\DeploymentRequestRepository;
use App\Services\DeploymentWorkflow;
use App\Services\ReleaseGatekeeper;
use App\Support\View;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/database.php';

$pdo = new PDO('sqlite:' . $config['path']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$repository = new DeploymentRequestRepository($pdo);
$gatekeeper = new ReleaseGatekeeper();
$workflow = new DeploymentWorkflow($repository, $gatekeeper);
$view = new View(__DIR__ . '/../resources/views');

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(true, true, true);

$deploymentController = new DeploymentWebController(
    repository: $repository,
    gatekeeper: $gatekeeper,
    workflow: $workflow,
    view: $view,
);

$app->get('/', [$deploymentController, 'index']);
$app->get('/deployments/new', [$deploymentController, 'create']);
$app->post('/deployments', [$deploymentController, 'store']);
$app->get('/deployments/{id:[0-9]+}', [$deploymentController, 'show']);
$app->post('/deployments/{id:[0-9]+}/review', [$deploymentController, 'review']);
$app->post('/deployments/{id:[0-9]+}/deploy', [$deploymentController, 'deploy']);
$app->post('/deployments/{id:[0-9]+}/rollback', [$deploymentController, 'rollback']);

$app->run();
