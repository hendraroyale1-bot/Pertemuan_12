<?php

class Router
{
    private array $routes = [];

    public function get(string $uri, array $action): void
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post(string $uri, array $action): void
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo "404 - Halaman tidak ditemukan";
            return;
        }

        [$controllerClass, $methodName] = $this->routes[$method][$path];
        $controller = new $controllerClass();
        $controller->$methodName();
    }
}