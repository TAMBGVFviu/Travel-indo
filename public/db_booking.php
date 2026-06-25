<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

// -- Koneksi Database ------------------------------------------
$conn = mysqli_connect('127.0.0.1', 'root', '', 'travelindo');

if (!$conn) {
    die("<div style='color:red; text-align:center;'><h3>Koneksi MySQL Gagal!</h3><p>Pesan Error: " . mysqli_connect_error() . '</p></div>');
}

// -- Buat / Sinkronisasi Tabel bookings -----------------------
function syncBookingsTable(mysqli $conn): bool
{
    $sql = "CREATE TABLE IF NOT EXISTS bookings (
        id              INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        booking_code    VARCHAR(20) NOT NULL UNIQUE,
        nama            VARCHAR(100) NOT NULL,
        email           VARCHAR(150) NOT NULL,
        telepon         VARCHAR(30) NOT NULL,
        asal            VARCHAR(100) DEFAULT NULL,
        paket           VARCHAR(50) NOT NULL,
        destinasi       VARCHAR(100) NOT NULL,
        tanggal         DATE NOT NULL,
        jumlah_orang    VARCHAR(20) NOT NULL,
        durasi          VARCHAR(20) DEFAULT NULL,
        budget          VARCHAR(30) DEFAULT NULL,
        catatan         TEXT DEFAULT NULL,
        status          ENUM('pending','confirmed','paid','completed','cancelled') NOT NULL DEFAULT 'pending',
        guide_id        INT UNSIGNED DEFAULT NULL,
        catatan_guide   TEXT DEFAULT NULL,
        created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $res = mysqli_query($conn, $sql);
    if ($res) {
        $cols = [];
        $check = mysqli_query($conn, "SHOW COLUMNS FROM bookings");
        if ($check) {
            while ($row = mysqli_fetch_assoc($check)) {
                $cols[] = $row['Field'];
            }
        }
        if (!in_array('guide_id', $cols, true)) {
            mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN guide_id INT UNSIGNED DEFAULT NULL AFTER status");
        }
        if (!in_array('catatan_guide', $cols, true)) {
            mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN catatan_guide TEXT DEFAULT NULL AFTER guide_id");
        }
    }
    return (bool)$res;
}

if (!syncBookingsTable($conn)) {
    die("<div style='color:red; text-align:center;'><h3>Gagal menyiapkan tabel bookings!</h3><p>" . mysqli_error($conn) . '</p></div>');
}

// -- Helper: Generate kode booking unik -----------------------
function generateBookingCode(mysqli $conn): string
{
    do {
        $code = 'TI-' . strtoupper(substr(md5(uniqid('', true)), 0, 8));
        $check = mysqli_query($conn, "SELECT id FROM bookings WHERE booking_code = '$code' LIMIT 1");
    } while ($check && mysqli_num_rows($check) > 0);
    return $code;
}

// -- Proses Form -----------------------------------------------
$pesan = '';

// Tambah Booking
if (isset($_POST['tambah_booking'])) {
    $booking_code = generateBookingCode($conn);
    $nama         = trim($_POST['nama'] ?? '');
    $email        = strtolower(trim($_POST['email'] ?? ''));
    $telepon      = trim($_POST['telepon'] ?? '');
    $asal         = trim($_POST['asal'] ?? '');
    $paket        = trim($_POST['paket'] ?? '');
    $destinasi    = trim($_POST['destinasi'] ?? '');
    $tanggal      = trim($_POST['tanggal'] ?? '');
    $jumlah_orang = trim($_POST['jumlah_orang'] ?? '');
    $durasi       = trim($_POST['durasi'] ?? '');
    $budget       = trim($_POST['budget'] ?? '');
    $catatan      = trim($_POST['catatan'] ?? '');

    if ($nama === '' || $email === '' || $telepon === '' || $paket === '' || $destinasi === '' || $tanggal === '' || $jumlah_orang === '') {
        $pesan = "<div class='msg error'>Field bertanda * wajib diisi!</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "<div class='msg error'>Format email tidak valid!</div>";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO bookings (booking_code, nama, email, telepon, asal, paket, destinasi, tanggal, jumlah_orang, durasi, budget, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssssssssssss', $booking_code, $nama, $email, $telepon, $asal, $paket, $destinasi, $tanggal, $jumlah_orang, $durasi, $budget, $catatan);

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "<div class='msg success'>✅ Booking <b>$booking_code</b> berhasil ditambahkan!</div>";
        } else {
            $pesan = "<div class='msg error'>❌ Gagal: " . mysqli_error($conn) . '</div>';
        }
        mysqli_stmt_close($stmt);
    }
}

