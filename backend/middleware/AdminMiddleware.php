<?php

class AdminMiddleware
{
    public static function handle()
    {
        Sessions::start();

        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo 'Login necessário';
            exit;
        }

        if (!isset($_SESSION['user']['role'])) {
            http_response_code(403);
            echo 'Permissão não definida';
            exit;
        }

        if ($_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            echo 'Apenas administradores';
            exit;
        }
    }
}
