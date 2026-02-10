<?php
namespace Hexa\Core;

class Route
{
    public static Router $router;

    public static function setRouter(Router $router)
    {
        self::$router = $router;
    }

    public static function get($path, $callback, $middlewares = [])
    {
        self::$router->get($path, $callback, $middlewares);
    }

    public static function post($path, $callback, $middlewares = [])
    {
        self::$router->post($path, $callback, $middlewares);
    }

    public static function put($path, $callback, $middlewares = [])
    {
        self::$router->put($path, $callback, $middlewares);
    }

    public static function delete($path, $callback, $middlewares = [])
    {
        self::$router->delete($path, $callback, $middlewares);
    }

    public static function resource($path, $controller)
    {
        self::get($path, [$controller, 'index']);
        self::get("$path/create", [$controller, 'create']);
        self::post($path, [$controller, 'store']);
        self::get("$path/edit", [$controller, 'edit']);
        self::put($path, [$controller, 'update']);
        self::delete($path, [$controller, 'destroy']);
    }
}
