<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Hexa\Core\Request;
use Hexa\Core\Router;

$request = new Request();
$app = new Router($request);

// Load routes
require_once __DIR__ . '/../routes/web.php';

echo $app->resolve();