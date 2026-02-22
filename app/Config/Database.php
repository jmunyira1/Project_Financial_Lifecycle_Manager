<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static $connection;

    public static function connect()
    {
        // Load .env only once (when needed)
        if (!isset($_ENV['DB_HOST'])) {
            self::loadEnv();
        }

        // Read values with fallback (same spirit as before)
        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $dbname = $_ENV['DB_NAME'] ?? '';
        $user = $_ENV['DB_USER'] ?? '';
        $pass = $_ENV['DB_PASS'] ?? '';
        $charset = 'utf8mb4';

        // Safety check - very important
        if ($dbname === '') {
            die('DB Connection failed: DB_NAME is missing in .env');
        }

        if (!self::$connection) {
            try {
                $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

                self::$connection = new PDO(
                    $dsn,
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('DB Connection failed: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }

    /**
     * Very simple .env loader - only for this file
     */
    private static function loadEnv()
    {
        $envFile = __DIR__ . '/../../.env';

        if (!file_exists($envFile)) {
            die('DB Connection failed: .env file not found in ' . __DIR__);
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            // Split on first = only
            $parts = explode('=', $line, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $key = trim($parts[0]);
            $value = trim($parts[1]);

            // Support basic quoted values (optional safety)
            if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
                $value = substr($value, 1, -1);
            } elseif (str_starts_with($value, "'") && str_ends_with($value, "'")) {
                $value = substr($value, 1, -1);
            }

            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}