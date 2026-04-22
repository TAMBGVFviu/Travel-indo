<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

// ── Koneksi Database ──────────────────────────────────────────
$conn = mysqli_connect('127.0.0.1', 'root', '', 'travelindo');

if (!$conn) {
    die("<div style='color:red; text-align:center;'><h3>Koneksi MySQL Gagal!</h3><p>Pesan Error: " . mysqli_connect_error() . '</p></div>');
}

// ── Pastikan tabel bookings ada (dependency) ──────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telepon VARCHAR(30) NOT NULL,
    asal VARCHAR(100) DEFAULT NULL,
    paket VARCHAR(50) NOT NULL,
    destinasi VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    jumlah_orang VARCHAR(20) NOT NULL,
    durasi VARCHAR(20) DEFAULT NULL,
    budget VARCHAR(30) DEFAULT NULL,
    catatan TEXT DEFAULT NULL,
    status ENUM('pending','confirmed','paid','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// ── Buat / Sinkronisasi Tabel transactions ────────────────────
function syncTransactionsTable(mysqli $conn): bool
{
    $sql = "CREATE TABLE IF NOT EXISTS transactions (
        id                INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        booking_id        INT UNSIGNED NOT NULL,
        transaction_code  VARCHAR(25) NOT NULL UNIQUE,
        amount            DECIMAL(15,2) NOT NULL DEFAULT 0.00,
        dp_amount         DECIMAL(15,2) NOT NULL DEFAULT 0.00,
        payment_method    ENUM('transfer_bank','ewallet','credit_card','cash','qris') NOT NULL DEFAULT 'transfer_bank',
        payment_status    ENUM('unpaid','dp_paid','fully_paid','refunded') NOT NULL DEFAULT 'unpaid',
        bank_name         VARCHAR(50) DEFAULT NULL,
        rekening_no       VARCHAR(50) DEFAULT NULL,
        nama_pengirim     VARCHAR(100) DEFAULT NULL,
        paid_at           DATETIME DEFAULT NULL,
        notes             TEXT DEFAULT NULL,
        bukti_bayar       VARCHAR(255) DEFAULT NULL,
        created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    return (bool) mysqli_query($conn, $sql);
}

if (!syncTransactionsTable($conn)) {
    die("<div style='color:red; text-align:center;'><h3>Gagal menyiapkan tabel transactions!</h3><p>" . mysqli_error($conn) . '</p></div>');
}

// ── Helper: Generate kode transaksi unik ──────────────────────
function generateTransactionCode(mysqli $conn): string
{
    do {
        $code = 'TRX-' . strtoupper(substr(md5(uniqid('', true)), 0, 9));
        $check = mysqli_query($conn, "SELECT id FROM transactions WHERE transaction_code = '$code' LIMIT 1");
    } while ($check && mysqli_num_rows($check) > 0);
    return $code;
}

// ── Proses Form ───────────────────────────────────────────────
$pesan = '';

// Tambah Transaksi
if (isset($_POST['tambah_transaksi'])) {
    $booking_id      = (int) ($_POST['booking_id'] ?? 0);
    $amount          = (float) str_replace(',', '', $_POST['amount'] ?? 0);
    $dp_amount       = (float) str_replace(',', '', $_POST['dp_amount'] ?? 0);
    $payment_method  = $_POST['payment_method'] ?? 'transfer_bank';
    $payment_status  = $_POST['payment_status'] ?? 'unpaid';
    $bank_name       = trim($_POST['bank_name'] ?? '');
    $rekening_no     = trim($_POST['rekening_no'] ?? '');
    $nama_pengirim   = trim($_POST['nama_pengirim'] ?? '');
    $notes           = trim($_POST['notes'] ?? '');
    $paid_at         = ($_POST['paid_at'] ?? '') !== '' ? $_POST['paid_at'] : null;
    $trx_code        = generateTransactionCode($conn);

    if ($booking_id <= 0) {
        $pesan = "<div class='msg error'>❌ Booking ID wajib diisi dan valid!</div>";
    } elseif ($amount <= 0) {
        $pesan = "<div class='msg error'>❌ Total tagihan harus lebih dari 0!</div>";
    } else {
        // Cek booking_id ada
        $check = mysqli_query($conn, "SELECT id FROM bookings WHERE id = $booking_id LIMIT 1");
        if (!$check || mysqli_num_rows($check) === 0) {
            $pesan = "<div class='msg error'>❌ Booking ID <b>#$booking_id</b> tidak ditemukan!</div>";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO transactions (booking_id, transaction_code, amount, dp_amount, payment_method, payment_status, bank_name, rekening_no, nama_pengirim, paid_at, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'isddssssss', $booking_id, $trx_code, $amount, $dp_amount, $payment_method, $payment_status, $bank_name, $rekening_no, $nama_pengirim, $paid_at, $notes);

            if (mysqli_stmt_execute($stmt)) {
                // Jika fully_paid, update status booking ke paid
                if ($payment_status === 'fully_paid') {
                    mysqli_query($conn, "UPDATE bookings SET status = 'paid' WHERE id = $booking_id");
                }
                $pesan = "<div class='msg success'>✅ Transaksi <b>$trx_code</b> berhasil disimpan!</div>";
            } else {
                $pesan = "<div class='msg error'>❌ Gagal: " . mysqli_error($conn) . '</div>';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Update Status Pembayaran
if (isset($_POST['update_payment'])) {
    $trx_id        = (int) ($_POST['trx_id'] ?? 0);
    $new_status    = $_POST['payment_status'] ?? 'unpaid';
    $allowed       = ['unpaid', 'dp_paid', 'fully_paid', 'refunded'];

    if ($trx_id > 0 && in_array($new_status, $allowed, true)) {
        $paid_at_val = in_array($new_status, ['dp_paid', 'fully_paid']) ? "NOW()" : "NULL";
        $stmt = mysqli_prepare($conn, "UPDATE transactions SET payment_status = ?, paid_at = $paid_at_val WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'si', $new_status, $trx_id);
        if (mysqli_stmt_execute($stmt)) {
            // Sync status booking jika sudah lunas
            if ($new_status === 'fully_paid') {
                $trxRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT booking_id FROM transactions WHERE id = $trx_id"));
                if ($trxRow) {
                    mysqli_query($conn, "UPDATE bookings SET status = 'paid' WHERE id = " . (int)$trxRow['booking_id']);
                }
            }
            $pesan = "<div class='msg success'>✅ Status transaksi ID <b>#$trx_id</b> diperbarui.</div>";
        } else {
            $pesan = "<div class='msg error'>❌ Gagal update: " . mysqli_error($conn) . '</div>';
        }
        mysqli_stmt_close($stmt);
    }
}

// Hapus Transaksi
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if ($id > 0) {
        if (mysqli_query($conn, "DELETE FROM transactions WHERE id = $id")) {
            $pesan = "<div class='msg success'>✅ Transaksi ID <b>#$id</b> berhasil dihapus.</div>";
        } else {
            $pesan = "<div class='msg error'>❌ Gagal hapus: " . mysqli_error($conn) . '</div>';
        }
    }
}

// Ambil semua transaksi + join ke bookings
$semuaTrx = mysqli_query($conn, "
    SELECT t.*, b.booking_code, b.nama AS booking_nama, b.destinasi
    FROM transactions t
    LEFT JOIN bookings b ON t.booking_id = b.id
    ORDER BY t.created_at DESC
");
$totalTrx = $semuaTrx ? mysqli_num_rows($semuaTrx) : 0;

// Statistik keuangan
$totalPendapatan = 0;
$totalDP         = 0;
$totalLunas      = 0;
$finStat = mysqli_query($conn, "SELECT payment_status, SUM(amount) as total_amt, SUM(dp_amount) as total_dp FROM transactions GROUP BY payment_status");
if ($finStat) {
    while ($r = mysqli_fetch_assoc($finStat)) {
        if ($r['payment_status'] === 'fully_paid')  { $totalLunas     += $r['total_amt']; $totalPendapatan += $r['total_amt']; }
        if ($r['payment_status'] === 'dp_paid')      { $totalDP        += $r['total_dp'];  $totalPendapatan += $r['total_dp']; }
    }
}

// Ambil daftar booking untuk dropdown
$bookingList = mysqli_query($conn, "SELECT id, booking_code, nama, destinasi FROM bookings WHERE status NOT IN ('cancelled','completed') ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pembayaran — TravelIndo</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f8; color: #333; }

        /* ── Top Bar ── */
        .topbar { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: #fff; padding: 18px 30px; display: flex; align-items: center; justify-content: space-between; }
        .topbar h1 { font-size: 1.4rem; letter-spacing: .03em; }
        .topbar a { color: #ff6b35; text-decoration: none; font-size: .9rem; font-weight: 600; }
        .topbar a:hover { text-decoration: underline; }

        /* ── Layout ── */
        .container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }

        /* ── Stats ── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 18px 22px; box-shadow: 0 2px 12px rgba(0,0,0,.07); border-left: 4px solid; }
        .stat-card.total    { border-color: #4f46e5; }
        .stat-card.lunas    { border-color: #10b981; }
        .stat-card.dp       { border-color: #f59e0b; }
        .stat-card.pendapatan { border-color: #ff6b35; }
        .stat-card .num     { font-size: 1.5rem; font-weight: 800; color: #1a1a2e; }
        .stat-card .label   { font-size: .78rem; color: #666; text-transform: uppercase; letter-spacing: .07em; margin-top: 4px; }

        /* ── Cards ── */
        .card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.07); padding: 28px; margin-bottom: 28px; }
        .card h2 { font-size: 1.15rem; margin-bottom: 20px; color: #1a1a2e; border-bottom: 2px solid #f0f4f8; padding-bottom: 12px; }

        /* ── Form Grid ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: .82rem; font-weight: 600; color: #555; }
        input, select, textarea {
            padding: 10px 14px; border: 1.5px solid #d1d5db; border-radius: 8px;
            font-family: inherit; font-size: .9rem; transition: border-color .2s;
            width: 100%;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #ff6b35; box-shadow: 0 0 0 3px rgba(255,107,53,.12); }
        textarea { resize: vertical; min-height: 70px; }
        .hint { font-size: .74rem; color: #999; margin-top: 2px; }

        /* ── Buttons ── */
        .btn { padding: 10px 22px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: .9rem; transition: .2s; }
        .btn-primary { background: linear-gradient(135deg, #ff6b35, #ff8c5a); color: #fff; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255,107,53,.4); }
        .btn-sm { padding: 5px 12px; font-size: .78rem; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; }
        .btn-danger { background: #fee2e2; color: #dc2626; }
        .btn-danger:hover { background: #dc2626; color: #fff; }

        /* ── Messages ── */
        .msg { padding: 12px 18px; border-radius: 8px; margin-bottom: 18px; font-size: .9rem; }
        .msg.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .msg.error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #f1f5f9; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #475569; text-transform: uppercase; font-size: .72rem; letter-spacing: .07em; }
        tr:hover td { background: #fafbff; }

        /* ── Status Badge ── */
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
        .badge-unpaid    { background: #fee2e2; color: #991b1b; }
        .badge-dp_paid   { background: #fef3c7; color: #92400e; }
        .badge-fully_paid{ background: #d1fae5; color: #065f46; }
        .badge-refunded  { background: #ede9fe; color: #5b21b6; }

        /* Method icons */
        .method-icon { font-size: .85rem; }

        /* ── Update inline ── */
        .inline-form { display: flex; align-items: center; gap: 6px; }
        .inline-form select { padding: 4px 8px; font-size: .78rem; border-radius: 6px; }
        .btn-update { padding: 4px 10px; background: #10b981; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: .78rem; font-weight: 700; }

        /* ── Navigation ── */
        .nav-links { display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; }
        .nav-pill { padding: 8px 18px; border-radius: 25px; text-decoration: none; font-size: .85rem; font-weight: 600; transition: .2s; }
        .nav-pill.active, .nav-pill:hover { background: #ff6b35; color: #fff; }
        .nav-pill { background: #fff; color: #555; border: 1.5px solid #e2e8f0; }

        .rupiah { font-weight: 700; color: #065f46; }

        @media(max-width:640px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="topbar">
    <h1>💳 TravelIndo · Manajemen Pembayaran</h1>
    <a href="db_login.php">← Kembali ke Login</a>
</div>

<div class="container">

    <!-- Navigasi Antar Database -->
    <div class="nav-links">
        <a href="db_login.php" class="nav-pill">👤 Database Login</a>
        <a href="db_booking.php" class="nav-pill">📋 Database Booking</a>
        <a href="db_payment.php" class="nav-pill active">💳 Database Pembayaran</a>
    </div>

    <?= $pesan ?>

    <!-- Statistik Keuangan -->
    <div class="stats-grid">
        <div class="stat-card total">
            <div class="num"><?= $totalTrx ?></div>
            <div class="label">Total Transaksi</div>
        </div>
        <div class="stat-card lunas">
            <div class="num">Rp <?= number_format($totalLunas, 0, ',', '.') ?></div>
            <div class="label">Pendapatan Lunas</div>
        </div>
        <div class="stat-card dp">
            <div class="num">Rp <?= number_format($totalDP, 0, ',', '.') ?></div>
            <div class="label">DP Diterima</div>
        </div>
        <div class="stat-card pendapatan">
            <div class="num">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
            <div class="label">Total Pendapatan</div>
        </div>
    </div>

    <!-- Form Tambah Transaksi -->
    <div class="card">
        <h2>➕ Tambah Transaksi Pembayaran</h2>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Booking *</label>
                    <select name="booking_id" required>
                        <option value="">-- Pilih Booking --</option>
                        <?php
                        if ($bookingList && mysqli_num_rows($bookingList) > 0) {
                            mysqli_data_seek($bookingList, 0);
                            while ($bl = mysqli_fetch_assoc($bookingList)) {
                                echo "<option value='{$bl['id']}'>[#{$bl['id']}] {$bl['booking_code']} — {$bl['nama']} ({$bl['destinasi']})</option>";
                            }
                        } else {
                            echo "<option disabled>Tidak ada booking aktif</option>";
                        }
                        ?>
                    </select>
                    <span class="hint">Hanya booking yang belum selesai/dibatalkan</span>
                </div>
                <div class="form-group">
                    <label>Metode Pembayaran *</label>
                    <select name="payment_method" required>
                        <option value="transfer_bank">🏦 Transfer Bank</option>
                        <option value="ewallet">📱 E-Wallet (GoPay/OVO/Dana)</option>
                        <option value="qris">📲 QRIS</option>
                        <option value="credit_card">💳 Kartu Kredit</option>
                        <option value="cash">💵 Tunai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Total Tagihan (Rp) *</label>
                    <input type="number" name="amount" placeholder="Contoh: 7500000" min="0" step="1000" required>
                </div>
                <div class="form-group">
                    <label>Jumlah DP (Rp)</label>
                    <input type="number" name="dp_amount" placeholder="Contoh: 2250000" min="0" step="1000" value="0">
                </div>
                <div class="form-group">
                    <label>Nama Bank / E-Wallet</label>
                    <input type="text" name="bank_name" placeholder="BCA, Mandiri, GoPay, dll">
                </div>
                <div class="form-group">
                    <label>No. Rekening / Akun</label>
                    <input type="text" name="rekening_no" placeholder="Nomor rekening atau akun e-wallet">
                </div>
                <div class="form-group">
                    <label>Nama Pengirim</label>
                    <input type="text" name="nama_pengirim" placeholder="Nama sesuai rekening pengirim">
                </div>
                <div class="form-group">
                    <label>Status Pembayaran *</label>
                    <select name="payment_status" required>
                        <option value="unpaid">❌ Belum Bayar</option>
                        <option value="dp_paid">🟡 DP Sudah Dibayar</option>
                        <option value="fully_paid">✅ Lunas</option>
                        <option value="refunded">↩️ Refunded</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal & Waktu Bayar</label>
                    <input type="datetime-local" name="paid_at">
                    <span class="hint">Kosongkan jika belum dibayar</span>
                </div>
                <div class="form-group full">
                    <label>Catatan Transaksi</label>
                    <textarea name="notes" placeholder="Catatan internal: nomor referensi, keterangan, dll..."></textarea>
                </div>
            </div>
            <br>
            <button type="submit" name="tambah_transaksi" class="btn btn-primary">💾 Simpan Transaksi</button>
        </form>
    </div>

    <!-- Tabel Data Transaksi -->
    <div class="card">
        <h2>💳 Data Transaksi (<?= $totalTrx ?> record)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode Trx</th>
                        <th>Booking</th>
                        <th>Tamu</th>
                        <th>Destinasi</th>
                        <th>Metode</th>
                        <th>Total (Rp)</th>
                        <th>DP (Rp)</th>
                        <th>Bank / Wallet</th>
                        <th>Status</th>
                        <th>Update Status</th>
                        <th>Tgl Bayar</th>
                        <th>Hapus</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $methodIcons = [
                    'transfer_bank' => '🏦',
                    'ewallet'       => '📱',
                    'qris'          => '📲',
                    'credit_card'   => '💳',
                    'cash'          => '💵',
                ];
                if ($semuaTrx && mysqli_num_rows($semuaTrx) > 0) {
                    mysqli_data_seek($semuaTrx, 0);
                    while ($t = mysqli_fetch_assoc($semuaTrx)) {
                        $badge = 'badge-' . $t['payment_status'];
                        $icon  = $methodIcons[$t['payment_method']] ?? '';
                        $paidAtDisplay = $t['paid_at'] ? date('d/m/Y H:i', strtotime($t['paid_at'])) : '<span style="color:#ccc">—</span>';
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($t['id']) . "</td>";
                        echo "<td><b style='font-family:monospace; font-size:.82rem'>" . htmlspecialchars($t['transaction_code']) . "</b></td>";
                        echo "<td>" . htmlspecialchars($t['booking_code'] ?? '—') . "</td>";
                        echo "<td>" . htmlspecialchars($t['booking_nama'] ?? '—') . "</td>";
                        echo "<td>" . htmlspecialchars($t['destinasi'] ?? '—') . "</td>";
                        echo "<td>$icon " . htmlspecialchars(str_replace('_', ' ', $t['payment_method'])) . "</td>";
                        echo "<td class='rupiah'>" . number_format($t['amount'], 0, ',', '.') . "</td>";
                        echo "<td style='color:#92400e; font-weight:600'>" . number_format($t['dp_amount'], 0, ',', '.') . "</td>";
                        echo "<td>" . htmlspecialchars($t['bank_name'] ?: '—') . "</td>";
                        echo "<td><span class='badge $badge'>" . htmlspecialchars(str_replace('_', ' ', $t['payment_status'])) . "</span></td>";
                        echo "<td>
                            <form method='POST' class='inline-form'>
                                <input type='hidden' name='trx_id' value='{$t['id']}'>
                                <select name='payment_status'>
                                    <option value='unpaid'"     . ($t['payment_status']==='unpaid'?    ' selected':'') . ">Unpaid</option>
                                    <option value='dp_paid'"    . ($t['payment_status']==='dp_paid'?   ' selected':'') . ">DP Paid</option>
                                    <option value='fully_paid'" . ($t['payment_status']==='fully_paid'?' selected':'') . ">Lunas</option>
                                    <option value='refunded'"   . ($t['payment_status']==='refunded'?  ' selected':'') . ">Refund</option>
                                </select>
                                <button type='submit' name='update_payment' class='btn-update'>✔</button>
                            </form>
                        </td>";
                        echo "<td>$paidAtDisplay</td>";
                        echo "<td><a href='?hapus={$t['id']}' onclick=\"return confirm('Hapus transaksi {$t['transaction_code']}?')\" class='btn btn-sm btn-danger'>Hapus</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='13' style='text-align:center; color:#999; padding:30px;'>Belum ada data transaksi.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
