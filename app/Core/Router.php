
<?php

class Router
{
    private array $routes = [];

    public function get(string $route, callable $callback): void
    {
        $this->routes['GET'][$route] = $callback;
    }

    public function post(string $route, callable $callback): void
    {
        $this->routes['POST'][$route] = $callback;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $route = $_GET['route'] ?? 'produits';

        $callback = $this->routes[$method][$route] ?? null;

        if ($callback === null) {
            http_response_code(404);
            exit('Page introuvable');
        }

        call_user_func($callback);
    }
}
