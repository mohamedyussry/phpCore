<?php

/** @var Core\Router $router */

$router->add('GET', '/', [App\Controllers\HomeController::class, 'index']);

// Auth Routes
$router->add('GET', '/login', [App\Controllers\AuthController::class, 'showLogin']);
$router->add('POST', '/login', [App\Controllers\AuthController::class, 'login']);
$router->add('GET', '/logout', [App\Controllers\AuthController::class, 'logout']);

// Admin Routes
$router->add('GET', '/admin/dashboard', [App\Controllers\Admin\DashboardController::class, 'index']);
