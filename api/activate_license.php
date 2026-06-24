<?php
header('Content-Type: application/json'); 
require_once __DIR__ . '/../config/database.php';

try {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
    
    $deviceId = trim($data['device_id'] ?? '');
    $licenseKey = strtoupper(trim($data['license_key'] ?? ''));
    $latitude = $data['latitude'] ?? null;
    $longitude = $data['longitude'] ?? null;
    $selfieBase64 = $data['selfie'] ?? null;  // base64 foto

    if ($deviceId === '' || $licenseKey === '') {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Device ID atau license key kosong.']);
        exit;
    }

    $pdo = db();

    // 1. Cek apakah perangkat ini sudah aktif dengan license key asli
    $stmt = $pdo->prepare("SELECT license_key FROM activation_logs WHERE device_id=? AND license_key NOT LIKE 'AUTO_%' LIMIT 1");
    $stmt->execute([$deviceId]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => true, 'message' => 'Perangkat ini sudah aktif selamanya.', 'active' => true]);
        exit;
    }

    // 2. Ambil data informasi license key
    $stmt = $pdo->prepare('SELECT * FROM license_keys WHERE license_key=? LIMIT 1');
    $stmt->execute([$licenseKey]);
    $key = $stmt->fetch();

    if (!$key) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'License key tidak ditemukan.']);
        exit;
    }
    
    if ($key['status'] === 'blocked') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'License key ini diblokir oleh admin.']);
        exit;
    }
    
    // Validasi device_id jika sudah terisi di database
    if (!empty($key['device_id']) && $key['device_id'] !== $deviceId) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'License key sudah dipakai di perangkat lain.']);
        exit;
    }

    $at = date('Y-m-d H:i:s');
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    // Simpan foto jika ada
    $selfiePath = null;
    if ($selfieBase64) {
        $uploadDir = UPLOAD_DIR;
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        $filename = 'selfie_' . $deviceId . '_' . time() . '.jpg';
        $filepath = $uploadDir . $filename;
        
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $selfieBase64));
        if (file_put_contents($filepath, $imageData)) {
            $selfiePath = 'uploads/selfies/' . $filename;
        }
    }

    $pdo->beginTransaction();

    // Update status license key
    $up = $pdo->prepare("UPDATE license_keys SET status='used', device_id=?, used_at=? WHERE license_key=? AND (device_id IS NULL OR device_id = '')");
    $up->execute([$deviceId, $at, $licenseKey]);

    if ($up->rowCount() < 1) {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'License key sudah dipakai.']);
        exit;
    }

    // QUERY YANG SUDAH DIPERBAIKI (Bersih tanpa karakter baris baru \n pengganggu)
    $log = $pdo->prepare('INSERT INTO activation_logs (device_id, license_key, email_to, user_agent, ip_address, activated_at, latitude, longitude, selfie_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $log->execute([$deviceId, $licenseKey, LOG_EMAIL, $ua, $ip, $at, $latitude, $longitude, $selfiePath]);

    $pdo->commit();

    @mail(LOG_EMAIL, 'Log Aktivasi Tooowys Calculator', 
        "License key berhasil diaktifkan.\n\nLicense Key: $licenseKey\nDevice ID: $deviceId\nLokasi: $latitude, $longitude\nSelfie: " . ($selfiePath ?: 'Tidak ada') . "\nTanggal: $at");

    echo json_encode([
        'success' => true, 
        'message' => 'License key benar. Kalkulator aktif selamanya.', 
        'active' => true
    ]);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}