<?php

require_once '../backend/config/App.php';
require_once '../backend/middleware/Middleware.php';
require_once '../backend/middleware/AdminMiddleware.php';
require_once '../backend/controller/HomeController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// HOME (protegida)
if ($uri === '/home') {
    Middleware::requireLogin();
    echo 'HOME PROTEGIDA';
    exit;
}

// LOGIN (livre)
if ($uri === '/login') {
    echo 'LOGIN';
    exit;
}

// 404
http_response_code(404);
echo 'Not found';
