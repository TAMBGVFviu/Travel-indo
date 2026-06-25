<?php
/**
 * TravelIndo - Admin Dashboard
 * Hanya bisa diakses oleh:
 *   1. Pengguna yang sudah login
 *   2. Role = 'admin'
 *   3. Sudah melewati Admin Security Gate (verifikasi kunci rahasia dari .env)
 */

session_start();
require_once __DIR__ . '/db_connect.php';

// -- Proteksi Lapis 1: Wajib login ----------------------------
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.html?redirect=admin_dashboard');
    exit;
}

// -- Proteksi Lapis 2: Wajib role admin -----------------------
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: user_dashboard.php?error=akses_ditolak');
    exit;
}

// -- Proteksi Lapis 3: Wajib sudah verifikasi Admin Gate ------
// Tanpa gate verification → arahkan ke halaman verifikasi kunci rahasia
if (!isset($_SESSION['admin_gate_verified']) || $_SESSION['admin_gate_verified'] !== true) {
    header('Location: admin_gate.php');
    exit;
}

$pdo = getDB();
$adminNama  = htmlspecialchars($_SESSION['user_nama'] ?? 'Admin');
$adminEmail = htmlspecialchars($_SESSION['user_email'] ?? '');
$pesan      = '';

// -- Aksi: Update Role User ------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $uid  = (int)($_POST['user_id'] ?? 0);
    $role = $_POST['role'] ?? '';
    if ($uid > 0 && in_array($role, ['user', 'admin', 'tour_guide'], true)) {
        // Jangan ubah role diri sendiri
        if ($uid === (int)$_SESSION['user_id']) {
            $pesan = '<div class="alert alert-warn"> Anda tidak dapat mengubah role akun Anda sendiri.</div>';
        } else {
            $stmt = $pdo->prepare('UPDATE db_login SET role = ? WHERE id = ?');
            $stmt->execute([$role, $uid]);
            $pesan = "<div class=\"alert alert-success\">✅ Role user ID #{$uid} berhasil diubah menjadi <b>{$role}</b>.</div>";
        }
    }
}

// -- Aksi: Hapus User ------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_user'])) {
    $uid = (int)($_POST['user_id'] ?? 0);
    if ($uid > 0 && $uid !== (int)$_SESSION['user_id']) {
        $pdo->prepare('DELETE FROM db_login WHERE id = ?')->execute([$uid]);
        $pesan = "<div class=\"alert alert-success\">️ User ID #{$uid} berhasil dihapus.</div>";
    } else {
        $pesan = '<div class="alert alert-warn"> Tidak dapat menghapus akun sendiri.</div>';
    }
}

// -- Aksi: Update Status Booking -------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status_booking'])) {
    $bid    = (int)($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $allowed = ['pending','confirmed','paid','completed','cancelled'];
    if ($bid > 0 && in_array($status, $allowed, true)) {
        $pdo->prepare('UPDATE bookings SET status = ? WHERE id = ?')->execute([$status, $bid]);
        $pesan = "<div class=\"alert alert-success\">✅ Status booking #{$bid} diubah menjadi <b>{$status}</b>.</div>";
    }
}

// -- Aksi: Update Guide Booking -------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_guide_booking'])) {
    $bid = (int)($_POST['booking_id'] ?? 0);
    $gid = $_POST['guide_id'] !== '' ? (int)$_POST['guide_id'] : null;
    if ($bid > 0) {
        $stmt = $pdo->prepare('UPDATE bookings SET guide_id = ? WHERE id = ?');
        $stmt->execute([$gid, $bid]);
        if ($gid) {
            $gName = $pdo->query("SELECT nama FROM db_login WHERE id = $gid")->fetchColumn();
            $pesan = "<div class=\"alert alert-success\">✅ Tour guide <b>" . htmlspecialchars($gName ?: 'Guide') . "</b> ditugaskan ke booking #{$bid}.</div>";
        } else {
            $pesan = "<div class=\"alert alert-success\">✅ Penugasan tour guide untuk booking #{$bid} telah dihapus.</div>";
        }
    }
}

// -- Aksi: Hapus Booking ---------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_booking'])) {
    $bid = (int)($_POST['booking_id'] ?? 0);
    if ($bid > 0) {
        $pdo->prepare('DELETE FROM bookings WHERE id = ?')->execute([$bid]);
        $pesan = "<div class=\"alert alert-success\">️ Booking #{$bid} berhasil dihapus.</div>";
    }
}

