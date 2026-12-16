<?php
declare(strict_types=1);

/**
 * Copy this file to database.php and set local credentials.
 * Do not commit database.php or real credentials.
 */
return [
    'host' => getenv('ALADIN_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('ALADIN_DB_PORT') ?: '3306',
    'database' => getenv('ALADIN_DB_NAME') ?: 'aladin_ux_demo',
    'username' => getenv('ALADIN_DB_USER') ?: 'root',
    'password' => getenv('ALADIN_DB_PASSWORD') ?: '',
    'charset' => 'utf8mb4',
];
