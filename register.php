<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => '只允許 POST 請求']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$name     = trim((string)($data['name'] ?? ''));
$email    = strtolower(trim((string)($data['email'] ?? '')));
$password = (string)($data['password'] ?? '');

if ($name === '' || mb_strlen($name) > 80) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => '請輸入 1～80 字的姓名']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Email 格式不正確']);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => '密碼至少需要 6 個字元']);
    exit;
}

try {
    $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $checkStmt->execute(['email' => $email]);
    if ($checkStmt->fetch()) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'error' => '此信箱已經註冊過']);
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :password_hash, :role)'
    );
    $insertStmt->execute([
        'name'          => $name,
        'email'         => $email,
        'password_hash' => $passwordHash,
        'role'          => 'user',
    ]);

    $userId = (int)$pdo->lastInsertId();
    $_SESSION['user'] = [
        'id'    => $userId,
        'name'  => $name,
        'email' => $email,
        'role'  => 'user',
    ];

    http_response_code(201);
    echo json_encode([
        'ok'   => true,
        'user' => $_SESSION['user'],
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => '註冊寫入失敗']);
}