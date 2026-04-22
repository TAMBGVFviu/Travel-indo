<?php
/**
 * TravelIndo — Setup Admin Account
 * ─────────────────────────────────────────────────────
 * Script sekali-pakai untuk membuat / memperbarui akun
 * admin resmi di database.
 *
 * ⚠️  HAPUS FILE INI DARI SERVER SETELAH DIJALANKAN!
 */

require_once __DIR__ . '/db_connect.php';

// ── Konfigurasi Admin Resmi ──────────────────────────
const ADMIN_EMAIL    = 'akbarnice0991@gmail.com';
const ADMIN_PASSWORD = 'AdminTravelIndo1233';
const ADMIN_NAME     = 'Akbar Admin';

// ── Keamanan: Hanya boleh diakses dari localhost ─────
$clientIp = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal  = in_array($clientIp, ['127.0.0.1', '::1', 'localhost'], true);
if (!$isLocal) {
    http_response_code(403);
    die('<h2 style="font-family:sans-serif;color:#c0392b;text-align:center;margin-top:80px">
        🚫 Akses ditolak.<br><small>Script ini hanya bisa dijalankan dari localhost.</small>
    </h2>');
}

$pdo = getDB();
if (!$pdo) {
    die('<p style="font-family:sans-serif;color:red">❌ Gagal koneksi ke database. Pastikan MySQL/Laragon berjalan.</p>');
}

// ── Pastikan tabel db_login ada ──────────────────────
$pdo->exec("CREATE TABLE IF NOT EXISTS db_login (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) DEFAULT NULL,
    email VARCHAR(150) NOT NULL,
    telepon VARCHAR(30) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY db_login_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// ── Cek apakah akun admin sudah ada ─────────────────
$stmt = $pdo->prepare('SELECT id, role FROM db_login WHERE email = ? LIMIT 1');
$stmt->execute([ADMIN_EMAIL]);
$existing = $stmt->fetch();

$hashedPassword = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);

if ($existing) {
    // Update password dan role menjadi admin
    $upd = $pdo->prepare('UPDATE db_login SET nama = ?, password = ?, role = ?, updated_at = NOW() WHERE id = ?');
    $upd->execute([ADMIN_NAME, $hashedPassword, 'admin', $existing['id']]);
    $msg = "✅ Akun admin <b>" . htmlspecialchars(ADMIN_EMAIL) . "</b> berhasil diperbarui.";
    $prevRole = $existing['role'];
    if ($prevRole !== 'admin') {
        $msg .= " (role sebelumnya: <b>{$prevRole}</b> → sekarang: <b>admin</b>)";
    }
} else {
    // Buat akun admin baru
    $ins = $pdo->prepare('INSERT INTO db_login (nama, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())');
    $ins->execute([ADMIN_NAME, ADMIN_EMAIL, $hashedPassword, 'admin']);
    $msg = "✅ Akun admin <b>" . htmlspecialchars(ADMIN_EMAIL) . "</b> berhasil dibuat.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setup Admin — TravelIndo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f1117; color: #e2e8f0;
               display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .card { background: #1a1d27; border: 1px solid rgba(255,255,255,.08); border-radius: 20px;
                padding: 40px 44px; max-width: 500px; width: 100%; box-shadow: 0 25px 60px rgba(0,0,0,.5); }
        h2 { color: #ff6b35; margin-bottom: 20px; }
        .ok   { background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.3);
                color: #6ee7b7; padding: 14px; border-radius: 10px; margin-bottom: 20px; }
        .info { background: rgba(245,158,11,.1); border: 1px solid rgba(245,158,11,.25);
                color: #fcd34d; padding: 14px; border-radius: 10px; font-size: .88rem; line-height: 1.7; }
        .warn { background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.3);
                color: #fca5a5; padding: 14px; border-radius: 10px; margin-top: 16px; font-weight: 600; }
        code { color: #ff6b35; font-size: .9em; }
        a { color: #ff6b35; }
    </style>
</head>
<body>
<div class="card">
    <h2>⚙️ Setup Admin TravelIndo</h2>
    <div class="ok"><?= $msg ?></div>
    <div class="info">
        <b>Kredensial Admin:</b><br>
        📧 Email: <code><?= htmlspecialchars(ADMIN_EMAIL) ?></code><br>
        🔒 Password: <code><?= htmlspecialchars(ADMIN_PASSWORD) ?></code><br>
        🛡️ Role: <code>admin</code><br><br>
        <b>Langkah selanjutnya:</b><br>
        1. Login di <a href="login.php">login.php</a> dengan email + password di atas<br>
        2. Masukkan kunci rahasia ADMIN_SECRET_KEY dari file <code>.env</code><br>
        3. Atau login via Google dengan akun <code><?= htmlspecialchars(ADMIN_EMAIL) ?></code>
    </div>
    <div class="warn">
        ⚠️ <b>PENTING:</b> Segera hapus file <code>setup_admin.php</code> ini dari server setelah setup selesai!
    </div>
</div>
</body>
</html>
