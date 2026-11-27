<?php
namespace App\Controllers;

use App\Services\UserService;
use Psr\Http\Message\RequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class UserController extends BaseController {
    public function __construct(private UserService $userService) {}

    public function index(Request $request, Response $response) {
        $data = $this->userService->list();
        return $this->json($response, $data);
    }

    public function show(Response $response, int $id) {
        $data = $this->userService->get($id);
        return $this->json($response, $data);
    }
}