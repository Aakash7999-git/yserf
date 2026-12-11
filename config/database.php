<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Environment.php';
require_once __DIR__ . '/../app/Database.php';

Yserf\Environment::load(dirname(__DIR__) . '/.env');

try {
    $pdo = Yserf\Database::connection();
} catch (RuntimeException $exception) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'Database connection is unavailable.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
