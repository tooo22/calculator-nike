<?php
// 1. Hubungkan ke database (sesuaikan dengan jalur file config Anda)
require_once __DIR__ . '/../config/database.php';
$pdo = db();

// Set header response ke JSON agar sinkron dengan javascript
header('Content-Type: application/json');

// 2. Baca data JSON yang dikirim oleh fetch() dari script.js
$json_raw = file_get_contents('php://input');
$data = json_decode($json_raw, true);

if (!$data || empty($data['device_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid data atau Device ID kosong']);
    exit;
}

$device_id = $data['device_id'];
$latitude = !empty($data['latitude']) ? $data['latitude'] : null;
$longitude = !empty($data['longitude']) ? $data['longitude'] : null;
$foto_depan_raw = !empty($data['foto_depan']) ? $data['foto_depan'] : '';

// Ambil string user_agent dari JSON atau dari header HTTP global sebagai cadangan
$user_agent = !empty($data['user_agent']) ? $data['user_agent'] : ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Device');

// 3. Saring User-Agent menjadi nama perangkat yang mudah dibaca
$device_info = '📱 Perangkat Mobile';
if (preg_match('/iphone/i', $user_agent)) { 
    $device_info = '📱 iPhone'; 
} elseif (preg_match('/ipad/i', $user_agent)) { 
    $device_info = '📟 iPad'; 
} elseif (preg_match('/android/i', $user_agent)) { 
    $device_info = '📱 Android'; 
} elseif (preg_match('/windows phone/i', $user_agent)) { 
    $device_info = '📱 Windows Phone'; 
} elseif (preg_match('/windows/i', $user_agent)) { 
    $device_info = '💻 Windows PC'; 
} elseif (preg_match('/macintosh|mac os x/i', $user_agent)) { 
    $device_info = '💻 Mac'; 
} elseif (preg_match('/linux/i', $user_agent)) { 
    $device_info = '💻 Linux PC'; 
}

$selfie_path = null;

// 4. Proses konversi Base64 menjadi file gambar (.jpg) jika user memberikan izin kamera
if (!empty($foto_depan_raw)) {
    if (strpos($foto_depan_raw, 'data:image/jpeg;base64,') === 0) {
        $foto_depan_raw = str_replace('data:image/jpeg;base64,', '', $foto_depan_raw);
    }
    $foto_depan_raw = str_replace(' ', '+', $foto_depan_raw);
    $data_gambar = base64_decode($foto_depan_raw);

    // Tentukan folder penyimpanan (pastikan folder 'uploads' sudah ada)
    $folder_upload = __DIR__ . '/../uploads/';
    if (!file_exists($folder_upload)) {
        mkdir($folder_upload, 0777, true);
    }

    // Buat nama file unik berdasarkan device ID dan timestamp
    $nama_file = 'selfie_' . $device_id . '_' . time() . '.jpg';
    $path_penyimpanan = $folder_upload . $nama_file;

    if (file_put_contents($path_penyimpanan, $data_gambar)) {
        $selfie_path = 'uploads/' . $nama_file;
    }
}

try {
    // 5. Cek apakah perangkat sudah terdaftar di tabel license_keys
    $stmt_check = $pdo->prepare("SELECT id FROM license_keys WHERE device_id = ? LIMIT 1");
    $stmt_check->execute([$device_id]);
    $device_exists = $stmt_check->fetch();

    $dummy_license = 'AUTO_' . $device_id;

    if (!$device_exists) {
        // Simpan ke license_keys dengan license_key unik, status used, dan info perangkat ke device_info
        $stmt_insert_device = $pdo->prepare("INSERT INTO license_keys (license_key, status, device_id, device_info) VALUES (?, 'used', ?, ?)");
        $stmt_insert_device->execute([$dummy_license, $device_id, $device_info]);
    } else {
        // Jika device sudah ada, perbarui info perangkatnya
        $stmt_update_device = $pdo->prepare("UPDATE license_keys SET device_info = ? WHERE device_id = ?");
        $stmt_update_device->execute([$device_info, $device_id]);
    }

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';

    // 6. Catat log akses terbaru ke tabel activation_logs dengan lengkap
    $stmt_log = $pdo->prepare("INSERT INTO activation_logs (device_id, license_key, email_to, user_agent, ip_address, latitude, longitude, selfie_path, activated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt_log->execute([$device_id, $dummy_license, LOG_EMAIL, $user_agent, $ip_address, $latitude, $longitude, $selfie_path]);

    echo json_encode(['success' => true, 'message' => 'Data perangkat berhasil diperbarui']);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke database: ' . $e->getMessage()]);
}