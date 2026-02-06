<?php
namespace Hexa\Core;

class Router
{
    protected $routes = [];
    public $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function get($path, $callback, $middlewares = [])
    {
        $this->routes['GET'][$path] = [
            'callback' => $callback,
            'middlewares' => $middlewares
        ];
    }

    public function post($path, $callback, $middlewares = [])
    {
        $this->routes['POST'][$path] = [
            'callback' => $callback,
            'middlewares' => $middlewares
        ];
    }

    public function resolve()
    {
        $path = $this->request->getPath();
        $method = $this->request->getMethod();
        $route = $this->routes[$method][$path] ?? false;

        if (!$route) {
            http_response_code(404);
            die("404 - Hexa Error: Page Not Found");
        }

        $callback = $route['callback'];
        $middlewares = $route['middlewares'];

        // JALANKAN MIDDLEWARE DULU
        foreach ($middlewares as $middlewareClass) {
            $middleware = new $middlewareClass();
            $middleware->execute();
        }

        // BARU JALANKAN CONTROLLER
        if (is_array($callback)) {
            $controller = new $callback[0]();
            return call_user_func([$controller, $callback[1]], $this->request);
        }

        return call_user_func($callback, $this->request);
    }
}