// Update Status
if (isset($_POST['update_status'])) {
    $id     = (int) ($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $allowed = ['pending', 'confirmed', 'paid', 'completed', 'cancelled'];

    if ($id > 0 && in_array($status, $allowed, true)) {
        $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'si', $status, $id);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = "<div class='msg success'>✅ Status booking ID <b>#$id</b> diperbarui ke <b>$status</b>.</div>";
        } else {
            $pesan = "<div class='msg error'>❌ Gagal update: " . mysqli_error($conn) . '</div>';
        }
        mysqli_stmt_close($stmt);
    }
}

// Hapus Booking
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if ($id > 0) {
        if (mysqli_query($conn, "DELETE FROM bookings WHERE id = $id")) {
            $pesan = "<div class='msg success'>✅ Booking ID <b>#$id</b> berhasil dihapus.</div>";
        } else {
            $pesan = "<div class='msg error'>❌ Gagal hapus: " . mysqli_error($conn) . '</div>';
        }
    }
}

// Ambil semua data bookings
$semuaBooking = mysqli_query($conn, "SELECT * FROM bookings ORDER BY created_at DESC");
$totalBooking = $semuaBooking ? mysqli_num_rows($semuaBooking) : 0;

// Statistik status
$stats = [];
$statQuery = mysqli_query($conn, "SELECT status, COUNT(*) as jumlah FROM bookings GROUP BY status");
if ($statQuery) {
    while ($row = mysqli_fetch_assoc($statQuery)) {
        $stats[$row['status']] = $row['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking - TravelIndo</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f8; color: #333; }

        /* -- Top Bar -- */
        .topbar { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: #fff; padding: 18px 30px; display: flex; align-items: center; justify-content: space-between; }
        .topbar h1 { font-size: 1.4rem; letter-spacing: .03em; }
        .topbar a { color: #ff6b35; text-decoration: none; font-size: .9rem; font-weight: 600; }
        .topbar a:hover { text-decoration: underline; }

        /* -- Layout -- */
        .container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }

        /* -- Stats -- */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 18px 22px; text-align: center; box-shadow: 0 2px 12px rgba(0,0,0,.07); border-left: 4px solid #e2e8f0; }
        .stat-card.total   { border-color: #4f46e5; }
        .stat-card.pending { border-color: #f59e0b; }
        .stat-card.confirmed { border-color: #3b82f6; }
        .stat-card.paid    { border-color: #10b981; }
        .stat-card.cancelled { border-color: #ef4444; }
        .stat-card .num    { font-size: 2rem; font-weight: 800; color: #1a1a2e; }
        .stat-card .label  { font-size: .78rem; color: #666; text-transform: uppercase; letter-spacing: .07em; margin-top: 4px; }

        /* -- Cards -- */
        .card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.07); padding: 28px; margin-bottom: 28px; }
        .card h2 { font-size: 1.15rem; margin-bottom: 20px; color: #1a1a2e; border-bottom: 2px solid #f0f4f8; padding-bottom: 12px; }

        /* -- Form Grid -- */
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
        textarea { resize: vertical; min-height: 80px; }

        /* -- Buttons -- */
        .btn { padding: 10px 22px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: .9rem; transition: .2s; }
        .btn-primary { background: linear-gradient(135deg, #ff6b35, #ff8c5a); color: #fff; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255,107,53,.4); }
        .btn-sm { padding: 5px 12px; font-size: .78rem; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; }
        .btn-danger { background: #fee2e2; color: #dc2626; }
        .btn-danger:hover { background: #dc2626; color: #fff; }

        /* -- Messages -- */
        .msg { padding: 12px 18px; border-radius: 8px; margin-bottom: 18px; font-size: .9rem; }
        .msg.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .msg.error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* -- Table -- */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #f1f5f9; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #475569; text-transform: uppercase; font-size: .72rem; letter-spacing: .07em; }
        tr:hover td { background: #fafbff; }

        /* -- Status Badge -- */
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
        .badge-pending   { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #dbeafe; color: #1e40af; }
        .badge-paid      { background: #d1fae5; color: #065f46; }
        .badge-completed { background: #ede9fe; color: #5b21b6; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }

        /* -- Update Status inline form -- */
        .inline-form { display: flex; align-items: center; gap: 6px; }
        .inline-form select { padding: 4px 8px; font-size: .78rem; border-radius: 6px; }
        .btn-update { padding: 4px 10px; background: #4f46e5; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: .78rem; font-weight: 700; }

        /* -- Navigation -- */
        .nav-links { display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; }
        .nav-pill { padding: 8px 18px; border-radius: 25px; text-decoration: none; font-size: .85rem; font-weight: 600; transition: .2s; }
        .nav-pill.active, .nav-pill:hover { background: #ff6b35; color: #fff; }
        .nav-pill { background: #fff; color: #555; border: 1.5px solid #e2e8f0; }

        @media(max-width:640px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="topbar">
    <h1>✈️ TravelIndo   Manajemen Booking</h1>
    <a href="db_login.php">← Kembali ke Login</a>
</div>

<div class="container">

    <!-- Navigasi Antar Database -->
    <div class="nav-links">
        <a href="db_login.php" class="nav-pill"> Database Login</a>
        <a href="db_booking.php" class="nav-pill active"> Database Booking</a>
        <a href="db_payment.php" class="nav-pill"> Database Pembayaran</a>
    </div>

    <?= $pesan ?>

    <!-- Statistik -->
    <div class="stats-grid">
        <div class="stat-card total">
            <div class="num"><?= $totalBooking ?></div>
            <div class="label">Total Booking</div>
        </div>
        <div class="stat-card pending">
            <div class="num"><?= $stats['pending'] ?? 0 ?></div>
            <div class="label">Pending</div>
        </div>
        <div class="stat-card confirmed">
            <div class="num"><?= $stats['confirmed'] ?? 0 ?></div>
            <div class="label">Confirmed</div>
        </div>
        <div class="stat-card paid">
            <div class="num"><?= $stats['paid'] ?? 0 ?></div>
            <div class="label">Paid</div>
        </div>
        <div class="stat-card cancelled">
            <div class="num"><?= $stats['cancelled'] ?? 0 ?></div>
            <div class="label">Cancelled</div>
        </div>
    </div>

    <!-- Form Tambah Booking -->
    <div class="card">
        <h2>➕ Tambah Booking Baru</h2>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" placeholder="email@contoh.com" required>
                </div>
                <div class="form-group">
                    <label>Nomor Telepon *</label>
                    <input type="text" name="telepon" placeholder="+62 812-xxxx-xxxx" required>
                </div>
                <div class="form-group">
                    <label>Kota Asal</label>
                    <input type="text" name="asal" placeholder="Jakarta, Surabaya, dll">
                </div>
                <div class="form-group">
                    <label>Paket Wisata *</label>
                    <select name="paket" required>
                        <option value="">-- Pilih Paket --</option>
                        <option>Paket Hemat</option>
                        <option>Paket Standar</option>
                        <option>Paket Premium</option>
                        <option>Paket Luxury</option>
                        <option>Paket Keluarga</option>
                        <option>Paket Grup</option>
                        <option>Paket Honeymoon</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Destinasi *</label>
                    <input type="text" name="destinasi" placeholder="Bromo, Bali, Raja Ampat..." required>
                </div>
                <div class="form-group">
                    <label>Tanggal Keberangkatan *</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label>Jumlah Orang *</label>
                    <select name="jumlah_orang" required>
                        <option value="">-- Pilih --</option>
                        <option>1</option>
                        <option>2</option>
                        <option>3-5</option>
                        <option>6-10</option>
                        <option>10+</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Durasi Perjalanan</label>
                    <select name="durasi">
                        <option value="">-- Pilih Durasi --</option>
                        <option>1D</option>
                        <option>2D1N</option>
                        <option>3D2N</option>
                        <option>4D3N</option>
                        <option>5D4N</option>
                        <option>7D6N</option>
                        <option>10D9N</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estimasi Budget</label>
                    <select name="budget">
                        <option value="">-- Pilih Budget --</option>
                        <option>&lt;2jt</option>
                        <option>2-5jt</option>
                        <option>5-10jt</option>
                        <option>10-20jt</option>
                        <option>&gt;20jt</option>
                    </select>
                </div>
                <div class="form-group full">
                    <label>Catatan Tambahan</label>
                    <textarea name="catatan" placeholder="Permintaan khusus, alergi, preferensi, dll..."></textarea>
                </div>
            </div>
            <br>
            <button type="submit" name="tambah_booking" class="btn btn-primary">✅ Simpan Booking</button>
        </form>
    </div>

    <!-- Tabel Data Booking -->
    <div class="card">
        <h2> Data Booking (<?= $totalBooking ?> record)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Destinasi</th>
                        <th>Paket</th>
                        <th>Tanggal</th>
                        <th>Orang</th>
                        <th>Status</th>
                        <th>Update Status</th>
                        <th>Hapus</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($semuaBooking && mysqli_num_rows($semuaBooking) > 0) {
                    // Reset pointer hasil query
                    mysqli_data_seek($semuaBooking, 0);
                    while ($b = mysqli_fetch_assoc($semuaBooking)) {
                        $badgeClass = 'badge-' . $b['status'];
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($b['id']) . "</td>";
                        echo "<td><b>" . htmlspecialchars($b['booking_code']) . "</b></td>";
                        echo "<td>" . htmlspecialchars($b['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($b['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($b['telepon']) . "</td>";
                        echo "<td>" . htmlspecialchars($b['destinasi']) . "</td>";
                        echo "<td>" . htmlspecialchars($b['paket']) . "</td>";
                        echo "<td>" . htmlspecialchars($b['tanggal']) . "</td>";
                        echo "<td style='text-align:center'>" . htmlspecialchars($b['jumlah_orang']) . "</td>";
                        echo "<td><span class='badge $badgeClass'>" . htmlspecialchars($b['status']) . "</span></td>";
                        echo "<td>
                            <form method='POST' class='inline-form'>
                                <input type='hidden' name='booking_id' value='{$b['id']}'>
                                <select name='status'>
                                    <option value='pending'" . ($b['status']==='pending'?' selected':'') . ">Pending</option>
                                    <option value='confirmed'" . ($b['status']==='confirmed'?' selected':'') . ">Confirmed</option>
                                    <option value='paid'" . ($b['status']==='paid'?' selected':'') . ">Paid</option>
                                    <option value='completed'" . ($b['status']==='completed'?' selected':'') . ">Completed</option>
                                    <option value='cancelled'" . ($b['status']==='cancelled'?' selected':'') . ">Cancelled</option>
                                </select>
                                <button type='submit' name='update_status' class='btn-update'>✔</button>
                            </form>
                        </td>";
                        echo "<td><a href='?hapus={$b['id']}' onclick=\"return confirm('Hapus booking {$b['booking_code']}?')\" class='btn btn-sm btn-danger'>Hapus</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='12' style='text-align:center; color:#999; padding:30px;'>Belum ada data booking.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
