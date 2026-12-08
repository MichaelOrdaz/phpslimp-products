<?php
// use Psr\Http\Message\RequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Routing\RouteCollectorProxy;

return static function (Slim\App $app) {

    $app->post('/api/auth/register', ['App\Controllers\RegisterController', 'register']);
    $app->post('/api/auth/verify-email', ['App\Controllers\RegisterController', 'verifyEmail']);
    $app->post('/api/auth/resend-verification', ['App\Controllers\RegisterController', 'resendVerification']);
    
    $app->group('/api', function (RouteCollectorProxy $group) {
        $group->group('/auth', function (RouteCollectorProxy $group) {
            $group->post('/login', function (Response $response): Response {
                $response->getBody()->write(json_encode(['message' => 'Register endpoint']));
                return $response->withHeader('Content-Type', 'application/json');
            });
        });
    })->add(\App\Middlewares\AuthMiddleware::class);

    // $app->group('/users', function (RouteCollectorProxy $group) {
    //     $group->get('', ['App\Controllers\UserController', 'index']);
    //     $group->get('/{id}', ['App\Controllers\UserController', 'show']);
    //     $group->post('', ['App\Controllers\UserController', 'create']);
    //     $group->put('/{id}', ['App\Controllers\UserController', 'update']);
    //     $group->delete('/{id}', ['App\Controllers\UserController', 'delete']);
    // });

    /*
    $app->get('/', function (Response $response) {
        $payload = json_encode(['message' => 'Hello World', 'dir' => __DIR__]);
        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json');
    });

    $app->get('/tests', function (Response $response) {
        echo "test";
        return $response;
    });

    $app->post('/{id}', function (Response $response, $id, $user) {
        
        // $statement = $conn->query("SELECT * FROM users");

        // $result = $statement->fetchAll();

        $payload = json_encode(['message' => 'Post', 'id' => $id, 'user' => $user]);
        $response->getBody()->write($payload);

        return $response->withHeader('Content-Type', 'application/json');
    });

    $app->get('/controller', ['App\Controllers\HomeController', 'index']);

    $app->group('/', function (RouteCollectorProxy $group) {
        $group->get('groups', function (Request $request, Response $response) {
            echo "hi group";
            return $response;
        });

    });
    */

    
};