<?php

namespace Hexa\App\Transport\Middleware;

class AuthMiddleware
{
    public function execute()
    {
        // Contoh logika sederhana: cek session user
        // session_start(); // Pastikan session sudah start di index.php atau core

        if (!isset($_SESSION['user'])) {
            // Jika tidak ada session user, tendang ke halaman login
            header("Location: /login");
            exit;
        }
    }
}