<?php

function asset($path)
{
    // Menghasilkan URL absolut ke folder public
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);

    return $protocol . "://" . $host . $baseUrl . "/" . ltrim($path, '/');

    function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    function back()
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    function csrf_token()
    {
        $session = new \Hexa\Core\Session();
        if (!$session->get('csrf_token')) {
            $token = bin2hex(random_bytes(32));
            $session->set('csrf_token', $token);
        }
        return $session->get('csrf_token');
    }

    function csrf_field()
    {
        $token = csrf_token();
        return "<input type='hidden' name='csrf_token' value='{$token}'>";
    }
}