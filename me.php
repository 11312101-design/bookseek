<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => '只允許 GET 請求']);
    exit;
}

$user = $_SESSION['user'] ?? null;

if (!$user) {
    echo json_encode([
        'ok'   => false,
        'user' => null,
    ]);
    exit;
}

echo json_encode([
    'ok'   => true,
    'user' => $user,
]);