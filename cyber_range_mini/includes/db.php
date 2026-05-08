<?php

declare(strict_types=1);

function app_db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dbPath = __DIR__ . '/../data/cyber_range.db';
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS event_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            scenario TEXT NOT NULL,
            input_data TEXT NOT NULL,
            result_summary TEXT NOT NULL,
            ip_address TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users (id)
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS brute_force_state (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            failed_attempts INTEGER NOT NULL DEFAULT 0,
            locked_until INTEGER DEFAULT NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )'
    );

    seed_default_user($pdo);

    return $pdo;
}

function seed_default_user(PDO $pdo): void
{
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => 'admin@cyber.local']);

    if ($stmt->fetch() !== false) {
        return;
    }

    $insert = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)');
    $insert->execute([
        ':full_name' => 'Administrateur Cyber',
        ':email' => 'admin@cyber.local',
        ':password_hash' => password_hash('Admin@123', PASSWORD_DEFAULT),
    ]);
}

function app_log(?int $userId, string $scenario, array $inputData, string $resultSummary): void
{
    $pdo = app_db();

    $stmt = $pdo->prepare(
        'INSERT INTO event_logs (user_id, scenario, input_data, result_summary, ip_address)
         VALUES (:user_id, :scenario, :input_data, :result_summary, :ip_address)'
    );

    $stmt->execute([
        ':user_id' => $userId,
        ':scenario' => $scenario,
        ':input_data' => json_encode($inputData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ':result_summary' => $resultSummary,
        ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    ]);
}
