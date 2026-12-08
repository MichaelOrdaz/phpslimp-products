<?php
namespace App\Controllers;

use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HomeController extends BaseController {

    public function __construct(
        private ContainerInterface $container,
    ) {}

    public function index(Request $request, Response $response) {
        $value = $this->container->get('hardcode.value');
        return $this->json($response, $value);
    }
}