<?php

/** @var Core\Router $router */

$router->add('GET', '/api/status', function() {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'API is working']);
});
