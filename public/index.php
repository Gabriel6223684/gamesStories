<?php

// Autoload / includes
require_once __DIR__ . '/../backend/config/App.php';
require_once __DIR__ . '/../backend/middleware/Middleware.php';
require_once __DIR__ . '/../backend/middleware/AdminMiddleware.php';

// Inicia sessão sempre
Sessions::start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// LOGIN (livre)
if ($uri === '/' || $uri === '/login') {
    echo 'LOGIN PAGE';
    exit;
}

// HOME (protegida)
if ($uri === '/home') {
    Middleware::requireLogin();
    echo 'HOME PROTEGIDA';
    exit;
}

// ADMIN (protegida + admin)
if ($uri === '/admin') {
    AdminMiddleware::handle();
    echo 'ADMIN PROTEGIDO';
    exit;
}

// 404
http_response_code(404);
echo 'Página não encontrada';
