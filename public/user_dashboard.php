<?php
/**
 * TravelIndo — User Dashboard
 * Hanya bisa diakses oleh pengguna yang sudah login (role: user / admin)
 */

session_start();
require_once __DIR__ . '/db_connect.php';

// ── Proteksi: Wajib login ─────────────────────────────────────
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php?redirect=user_dashboard');
    exit;
}

// Jika admin, redirect ke admin dashboard
if (($_SESSION['user_role'] ?? '') === 'admin') {
    header('Location: admin_dashboard.php');
    exit;
}

$pdo       = getDB();
$userId    = (int)$_SESSION['user_id'];
$userNama  = htmlspecialchars($_SESSION['user_nama'] ?? 'User');

// ── Helper: Format angka ke Rupiah ───────────────────────────
function formatRupiah(int $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
$userEmail = htmlspecialchars($_SESSION['user_email'] ?? '');
$userRole  = $_SESSION['user_role'] ?? 'user';
$pesan     = '';

// ── Pesan dari redirect ───────────────────────────────────────
$errorMsg = $_GET['error'] ?? '';
if ($errorMsg === 'akses_ditolak') {
    $pesan = '<div class="alert alert-danger">🚫 Hanya admin yang bisa membuka dashboard.</div>';
}

// ── Aksi: Batalkan Booking ────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batalkan_booking'])) {
    $bid = (int)($_POST['booking_id'] ?? 0);
    if ($bid > 0) {
        // Pastikan booking milik user ini dan masih pending
        $check = $pdo->prepare('SELECT id, status, email FROM bookings WHERE id = ? LIMIT 1');
        $check->execute([$bid]);
        $bdata = $check->fetch();

        if ($bdata && $bdata['email'] === $_SESSION['user_email'] && $bdata['status'] === 'pending') {
            $pdo->prepare('UPDATE bookings SET status = "cancelled" WHERE id = ?')->execute([$bid]);
            $pesan = "<div class=\"alert alert-success\">✅ Booking #{$bid} berhasil dibatalkan.</div>";
        } elseif ($bdata && $bdata['status'] !== 'pending') {
            $pesan = "<div class=\"alert alert-warn\">⚠️ Booking ini tidak bisa dibatalkan karena status sudah <b>{$bdata['status']}</b>.</div>";
        } else {
            $pesan = '<div class="alert alert-danger">❌ Pembatalan gagal: booking tidak ditemukan atau bukan milik Anda.</div>';
        }
    }
}

// ── Aksi: Update Profil ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $namaBaru   = trim($_POST['nama'] ?? '');
    $teleponBaru = trim($_POST['telepon'] ?? '');
    if ($namaBaru !== '') {
        $stmt = $pdo->prepare('UPDATE db_login SET nama = ?, telepon = ? WHERE id = ?');
        $stmt->execute([$namaBaru, $teleponBaru ?: null, $userId]);
        $_SESSION['user_nama'] = $namaBaru;
        $userNama = htmlspecialchars($namaBaru);
        $pesan = '<div class="alert alert-success">✅ Profil berhasil diperbarui.</div>';
    } else {
        $pesan = '<div class="alert alert-warn">⚠️ Nama tidak boleh kosong.</div>';
    }
}

// ── Ambil data user ───────────────────────────────────────────
$userData = $pdo->prepare('SELECT * FROM db_login WHERE id = ? LIMIT 1');
$userData->execute([$userId]);
$user = $userData->fetch();

// ── Ambil booking milik user ini ──────────────────────────────
$stmtBooking = $pdo->prepare(
    'SELECT * FROM bookings WHERE email = ? ORDER BY created_at DESC'
);
$stmtBooking->execute([$_SESSION['user_email']]);
$myBookings = $stmtBooking->fetchAll();

$totalMyBooking    = count($myBookings);
$myPending         = count(array_filter($myBookings, fn($b) => $b['status'] === 'pending'));
$myPaid            = count(array_filter($myBookings, fn($b) => $b['status'] === 'paid'));
$myCompleted       = count(array_filter($myBookings, fn($b) => $b['status'] === 'completed'));
$myCancelled       = count(array_filter($myBookings, fn($b) => $b['status'] === 'cancelled'));

