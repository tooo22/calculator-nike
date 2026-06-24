<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null; 
    if ($pdo instanceof PDO) return $pdo;

    $server = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $server->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    
    $pdo = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    migrate($pdo); 
    seedDefaultKeys($pdo); 
    return $pdo;
}

function migrate(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS license_keys (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
        license_key VARCHAR(60) NOT NULL, 
        status ENUM('unused','used','blocked') NOT NULL DEFAULT 'unused', 
        device_id VARCHAR(100) NULL, 
        device_info VARCHAR(255) NULL, 
        used_at DATETIME NULL, 
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
        UNIQUE KEY unique_license_key (license_key), 
        INDEX idx_device_id (device_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS activation_logs (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
        device_id VARCHAR(100) NOT NULL, 
        license_key VARCHAR(60) NOT NULL, 
        email_to VARCHAR(190) NOT NULL, 
        user_agent TEXT NULL, 
        ip_address VARCHAR(45) NULL, 
        activated_at DATETIME NOT NULL, 
        latitude DECIMAL(10,8) NULL, 
        longitude DECIMAL(11,8) NULL, 
        selfie_path VARCHAR(255) NULL, 
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
        INDEX idx_device_id_logs (device_id), 
        INDEX idx_license_key (license_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
        username VARCHAR(50) NOT NULL, 
        password VARCHAR(255) NOT NULL, 
        role ENUM('super_admin','sub_admin') NOT NULL DEFAULT 'sub_admin', 
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
        UNIQUE KEY unique_username (username)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Add columns if they don't exist (for existing installations)
    try {
        $pdo->exec("ALTER TABLE license_keys ADD COLUMN IF NOT EXISTS device_info VARCHAR(255) NULL AFTER device_id");
    } catch (Exception $e) {}
    try {
        $pdo->exec("ALTER TABLE activation_logs ADD COLUMN IF NOT EXISTS latitude DECIMAL(10,8) NULL AFTER activated_at");
        $pdo->exec("ALTER TABLE activation_logs ADD COLUMN IF NOT EXISTS longitude DECIMAL(11,8) NULL AFTER latitude");
        $pdo->exec("ALTER TABLE activation_logs ADD COLUMN IF NOT EXISTS selfie_path VARCHAR(255) NULL AFTER longitude");
    } catch (Exception $e) {}
}

function seedDefaultKeys(PDO $pdo): void {
    $keys = ['TOOOWYS-2026-ABCD-1234','TOOOWYS-2026-EFGH-5678','TOOOWYS-2026-IJKL-9012'];
    $stmt = $pdo->prepare('INSERT IGNORE INTO license_keys (license_key) VALUES (?)');
    foreach ($keys as $key) $stmt->execute([$key]);
}

function makeLicenseKey(): string {
    return 'TOOOWYS-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(2)),0,4)) . '-' . strtoupper(substr(bin2hex(random_bytes(2)),0,4));
}