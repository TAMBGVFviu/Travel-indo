<?php
/**
 * TravelIndo - API Bookings
 * Mengembalikan data bookings + transactions dari database dalam format JSON
 */

require_once __DIR__ . '/db_connect.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

$db = getDB();

if (!$db) {
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal.', 'data' => []]);
    exit;
}

try {
    // Ambil filter status (opsional)
    $statusFilter = $_GET['status'] ?? '';
    $search       = $_GET['search'] ?? '';

    $sql = "
        SELECT 
            b.id, b.booking_code, b.nama, b.email, b.telepon, b.asal,
            b.paket, b.destinasi, b.tanggal, b.jumlah_orang, b.durasi,
            b.budget, b.catatan, b.status, b.created_at,
            t.transaction_code, t.amount, t.dp_amount, t.payment_method,
            t.payment_status, t.paid_at, t.notes AS trx_notes
        FROM bookings b
        LEFT JOIN transactions t ON t.booking_id = b.id
        WHERE 1=1
    ";

    $params = [];

    if ($statusFilter && $statusFilter !== 'all') {
        $sql .= " AND b.status = ?";
        $params[] = $statusFilter;
    }

    if ($search) {
        $sql .= " AND (b.nama LIKE ? OR b.booking_code LIKE ? OR b.email LIKE ? OR b.destinasi LIKE ?)";
        $like = "%$search%";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    $sql .= " ORDER BY b.created_at DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $bookings = $stmt->fetchAll();

    // Format amounts
    foreach ($bookings as &$b) {
        $b['amount_formatted']    = formatRupiah((int)$b['amount']);
        $b['dp_amount_formatted'] = formatRupiah((int)$b['dp_amount']);
    }

    echo json_encode([
        'status' => 'success',
        'count'  => count($bookings),
        'data'   => $bookings
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Query error: ' . $e->getMessage(), 'data' => []]);
}
