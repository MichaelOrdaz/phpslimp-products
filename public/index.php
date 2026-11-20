<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__ . '/../')->load();

// Instance App
$app = AppFactory::create();

// Add error middleware
$app->addErrorMiddleware(true, true, true);

// Routes
$app->get('/', function (Request $request, Response $response, $args) {
    $response->getBody()->write('Slim Framework is running!');
    return $response;
});

$app->run();