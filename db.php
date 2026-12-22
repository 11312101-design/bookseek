<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$host   = '127.0.0.1';
$socket = '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$db     = 'bookseek_db';
$user   = 'root';
$pass   = ''; // XAMPP 預設空密碼，若有改過請填入

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    if (file_exists($socket)) {
        $dsn = "mysql:unix_socket={$socket};dbname={$db};charset=utf8mb4";
    } else {
        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
    }
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => '資料庫連線失敗：' . $e->getMessage(),
    ]);
    exit;
}