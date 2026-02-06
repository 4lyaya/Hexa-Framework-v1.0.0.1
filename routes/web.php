<?php
// routes/web.php

use Hexa\App\Controllers\HomeController;

// Pastikan ada rute untuk '/' (halaman utama)
$app->get('/', [HomeController::class, 'index']);

$app->get('/register', [\Hexa\App\Controllers\AuthController::class, 'register']);
$app->post('/register', [\Hexa\App\Controllers\AuthController::class, 'handleRegister']);