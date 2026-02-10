<?php
// routes/web.php

use Hexa\Core\Route;
use Hexa\App\Transport\Controllers\TaskController;

Route::get('', function () {
    return view('welcome');
});

// Halaman Daftar Task
Route::get('tasks', [TaskController::class, 'index']);

// Halaman Simpan Task (POST)
Route::post('tasks', [TaskController::class, 'store']);