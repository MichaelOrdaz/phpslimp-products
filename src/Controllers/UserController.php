<?php
namespace App\Controllers;

use App\Dtos\UserData;
use App\Services\UserService;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class UserController extends BaseController {
    public function __construct(private UserService $userService) {}

    public function index(Response $response): Response
    {
        $data = $this->userService->list();
        return $this->json($response, $data);
    }

    public function show(Response $response, int $id): Response
    {
        $data = $this->userService->get($id);
        return $this->json($response, $data);
    }

    public function create(Request $request, Response $response): Response
    {
        return $this->json($response, $request->getParsedBody());
        $dto = UserData::fromArray($request->getParsedBody() ?? []);
        $data = $this->userService->create($dto);
        return $this->json($response, $dto);
    }
}