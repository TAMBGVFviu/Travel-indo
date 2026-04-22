<?php
/**
 * TravelIndo Form Handler
 * Menangani: Contact Form + Booking Form
 * Mengirim email notifikasi & auto-reply, menyimpan log
 */

header('Content-Type: application/json; charset=UTF-8');
/* CORS Headers: 
   Mengizinkan file PHP ini diakses melalui AJAX dari domain mana saja (*).
   Hanya mengizinkan metode pengiriman data berupa POST. */
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// ── Konfigurasi ────────────────────────────────────────────────
define('RECIPIENT_EMAIL', 'hello@travelindo.id');
define('SITE_NAME',       'TravelIndo');
define('LOG_DIR',         __DIR__);

// ── Utility Functions ──────────────────────────────────────────
/* Fungsi sanitize() berguna untuk membersihkan inputan dari user (keamanan).
   Mencegah XSS (Cross-Site Scripting) dengan cara mengubah tag HTML menjadi teks biasa
   (misal: "<script>" akan diubah menjadi "&lt;script&gt;") */
function sanitize(string $val): string {
    return htmlspecialchars(trim(filter_var($val, FILTER_SANITIZE_STRING)), ENT_QUOTES, 'UTF-8');
}

function respond(string $status, string $message, array $extra = []): void {
    echo json_encode(array_merge(['status' => $status, 'message' => $message], $extra));
    exit;
}

function logEntry(string $filename, string $content): void {
    $path = LOG_DIR . '/' . $filename;
    $date = date('Y-m-d H:i:s');
    file_put_contents($path, "[$date]\n$content\n" . str_repeat('-', 60) . "\n", FILE_APPEND | LOCK_EX);
}

