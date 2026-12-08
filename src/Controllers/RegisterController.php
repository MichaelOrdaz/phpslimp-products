<?php
namespace App\Controllers;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

use App\Services\RegisterUserService;

class RegisterController extends BaseController {

    public function __construct(
        private RegisterUserService $registerUserService,
    ) {}

    public function register(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $result = $this->registerUserService->register($data['email'], $data['password']);
        return $this->json($response, $result);
    }

    public function verifyEmail(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $result = $this->registerUserService->verifyEmail($data['token']);
        return $this->json($response, $result);
    }

    public function resendVerification(Request $request, Response $response): Response
    {
        // recibir email
        // generar token 
        // enviar token
        $data = $request->getParsedBody();
        $result = $this->registerUserService->resendVerification($data['email']);
        return $this->json($response, $result);
    }
}