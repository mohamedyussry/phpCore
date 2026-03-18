<?php

/** @var Core\Router $router */

$router->add('GET', '/', [App\Controllers\HomeController::class, 'index']);

// Auth Routes
$router->add('GET', '/login', [App\Controllers\AuthController::class, 'showLogin']);
$router->add('POST', '/login', [App\Controllers\AuthController::class, 'login']);
$router->add('GET', '/logout', [App\Controllers\AuthController::class, 'logout']);
$router->add('GET', '/lang/{lang}', [App\Controllers\LanguageController::class, 'switch']);

// Admin Routes
$router->add('GET', '/admin/dashboard', [App\Controllers\Admin\DashboardController::class, 'index']);

// User Management Routes
$router->add('GET', '/admin/users', [App\Controllers\Admin\UserController::class, 'index']);
$router->add('GET', '/admin/users/create', [App\Controllers\Admin\UserController::class, 'create']);
$router->add('POST', '/admin/users/store', [App\Controllers\Admin\UserController::class, 'store']);
$router->add('GET', '/admin/users/edit/{id}', [App\Controllers\Admin\UserController::class, 'edit']);
$router->add('POST', '/admin/users/update/{id}', [App\Controllers\Admin\UserController::class, 'update']);
$router->add('GET', '/admin/users/delete/{id}', [App\Controllers\Admin\UserController::class, 'delete']);

// Role and Permission Management Routes
$router->add('GET', '/admin/roles', [App\Controllers\Admin\RoleController::class, 'index']);
$router->add('GET', '/admin/roles/create', [App\Controllers\Admin\RoleController::class, 'create']);
$router->add('POST', '/admin/roles/store', [App\Controllers\Admin\RoleController::class, 'store']);
$router->add('GET', '/admin/roles/edit/{id}', [App\Controllers\Admin\RoleController::class, 'edit']);
$router->add('POST', '/admin/roles/update/{id}', [App\Controllers\Admin\RoleController::class, 'update']);
$router->add('GET', '/admin/roles/delete/{id}', [App\Controllers\Admin\RoleController::class, 'delete']);

// General Settings Routes
$router->add('GET', '/admin/settings', [App\Controllers\Admin\SettingController::class, 'index']);
$router->add('POST', '/admin/settings/update', [App\Controllers\Admin\SettingController::class, 'update']);

// Profile Management Routes
$router->add('GET', '/admin/profile', [App\Controllers\Admin\ProfileController::class, 'index']);
$router->add('POST', '/admin/profile/update', [App\Controllers\Admin\ProfileController::class, 'update']);
$router->add('POST', '/admin/profile/update-password', [App\Controllers\Admin\ProfileController::class, 'updatePassword']);

// System Logs Routes
$router->add('GET', '/admin/logs', [App\Controllers\Admin\LogController::class, 'index']);
$router->add('GET', '/admin/logs/clear-errors', [App\Controllers\Admin\LogController::class, 'clearErrors']);

// Language Management Routes
$router->add('GET', '/admin/languages', [App\Controllers\Admin\LanguageController::class, 'index']);
$router->add('GET', '/admin/languages/create', [App\Controllers\Admin\LanguageController::class, 'create']);
$router->add('POST', '/admin/languages/store', [App\Controllers\Admin\LanguageController::class, 'store']);
$router->add('GET', '/admin/languages/edit/{id}', [App\Controllers\Admin\LanguageController::class, 'edit']);
$router->add('POST', '/admin/languages/update/{id}', [App\Controllers\Admin\LanguageController::class, 'update']);
$router->add('GET', '/admin/languages/translations/{id}', [App\Controllers\Admin\LanguageController::class, 'translations']);
$router->add('POST', '/admin/languages/update-translations/{id}', [App\Controllers\Admin\LanguageController::class, 'updateTranslations']);
$router->add('POST', '/admin/languages/add-key/{id}', [App\Controllers\Admin\LanguageController::class, 'addKey']);
$router->add('GET', '/admin/languages/delete/{id}', [App\Controllers\Admin\LanguageController::class, 'delete']);
