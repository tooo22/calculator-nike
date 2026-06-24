<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

try {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];

    $deviceId = trim($data['device_id'] ?? '');
    if ($deviceId === '') {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Device ID kosong.']);
        exit;
    }

    $paidAt = date('Y-m-d H:i:s');
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    $sql = "INSERT INTO payment_logs (device_id, status, email_to, user_agent, ip_address, paid_at)
            VALUES (:device_id, 'paid', :email_to, :user_agent, :ip_address, :paid_at)
            ON DUPLICATE KEY UPDATE status='paid', email_to=VALUES(email_to), user_agent=VALUES(user_agent), ip_address=VALUES(ip_address), paid_at=VALUES(paid_at)";

    $stmt = db()->prepare($sql);
    $stmt->execute([
        ':device_id' => $deviceId,
        ':email_to' => LOG_EMAIL,
        ':user_agent' => $userAgent,
        ':ip_address' => $ip,
        ':paid_at' => $paidAt,
    ]);

    $subject = 'Log Pembayaran Tooowys Calculator';
    $message = "Pembayaran berhasil dikonfirmasi.\n\n" .
        "Device ID: {$deviceId}\n" .
        "Status: paid\n" .
        "Tanggal: {$paidAt}\n" .
        "IP: {$ip}\n" .
        "User Agent: {$userAgent}\n";

    $mailSent = false;
    if (function_exists('mail')) {
        $mailSent = @mail(LOG_EMAIL, $subject, $message, "From: no-reply@localhost\r\n");
    }

    echo json_encode([
        'success' => true,
        'paid' => true,
        'paid_at' => $paidAt,
        'email_to' => LOG_EMAIL,
        'mail_sent' => $mailSent,
        'message' => $mailSent
            ? 'Pembayaran aktif dan log terkirim ke email.'
            : 'Pembayaran aktif dan log masuk database. Email otomatis butuh SMTP/server mail.',
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
