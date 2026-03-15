<?php
namespace Core;

class Router {
    private array $routes = [];

    public function __construct() {
        $this->registerRoutes();
    }

    private function registerRoutes(): void {
        $this->routes = [
            'GET' => [
                '/'                   => ['App\Controllers\AuthController', 'login'],
                '/login'              => ['App\Controllers\AuthController', 'login'],
                '/register'           => ['App\Controllers\AuthController', 'register'],
                '/logout'             => ['App\Controllers\AuthController', 'logout'],
                '/forgot-password'    => ['App\Controllers\AuthController', 'forgotPassword'],
                '/reset-password'     => ['App\Controllers\AuthController', 'resetPassword'],
                '/activate'           => ['App\Controllers\AuthController', 'activate'],
                '/admin/users'        => ['App\Controllers\UserController', 'index'],
                '/admin/users/edit'   => ['App\Controllers\UserController', 'edit'],
                '/admin/users/delete' => ['App\Controllers\UserController', 'delete'],
            ],
            'POST' => [
                '/login'             => ['App\Controllers\AuthController', 'login'],
                '/register'          => ['App\Controllers\AuthController', 'register'],
                '/forgot-password'   => ['App\Controllers\AuthController', 'forgotPassword'],
                '/reset-password'    => ['App\Controllers\AuthController', 'resetPassword'],
                '/admin/users/edit'  => ['App\Controllers\UserController', 'edit'],
            ],
        ];
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (isset($this->routes[$method][$uri])) {
            [$class, $action] = $this->routes[$method][$uri];
            $controller = new $class();
            $controller->$action();
        } else {
            http_response_code(404);
            require_once dirname(__DIR__) . '/app/views/404.php';
        }
    }
}