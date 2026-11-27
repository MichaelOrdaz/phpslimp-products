<?php

namespace App\Middlewares;

use Fig\Http\Message\StatusCodeInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Server\MiddlewareInterface;
use PDO;


class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(
        private ResponseFactoryInterface $responseFactory,
        private PDO $conn
    ) {}

    public function process(Request $request, RequestHandler $handler): Response
    {
        // Implement your authentication logic here
        // For example, check for a valid token in the request headers

        // If authentication fails, you can return a 401 Unauthorized response
        // return new Response(401);

        // If authentication succeeds, continue to the next middleware or route handler

        $auth = $request->getHeaderLine('Authorization');
        if (!$auth) {
            $response = $this->responseFactory->createResponse(StatusCodeInterface::STATUS_UNAUTHORIZED);
            return $response;
        }

        $user = (object) [
            'id' => 1,
            'name' => 'John',
            'paternal_surname' => 'Doe',
            'email' => 'johndoe@example.com',
        ];
        $request = $request->withAttribute('user', $user);

        // $statement = $this->conn->query("SELECT * FROM users");
        // $result = $statement->fetchAll();

        // echo json_encode($result);

        $response = $handler->handle($request);
        
        return $response;
    }
}