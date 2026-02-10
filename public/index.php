<?php
// 1. Load Autoloader Composer
require_once __DIR__ . '/../vendor/autoload.php';

// 2. LOAD HELPERS DULU (WAJIB!) agar fungsi view() tersedia secara global
require_once __DIR__ . '/../core/Helpers.php';

use Hexa\Core\Application;
use Hexa\Core\Route;

// 3. Inisialisasi App
$app = new Application(dirname(__DIR__));

// 4. Set Router ke Facade
Route::setRouter($app->router);

// 5. Load Routes (Baru boleh panggil rute di sini)
require_once __DIR__ . '/../routes/web.php';

// 6. Resolve
echo $app->resolve();