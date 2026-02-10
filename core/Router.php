<?php
namespace Hexa\Core;

class Router
{
    protected array $routes = [];
    public Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function normalizePath($path): string
    {
        $path = trim($path, '/');
        return $path === '' ? '/' : '/' . $path;
    }

    public function register(string $method, string $path, $callback, array $middlewares = []): void
    {
        $method = strtoupper($method);
        $path = $this->normalizePath($path);

        $this->routes[$method][$path] = [
            'callback' => $callback,
            'middlewares' => $middlewares
        ];
    }

    public function get($path, $callback, $middlewares = [])
    {
        $this->register('GET', $path, $callback, $middlewares);
    }

    public function post($path, $callback, $middlewares = [])
    {
        $this->register('POST', $path, $callback, $middlewares);
    }

    public function put($path, $callback, $middlewares = [])
    {
        $this->register('PUT', $path, $callback, $middlewares);
    }

    public function delete($path, $callback, $middlewares = [])
    {
        $this->register('DELETE', $path, $callback, $middlewares);
    }

    public function resolve()
    {
        $path = $this->normalizePath($this->request->getPath());
        $method = $this->request->getMethod();
        $route = $this->routes[$method][$path] ?? false;

        if (!$route) {
            http_response_code(404);
            die("404 - Hexa Error: Page Not Found");
        }

        $pilot = new \Hexa\App\Transport\Pilot();

        // 1. Jalankan Global Middleware dari Pilot
        foreach ($pilot->getGlobals() as $middlewareClass) {
            (new $middlewareClass())->execute();
        }

        // 2. Jalankan Route Middleware (berdasarkan alias)
        foreach ($route['middlewares'] as $alias) {
            $middlewareClass = $pilot->getAlias($alias);
            if ($middlewareClass) {
                (new $middlewareClass())->execute();
            } else {
                // Jika yang diinput bukan alias tapi langsung class name
                if (class_exists($alias)) {
                    (new $alias())->execute();
                }
            }
        }

        // 3. Eksekusi Controller/Closure
        $callback = $route['callback'];
        if (is_array($callback)) {
            $controller = new $callback[0]();
            return call_user_func([$controller, $callback[1]], $this->request);
        }

        return call_user_func($callback, $this->request);
    }
}
