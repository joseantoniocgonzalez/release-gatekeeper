<?php

declare(strict_types=1);

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$app->addErrorMiddleware(true, true, true);

$app->get('/', function (Request $request, Response $response): Response {
    $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Release Gatekeeper</title>
</head>
<body>
    <h1>Release Gatekeeper</h1>
    <p>Deployment requests with technical release gates.</p>
</body>
</html>
HTML;

    $response->getBody()->write($html);

    return $response;
});

$app->run();
