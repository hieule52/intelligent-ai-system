<?php

class Router
{
    private $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get($uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post($uri, $action)
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Nếu web chạy trong /public
        $uri = str_replace('/public', '', $uri);

        if (!isset($this->routes[$method][$uri])) {
            echo "404 Not Found: $uri";
            return;
        }

        $action = $this->routes[$method][$uri];
        list($controller, $methodCall) = explode('@', $action);

        require_once __DIR__ . '/../app/Controllers/' . $controller . '.php';
        $controllerObj = new $controller;
        $controllerObj->$methodCall();
    }
}
