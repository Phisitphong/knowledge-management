<?php

class App
{
    protected $routes;

    public function __construct($routes)
    {
        $this->routes = $routes;
    }

    public function run()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $pattern => $handler) {
            if (strpos($pattern, '#') === 0) {
                // เป็น regex
                if (preg_match($pattern, $uri, $matches)) {
                    array_shift($matches);
                    [$controllerName, $method] = $handler;
                    require_once __DIR__ . '/../controllers/' . $controllerName . '.php';
                    $controller = new $controllerName();
                    return call_user_func_array([$controller, $method], $matches);
                }
            } elseif ($pattern === $uri) {
                // เป็น static route
                [$controllerName, $method] = $handler;
                require_once __DIR__ . '/../controllers/' . $controllerName . '.php';
                $controller = new $controllerName();
                return $controller->$method();
            }
        }

        require './assets/includes/404.php';
        exit;
    }
}
