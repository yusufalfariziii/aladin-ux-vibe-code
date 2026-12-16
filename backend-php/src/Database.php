<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $configPath = __DIR__ . '/../config/database.php';
        if (!is_file($configPath)) {
            throw new RuntimeException(
                'Database config not found. Copy config/database.example.php to config/database.php and configure local MySQL.'
            );
        }

        $config = require $configPath;
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        return new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
