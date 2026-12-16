<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    $pdo = Database::connect();
    $statement = $pdo->query(
        'SELECT code, name, description, is_available, display_order
         FROM payment_methods
         WHERE is_active = 1
         ORDER BY display_order ASC'
    );

    echo json_encode([
        'simulation' => true,
        'data' => $statement->fetchAll(),
        'notice' => 'Demo data only. No real payment is processed.',
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode([
        'simulation' => true,
        'error' => 'Demo API is not configured. Check the local PHP/MySQL setup.',
    ], JSON_UNESCAPED_UNICODE);
}