// -- Ambil Statistik -------------------------------------------
$statUsers    = (int)$pdo->query('SELECT COUNT(*) FROM db_login WHERE role = "user"')->fetchColumn();
$statAdmins   = (int)$pdo->query('SELECT COUNT(*) FROM db_login WHERE role = "admin"')->fetchColumn();
$statBookings = (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
$statPending  = (int)$pdo->query('SELECT COUNT(*) FROM bookings WHERE status = "pending"')->fetchColumn();
$statPaid     = (int)$pdo->query('SELECT COUNT(*) FROM bookings WHERE status = "paid"')->fetchColumn();
$statComplete = (int)$pdo->query('SELECT COUNT(*) FROM bookings WHERE status = "completed"')->fetchColumn();

// Cek tabel transactions
$hasTransactions = false;
try {
    $pdo->query('SELECT 1 FROM transactions LIMIT 1');
    $hasTransactions = true;
} catch (Exception $e) {}

$statRevenue = 0;
if ($hasTransactions) {
    // Coba deteksi nama kolom jumlah yang mungkin berbeda-beda
    try {
        $cols = $pdo->query('SHOW COLUMNS FROM transactions')->fetchAll(PDO::FETCH_COLUMN, 0);
        $amountCol = null;
        foreach (['jumlah', 'amount', 'total', 'harga', 'nominal'] as $candidate) {
            if (in_array($candidate, $cols, true)) {
                $amountCol = $candidate;
                break;
            }
        }
        if ($amountCol) {
            $rev = $pdo->query('SELECT SUM(' . $amountCol . ') FROM transactions WHERE status = "success"')->fetchColumn();
            $statRevenue = (int)($rev ?? 0);
        }
    } catch (Exception $e) {
        // Tabel transactions ada tapi struktur berbeda - abaikan
        $hasTransactions = false;
    }
}

// -- Ambil Data Users ------------------------------------------
$users = $pdo->query('SELECT id, nama, email, telepon, role, last_login, created_at FROM db_login ORDER BY created_at DESC')->fetchAll();
$tourGuides = $pdo->query("SELECT id, nama, email FROM db_login WHERE role = 'tour_guide' ORDER BY nama ASC")->fetchAll();

// -- Ambil Data Bookings ---------------------------------------
$bookings = $pdo->query('SELECT * FROM bookings ORDER BY created_at DESC LIMIT 100')->fetchAll();

// -- Ambil Data Transactions -----------------------------------
$transactions = [];
if ($hasTransactions) {
    try {
        $transactions = $pdo->query('SELECT * FROM transactions ORDER BY created_at DESC LIMIT 50')->fetchAll();
    } catch (Exception $e) {
        $hasTransactions = false;
    }
}

// Tab aktif
$tab = $_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TravelIndo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --sidebar-w: 260px;
            --bg: #0f1117;
            --surface: #1a1d27;
            --surface2: #22263a;
            --border: rgba(255,255,255,.08);
            --accent: #ff6b35;
            --accent2: #f7c59f;
            --success: #10b981;
            --warn: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --purple: #8b5cf6;
            --text: #e2e8f0;
            --text2: #94a3b8;
            --radius: 12px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* -- Sidebar -- */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform .3s;
        }
        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo .logo-badge {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 1.25rem; font-weight: 800;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .logo-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; -webkit-text-fill-color: white;
        }
        .admin-badge {
            margin-top: 10px;
            display: inline-block; padding: 3px 10px;
            background: rgba(255,107,53,.15);
            border: 1px solid rgba(255,107,53,.3);
            border-radius: 20px;
            font-size: .72rem; font-weight: 700;
            color: var(--accent); letter-spacing: .08em;
            text-transform: uppercase;
        }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: .65rem; font-weight: 700; color: var(--text2);
            text-transform: uppercase; letter-spacing: .1em;
            padding: 16px 10px 6px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; border-radius: 10px;
            color: var(--text2); text-decoration: none;
            font-size: .88rem; font-weight: 500;
            transition: all .2s; cursor: pointer; margin-bottom: 2px;
        }
        .nav-item:hover { background: rgba(255,255,255,.05); color: var(--text); }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(255,107,53,.15), rgba(247,197,159,.08));
            color: var(--accent);
            border: 1px solid rgba(255,107,53,.2);
        }
        .nav-item .icon { width: 20px; text-align: center; font-size: 1rem; }
        .nav-item .badge-count {
            margin-left: auto; padding: 2px 8px;
            background: var(--accent); color: white;
            border-radius: 20px; font-size: .7rem; font-weight: 700;
        }

        .sidebar-footer {
            padding: 16px; border-top: 1px solid var(--border);
        }
        .user-info-sidebar {
            display: flex; align-items: center; gap: 10px;
            padding: 10px;
        }
        .avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1rem; color: white; flex-shrink: 0;
        }
        .user-info-text { flex: 1; min-width: 0; }
        .user-info-text .name { font-weight: 600; font-size: .88rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-info-text .role-chip {
            font-size: .7rem; color: var(--accent); font-weight: 600;
        }
        .logout-btn {
            display: block; width: 100%; padding: 9px;
            background: rgba(239,68,68,.12); color: #ef4444;
            border: 1px solid rgba(239,68,68,.2); border-radius: 8px;
            text-align: center; font-weight: 600; font-size: .82rem;
            cursor: pointer; transition: .2s; text-decoration: none;
            margin-top: 8px;
        }
        .logout-btn:hover { background: rgba(239,68,68,.25); }

        /* -- Main Content -- */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1; display: flex; flex-direction: column;
            min-height: 100vh;
        }

        /* -- Top Bar -- */
        .topbar {
            padding: 16px 28px; background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 90;
        }
        .topbar-title { font-size: 1.1rem; font-weight: 700; }
        .topbar-sub { font-size: .8rem; color: var(--text2); margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .current-time { font-size: .82rem; color: var(--text2); }
        .view-site-btn {
            padding: 7px 16px; background: var(--accent);
            color: white; border-radius: 8px;
            font-size: .82rem; font-weight: 600;
            text-decoration: none; transition: .2s;
        }
        .view-site-btn:hover { opacity: .85; }

        /* -- Page Content -- */
        .content { padding: 28px; flex: 1; }
        .tab-section { display: none; }
        .tab-section.active { display: block; }

        /* -- Alerts -- */
        .alert {
            padding: 12px 18px; border-radius: 10px;
            margin-bottom: 20px; font-size: .9rem; font-weight: 500;
        }
        .alert-success { background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.3); color: #6ee7b7; }
        .alert-warn    { background: rgba(245,158,11,.12); border: 1px solid rgba(245,158,11,.3); color: #fcd34d; }
        .alert-danger  { background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.3); color: #fca5a5; }

        /* -- Stats Grid -- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px; margin-bottom: 28px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            position: relative; overflow: hidden;
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
        }
        .stat-card.orange::before { background: linear-gradient(90deg, var(--accent), var(--accent2)); }
        .stat-card.green::before  { background: var(--success); }
        .stat-card.blue::before   { background: var(--info); }
        .stat-card.purple::before { background: var(--purple); }
        .stat-card.yellow::before { background: var(--warn); }
        .stat-card.red::before    { background: var(--danger); }

        .stat-icon { font-size: 1.8rem; margin-bottom: 10px; }
        .stat-num  { font-size: 2.2rem; font-weight: 800; line-height: 1; }
        .stat-label{ font-size: .78rem; color: var(--text2); margin-top: 6px; text-transform: uppercase; letter-spacing: .07em; }
        .stat-sub  { font-size: .75rem; color: var(--text2); margin-top: 4px; }

        /* -- Section Header -- */
        .section-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px;
        }
        .section-title { font-size: 1.05rem; font-weight: 700; }
        .section-sub   { font-size: .8rem; color: var(--text2); margin-top: 2px; }

        /* -- Cards -- */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px; margin-bottom: 24px;
        }

        /* -- Tables -- */
        .table-wrap { overflow-x: auto; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        thead th {
            background: var(--surface2);
            padding: 12px 14px; text-align: left;
            font-size: .72rem; font-weight: 700;
            color: var(--text2); text-transform: uppercase;
            letter-spacing: .07em; white-space: nowrap;
        }
        thead th:first-child { border-radius: 8px 0 0 0; }
        thead th:last-child  { border-radius: 0 8px 0 0; }
        tbody td {
            padding: 11px 14px; border-bottom: 1px solid var(--border);
            vertical-align: middle; white-space: nowrap; color: var(--text);
        }
        tbody tr:hover td { background: rgba(255,255,255,.02); }
        tbody tr:last-child td { border-bottom: none; }

        /* -- Badges -- */
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 20px; font-size: .7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .05em;
        }
        .badge-admin     { background: rgba(255,107,53,.15); color: var(--accent); border: 1px solid rgba(255,107,53,.3); }
        .badge-user      { background: rgba(59,130,246,.12); color: #93c5fd; border: 1px solid rgba(59,130,246,.25); }
        .badge-pending   { background: rgba(245,158,11,.12); color: #fcd34d; border: 1px solid rgba(245,158,11,.25); }
        .badge-confirmed { background: rgba(59,130,246,.12); color: #93c5fd; border: 1px solid rgba(59,130,246,.25); }
        .badge-paid      { background: rgba(16,185,129,.12); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }
        .badge-completed { background: rgba(139,92,246,.12); color: #c4b5fd; border: 1px solid rgba(139,92,246,.25); }
        .badge-cancelled { background: rgba(239,68,68,.1); color: #fca5a5; border: 1px solid rgba(239,68,68,.2); }
        .badge-success   { background: rgba(16,185,129,.12); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }

        /* -- Buttons -- */
        .btn {
            padding: 7px 16px; border: none; border-radius: 8px;
            cursor: pointer; font-weight: 600; font-size: .82rem;
            transition: all .2s; display: inline-flex; align-items: center; gap: 5px;
            font-family: inherit;
        }
        .btn-primary { background: linear-gradient(135deg, var(--accent), #ff8c5a); color: white; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 15px rgba(255,107,53,.4); }
        .btn-danger { background: rgba(239,68,68,.12); color: #fca5a5; border: 1px solid rgba(239,68,68,.2); }
        .btn-danger:hover { background: var(--danger); color: white; }
        .btn-info   { background: rgba(59,130,246,.12); color: #93c5fd; border: 1px solid rgba(59,130,246,.25); }
        .btn-success{ background: rgba(16,185,129,.12); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }
        .btn-update { padding: 5px 10px; background: var(--purple); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: .75rem; font-weight: 700; font-family: inherit; }
        .btn-sm { padding: 4px 10px; font-size: .75rem; }

        /* -- Forms -- */
        .inline-form { display: flex; align-items: center; gap: 6px; }
        select.sm-select {
            padding: 5px 8px; background: var(--surface2);
            color: var(--text); border: 1px solid var(--border);
            border-radius: 6px; font-size: .78rem; font-family: inherit;
        }

        /* -- Perm List (fitur admin vs user) -- */
        .perm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .perm-card {
            border-radius: 12px; padding: 22px;
            border: 1px solid var(--border);
        }
        .perm-card.admin-card {
            background: linear-gradient(135deg, rgba(255,107,53,.08), rgba(247,197,159,.04));
            border-color: rgba(255,107,53,.25);
        }
        .perm-card.user-card {
            background: linear-gradient(135deg, rgba(59,130,246,.08), rgba(59,130,246,.03));
            border-color: rgba(59,130,246,.2);
        }
        .perm-card h3 {
            font-size: 1rem; font-weight: 700; margin-bottom: 6px;
            display: flex; align-items: center; gap: 8px;
        }
        .perm-card h3 .chip {
            font-size: .7rem; padding: 2px 8px;
            border-radius: 20px; font-weight: 700;
        }
        .admin-card .chip { background: rgba(255,107,53,.2); color: var(--accent); }
        .user-card  .chip { background: rgba(59,130,246,.2); color: #93c5fd; }
        .perm-list { list-style: none; margin-top: 14px; }
        .perm-list li {
            padding: 7px 0; border-bottom: 1px solid var(--border);
            font-size: .84rem; display: flex; align-items: center; gap: 8px;
        }
        .perm-list li:last-child { border-bottom: none; }
        .perm-list li .dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .admin-card .dot { background: var(--accent); }
        .user-card  .dot { background: #93c5fd; }
        .perm-list li .restricted { color: var(--text2); text-decoration: line-through; }

        /* -- Quick Actions -- */
        .quick-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 28px; }
        .quick-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 12px; padding: 18px 20px;
            text-decoration: none; color: var(--text);
            transition: all .2s; display: flex; align-items: center; gap: 14px;
            cursor: pointer;
        }
        .quick-card:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,53,.15);
        }
        .quick-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; flex-shrink: 0;
        }
        .qi-orange { background: rgba(255,107,53,.15); }
        .qi-blue   { background: rgba(59,130,246,.15); }
        .qi-green  { background: rgba(16,185,129,.15); }
        .qi-purple { background: rgba(139,92,246,.15); }
        .quick-info .label { font-weight: 600; font-size: .88rem; }
        .quick-info .sub   { font-size: .75rem; color: var(--text2); margin-top: 2px; }

        /* -- Recent Activity -- */
        .activity-list { list-style: none; }
        .activity-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 0; border-bottom: 1px solid var(--border);
        }
        .activity-item:last-child { border-bottom: none; }
        .act-dot {
            width: 10px; height: 10px; border-radius: 50%;
            flex-shrink: 0;
        }
        .act-info { flex: 1; }
        .act-info .act-text { font-size: .85rem; }
        .act-info .act-time { font-size: .75rem; color: var(--text2); margin-top: 2px; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .perm-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- -- Sidebar -- -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-badge">
            <div class="logo-icon">✈</div>
            TravelIndo
        </div>
        <div><span class="admin-badge">⚙ Admin Panel</span></div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <a class="nav-item <?= $tab==='dashboard'?'active':'' ?>" href="?tab=dashboard">
            <span class="icon">📊</span> Dashboard
        </a>

        <div class="nav-section-label">Manajemen</div>
        <a class="nav-item <?= $tab==='users'?'active':'' ?>" href="?tab=users">
            <span class="icon">👥</span> Kelola Users
            <span class="badge-count"><?= $statUsers + $statAdmins ?></span>
        </a>
        <a class="nav-item <?= $tab==='bookings'?'active':'' ?>" href="?tab=bookings">
            <span class="icon">📋</span> Kelola Booking
            <span class="badge-count"><?= $statBookings ?></span>
        </a>
        <?php if ($hasTransactions): ?>
        <a class="nav-item <?= $tab==='payments'?'active':'' ?>" href="?tab=payments">
            <span class="icon">💳</span> Kelola Pembayaran
        </a>
        <?php endif; ?>

        <div class="nav-section-label">Informasi</div>
        <a class="nav-item <?= $tab==='permissions'?'active':'' ?>" href="?tab=permissions">
            <span class="icon">🔐</span> Hak Akses
        </a>

        <div class="nav-section-label">Database Tools</div>
        <a class="nav-item" href="db_login.php" target="_blank">
            <span class="icon">🗃️</span> DB Login
        </a>
        <a class="nav-item" href="db_booking.php" target="_blank">
            <span class="icon">🗃️</span> DB Booking
        </a>
        <a class="nav-item" href="db_payment.php" target="_blank">
            <span class="icon">🗃️</span> DB Payment
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info-sidebar">
            <div class="avatar"><?= strtoupper(mb_substr($adminNama, 0, 1)) ?></div>
            <div class="user-info-text">
                <div class="name"><?= $adminNama ?></div>
                <div class="role-chip">⚙ Administrator</div>
            </div>
        </div>
        <a class="logout-btn" href="admin_logout.php"
           onclick="return confirm('Yakin ingin logout?')"> Logout</a>
    </div>
</aside>

<!-- -- Main -- -->
<main class="main">
    <!-- Top Bar -->
    <div class="topbar">
        <div>
            <div class="topbar-title">
                <?php
                $tabTitles = [
                    'dashboard'   => ' Dashboard Admin',
                    'users'       => ' Manajemen Users',
                    'bookings'    => ' Manajemen Booking',
                    'payments'    => ' Data Pembayaran',
                    'permissions' => ' Hak Akses',
                ];
                echo $tabTitles[$tab] ?? 'Dashboard';
                ?>
            </div>
            <div class="topbar-sub">Selamat datang, <?= $adminNama ?>   <?= date('l, d F Y') ?></div>
        </div>
        <div class="topbar-right">
            <span class="current-time" id="clock"></span>
            <a class="view-site-btn" href="index.php" target="_blank"> Lihat Website</a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <?= $pesan ?>

        <!-- ═══════════════════ DASHBOARD TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='dashboard'?'active':'' ?>">

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card orange">
                    <div class="stat-icon"></div>
                    <div class="stat-num"><?= $statUsers ?></div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-sub"><?= $statAdmins ?> administrator</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon"></div>
                    <div class="stat-num"><?= $statBookings ?></div>
                    <div class="stat-label">Total Booking</div>
                    <div class="stat-sub"><?= $statPending ?> menunggu konfirmasi</div>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-num"><?= $statPending ?></div>
                    <div class="stat-label">Pending</div>
                    <div class="stat-sub">Perlu tindakan segera</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">✅</div>
                    <div class="stat-num"><?= $statPaid ?></div>
                    <div class="stat-label">Lunas</div>
                    <div class="stat-sub"><?= $statComplete ?> selesai</div>
                </div>
                <?php if ($hasTransactions): ?>
                <div class="stat-card purple">
                    <div class="stat-icon">💰</div>
                    <div class="stat-num" style="font-size:1.4rem"><?= formatRupiah($statRevenue) ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-sub">Transaksi berhasil</div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <h3 style="margin-bottom:14px; font-size:.95rem; color:var(--text2); text-transform:uppercase; letter-spacing:.07em;">⚡ Akses Cepat</h3>
            <div class="quick-grid">
                <a class="quick-card" href="?tab=users">
                    <div class="quick-icon qi-orange">👥</div>
                    <div class="quick-info">
                        <div class="label">Kelola Users</div>
                        <div class="sub">Atur role & hapus akun</div>
                    </div>
                </a>
                <a class="quick-card" href="?tab=bookings">
                    <div class="quick-icon qi-blue">📋</div>
                    <div class="quick-info">
                        <div class="label">Update Booking</div>
                        <div class="sub">Konfirmasi & ubah status</div>
                    </div>
                </a>
                <a class="quick-card" href="?tab=permissions">
                    <div class="quick-icon qi-green">🔐</div>
                    <div class="quick-info">
                        <div class="label">Hak Akses</div>
                        <div class="sub">Lihat pembagian fitur</div>
                    </div>
                </a>
                <a class="quick-card" href="db_booking.php" target="_blank">
                    <div class="quick-icon qi-purple">🗃️</div>
                    <div class="quick-info">
                        <div class="label">Database Tools</div>
                        <div class="sub">Akses phpMyAdmin tools</div>
                    </div>
                </a>
            </div>

            <!-- Manajemen Tersedia -->
            <div class="card" style="margin-bottom:24px">
                <div class="section-header">
                    <div>
                        <div class="section-title">⚙️ Manajemen yang Dapat Dikelola</div>
                        <div class="section-sub">Semua modul yang bisa dikontrol oleh Administrator</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px">
                    <!-- Users -->
                    <div style="background:var(--surface2);border:1px solid var(--border);border-left:4px solid var(--accent);border-radius:12px;padding:18px 20px">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                            <div style="width:38px;height:38px;border-radius:10px;background:rgba(255,107,53,.15);display:flex;align-items:center;justify-content:center;font-size:1.2rem">👥</div>
                            <div>
                                <div style="font-weight:700;font-size:.92rem">Manajemen User</div>
                                <div style="font-size:.75rem;color:var(--text2)">Kelola seluruh akun pengguna</div>
                            </div>
                        </div>
                        <ul style="list-style:none;display:flex;flex-direction:column;gap:6px">
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Lihat daftar semua user & admin</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Ubah role: user → admin atau sebaliknya</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Hapus akun user yang tidak aktif</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Lihat riwayat login terakhir user</li>
                        </ul>
                        <a href="?tab=users" style="display:inline-block;margin-top:12px;font-size:.78rem;color:var(--accent);font-weight:600;text-decoration:none">→ Buka Kelola Users</a>
                    </div>
                    <!-- Booking -->
                    <div style="background:var(--surface2);border:1px solid var(--border);border-left:4px solid var(--info);border-radius:12px;padding:18px 20px">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                            <div style="width:38px;height:38px;border-radius:10px;background:rgba(59,130,246,.15);display:flex;align-items:center;justify-content:center;font-size:1.2rem">📋</div>
                            <div>
                                <div style="font-weight:700;font-size:.92rem">Manajemen Booking</div>
                                <div style="font-size:.75rem;color:var(--text2)">Kelola pemesanan wisata</div>
                            </div>
                        </div>
                        <ul style="list-style:none;display:flex;flex-direction:column;gap:6px">
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--info);font-size:.7rem">●</span> Lihat semua booking dari seluruh user</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--info);font-size:.7rem">●</span> Update status: pending → confirmed → paid</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--info);font-size:.7rem">●</span> Tandai booking selesai (completed)</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--info);font-size:.7rem">●</span> Batalkan atau hapus booking manapun</li>
                        </ul>
                        <a href="?tab=bookings" style="display:inline-block;margin-top:12px;font-size:.78rem;color:var(--info);font-weight:600;text-decoration:none">→ Buka Kelola Booking</a>
                    </div>
                    <!-- Pembayaran -->
                    <div style="background:var(--surface2);border:1px solid var(--border);border-left:4px solid var(--success);border-radius:12px;padding:18px 20px">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                            <div style="width:38px;height:38px;border-radius:10px;background:rgba(16,185,129,.15);display:flex;align-items:center;justify-content:center;font-size:1.2rem">💳</div>
                            <div>
                                <div style="font-weight:700;font-size:.92rem">Manajemen Pembayaran</div>
                                <div style="font-size:.75rem;color:var(--text2)">Monitoring transaksi keuangan</div>
                            </div>
                        </div>
                        <ul style="list-style:none;display:flex;flex-direction:column;gap:6px">
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Lihat semua transaksi pembayaran</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Update status: unpaid → dp_paid → lunas</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Input transaksi pembayaran baru</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--success);font-size:.7rem">●</span> Lihat total pendapatan & statistik</li>
                        </ul>
                        <a href="db_payment.php" target="_blank" style="display:inline-block;margin-top:12px;font-size:.78rem;color:var(--success);font-weight:600;text-decoration:none">→ Buka DB Pembayaran</a>
                    </div>
                    <!-- Database -->
                    <div style="background:var(--surface2);border:1px solid var(--border);border-left:4px solid var(--purple);border-radius:12px;padding:18px 20px">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                            <div style="width:38px;height:38px;border-radius:10px;background:rgba(139,92,246,.15);display:flex;align-items:center;justify-content:center;font-size:1.2rem">🗃️</div>
                            <div>
                                <div style="font-weight:700;font-size:.92rem">Database Tools</div>
                                <div style="font-size:.75rem;color:var(--text2)">Akses langsung ke tabel MySQL</div>
                            </div>
                        </div>
                        <ul style="list-style:none;display:flex;flex-direction:column;gap:6px">
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--purple);font-size:.7rem">●</span> DB Login — tabel akun & sesi user</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--purple);font-size:.7rem">●</span> DB Booking — tabel data pemesanan</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--purple);font-size:.7rem">●</span> DB Payment — tabel transaksi keuangan</li>
                            <li style="font-size:.82rem;display:flex;align-items:center;gap:8px"><span style="color:var(--purple);font-size:.7rem">●</span> Input, edit, hapus data langsung</li>
                        </ul>
                        <a href="db_booking.php" target="_blank" style="display:inline-block;margin-top:12px;font-size:.78rem;color:var(--purple);font-weight:600;text-decoration:none">→ Buka Database Tools</a>
                    </div>
                </div>
            </div>

            <!-- Booking terbaru -->
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title"> Booking Terbaru</div>
                        <div class="section-sub">5 booking terakhir masuk</div>
                    </div>
                    <a class="btn btn-info btn-sm" href="?tab=bookings">Lihat Semua →</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Destinasi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $recent = array_slice($bookings, 0, 5);
                        if ($recent):
                            foreach ($recent as $b):
                        ?>
                            <tr>
                                <td><b><?= htmlspecialchars($b['booking_code']) ?></b></td>
                                <td><?= htmlspecialchars($b['nama']) ?></td>
                                <td><?= htmlspecialchars($b['destinasi']) ?></td>
                                <td><?= htmlspecialchars($b['tanggal']) ?></td>
                                <td><span class="badge badge-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--text2);padding:20px">Belum ada booking.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══════════════════ USERS TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='users'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title">👥 Daftar Semua Pengguna</div>
                        <div class="section-sub">Kelola role, lihat aktivitas, hapus akun</div>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px">
                        <span id="live-status" style="font-size:.75rem;font-weight:600;color:var(--text2)">⟳ Menunggu...</span>
                        <button onclick="refreshUserTable()" style="padding:5px 12px;border:1.5px solid var(--border);border-radius:8px;background:var(--surface2);color:var(--text);font-size:.78rem;cursor:pointer;font-weight:600;transition:.2s" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">🔄 Refresh</button>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Role</th>
                                <th>Login Terakhir</th>
                                <th>Daftar</th>
                                <th>Ubah Role</th>
                                <th>Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="users-tbody">
                        <?php if ($users): foreach ($users as $u): ?>
                            <tr>
                                <td><?= (int)$u['id'] ?></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div class="avatar" style="width:30px;height:30px;font-size:.8rem;">
                                            <?= strtoupper(mb_substr($u['nama'] ?: $u['email'], 0, 1)) ?>
                                        </div>
                                        <?= htmlspecialchars($u['nama'] ?: '-') ?>
                                        <?php if ((int)$u['id'] === (int)$_SESSION['user_id']): ?>
                                            <span style="font-size:.7rem;color:var(--accent)">(Anda)</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['telepon'] ?: '-') ?></td>
                                <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                                <td style="color:var(--text2);font-size:.8rem">
                                    <?= $u['last_login'] ? date('d/m/y H:i', strtotime($u['last_login'])) : '-' ?>
                                </td>
                                <td style="color:var(--text2);font-size:.8rem">
                                    <?= date('d/m/y', strtotime($u['created_at'])) ?>
                                </td>
                                <td>
                                    <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                                    <form method="POST" class="inline-form">
                                        <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                        <select name="role" class="sm-select" onchange="this.form.submit()">
                                            <option value="user"  <?= $u['role']==='user' ?'selected':'' ?>>user</option>
                                            <option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>admin</option>
                                            <option value="tour_guide" <?= $u['role']==='tour_guide'?'selected':'' ?>>tour guide</option>
                                        </select>
                                        <input type="hidden" name="update_role" value="1">
                                    </form>
                                    <?php else: ?>
                                        <span style="font-size:.78rem;color:var(--text2)">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                                    <form method="POST" onsubmit="return confirm('Hapus user <?= htmlspecialchars(addslashes($u['email'])) ?>?')">
                                        <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                        <button type="submit" name="hapus_user" class="btn btn-danger btn-sm">️ Hapus</button>
                                    </form>
                                    <?php else: ?>
                                        <span style="font-size:.78rem;color:var(--text2)">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="9" style="text-align:center;color:var(--text2);padding:20px">Tidak ada user.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══════════════════ BOOKINGS TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='bookings'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title"> Manajemen Semua Booking</div>
                        <div class="section-sub">Update status, hapus, konfirmasi booking</div>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode</th>
                                <th>Nama / Email</th>
                                <th>Destinasi</th>
                                <th>Paket</th>
                                <th>Tgl Berangkat</th>
                                <th>Orang</th>
                                <th>Status</th>
                                <th>Update Status</th>
                                <th>Pemandu Wisata (Guide)</th>
                                <th>Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($bookings): foreach ($bookings as $b): ?>
                            <tr>
                                <td><?= (int)$b['id'] ?></td>
                                <td>
                                    <b style="color:var(--accent)"><?= htmlspecialchars($b['booking_code']) ?></b>
                                    <?php if (!empty($b['catatan_guide'])): ?>
                                        <div style="font-size: 0.72rem; color: #10b981; max-width: 150px; white-space: normal; margin-top: 4px;" title="Laporan Guide">
                                            📝 <i><?= htmlspecialchars($b['catatan_guide']) ?></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($b['nama']) ?>
                                    <div style="font-size: 0.72rem; color: var(--text2)"><?= htmlspecialchars($b['email']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($b['destinasi']) ?></td>
                                <td><?= htmlspecialchars($b['paket']) ?></td>
                                <td><?= htmlspecialchars($b['tanggal']) ?></td>
                                <td style="text-align:center"><?= htmlspecialchars($b['jumlah_orang']) ?></td>
                                <td><span class="badge badge-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                                <td>
                                    <form method="POST" class="inline-form">
                                        <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                                        <select name="status" class="sm-select" onchange="this.form.submit()">
                                            <?php foreach(['pending','confirmed','paid','completed','cancelled'] as $s): ?>
                                            <option value="<?= $s ?>" <?= $b['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="update_status_booking" value="1">
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" class="inline-form">
                                        <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                                        <select name="guide_id" class="sm-select" onchange="this.form.submit()">
                                            <option value="">-- Pilih Guide --</option>
                                            <?php foreach($tourGuides as $tg): ?>
                                            <option value="<?= $tg['id'] ?>" <?= (int)$b['guide_id'] === (int)$tg['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($tg['nama'] ?: strstr($tg['email'], '@', true)) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="update_guide_booking" value="1">
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Hapus booking <?= htmlspecialchars($b['booking_code']) ?>?')">
                                        <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                                        <button type="submit" name="hapus_booking" class="btn btn-danger btn-sm">️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="11" style="text-align:center;color:var(--text2);padding:20px">Belum ada booking.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══════════════════ PAYMENTS TAB ═══════════════════ -->
        <?php if ($hasTransactions): ?>
        <div class="tab-section <?= $tab==='payments'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title"> Data Semua Transaksi Pembayaran</div>
                        <div class="section-sub">Monitoring pembayaran seluruh pelanggan</div>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode Booking</th>
                                <th>Nama</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($transactions): foreach ($transactions as $t): ?>
                            <tr>
                                <td><?= (int)$t['id'] ?></td>
                                <td><b style="color:var(--accent)"><?= htmlspecialchars($t['booking_code'] ?? '-') ?></b></td>
                                <td><?= htmlspecialchars($t['nama'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($t['metode_pembayaran'] ?? $t['metode'] ?? '-') ?></td>
                                <td style="color:var(--success);font-weight:700"><?= formatRupiah((int)($t['jumlah'] ?? 0)) ?></td>
                                <td>
                                    <span class="badge badge-<?= isset($t['status']) && $t['status']==='success'?'success':'pending' ?>">
                                        <?= htmlspecialchars($t['status'] ?? '-') ?>
                                    </span>
                                </td>
                                <td style="color:var(--text2);font-size:.8rem">
                                    <?= isset($t['created_at']) ? date('d/m/y H:i', strtotime($t['created_at'])) : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="7" style="text-align:center;color:var(--text2);padding:20px">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ═══════════════════ PERMISSIONS TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='permissions'?'active':'' ?>">
            <div class="card" style="margin-bottom:24px">
                <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:6px"> Pembagian Hak Akses Fitur</h2>
                <p style="color:var(--text2);font-size:.85rem;margin-bottom:22px">
                    Tabel ini menjelaskan perbedaan kemampuan antara role <b style="color:var(--accent)">Admin</b> dan <b style="color:#93c5fd">User</b> di sistem TravelIndo.
                </p>
                <div class="perm-grid">
                    <!-- ADMIN -->
                    <div class="perm-card admin-card">
                        <h3>⚙️ Administrator <span class="chip">ADMIN</span></h3>
                        <p style="font-size:.8rem;color:var(--text2)">Kontrol penuh atas seluruh sistem</p>
                        <ul class="perm-list">
                            <li><span class="dot"></span> Lihat semua data booking (seluruh user)</li>
                            <li><span class="dot"></span> Update status booking (pending → confirmed → paid → completed → cancelled)</li>
                            <li><span class="dot"></span> Hapus booking manapun</li>
                            <li><span class="dot"></span> Lihat semua transaksi pembayaran</li>
                            <li><span class="dot"></span> Kelola daftar user (lihat semua akun)</li>
                            <li><span class="dot"></span> Ubah role user (user ↔ admin)</li>
                            <li><span class="dot"></span> Hapus akun user</li>
                            <li><span class="dot"></span> Akses Admin Dashboard (halaman ini)</li>
                            <li><span class="dot"></span> Akses database tools (db_login, db_booking, db_payment)</li>
                            <li><span class="dot"></span> Statistik & laporan keseluruhan</li>
                        </ul>
                    </div>

                    <!-- USER -->
                    <div class="perm-card user-card">
                        <h3> Pelanggan <span class="chip">USER</span></h3>
                        <p style="font-size:.8rem;color:var(--text2)">Akses terbatas ke data pribadi</p>
                        <ul class="perm-list">
                            <li><span class="dot"></span> Lihat booking milik sendiri</li>
                            <li><span class="dot"></span> Buat booking baru</li>
                            <li><span class="dot"></span> Batalkan booking sendiri (status: pending)</li>
                            <li><span class="dot"></span> Lihat status & riwayat perjalanan sendiri</li>
                            <li><span class="dot"></span> Edit profil pribadi (nama, telepon)</li>
                            <li><span class="dot"></span> Lihat & cetak invoice pembayaran sendiri</li>
                            <li><span class="dot" style="background:rgba(239,68,68,.5)"></span> <span class="restricted">Akses data booking user lain</span></li>
                            <li><span class="dot" style="background:rgba(239,68,68,.5)"></span> <span class="restricted">Update/hapus booking orang lain</span></li>
                            <li><span class="dot" style="background:rgba(239,68,68,.5)"></span> <span class="restricted">Akses Admin Dashboard</span></li>
                            <li><span class="dot" style="background:rgba(239,68,68,.5)"></span> <span class="restricted">Kelola / hapus user lain</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tabel perbandingan detail -->
            <div class="card">
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:18px"> Tabel Perbandingan Fitur</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:50%">Fitur</th>
                                <th style="text-align:center;width:25%"> User</th>
                                <th style="text-align:center;width:25%">⚙️ Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $features = [
                            ['Login & Register akun',                      '✅', '✅'],
                            ['Akses website utama (beranda, galeri, blog)', '✅', '✅'],
                            ['Isi form booking wisata',                     '✅', '✅'],
                            ['Lihat status booking milik sendiri',          '✅', '✅'],
                            ['Batalkan booking sendiri (pending)',          '✅', '✅'],
                            ['Edit profil (nama & telepon)',                '✅', '✅'],
                            ['Lihat invoice pembayaran sendiri',            '✅', '✅'],
                            ['Lihat SEMUA booking semua user',              '❌', '✅'],
                            ['Update status booking (confirm/paid/dll)',    '❌', '✅'],
                            ['Hapus booking manapun',                      '❌', '✅'],
                            ['Lihat semua data pembayaran',                 '❌', '✅'],
                            ['Kelola daftar user (lihat semua akun)',       '❌', '✅'],
                            ['Ubah role user (user ↔ admin)',               '❌', '✅'],
                            ['Hapus akun user lain',                       '❌', '✅'],
                            ['Akses Admin Dashboard',                      '❌', '✅'],
                            ['Akses Database Tools (db_login, dll)',        '❌', '✅'],
                            ['Laporan & statistik keseluruhan',             '❌', '✅'],
                        ];
                        foreach ($features as [$feat, $user, $admin]):
                        ?>
                            <tr>
                                <td><?= $feat ?></td>
                                <td style="text-align:center;font-size:1.1rem"><?= $user ?></td>
                                <td style="text-align:center;font-size:1.1rem"><?= $admin ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /content -->
</main>

<script>
// ── Clock ────────────────────────────────────────────────
function updateClock() {
    const now = new Date();
    document.getElementById('clock').textContent =
        now.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
updateClock();
setInterval(updateClock, 1000);

// ── Live User Table Auto-Refresh ─────────────────────────
// Setiap 15 detik, ambil data terbaru dari API dan perbarui
// kolom last_login di tabel tanpa reload halaman penuh.
const USER_REFRESH_INTERVAL = 15000; // 15 detik
let refreshTimer = null;

function formatRole(role) {
    if (role === 'admin') {
        return '<span class="badge" style="background:rgba(255,107,53,.15);color:var(--accent);border:1px solid rgba(255,107,53,.3)">admin</span>';
    } else if (role === 'tour_guide') {
        return '<span class="badge" style="background:rgba(16,185,129,.15);color:var(--success);border:1px solid rgba(16,185,129,.3)">tour guide</span>';
    }
    return '<span class="badge" style="background:rgba(59,130,246,.1);color:var(--info);border:1px solid rgba(59,130,246,.25)">user</span>';
}

function setLiveStatus(text, color) {
    const el = document.getElementById('live-status');
    if (el) { el.textContent = text; el.style.color = color; }
}

async function refreshUserTable() {
    try {
        setLiveStatus('⟳ Memperbarui...', 'var(--warn)');
        const resp = await fetch('api_users_live.php', { cache: 'no-store' });
        if (!resp.ok) throw new Error('HTTP ' + resp.status);
        const data = await resp.json();
        if (!data.success) throw new Error(data.message || 'Gagal');

        const tbody = document.getElementById('users-tbody');
        if (!tbody) return;

        const currentAdminId = <?= (int)$_SESSION['user_id'] ?>;

        tbody.innerHTML = data.users.map((u, i) => {
            const isYou = (parseInt(u.id) === currentAdminId);
            const youLabel = isYou ? ' <span style="font-size:.7rem;color:var(--accent)">(Anda)</span>' : '';
            const nama = u.nama || '-';
            const initial = (nama !== '-' ? nama : u.email).toUpperCase().charAt(0);
            const canDelete = !isYou;

            return `<tr>
                <td>${u.id}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px">
                        <div class="avatar" style="width:30px;height:30px;font-size:.8rem;">${initial}</div>
                        ${escHtml(nama)}${youLabel}
                    </div>
                </td>
                <td>${escHtml(u.email)}</td>
                <td>${escHtml(u.telepon || '-')}</td>
                <td>${formatRole(u.role)}</td>
                <td style="color:var(--text2);font-size:.8rem">
                    ${u.last_login_fmt === '-'
                        ? '<span style="color:var(--text2)">-</span>'
                        : `<span style="color:var(--info)">${u.last_login_fmt}</span>`
                    }
                </td>
                <td style="color:var(--text2);font-size:.8rem">${u.created_at_fmt}</td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="user_id" value="${u.id}">
                        <select name="role" style="padding:4px 8px;border-radius:6px;font-size:.78rem;border:1.5px solid var(--border);background:var(--surface2);color:var(--text);" onchange="this.form.submit()" ${isYou ? 'disabled title="Tidak bisa ubah role sendiri"' : ''}>
                            <option value="user" ${u.role==='user'?'selected':''}>user</option>
                            <option value="admin" ${u.role==='admin'?'selected':''}>admin</option>
                            <option value="tour_guide" ${u.role==='tour_guide'?'selected':''}>tour guide</option>
                        </select>
                        <input type="hidden" name="update_role" value="1">
                    </form>
                </td>
                <td>
                    ${canDelete
                        ? `<form method="POST" onsubmit="return confirm('Hapus user ${escHtml(u.email)}?')" style="display:inline">
                                <input type="hidden" name="user_id" value="${u.id}">
                                <button type="submit" name="hapus_user" class="btn btn-danger" style="padding:4px 10px;font-size:.75rem">Hapus</button>
                           </form>`
                        : '<span style="font-size:.75rem;color:var(--text2)">-</span>'
                    }
                </td>
            </tr>`;
        }).join('');

        setLiveStatus('● Live · diperbarui ' + data.generated_at, 'var(--success)');
    } catch (err) {
        setLiveStatus('⚠ Gagal refresh: ' + err.message, 'var(--danger)');
        console.warn('refreshUserTable error:', err);
    }
}

function escHtml(str) {
    return String(str)
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;');
}

// Jalankan refresh pertama saat halaman tab users aktif
document.addEventListener('DOMContentLoaded', () => {
    const currentTab = new URLSearchParams(window.location.search).get('tab') || 'dashboard';
    if (currentTab === 'users') {
        refreshUserTable();
        refreshTimer = setInterval(refreshUserTable, USER_REFRESH_INTERVAL);
    }
});
</script>
</body>
</html>
