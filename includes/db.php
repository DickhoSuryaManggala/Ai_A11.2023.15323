<?php
// includes/db.php

$envPath = __DIR__ . '/../.env';
$env = [];
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
}

// Priority: Environment Variable -> .env file -> Default
$host = getenv('DB_HOST') ?: ($env['DB_HOST'] ?? 'localhost');
$dbname = getenv('DB_NAME') ?: ($env['DB_NAME'] ?? 'toko_casing');
$user = getenv('DB_USER') ?: ($env['DB_USER'] ?? 'root');
$pass = getenv('DB_PASS') ?: ($env['DB_PASS'] ?? '');
$port = getenv('DB_PORT') ?: ($env['DB_PORT'] ?? '3306');

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jangan die() di production, throw exception agar bisa ditangkap
    throw new PDOException("Database connection failed: " . $e->getMessage());
}
?>
