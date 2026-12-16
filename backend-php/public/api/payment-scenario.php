<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$code = filter_input(INPUT_GET, 'code', FILTER_UNSAFE_RAW);
$allowedCodes = ['va_available', 'va_unavailable'];
if (!is_string($code) || !in_array($code, $allowedCodes, true)) {
    http_response_code(400);
    echo json_encode([
        'simulation' => true,
        'error' => 'Invalid scenario code. Use va_available or va_unavailable.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = Database::connect();
    $statement = $pdo->prepare(
        'SELECT code, title, status_label, message, sample_amount, is_simulation
         FROM payment_scenarios
         WHERE code = :code AND is_active = 1
         LIMIT 1'
    );
    $statement->execute(['code' => $code]);
    $scenario = $statement->fetch();

    if (!$scenario) {
        http_response_code(404);
        echo json_encode([
            'simulation' => true,
            'error' => 'Scenario not found.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        'simulation' => true,
        'data' => $scenario,
        'notice' => 'Demo scenario only. This endpoint does not create or process payments.',
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode([
        'simulation' => true,
        'error' => 'Demo API is not configured. Check the local PHP/MySQL setup.',
    ], JSON_UNESCAPED_UNICODE);
}
