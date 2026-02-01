<?php

class Auth
{
    public function login()
    {
        $ok = AuthService::login($_POST['email'], $_POST['password']);

        if ($ok) {
            echo 'Login OK';
        } else {
            echo 'Login inválido';
        }
    }
}
