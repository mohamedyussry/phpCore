<?php

session_start();

// تحديد المسار الرئيسي للمشروع تلقائياً
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$scriptName = $_SERVER['SCRIPT_NAME']; // /dropshipping/public/index.php
$baseDir = str_replace('\\', '/', dirname(dirname($scriptName)));
$baseUrl = $protocol . "://" . $host . rtrim($baseDir, '/\\');
define('BASE_URL', $baseUrl);

// Autoloader
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    $path = __DIR__ . "/../" . $class . ".php";
    if (file_exists($path)) {
        require_once $path;
    }
});

// إعداد سجل الأخطاء
\Core\Logger::setupErrorHandling();

use Core\Router;
use Core\Request;

$router = new Router();
$request = new Request();

// Include Routes
require_once __DIR__ . "/../routes/web.php";
require_once __DIR__ . "/../routes/api.php";

$router->resolve($request->getMethod(), $request->getPath());

// TEST TRIGGER
// trigger_error("Test Error for Logger", E_USER_NOTICE);
