<?php

require_once __DIR__ . '/../config/Database.php';

class User
{
    public static function findByEmail(string $email)
    {
        $db = Database::connect();

        if (!$db) {
            return null;
        }

        $stmt = $db->prepare(
            "SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1"
        );

        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }
}
