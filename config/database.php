<?php

$host = $_ENV['DB_HOST'] ?? null;
$dbname = $_ENV['DB_NAME'] ?? null;
$username = $_ENV['DB_USER'] ?? null;
$password = $_ENV['DB_PASS'] ?? null;

$missingSettings = [];
foreach ([
    'host' => $host,
    'database name' => $dbname,
    'username' => $username,
    'password' => $password,
] as $setting => $value) {
    if ($value === null || ($setting !== 'password' && $value === '')) {
        $missingSettings[] = $setting;
    }
}

if ($missingSettings !== []) {
    error_log('Missing database settings: ' . implode(', ', $missingSettings));
    die('Database configuration missing.');
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Database connection failed.');
}

return $pdo;