// ── Cek tabel transactions ────────────────────────────────────
$hasTransactions = false;
try {
    $pdo->query('SELECT 1 FROM transactions LIMIT 1');
    $hasTransactions = true;
} catch (Exception $e) {}

$myTransactions = [];
if ($hasTransactions) {
    // JOIN ke bookings karena tabel transactions tidak punya kolom email
    $stmtTrx = $pdo->prepare(
        'SELECT t.*, b.booking_code, b.destinasi, b.paket
         FROM transactions t
         INNER JOIN bookings b ON t.booking_id = b.id
         WHERE b.email = ?
         ORDER BY t.created_at DESC'
    );
    $stmtTrx->execute([$_SESSION['user_email']]);
    $myTransactions = $stmtTrx->fetchAll();
}

$tab = $_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — TravelIndo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --sidebar-w: 250px;
            --bg: #f8faff;
            --surface: #ffffff;
            --surface2: #f1f5f9;
            --border: rgba(0,0,0,.08);
            --accent: #ff6b35;
            --accent2: #f7c59f;
            --success: #10b981;
            --warn: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --purple: #8b5cf6;
            --text: #1e293b;
            --text2: #64748b;
            --radius: 12px;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0;
            z-index: 100; box-shadow: 2px 0 20px rgba(0,0,0,.04);
        }
        .sidebar-logo {
            padding: 22px 20px 18px;
            border-bottom: 1px solid var(--border);
        }
        .logo-badge {
            display: flex; align-items: center; gap: 10px;
            font-size: 1.2rem; font-weight: 800; color: var(--accent);
        }
        .logo-icon {
            width: 34px; height: 34px; border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: white;
        }
        .user-badge {
            margin-top: 8px;
            display: inline-block; padding: 3px 10px;
            background: rgba(59,130,246,.1); border: 1px solid rgba(59,130,246,.25);
            border-radius: 20px; font-size: .7rem; font-weight: 700;
            color: #3b82f6; letter-spacing: .07em; text-transform: uppercase;
        }

        .sidebar-nav { flex: 1; padding: 14px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: .63rem; font-weight: 700; color: var(--text2);
            text-transform: uppercase; letter-spacing: .1em;
            padding: 14px 10px 6px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 11px;
            padding: 9px 13px; border-radius: 9px;
            color: var(--text2); text-decoration: none;
            font-size: .87rem; font-weight: 500;
            transition: all .2s; margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--surface2); color: var(--text); }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(255,107,53,.1), rgba(247,197,159,.06));
            color: var(--accent); border: 1px solid rgba(255,107,53,.2);
            font-weight: 600;
        }
        .nav-item .icon { width: 20px; text-align: center; }
        .nav-item .badge-count {
            margin-left: auto; padding: 2px 8px;
            background: var(--accent); color: white;
            border-radius: 20px; font-size: .68rem; font-weight: 700;
        }

        .sidebar-footer {
            padding: 14px; border-top: 1px solid var(--border);
        }
        .user-info-sidebar {
            display: flex; align-items: center; gap: 10px; padding: 8px;
        }
        .avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .95rem; color: white; flex-shrink: 0;
        }
        .user-info-text .name { font-weight: 600; font-size: .86rem; }
        .user-info-text .role-chip { font-size: .7rem; color: #3b82f6; }
        .logout-btn {
            display: block; width: 100%; padding: 8px;
            background: rgba(239,68,68,.07); color: var(--danger);
            border: 1px solid rgba(239,68,68,.15); border-radius: 8px;
            text-align: center; font-weight: 600; font-size: .8rem;
            cursor: pointer; transition: .2s; text-decoration: none;
            margin-top: 8px;
        }
        .logout-btn:hover { background: rgba(239,68,68,.15); }

        /* ── Main ── */
        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }

        /* ── Top Bar ── */
        .topbar {
            padding: 14px 28px; background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 90;
            box-shadow: 0 1px 8px rgba(0,0,0,.04);
        }
        .topbar-title { font-size: 1rem; font-weight: 700; }
        .topbar-sub   { font-size: .78rem; color: var(--text2); margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .new-booking-btn {
            padding: 8px 18px;
            background: linear-gradient(135deg, var(--accent), #ff8c5a);
            color: white; border-radius: 8px; font-size: .83rem;
            font-weight: 600; text-decoration: none; transition: .2s;
        }
        .new-booking-btn:hover { opacity: .88; transform: translateY(-1px); }

        /* ── Content ── */
        .content { padding: 26px; flex: 1; }
        .tab-section { display: none; }
        .tab-section.active { display: block; }

        /* ── Alerts ── */
        .alert {
            padding: 12px 18px; border-radius: 10px;
            margin-bottom: 18px; font-size: .88rem; font-weight: 500;
        }
        .alert-success { background: rgba(16,185,129,.08); border: 1px solid rgba(16,185,129,.25); color: #065f46; }
        .alert-warn    { background: rgba(245,158,11,.08); border: 1px solid rgba(245,158,11,.25); color: #92400e; }
        .alert-danger  { background: rgba(239,68,68,.08); border: 1px solid rgba(239,68,68,.2); color: #991b1b; }

        /* ── Stats ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px; margin-bottom: 26px;
        }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 18px 20px;
            position: relative; overflow: hidden; transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,.08); }
        .stat-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
        }
        .stat-card.orange::before { background: linear-gradient(90deg, #ff6b35, #f7c59f); }
        .stat-card.blue::before   { background: #3b82f6; }
        .stat-card.green::before  { background: #10b981; }
        .stat-card.purple::before { background: #8b5cf6; }
        .stat-card.red::before    { background: #ef4444; }
        .stat-icon  { font-size: 1.6rem; margin-bottom: 8px; }
        .stat-num   { font-size: 2rem; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-label { font-size: .75rem; color: var(--text2); margin-top: 5px; text-transform: uppercase; letter-spacing: .06em; }

        /* ── Card ── */
        .card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 22px; margin-bottom: 22px;
        }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .section-title  { font-size: 1rem; font-weight: 700; }
        .section-sub    { font-size: .78rem; color: var(--text2); margin-top: 2px; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        thead th {
            background: var(--surface2); padding: 11px 13px;
            text-align: left; font-size: .7rem; font-weight: 700;
            color: var(--text2); text-transform: uppercase; letter-spacing: .06em;
            white-space: nowrap;
        }
        tbody td {
            padding: 11px 13px; border-bottom: 1px solid var(--border);
            color: var(--text); vertical-align: middle; white-space: nowrap;
        }
        tbody tr:hover td { background: rgba(255,107,53,.02); }
        tbody tr:last-child td { border-bottom: none; }

        /* ── Badges ── */
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 20px; font-size: .69rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .05em;
        }
        .badge-pending   { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #dbeafe; color: #1e40af; }
        .badge-paid      { background: #d1fae5; color: #065f46; }
        .badge-completed { background: #ede9fe; color: #5b21b6; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }

        /* ── Buttons ── */
        .btn {
            padding: 7px 14px; border: none; border-radius: 8px;
            cursor: pointer; font-weight: 600; font-size: .8rem;
            transition: all .2s; font-family: inherit;
        }
        .btn-danger {
            background: rgba(239,68,68,.08); color: var(--danger);
            border: 1px solid rgba(239,68,68,.2);
        }
        .btn-danger:hover { background: var(--danger); color: white; }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #ff8c5a);
            color: white;
        }
        .btn-primary:hover { opacity: .88; }

        /* ── Profile Form ── */
        .profile-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group   { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1/-1; }
        label         { font-size: .8rem; font-weight: 600; color: var(--text2); }
        input, select, textarea {
            padding: 9px 14px; border: 1.5px solid #e2e8f0;
            border-radius: 8px; font-family: inherit; font-size: .88rem;
            transition: border-color .2s; width: 100%;
            background: var(--surface); color: var(--text);
        }
        input:focus, select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(255,107,53,.1); }

        /* ── Access Info Box ── */
        .access-info {
            background: var(--surface2); border-radius: 12px;
            padding: 20px; margin-bottom: 20px;
        }
        .access-info h4 { font-size: .88rem; font-weight: 700; margin-bottom: 12px; }
        .access-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 8px 0; border-bottom: 1px solid var(--border);
            font-size: .83rem;
        }
        .access-row:last-child { border-bottom: none; }
        .access-row .feature { color: var(--text); }
        .check-yes { color: var(--success); font-weight: 700; }
        .check-no  { color: var(--danger); }

        /* ── Empty State ── */
        .empty-state {
            text-align: center; padding: 48px 20px; color: var(--text2);
        }
        .empty-state .emoji { font-size: 3rem; margin-bottom: 12px; }
        .empty-state p { font-size: .9rem; margin-bottom: 16px; }

        @media (max-width: 860px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .profile-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- ── Sidebar ── -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-badge">
            <div class="logo-icon">✈</div>
            TravelIndo
        </div>
        <div><span class="user-badge">👤 Pelanggan</span></div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu</div>
        <a class="nav-item <?= $tab==='dashboard'?'active':'' ?>" href="?tab=dashboard">
            <span class="icon">🏠</span> Beranda Saya
        </a>

        <div class="nav-section-label">Perjalanan Saya</div>
        <a class="nav-item <?= $tab==='bookings'?'active':'' ?>" href="?tab=bookings">
            <span class="icon">📋</span> Booking Saya
            <?php if ($myPending > 0): ?>
            <span class="badge-count"><?= $myPending ?></span>
            <?php endif; ?>
        </a>
        <?php if ($hasTransactions && $myTransactions): ?>
        <a class="nav-item <?= $tab==='payments'?'active':'' ?>" href="?tab=payments">
            <span class="icon">💳</span> Pembayaran
        </a>
        <?php endif; ?>

        <div class="nav-section-label">Akun Saya</div>
        <a class="nav-item <?= $tab==='profil'?'active':'' ?>" href="?tab=profil">
            <span class="icon">⚙️</span> Edit Profil
        </a>
        <a class="nav-item <?= $tab==='akses'?'active':'' ?>" href="?tab=akses">
            <span class="icon">🔐</span> Info Hak Akses
        </a>

        <div class="nav-section-label">Halaman</div>
        <a class="nav-item" href="index.php">
            <span class="icon">🌐</span> Kembali ke Website
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info-sidebar">
            <div class="avatar"><?= strtoupper(mb_substr($userNama, 0, 1)) ?></div>
            <div class="user-info-text">
                <div class="name"><?= $userNama ?></div>
                <div class="role-chip">👤 Pelanggan</div>
            </div>
        </div>
        <a class="logout-btn" href="#" onclick="doLogout(event)">
            🚪 Logout
        </a>
    </div>
</aside>

<script>
function doLogout(e) {
    e.preventDefault();
    if (!confirm('Yakin ingin logout?')) return;
    window.location.href = 'logout.php';
}
</script>

<!-- ── Main ── -->
<main class="main">
    <div class="topbar">
        <div>
            <div class="topbar-title">
                <?php
                $tabTitles = [
                    'dashboard' => '🏠 Dashboard Saya',
                    'bookings'  => '📋 Booking Saya',
                    'payments'  => '💳 Pembayaran Saya',
                    'profil'    => '⚙️ Edit Profil',
                    'akses'     => '🔐 Info Hak Akses',
                ];
                echo $tabTitles[$tab] ?? 'Dashboard';
                ?>
            </div>
            <div class="topbar-sub">
                Halo <?= $userNama ?> · <?= date('d F Y') ?>
            </div>
        </div>
        <div class="topbar-right">
            <a class="new-booking-btn" href="index.php">✈ Booking Baru</a>
        </div>
    </div>

    <div class="content">
        <?= $pesan ?>

        <!-- ═══════════════════ DASHBOARD ═══════════════════ -->
        <div class="tab-section <?= $tab==='dashboard'?'active':'' ?>">

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card orange">
                    <div class="stat-icon">📋</div>
                    <div class="stat-num"><?= $totalMyBooking ?></div>
                    <div class="stat-label">Total Booking</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-num"><?= $myPending ?></div>
                    <div class="stat-label">Menunggu</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">✅</div>
                    <div class="stat-num"><?= $myPaid ?></div>
                    <div class="stat-label">Lunas</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-num"><?= $myCompleted ?></div>
                    <div class="stat-label">Selesai</div>
                </div>
                <div class="stat-card red">
                    <div class="stat-icon">❌</div>
                    <div class="stat-num"><?= $myCancelled ?></div>
                    <div class="stat-label">Dibatalkan</div>
                </div>
            </div>

            <!-- Sambutan -->
            <div class="card" style="background:linear-gradient(135deg,#ff6b35,#f7931a);color:white;border:none;margin-bottom:22px">
                <div style="display:flex;align-items:center;gap:18px">
                    <div style="font-size:3rem">✈️</div>
                    <div>
                        <div style="font-size:1.2rem;font-weight:800">Selamat datang, <?= $userNama ?>!</div>
                        <div style="font-size:.88rem;opacity:.9;margin-top:4px">
                            Lihat dan kelola perjalanan wisata Anda di sini.
                            <?php if ($myPending > 0): ?>
                            Anda memiliki <b><?= $myPending ?></b> booking yang menunggu konfirmasi.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking terbaru saya -->
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title">📋 Booking Terbaru Saya</div>
                        <div class="section-sub">3 booking terakhir Anda</div>
                    </div>
                    <a href="?tab=bookings" style="font-size:.82rem;color:var(--accent);font-weight:600;text-decoration:none">Lihat semua →</a>
                </div>
                <?php $recentBookings = array_slice($myBookings, 0, 3); ?>
                <?php if ($recentBookings): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Destinasi</th>
                                <th>Paket</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recentBookings as $b): ?>
                            <tr>
                                <td><b style="color:var(--accent)"><?= htmlspecialchars($b['booking_code']) ?></b></td>
                                <td><?= htmlspecialchars($b['destinasi']) ?></td>
                                <td><?= htmlspecialchars($b['paket']) ?></td>
                                <td><?= htmlspecialchars($b['tanggal']) ?></td>
                                <td><span class="badge badge-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="emoji">✈️</div>
                    <p>Anda belum memiliki booking wisata.</p>
                    <a href="index.php" class="btn btn-primary">Mulai Booking Sekarang</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ═══════════════════ BOOKINGS ═══════════════════ -->
        <div class="tab-section <?= $tab==='bookings'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title">📋 Semua Booking Saya</div>
                        <div class="section-sub">Hanya menampilkan booking atas nama akun Anda</div>
                    </div>
                </div>
                <?php if ($myBookings): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode Booking</th>
                                <th>Destinasi</th>
                                <th>Paket</th>
                                <th>Tanggal</th>
                                <th>Orang</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($myBookings as $i => $b): ?>
                            <tr>
                                <td style="color:var(--text2)"><?= $i+1 ?></td>
                                <td><b style="color:var(--accent)"><?= htmlspecialchars($b['booking_code']) ?></b></td>
                                <td><?= htmlspecialchars($b['destinasi']) ?></td>
                                <td><?= htmlspecialchars($b['paket']) ?></td>
                                <td><?= htmlspecialchars($b['tanggal']) ?></td>
                                <td style="text-align:center"><?= htmlspecialchars($b['jumlah_orang']) ?></td>
                                <td><span class="badge badge-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                                <td>
                                    <?php if ($b['status'] === 'pending'): ?>
                                    <form method="POST" onsubmit="return confirm('Yakin batalkan booking <?= htmlspecialchars($b['booking_code']) ?>?')">
                                        <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                                        <button type="submit" name="batalkan_booking" class="btn btn-danger">
                                            ❌ Batalkan
                                        </button>
                                    </form>
                                    <?php elseif ($b['status'] === 'cancelled'): ?>
                                        <span style="font-size:.78rem;color:var(--text2)">Dibatalkan</span>
                                    <?php else: ?>
                                        <span style="font-size:.78rem;color:var(--text2)">Tidak bisa dibatalkan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="emoji">📋</div>
                    <p>Anda belum memiliki booking.</p>
                    <a href="index.php" class="btn btn-primary">✈ Booking Sekarang</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ═══════════════════ PAYMENTS ═══════════════════ -->
        <div class="tab-section <?= $tab==='payments'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title">💳 Riwayat Pembayaran Saya</div>
                        <div class="section-sub">Hanya menampilkan transaksi atas nama akun Anda</div>
                    </div>
                </div>
                <?php if ($myTransactions): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode Booking</th>
                                <th>Destinasi / Paket</th>
                                <th>Metode</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Tgl Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($myTransactions as $i => $t): ?>
                            <?php
                                $pmIkon = [
                                    'transfer_bank' => '🏦',
                                    'ewallet'       => '📱',
                                    'credit_card'   => '💳',
                                    'qris'          => '📲',
                                    'cash'          => '💵',
                                ];
                                $ps = $t['payment_status'] ?? 'unpaid';
                                $psBadge = match($ps) {
                                    'fully_paid' => 'badge-paid',
                                    'dp_paid'    => 'badge-confirmed',
                                    'refunded'   => 'badge-completed',
                                    default      => 'badge-pending',
                                };
                                $psLabel = match($ps) {
                                    'fully_paid' => '✅ Lunas',
                                    'dp_paid'    => '🟡 DP Dibayar',
                                    'refunded'   => '↩️ Refund',
                                    default      => '⏳ Belum Bayar',
                                };
                            ?>
                            <tr>
                                <td style="color:var(--text2)"><?= $i+1 ?></td>
                                <td><b style="color:var(--accent);font-family:monospace;font-size:.82rem"><?= htmlspecialchars($t['booking_code'] ?? '-') ?></b></td>
                                <td style="font-size:.83rem">
                                    <?= htmlspecialchars($t['destinasi'] ?? '-') ?><br>
                                    <span style="color:var(--text2);font-size:.75rem"><?= htmlspecialchars($t['paket'] ?? '-') ?></span>
                                </td>
                                <td><?= ($pmIkon[$t['payment_method'] ?? ''] ?? '💳') . ' ' . htmlspecialchars(str_replace('_',' ', $t['payment_method'] ?? '-')) ?></td>
                                <td style="font-weight:700;color:var(--success)"><?= formatRupiah((int)($t['amount'] ?? 0)) ?></td>
                                <td><span class="badge <?= $psBadge ?>"><?= $psLabel ?></span></td>
                                <td style="color:var(--text2);font-size:.8rem">
                                    <?= $t['paid_at'] ? date('d/m/y H:i', strtotime($t['paid_at'])) : '<span style="color:#ccc">—</span>' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="emoji">💳</div>
                    <p>Belum ada riwayat pembayaran.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ═══════════════════ PROFIL ═══════════════════ -->
        <div class="tab-section <?= $tab==='profil'?'active':'' ?>">
            <div class="card">
                <div style="display:flex;align-items:center;gap:18px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border)">
                    <div class="avatar" style="width:60px;height:60px;font-size:1.5rem">
                        <?= strtoupper(mb_substr($userNama, 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-size:1.1rem;font-weight:700"><?= $userNama ?></div>
                        <div style="font-size:.83rem;color:var(--text2)"><?= $userEmail ?></div>
                        <span class="badge" style="background:rgba(59,130,246,.1);color:#3b82f6;border:1px solid rgba(59,130,246,.25);margin-top:6px">
                            👤 Pelanggan
                        </span>
                    </div>
                </div>

                <h4 style="font-size:.9rem;font-weight:700;margin-bottom:18px">✏️ Edit Informasi Profil</h4>
                <form method="POST">
                    <div class="profile-grid">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama"
                                   value="<?= htmlspecialchars($user['nama'] ?? '') ?>"
                                   placeholder="Nama lengkap Anda">
                        </div>
                        <div class="form-group">
                            <label>Email (tidak bisa diubah)</label>
                            <input type="email" value="<?= $userEmail ?>" disabled
                                   style="opacity:.6;cursor:not-allowed">
                        </div>
                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="text" name="telepon"
                                   value="<?= htmlspecialchars($user['telepon'] ?? '') ?>"
                                   placeholder="+62 812-xxxx-xxxx">
                        </div>
                        <div class="form-group">
                            <label>Role Akun</label>
                            <input type="text" value="Pelanggan (User)" disabled
                                   style="opacity:.6;cursor:not-allowed">
                        </div>
                    </div>
                    <br>
                    <button type="submit" name="update_profil" class="btn btn-primary">
                        💾 Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Info tambahan -->
            <div class="card" style="background:linear-gradient(135deg,rgba(245,158,11,.04),rgba(245,158,11,.01))">
                <h4 style="font-size:.88rem;font-weight:700;margin-bottom:12px;color:var(--warn)">⚠️ Catatan Keamanan</h4>
                <p style="font-size:.83rem;color:var(--text2);line-height:1.7">
                    Email Anda tidak dapat diubah sendiri. Jika perlu mengganti email, silakan hubungi admin.
                    Password hanya bisa diatur ulang oleh Admin. Untuk keamanan, jangan bagikan akun Anda ke orang lain.
                </p>
            </div>
        </div>

        <!-- ═══════════════════ INFO AKSES ═══════════════════ -->
        <div class="tab-section <?= $tab==='akses'?'active':'' ?>">
            <div class="card">
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:6px">🔐 Hak Akses Anda sebagai <span style="color:#3b82f6">User / Pelanggan</span></h3>
                <p style="font-size:.83rem;color:var(--text2);margin-bottom:20px">
                    Berikut adalah daftar fitur yang bisa dan tidak bisa Anda akses.
                </p>
                <div class="access-info">
                    <h4>✅ Yang Bisa Anda Lakukan</h4>
                    <?php
                    $canDo = [
                        'Login dan logout dari akun Anda',
                        'Melihat dan mengedit profil pribadi (nama, telepon)',
                        'Mengajukan / membuat booking wisata baru',
                        'Melihat daftar booking milik Anda sendiri',
                        'Membatalkan booking yang masih berstatus "pending"',
                        'Melihat riwayat pembayaran Anda sendiri',
                        'Menjelajahi website TravelIndo (beranda, galeri, blog)',
                    ];
                    foreach ($canDo as $item):
                    ?>
                    <div class="access-row">
                        <span class="feature"><?= $item ?></span>
                        <span class="check-yes">✅ Bisa</span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="access-info" style="background:rgb(254,242,242);border:1px solid rgba(239,68,68,.15)">
                    <h4 style="color:var(--danger)">🚫 Yang Tidak Bisa Anda Lakukan</h4>
                    <?php
                    $cantDo = [
                        'Melihat data booking milik user lain',
                        'Mengubah status booking (confirmed, paid, dll)',
                        'Menghapus booking (selain membatalkan milik sendiri)',
                        'Melihat data pembayaran user lain',
                        'Mengelola daftar akun user',
                        'Mengubah role user (user ↔ admin)',
                        'Menghapus akun user lain',
                        'Mengakses Admin Dashboard',
                        'Mengakses Database Tools',
                    ];
                    foreach ($cantDo as $item):
                    ?>
                    <div class="access-row">
                        <span class="feature" style="color:var(--text2)"><?= $item ?></span>
                        <span class="check-no">❌ Tidak</span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top:4px;padding:16px;background:rgba(59,130,246,.06);border-radius:10px;font-size:.83rem;color:var(--text2);border:1px solid rgba(59,130,246,.15)">
                    💡 <b>Ingin lebih banyak akses?</b> Hubungi administrator untuk mengubah role akun Anda menjadi Admin.
                </div>
            </div>
        </div>

    </div>
</main>

</body>
</html>
