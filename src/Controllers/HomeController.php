<?php
namespace App\Controllers;

use Psr\Container\ContainerInterface;
use Psr\Http\Message\RequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class HomeController extends BaseController {

    public function __construct(
        private ContainerInterface $container,
    ) {}

    public function index(Request $request, Response $response) {
        $value = $this->container->get('hardcode.value');
        return $this->json($response, $value);
    }
}