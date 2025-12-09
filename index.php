<?php

// Simple Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/src/';
    $len = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) return;

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) require $file;
});

use App\Controller\AccountController;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$controller = new AccountController();

if ($method === 'POST' && $path === '/reset') {
    $controller->reset();
    exit;
}

if ($method === 'GET' && $path === '/balance') {
    $controller->getBalance($_GET);
    exit;
}

if ($method === 'POST' && $path === '/event') {
    $input = json_decode(file_get_contents('php://input'), true);
    $controller->handleEvent($input ?? []);
    exit;
}

http_response_code(404);
echo 0;