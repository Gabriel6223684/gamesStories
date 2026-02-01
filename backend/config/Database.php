<?php

class Database
{
    private static $conn = null;

    public static function connect()
    {
        if (self::$conn !== null) {
            return self::$conn;
        }

        try {
            $host = $_ENV['DB_HOST'] ?? 'localhost';
            $db   = $_ENV['DB_NAME'] ?? '';
            $user = $_ENV['DB_USER'] ?? '';
            $pass = $_ENV['DB_PASS'] ?? '';

            if ($db === '') {
                return null; // evita erro se não estiver configurado
            }

            self::$conn = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            return self::$conn;
        } catch (Throwable $e) {
            return null; // nunca quebrar o sistema
        }
    }
}
