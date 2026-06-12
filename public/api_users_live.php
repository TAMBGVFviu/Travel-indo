<?php
/**
 * TravelIndo - API: Live User Data
 * Mengembalikan daftar user terbaru dari db_login dalam format JSON.
 * Hanya bisa diakses oleh admin yang sudah login & terverifikasi gate.
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

// Proteksi: hanya admin yang sudah melewati gate
if (
    !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true ||
    ($_SESSION['user_role'] ?? '') !== 'admin' ||
    !isset($_SESSION['admin_gate_verified']) || $_SESSION['admin_gate_verified'] !== true
) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    exit;
}

require_once __DIR__ . '/db_connect.php';
$pdo = getDB();

try {
    $users = $pdo->query(
        'SELECT id, nama, email, telepon, role, last_login, created_at FROM db_login ORDER BY created_at DESC'
    )->fetchAll(PDO::FETCH_ASSOC);

    // Format tanggal agar siap render di JS
    foreach ($users as &$u) {
        $u['last_login_fmt'] = $u['last_login']
            ? date('d/m/y H:i', strtotime($u['last_login']))
            : '-';
        $u['created_at_fmt'] = date('d/m/y', strtotime($u['created_at']));
    }
    unset($u);

    echo json_encode(['success' => true, 'users' => $users, 'generated_at' => date('H:i:s')]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
