<?php
namespace Hexa\Core;

class Application
{
    public static string $ROOT_DIR;
    public Router $router;
    public Request $request;
    public static Application $app;

    public function __construct($rootPath)
    {
        // Load helper secara paksa di sini agar tersedia di seluruh aplikasi
        $helperPath = $rootPath . '/core/Helpers.php';
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }

        self::$ROOT_DIR = $rootPath;
        self::$app = $this;
        $this->request = new Request();
        $this->router = new Router($this->request);
    }
    public function resolve()
    {
        return $this->router->resolve();
    }
}