function sendMail(string $to, string $subject, string $body, string $fromName = SITE_NAME): bool {
    if (!function_exists('mail')) return false;
    $headers  = "From: " . SITE_NAME . " <no-reply@travelindo.id>\r\n";
    $headers .= "Reply-To: " . RECIPIENT_EMAIL . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    return mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

// ── Email HTML Template ────────────────────────────────────────
function emailTemplate(string $title, string $content): string {
    return "<!DOCTYPE html><html><head><meta charset='UTF-8'>
    <style>body{font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:0}
    .wrap{max-width:600px;margin:30px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1)}
    .header{background:linear-gradient(135deg,#ff6b35,#f7c59f);padding:30px;text-align:center}
    .header h1{color:#fff;margin:0;font-size:22px}.body{padding:30px}
    .body p{color:#555;line-height:1.7;margin-bottom:12px}
    .field{background:#f9f9f9;border-left:3px solid #ff6b35;padding:10px 14px;margin-bottom:10px;border-radius:0 6px 6px 0}
    .field strong{color:#333;display:block;font-size:12px;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px}
    .field span{color:#555;font-size:14px}
    .btn{display:inline-block;background:linear-gradient(135deg,#ff6b35,#f7c59f);color:#fff;text-decoration:none;padding:12px 24px;border-radius:50px;font-weight:bold;margin-top:16px}
    .footer{background:#0f0f1a;padding:20px;text-align:center;color:rgba(255,255,255,.6);font-size:12px}</style></head>
    <body><div class='wrap'><div class='header'><h1>✈️ " . SITE_NAME . "</h1><p style='color:rgba(255,255,255,.8);margin:4px 0 0'>$title</p></div>
    <div class='body'>$content</div>
    <div class='footer'><p>&copy; " . date('Y') . " " . SITE_NAME . " &mdash; Jl. Sudirman No.1, Jakarta</p></div></div></body></html>";
}

// ── Handle Request ─────────────────────────────────────────────
/* Superglobal $_SERVER['REQUEST_METHOD'] 
   Mengecek apakah pengirim data menggunakan metode POST.
   Jika ada yang iseng buka travel.php via URL (GET), langsung tolak. */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond('error', 'Metode tidak diizinkan.');
}

$form_type = sanitize($_POST['form_type'] ?? 'contact');

// ══════════════════════════════════════════════
// CONTACT FORM
// ══════════════════════════════════════════════
if ($form_type === 'contact') {

    /* $_POST['nama_input'] adalah variabel superglobal dari PHP 
       yang bertugas menangkap data dari atribut name="" pada form HTML.
       Disini datanya disanitasi agar aman sebelum diproses. */
    $nama      = sanitize($_POST['nama']      ?? '');
    $email     = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL); // Validasi format email otomatis dari PHP
    $telepon   = sanitize($_POST['telepon']   ?? '');
    $destinasi = sanitize($_POST['destinasi'] ?? '');
    $tanggal   = sanitize($_POST['tanggal']   ?? '');
    $pesan     = sanitize($_POST['pesan']     ?? '');

    // Validasi
    if (!$nama || !$email || !$destinasi || !$pesan) {
        respond('error', 'Harap lengkapi semua kolom yang wajib diisi.');
    }
    if (strlen($pesan) < 10) {
        respond('error', 'Pesan minimal 10 karakter.');
    }

    // Log
    $log = "Nama     : $nama\nEmail    : $email\nTelepon  : $telepon\nDestinasi: $destinasi\nTanggal  : $tanggal\nPesan    : $pesan";
    logEntry('contact_log.txt', $log);

    // Email ke admin
    $adminBody = emailTemplate('Pesan Kontak Baru', "
        <p>Ada pesan kontak baru masuk dari website " . SITE_NAME . ":</p>
        <div class='field'><strong>Nama</strong><span>$nama</span></div>
        <div class='field'><strong>Email</strong><span>$email</span></div>
        <div class='field'><strong>Telepon</strong><span>" . ($telepon ?: '-') . "</span></div>
        <div class='field'><strong>Destinasi</strong><span>$destinasi</span></div>
        <div class='field'><strong>Tanggal</strong><span>" . ($tanggal ?: '-') . "</span></div>
        <div class='field'><strong>Pesan</strong><span>$pesan</span></div>
        <a href='mailto:$email' class='btn'>Balas Email</a>
    ");
    sendMail(RECIPIENT_EMAIL, "Pesan Kontak: $nama – $destinasi", $adminBody);

    // Auto-reply ke pengirim
    $userBody = emailTemplate("Terima Kasih, $nama!", "
        <p>Halo <strong>$nama</strong>,</p>
        <p>Terima kasih telah menghubungi <strong>" . SITE_NAME . "</strong>! Pesan Anda telah kami terima dan tim kami akan merespons dalam <strong>1×24 jam</strong> kerja.</p>
        <div class='field'><strong>Destinasi yang diminati</strong><span>$destinasi</span></div>
        " . ($tanggal ? "<div class='field'><strong>Tanggal</strong><span>$tanggal</span></div>" : "") . "
        <a href='https://travelindo.id/booking.html' class='btn'>Lihat Paket Wisata</a>
        <p style='margin-top:20px;font-size:13px;color:#888'>Jika Anda memiliki pertanyaan mendesak, hubungi kami di WhatsApp: <strong>+62 812-3456-7890</strong></p>
    ");
    sendMail($email, 'Pesan Anda Diterima — ' . SITE_NAME, $userBody);

    respond('success', 'Pesan Anda berhasil dikirim! Tim kami akan menghubungi Anda dalam 1×24 jam.');
}

// ══════════════════════════════════════════════
// BOOKING FORM
// ══════════════════════════════════════════════
if ($form_type === 'booking') {

    // Ambil & sanitasi
    $nama      = sanitize($_POST['nama']      ?? '');
    $email     = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $telepon   = sanitize($_POST['telepon']   ?? '');
    $asal      = sanitize($_POST['asal']      ?? '');
    $paket     = sanitize($_POST['paket']     ?? '');
    $destinasi = sanitize($_POST['destinasi'] ?? '');
    $tanggal   = sanitize($_POST['tanggal']   ?? '');
    $orang     = sanitize($_POST['orang']     ?? '');
    $durasi    = sanitize($_POST['durasi']    ?? '');
    $budget    = sanitize($_POST['budget']    ?? '');
    $pesan     = sanitize($_POST['pesan']     ?? '');

    // Validasi wajib
    if (!$nama || !$email || !$telepon || !$paket || !$destinasi || !$tanggal || !$orang || !$pesan) {
        respond('error', 'Harap lengkapi semua kolom yang wajib diisi (*).');
    }
    if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
        respond('error', 'Format email tidak valid.');
    }

    // Generate kode booking
    $bookingCode = 'TI-' . strtoupper(substr(md5(uniqid()), 0, 8));

    // Log
    $log = "Kode     : $bookingCode\nNama     : $nama\nEmail    : $email\nTelepon  : $telepon\nAsal     : $asal\n" .
           "Paket    : $paket\nDestinasi: $destinasi\nTanggal  : $tanggal\nPeserta  : $orang\n" .
           "Durasi   : $durasi\nBudget   : $budget\nCatatan  : $pesan";
    logEntry('booking_log.txt', $log);

    // Email notifikasi ke admin
    $adminBody = emailTemplate('🎉 Booking Baru Masuk!', "
        <p>Ada permintaan booking baru! Segera hubungi customer.</p>
        <div class='field'><strong>Kode Booking</strong><span style='font-size:18px;font-weight:bold;color:#ff6b35'>$bookingCode</span></div>
        <div class='field'><strong>Nama</strong><span>$nama</span></div>
        <div class='field'><strong>Email</strong><span>$email</span></div>
        <div class='field'><strong>WhatsApp</strong><span>$telepon</span></div>
        <div class='field'><strong>Kota Asal</strong><span>" . ($asal ?: '-') . "</span></div>
        <div class='field'><strong>Paket Dipilih</strong><span>$paket</span></div>
        <div class='field'><strong>Destinasi</strong><span>$destinasi</span></div>
        <div class='field'><strong>Keberangkatan</strong><span>$tanggal</span></div>
        <div class='field'><strong>Jumlah Peserta</strong><span>$orang orang</span></div>
        <div class='field'><strong>Durasi</strong><span>" . ($durasi ?: '-') . "</span></div>
        <div class='field'><strong>Estimasi Budget</strong><span>" . ($budget ?: '-') . "</span></div>
        <div class='field'><strong>Permintaan Khusus</strong><span>$pesan</span></div>
        <a href='https://wa.me/" . preg_replace('/[^0-9]/', '', $telepon) . "' class='btn'>WhatsApp Customer</a>
    ");
    sendMail(RECIPIENT_EMAIL, "🎉 Booking Baru: $bookingCode – $nama ($destinasi)", $adminBody);

    // Konfirmasi ke customer
    $userBody = emailTemplate("Booking Diterima, $nama! 🎉", "
        <p>Halo <strong>$nama</strong>, terima kasih telah mempercayakan perjalanan Anda kepada <strong>" . SITE_NAME . "</strong>!</p>
        <p>Permintaan booking Anda telah kami terima. Tim kami akan menghubungi Anda dalam <strong>1×24 jam</strong> untuk konfirmasi detail dan informasi pembayaran DP.</p>
        <div class='field'><strong>Kode Booking Anda</strong><span style='font-size:18px;font-weight:bold;color:#ff6b35'>$bookingCode</span></div>
        <div class='field'><strong>Paket</strong><span>$paket</span></div>
        <div class='field'><strong>Destinasi</strong><span>$destinasi</span></div>
        <div class='field'><strong>Tanggal Keberangkatan</strong><span>$tanggal</span></div>
        <div class='field'><strong>Jumlah Peserta</strong><span>$orang orang</span></div>
        " . ($durasi ? "<div class='field'><strong>Durasi</strong><span>$durasi</span></div>" : "") . "
        <p style='background:#fff3e0;border-radius:8px;padding:12px;font-size:13px'><strong>📋 Langkah Selanjutnya:</strong><br>
        1. Tim kami menghubungi Anda maksimal 24 jam<br>
        2. Diskusi & finalisasi itinerary<br>
        3. Pembayaran DP 30% untuk konfirmasi booking<br>
        4. Terima dokumen perjalanan H-7 keberangkatan</p>
        <a href='https://travelindo.id/services.html' class='btn'>Lihat Paket Lainnya</a>
        <p style='margin-top:20px;font-size:13px;color:#888'>Pertanyaan? Hub kami: <strong>+62 812-3456-7890</strong> (WhatsApp)</p>
    ");
    sendMail($email, "✅ Konfirmasi Booking $bookingCode — " . SITE_NAME, $userBody);

    respond('success', "Booking berhasil! Kode Anda: <strong>$bookingCode</strong>. Tim kami akan menghubungi Anda dalam 24 jam. Cek email untuk konfirmasi.", ['booking_code' => $bookingCode]);
}

// Jika form_type tidak dikenal
respond('error', 'Tipe formulir tidak dikenali.');

/* ==============================================================
   travel.php  –  TravelIndo Backend Handler
   ==============================================================
   Menangani:
   1. Form kontak / booking (POST request dari travel.html)
   2. Mengembalikan response JSON untuk AJAX

   Cara pakai:
   - Jalankan dengan web server yang mendukung PHP (mis: XAMPP, Laragon, WAMP)
   - Atau dengan PHP built-in: php -S localhost:8000
   - Lalu buka http://localhost:8000/travel.html
   ============================================================== */

// ── Konfigurasi ──────────────────────────────────────────────
define('RECIPIENT_EMAIL', 'hello@travelindo.id');   // Ganti dengan email penerima
define('SITE_NAME',       'TravelIndo');
define('LOG_FILE',        __DIR__ . '/contact_log.txt'); // Log pesan masuk

// ── Helper: kirim response JSON ──────────────────────────────
function jsonResponse(string $status, string $message, array $extra = []): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    echo json_encode(array_merge(['status' => $status, 'message' => $message], $extra));
    exit;
}

// ── Hanya terima POST ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Jika diakses langsung via browser, redirect ke halaman utama
    header('Location: travel.html');
    exit;
}

// ── Ambil & sanitasi data form ────────────────────────────────
$form_type  = filter_input(INPUT_POST, 'form_type',  FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
$nama       = trim(filter_input(INPUT_POST, 'nama',      FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$email      = trim(filter_input(INPUT_POST, 'email',     FILTER_SANITIZE_EMAIL)         ?? '');
$telepon    = trim(filter_input(INPUT_POST, 'telepon',   FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$destinasi  = trim(filter_input(INPUT_POST, 'destinasi', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$tanggal    = trim(filter_input(INPUT_POST, 'tanggal',   FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$pesan      = trim(filter_input(INPUT_POST, 'pesan',     FILTER_SANITIZE_SPECIAL_CHARS) ?? '');

// ── Validasi server-side ──────────────────────────────────────
$errors = [];

if (empty($nama)) {
    $errors[] = 'Nama lengkap wajib diisi.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Alamat email tidak valid.';
}

if (empty($destinasi)) {
    $errors[] = 'Destinasi pilihan wajib dipilih.';
}

if (empty($pesan) || strlen($pesan) < 10) {
    $errors[] = 'Pesan minimal 10 karakter.';
}

// Validasi panjang maksimum
if (strlen($nama)    > 100) $errors[] = 'Nama terlalu panjang (maks. 100 karakter).';
if (strlen($telepon) > 20)  $errors[] = 'Nomor telepon terlalu panjang.';
if (strlen($pesan)   > 2000) $errors[] = 'Pesan terlalu panjang (maks. 2000 karakter).';

// Validasi format tanggal (opsional, boleh kosong)
if (!empty($tanggal) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $errors[] = 'Format tanggal tidak valid.';
}

// Jika ada error, kembalikan daftar error
if (!empty($errors)) {
    jsonResponse('error', implode(' ', $errors));
}

// ── Catat ke log file ─────────────────────────────────────────
$timestamp   = date('Y-m-d H:i:s');
$tanggalFmt  = !empty($tanggal) ? date('d F Y', strtotime($tanggal)) : 'Belum ditentukan';
$logEntry    = <<<LOG
====================================
Waktu      : {$timestamp}
Nama       : {$nama}
Email      : {$email}
Telepon    : {$telepon}
Destinasi  : {$destinasi}
Tgl Berangkat: {$tanggalFmt}
Pesan      :
{$pesan}

LOG;

file_put_contents(LOG_FILE, $logEntry, FILE_APPEND | LOCK_EX);

// ── Kirim email notifikasi (opsional, butuh mail server) ──────
$emailSent = false;

if (function_exists('mail')) {
    $subject  = "[" . SITE_NAME . "] Pesan Baru dari {$nama} – Destinasi: {$destinasi}";
    $body     = <<<BODY
Halo Tim TravelIndo,

Ada pesan baru yang masuk melalui website:

Nama       : {$nama}
Email      : {$email}
Telepon    : {$telepon}
Destinasi  : {$destinasi}
Tgl Berangkat: {$tanggalFmt}

Pesan:
{$pesan}

---
Pesan ini dikirim otomatis dari website TravelIndo.
Waktu: {$timestamp}
BODY;

    $headers  = "From: noreply@travelindo.id\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    $emailSent = mail(RECIPIENT_EMAIL, $subject, $body, $headers);
}

// ── Kirim email balasan otomatis ke pengirim ──────────────────
if ($emailSent && function_exists('mail')) {
    $replySubject = "Terima kasih, {$nama}! Pesan Anda Sudah Kami Terima";
    $replyBody    = <<<REPLY
Halo {$nama},

Terima kasih telah menghubungi TravelIndo! 🌴

Kami telah menerima pesan Anda mengenai rencana perjalanan ke **{$destinasi}**.
Tim kami akan segera menghubungi Anda dalam 1-2 hari kerja.

Detail pesan Anda:
- Destinasi  : {$destinasi}
- Tgl Berangkat: {$tanggalFmt}
- Telepon    : {$telepon}

Jika ada pertanyaan mendesak, hubungi kami di:
📞 +62 812-3456-7890
📧 hello@travelindo.id

Salam hangat,
Tim TravelIndo
Jl. Sudirman No. 1, Jakarta

---
Email ini dikirim secara otomatis. Harap tidak membalas email ini.
REPLY;

    $replyHeaders  = "From: " . SITE_NAME . " <noreply@travelindo.id>\r\n";
    $replyHeaders .= "Content-Type: text/plain; charset=UTF-8\r\n";
    mail($email, $replySubject, $replyBody, $replyHeaders);
}

// ── Response sukses ───────────────────────────────────────────
jsonResponse('success', "Terima kasih, {$nama}! Pesan Anda sudah kami terima. Tim kami akan menghubungi Anda segera melalui email {$email}.", [
    'logged' => true,
    'email_sent' => $emailSent,
    'timestamp' => $timestamp
]);
