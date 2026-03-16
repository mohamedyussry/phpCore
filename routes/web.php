<?php

/** @var Core\Router $router */

$router->add('GET', '/', [App\Controllers\HomeController::class, 'index']);
