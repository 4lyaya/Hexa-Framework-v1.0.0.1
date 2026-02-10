<?php

namespace Hexa\App\Transport\Middleware;

class GuestMiddleware
{
    public function execute()
    {
        // Jika user sudah login, arahkan ke dashboard/home
        if (isset($_SESSION['user'])) {
            header("Location: /dashboard");
            exit;
        }
    }
}