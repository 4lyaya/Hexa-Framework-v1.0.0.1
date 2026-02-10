<?php

if (!function_exists('asset')) {
    function asset($path)
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

        return $protocol . '://' . $host . $baseUrl . '/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}

if (!function_exists('back')) {
    function back()
    {
        header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '/'));
        exit;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        $session = new \Hexa\Core\Session();

        if (!$session->get('csrf_token')) {
            $session->set('csrf_token', bin2hex(random_bytes(32)));
        }

        return $session->get('csrf_token');
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field()
    {
        return "<input type='hidden' name='csrf_token' value='" . csrf_token() . "'>";
    }
}

if (!function_exists('view')) {
    function view($name, $data = [])
    {
        $path = dirname(__DIR__) . '/resources/views/' . str_replace('.', '/', $name) . '.glass.php';

        if (!file_exists($path)) {
            return "View [$name] not found.";
        }

        extract($data);
        ob_start();
        require $path;
        return ob_get_clean();
    }
}

if (!function_exists('method_field')) {
    function method_field(string $method)
    {
        return "<input type='hidden' name='_method' value='" . strtoupper($method) . "'>";
    }
}
