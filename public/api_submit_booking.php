<?php
/**
 * TravelIndo - API Submit Booking
 * Digunakan untuk menyimpan form pendaftaran dan pembayaran dari frontend.
 */

require_once __DIR__ . '/db_connect.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

$db = getDB();

if (!$db) {
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
    exit;
}

try {
    // 1. Ambil data POST
    $nama           = $_POST['nama'] ?? '';
    $email          = $_POST['email'] ?? '';
    $telepon        = $_POST['telepon'] ?? '';
    $asal           = $_POST['asal'] ?? '';
    $paket          = $_POST['paket'] ?? '';
    $destinasi      = $_POST['destinasi'] ?? '';
    $tanggal        = $_POST['tanggal'] ?? '';
    $jumlah_orang   = $_POST['jumlah_orang'] ?? '';
    $durasi         = $_POST['durasi'] ?? '';
    $budget         = $_POST['budget'] ?? '';
    $catatan        = $_POST['catatan'] ?? '';

    $amount         = intval($_POST['amount'] ?? 0);
    $dp_amount      = intval($_POST['dp_amount'] ?? 0);
    $payment_method = $_POST['payment_method'] ?? 'transfer_bank'; // ubah ewallet => ewallet, cc => credit_card, bank => transfer_bank
    $payment_status = $_POST['payment_status'] ?? 'unpaid';
    $notes          = $_POST['notes'] ?? '';

    // Auto-calculate amount if 0 or not provided
    if ($amount === 0) {
        $basePrice = 0;
        if (function_exists('getPackagePrice')) {
            $basePrice = getPackagePrice($paket);
        }
        $pax = 1;
        if (!empty($jumlah_orang)) {
            if (preg_match('/(\d+)/', $jumlah_orang, $matches)) {
                $pax = intval($matches[1]);
            }
        }
        $subtotal = $basePrice * $pax;
        $tax = round($subtotal * 0.05);
        $amount = $subtotal + $tax;
    }

    // mapping payment method ke ENUM database
    $mapped_method = 'transfer_bank';
    if ($payment_method == 'cc') $mapped_method = 'credit_card';
    elseif ($payment_method == 'ewallet') $mapped_method = 'ewallet';
    elseif ($payment_method == 'va') $mapped_method = 'transfer_bank';
    elseif ($payment_method == 'qris') $mapped_method = 'qris';
    elseif ($payment_method == 'cicilan') $mapped_method = 'credit_card';
    elseif ($payment_method == 'bank' || $payment_method == 'transfer_bank') $mapped_method = 'transfer_bank';

    // Status booking awal
    $booking_status = ($payment_status === 'fully_paid') ? 'paid' : (($payment_status === 'dp_paid') ? 'confirmed' : 'pending');

    // 2. Transaksi Database
    $db->beginTransaction();

    // -- Insert ke bookings
    $booking_code = 'BKG' . date('Ymd') . rand(100, 999);
    $sqlBooking = "INSERT INTO bookings (booking_code, nama, email, telepon, asal, paket, destinasi, tanggal, jumlah_orang, durasi, budget, catatan, status) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtBooking = $db->prepare($sqlBooking);
    $stmtBooking->execute([
        $booking_code, $nama, $email, $telepon, $asal, $paket, $destinasi, $tanggal, $jumlah_orang, $durasi, $budget, $catatan, $booking_status
    ]);
    
    $booking_id = $db->lastInsertId();

    // -- Generate TRX Code (TRV-YYYY-MMDDXXXX)
    $trx_code = 'TRV-' . date('Y') . '-' . date('md') . rand(1000, 9999);

    // Waktu bayar (jika lunas/ DP)
    $paid_at = null;
    if ($payment_status === 'dp_paid' || $payment_status === 'fully_paid') {
        $paid_at = date('Y-m-d H:i:s');
    }

    // -- Insert ke transactions
    $sqlTrx = "INSERT INTO transactions (booking_id, transaction_code, amount, dp_amount, payment_method, payment_status, paid_at, notes) 
               VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtTrx = $db->prepare($sqlTrx);
    $stmtTrx->execute([
        $booking_id, $trx_code, $amount, $dp_amount, $mapped_method, $payment_status, $paid_at, $notes
    ]);

    $db->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Pembayaran berhasil disimpan.',
        'transaction_code' => $trx_code,
        'booking_code' => $booking_code
    ]);

} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => 'Gagal insert ke database: ' . $e->getMessage()]);
}
