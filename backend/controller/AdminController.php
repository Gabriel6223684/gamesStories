<?php

class AdminController
{
    public function dashboard()
    {
        AdminMiddleware::handle();

        echo json_encode([
            'status' => 'ok',
            'message' => 'Painel admin funcionando'
        ]);
    }
}
