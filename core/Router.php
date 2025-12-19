<?php

namespace App\Core;

class Router
{
    private $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get($uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
        //$this->routes['GET']['/'] = 'HomeController@index';
    }

    public function post($uri, $action)
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Nếu chạy trong thư mục public/
        $uri = str_replace('/public', '', $uri); // bỏ public

        if (!isset($this->routes[$method][$uri])) {
            echo "404 Not Found: $uri";
            return;
        }

        $action = $this->routes[$method][$uri];
        // $action = 'ChatController@chatWithFriend';
        list($controllerName, $methodCall) = explode('@', $action);
        //$controllerName = "ChatController";
        //$methodCall = "chatWithFriend";

        // FULL namespace controller
        $fullController = "App\\Controllers\\$controllerName";

        // Khởi tạo controller nhờ Composer autoload
        $controllerObj = new $fullController();

        return $controllerObj->$methodCall();
        // $controllerObj->chatWithFriend();
    }
}
