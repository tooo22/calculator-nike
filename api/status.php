<?php
header('Content-Type: application/json'); 
require_once __DIR__ . '/../config/database.php';

try {
    $deviceId = trim($_GET['device_id'] ?? '');
    if ($deviceId === '') {
        echo json_encode(['active' => false]);
        exit;
    }

    $pdo = db();
    $stmt = $pdo->prepare("SELECT 
        l.license_key, 
        l.status,
        a.activated_at, 
        a.latitude, 
        a.longitude, 
        a.selfie_path
    FROM license_keys l 
    LEFT JOIN activation_logs a ON a.license_key = l.license_key 
    WHERE l.device_id = ? AND l.status = 'used' AND l.license_key NOT LIKE 'AUTO_%' 
    ORDER BY a.id DESC LIMIT 1");
    
    $stmt->execute([$deviceId]);
    $row = $stmt->fetch();

    $active = (bool)$row;

    echo json_encode([
        'active' => $active,
        'license_key' => $row['license_key'] ?? null,
        'activated_at' => $row['activated_at'] ?? null,
        'latitude' => $row['latitude'] ?? null,
        'longitude' => $row['longitude'] ?? null,
        'selfie_path' => $row['selfie_path'] ?? null,
        'status' => $row['status'] ?? null
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['active' => false, 'error' => $e->getMessage()]);
}