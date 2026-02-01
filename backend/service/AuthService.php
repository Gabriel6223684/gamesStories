<?php

require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/Sessions.php';

class AuthService
{
    public static function login(string $email, string $password): bool
    {
        $user = User::findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        Sessions::set('user', [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'] ?? 'user'
        ]);

        return true;
    }

    public static function logout()
    {
        Sessions::destroy();
    }
}
