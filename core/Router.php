<?php
namespace Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $uri, callable|array $action)
    {
        $this->routes[] = [$method, $uri, $action];
    }

    public function load(array $routes)
    {
        foreach ($routes as $r) {
            $this->add($r[0], $r[1], $r[2]);
        }
    }

    public function dispatch(string $uri, string $method)
    {
        $uri = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            [$routeMethod, $routeUri, $action] = $route;

            if ($routeMethod === $method && $routeUri === $uri) {

                // $action já é algo como: [UsuarioController::class, 'index']
                $controllerClass = $action[0];
                $methodName      = $action[1];

                $controller = new $controllerClass;

                return $controller->$methodName();
            }
        }

        http_response_code(404);
        echo "Rota não encontrada.";
    }
}
