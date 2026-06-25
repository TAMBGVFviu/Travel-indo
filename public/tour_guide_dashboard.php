<?php
/**
 * TravelIndo - Tour Guide Dashboard
 * Hanya bisa diakses oleh:
 *   1. Pengguna yang sudah login
 *   2. Role = 'tour_guide'
 */

session_start();
require_once __DIR__ . '/db_connect.php';

// -- Proteksi Lapis 1: Wajib login ----------------------------
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.html?redirect=tour_guide_dashboard');
    exit;
}

// -- Proteksi Lapis 2: Wajib role tour_guide ------------------
if (($_SESSION['user_role'] ?? '') !== 'tour_guide') {
    if (($_SESSION['user_role'] ?? '') === 'admin') {
        header('Location: admin_dashboard.php');
    } else {
        header('Location: user_dashboard.php?error=akses_ditolak');
    }
    exit;
}

$pdo = getDB();
$guideId    = (int)$_SESSION['user_id'];
$guideNama  = htmlspecialchars($_SESSION['user_nama'] ?? 'Guide');
$guideEmail = htmlspecialchars($_SESSION['user_email'] ?? '');
$pesan      = '';
if (isset($_SESSION['flash_message'])) {
    $pesan = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
}

// -- Aksi: Selesaikan Tour & Isi Laporan -------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selesaikan_tour'])) {
    $bid    = (int)($_POST['booking_id'] ?? 0);
    $laporan = trim($_POST['laporan'] ?? '');

    if ($bid > 0) {
        // Pastikan booking ini memang ditugaskan ke guide ini
        $check = $pdo->prepare('SELECT id FROM bookings WHERE id = ? AND guide_id = ? LIMIT 1');
        $check->execute([$bid, $guideId]);
        if ($check->fetch()) {
            $stmt = $pdo->prepare('UPDATE bookings SET status = "completed", catatan_guide = ? WHERE id = ?');
            $stmt->execute([$laporan !== '' ? $laporan : 'Tour selesai dilaksanakan.', $bid]);
            $pesan = "<div class=\"alert alert-success\">✅ Perjalanan #{$bid} berhasil ditandai <b>Selesai (Completed)</b> dan laporan telah disimpan.</div>";
        } else {
            $pesan = '<div class="alert alert-danger">❌ Akses ditolak: Anda tidak ditugaskan untuk memandu tour ini.</div>';
        }
    }
}

// -- Aksi: Klaim Tugas Tour (Self-Assignment) --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['klaim_tour'])) {
    $bid = (int)($_POST['booking_id'] ?? 0);
    if ($bid > 0) {
        // Pastikan tour belum memiliki guide dan statusnya confirmed/paid
        $check = $pdo->prepare('SELECT id, status, guide_id FROM bookings WHERE id = ? LIMIT 1');
        $check->execute([$bid]);
        $bdata = $check->fetch();

        if ($bdata && $bdata['guide_id'] === null && in_array($bdata['status'], ['confirmed', 'paid'], true)) {
            $stmt = $pdo->prepare('UPDATE bookings SET guide_id = ? WHERE id = ?');
            $stmt->execute([$guideId, $bid]);
            $_SESSION['flash_message'] = "<div class=\"alert alert-success\">🗺️ Anda berhasil mengklaim tour #{$bid}. Selamat memandu perjalanan ini!</div>";
            header('Location: tour_guide_dashboard.php?tab=schedule');
            exit;
        } else {
            $pesan = '<div class="alert alert-danger">❌ Klaim gagal: Tour mungkin sudah diambil oleh guide lain atau status belum dikonfirmasi.</div>';
        }
    }
}

// -- Aksi: Update Profil ---------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $namaBaru    = trim($_POST['nama'] ?? '');
    $teleponBaru = trim($_POST['telepon'] ?? '');
    if ($namaBaru !== '') {
        $stmt = $pdo->prepare('UPDATE db_login SET nama = ?, telepon = ? WHERE id = ?');
        $stmt->execute([$namaBaru, $teleponBaru ?: null, $guideId]);
        $_SESSION['user_nama'] = $namaBaru;
        $guideNama = htmlspecialchars($namaBaru);
        $pesan = '<div class="alert alert-success">✅ Profil Anda berhasil diperbarui.</div>';
    } else {
        $pesan = '<div class="alert alert-warn"> Nama pemandu tidak boleh kosong.</div>';
    }
}

// -- Ambil Data Profil Guide -------------------------------------
$userData = $pdo->prepare('SELECT * FROM db_login WHERE id = ? LIMIT 1');
$userData->execute([$guideId]);
$guideUser = $userData->fetch();

// -- Ambil Tugas Tour Guide ini ----------------------------------
$assignedTours = $pdo->prepare(
    'SELECT * FROM bookings WHERE guide_id = ? ORDER BY tanggal ASC'
);
$assignedTours->execute([$guideId]);
$myTours = $assignedTours->fetchAll();

$totalMyTours = count($myTours);
$upcomingTours = count(array_filter($myTours, fn($t) => in_array($t['status'], ['confirmed', 'paid'], true)));
$completedTours = count(array_filter($myTours, fn($t) => $t['status'] === 'completed'));

// -- Ambil Tugas Tour yang Tersedia (Belum Ada Guide) -----------
$availableTours = $pdo->query(
    'SELECT * FROM bookings WHERE guide_id IS NULL AND status IN ("confirmed", "paid") ORDER BY tanggal ASC'
)->fetchAll();

// -- Ambil Daftar Rekan Kerja (Tour Guides & Admin) -------------
$team = $pdo->query(
    'SELECT nama, email, telepon, role, last_login FROM db_login WHERE role IN ("admin", "tour_guide") ORDER BY role ASC, nama ASC'
)->fetchAll();

$tab = $_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Guide Dashboard - TravelIndo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --sidebar-w: 260px;
            --bg: #090f19;
            --surface: #131a26;
            --surface2: #1c2738;
            --border: rgba(255, 255, 255, 0.08);
            --accent: #10b981;
            --accent2: #34d399;
            --success: #10b981;
            --warn: #fbbf24;
            --danger: #f87171;
            --info: #60a5fa;
            --purple: #a78bfa;
            --text: #f1f5f9;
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
        .guide-badge {
            margin-top: 10px;
            display: inline-block; padding: 3px 10px;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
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
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.08));
            color: var(--accent2);
            border: 1px solid rgba(16, 185, 129, 0.2);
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
            font-size: .7rem; color: var(--accent2); font-weight: 600;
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
            padding: 7px 16px; background: var(--surface2);
            color: white; border-radius: 8px;
            font-size: .82rem; font-weight: 600;
            text-decoration: none; transition: .2s;
            border: 1px solid var(--border);
        }
        .view-site-btn:hover { background: var(--accent); border-color: var(--accent); }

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
        .badge-pending   { background: rgba(245,158,11,.12); color: #fcd34d; border: 1px solid rgba(245,158,11,.25); }
        .badge-confirmed { background: rgba(59,130,246,.12); color: #93c5fd; border: 1px solid rgba(59,130,246,.25); }
        .badge-paid      { background: rgba(16,185,129,.12); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }
        .badge-completed { background: rgba(139,92,246,.12); color: #c4b5fd; border: 1px solid rgba(139,92,246,.25); }
        .badge-cancelled { background: rgba(239,68,68,.1); color: #fca5a5; border: 1px solid rgba(239,68,68,.2); }
        
        .badge-admin     { background: rgba(255,107,53,.12); color: #fca5a5; border: 1px solid rgba(255,107,53,.2); }
        .badge-guide     { background: rgba(16,185,129,.12); color: #6ee7b7; border: 1px solid rgba(16,185,129,.2); }

        /* -- Buttons -- */
        .btn {
            padding: 7px 16px; border: none; border-radius: 8px;
            cursor: pointer; font-weight: 600; font-size: .82rem;
            transition: all .2s; display: inline-flex; align-items: center; gap: 5px;
            font-family: inherit;
        }
        .btn-primary { background: linear-gradient(135deg, var(--accent), #34d399); color: white; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 15px rgba(16,185,129,.4); }
        .btn-secondary { background: var(--surface2); color: white; border: 1px solid var(--border); }
        .btn-secondary:hover { background: rgba(255,255,255,.05); }
        .btn-danger { background: rgba(239,68,68,.12); color: #fca5a5; border: 1px solid rgba(239,68,68,.2); }
        .btn-danger:hover { background: var(--danger); color: white; }
        .btn-info   { background: rgba(59,130,246,.12); color: #93c5fd; border: 1px solid rgba(59,130,246,.25); }
        .btn-success{ background: rgba(16,185,129,.12); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }
        .btn-success:hover { background: var(--success); color: white; }
        .btn-sm { padding: 4px 10px; font-size: .75rem; }

        /* -- Forms & Profil -- */
        .profile-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group   { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1/-1; }
        label         { font-size: .8rem; font-weight: 600; color: var(--text2); }
        input, select, textarea {
            padding: 9px 14px; border: 1.5px solid var(--border);
            border-radius: 8px; font-family: inherit; font-size: .88rem;
            transition: border-color .2s; width: 100%;
            background: var(--surface2); color: var(--text);
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(16,185,129,.15); }
        input:disabled { opacity: .6; cursor: not-allowed; }

        /* -- Modal (Report) -- */
        .modal {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.6); backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center;
            z-index: 1000; opacity: 0; pointer-events: none;
            transition: opacity .3s ease;
        }
        .modal.active { opacity: 1; pointer-events: auto; }
        .modal-content {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 16px; width: 100%; max-width: 500px;
            padding: 28px; box-shadow: 0 10px 40px rgba(0,0,0,.5);
            transform: scale(.9); transition: transform .3s ease;
        }
        .modal.active .modal-content { transform: scale(1); }
        .modal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .modal-title { font-size: 1.1rem; font-weight: 700; }
        .close-modal-btn { background: none; border: none; color: var(--text2); font-size: 1.4rem; cursor: pointer; }
        .close-modal-btn:hover { color: white; }

        /* -- Empty State -- */
        .empty-state { text-align: center; padding: 48px 20px; color: var(--text2); }
        .empty-state .emoji { font-size: 3rem; margin-bottom: 12px; }
        .empty-state p { font-size: .9rem; margin-bottom: 16px; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .profile-grid { grid-template-columns: 1fr; }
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
        <div><span class="guide-badge">🗺️ Tour Guide</span></div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <a class="nav-item <?= $tab==='dashboard'?'active':'' ?>" href="?tab=dashboard">
            <span class="icon">📊</span> Dashboard
        </a>

        <div class="nav-section-label">Tugas Pemandu</div>
        <a class="nav-item <?= $tab==='schedule'?'active':'' ?>" href="?tab=schedule">
            <span class="icon">📅</span> Jadwal Tour Saya
            <?php if ($upcomingTours > 0): ?>
            <span class="badge-count" style="background:var(--accent)"><?= $upcomingTours ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-item <?= $tab==='available'?'active':'' ?>" href="?tab=available">
            <span class="icon">📋</span> Klaim Tugas Tour
            <?php if (count($availableTours) > 0): ?>
            <span class="badge-count" style="background:var(--purple)"><?= count($availableTours) ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label">Akun</div>
        <a class="nav-item <?= $tab==='profil'?'active':'' ?>" href="?tab=profil">
            <span class="icon">⚙️</span> Edit Profil
        </a>
        <a class="nav-item <?= $tab==='team'?'active':'' ?>" href="?tab=team">
            <span class="icon">👥</span> Kontak Tim
        </a>

        <div class="nav-section-label">Halaman</div>
        <a class="nav-item" href="index.php">
            <span class="icon">🏠</span> Kembali ke Website
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info-sidebar">
            <div class="avatar"><?= strtoupper(mb_substr($guideNama, 0, 1)) ?></div>
            <div class="user-info-text">
                <div class="name"><?= $guideNama ?></div>
                <div class="role-chip">🗺️ Tour Guide</div>
            </div>
        </div>
        <a class="logout-btn" href="logout.php"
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
                    'dashboard' => ' Dashboard Tour Guide',
                    'schedule'  => ' Jadwal Tugas Tour Saya',
                    'available' => ' Klaim Tugas Tour Tersedia',
                    'profil'    => '⚙️ Edit Profil Pemandu',
                    'team'      => ' Kontak Tim Kerja',
                ];
                echo $tabTitles[$tab] ?? 'Dashboard';
                ?>
            </div>
            <div class="topbar-sub">Selamat bertugas, <?= $guideNama ?>   <?= date('l, d F Y') ?></div>
        </div>
        <div class="topbar-right">
            <span class="current-time" id="clock"></span>
            <a class="view-site-btn" href="profile.html"> Lihat Profil Publik</a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <?= $pesan ?>

        <!-- ═══════════════════ DASHBOARD TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='dashboard'?'active':'' ?>">
            
            <!-- Welcome Banner -->
            <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; margin-bottom: 24px;">
                <div style="display:flex; align-items:center; gap:20px;">
                    <div style="font-size:3.5rem;">🗺️</div>
                    <div>
                        <div style="font-size:1.4rem; font-weight:800;">Semangat Pagi, <?= $guideNama ?>!</div>
                        <div style="font-size:.9rem; opacity:.9; margin-top:6px; line-height:1.5;">
                            Anda memiliki <b><?= $upcomingTours ?></b> tugas tour aktif/mendatang yang perlu dipandu.
                            Tugas Anda adalah memastikan perjalanan wisatawan aman, nyaman, dan berkesan.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card green">
                    <div class="stat-icon">📅</div>
                    <div class="stat-num"><?= $totalMyTours ?></div>
                    <div class="stat-label">Total Tour Saya</div>
                    <div class="stat-sub">Semua riwayat tugas</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-num"><?= $upcomingTours ?></div>
                    <div class="stat-label">Tour Aktif / Mendatang</div>
                    <div class="stat-sub">Menunggu pelaksanaan</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon">✅</div>
                    <div class="stat-num"><?= $completedTours ?></div>
                    <div class="stat-label">Tour Selesai</div>
                    <div class="stat-sub">Laporan terdokumentasi</div>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-icon">📋</div>
                    <div class="stat-num"><?= count($availableTours) ?></div>
                    <div class="stat-label">Tour Tanpa Guide</div>
                    <div class="stat-sub">Siap diklaim/diambil</div>
                </div>
            </div>

            <!-- Next Tugas Perjalanan -->
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title"> Jadwal Tugas Perjalanan Terdekat</div>
                        <div class="section-sub">Tour aktif yang perlu Anda persiapkan</div>
                    </div>
                    <a class="btn btn-primary btn-sm" href="?tab=schedule">Lihat Semua →</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Nama Pelanggan</th>
                                <th>Destinasi</th>
                                <th>Paket Wisata</th>
                                <th>Tanggal Keberangkatan</th>
                                <th>Status Tour</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $myUpcomingTours = array_filter($myTours, fn($t) => in_array($t['status'], ['confirmed', 'paid'], true));
                        $recentTours = array_slice($myUpcomingTours, 0, 3);
                        if ($recentTours):
                            foreach ($recentTours as $t):
                        ?>
                            <tr>
                                <td><b style="color:var(--accent2)"><?= htmlspecialchars($t['booking_code']) ?></b></td>
                                <td><?= htmlspecialchars($t['nama']) ?></td>
                                <td><?= htmlspecialchars($t['destinasi']) ?></td>
                                <td><?= htmlspecialchars($t['paket']) ?></td>
                                <td><?= htmlspecialchars(date('d F Y', strtotime($t['tanggal']))) ?></td>
                                <td><span class="badge badge-<?= $t['status'] ?>"><?= $t['status'] ?></span></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="6" style="text-align:center;color:var(--text2);padding:30px">Tidak ada tugas tour aktif terdekat. Silakan klaim tour yang tersedia di menu samping.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══════════════════ SCHEDULE TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='schedule'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title"> Daftar Jadwal & Tugas Memandu Wisata</div>
                        <div class="section-sub">Daftar perjalanan yang ditugaskan kepada Anda</div>
                    </div>
                </div>
                
                <?php if ($myTours): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan / Kontak</th>
                                <th>Wisata / Paket</th>
                                <th>Tgl Berangkat</th>
                                <th>Orang</th>
                                <th>Catatan Khusus</th>
                                <th>Status</th>
                                <th>Aksi / Laporan</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($myTours as $t): ?>
                            <tr>
                                <td>
                                    <b style="color:var(--accent2)"><?= htmlspecialchars($t['booking_code']) ?></b>
                                    <?php if ($t['status'] === 'completed' && !empty($t['catatan_guide'])): ?>
                                        <div style="font-size:0.75rem; color:var(--accent2); margin-top:4px; white-space:normal; max-width:150px;">
                                            📝 <i>Laporan: <?= htmlspecialchars($t['catatan_guide']) ?></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <b><?= htmlspecialchars($t['nama']) ?></b>
                                    <div style="font-size:.78rem;color:var(--text2)"><?= htmlspecialchars($t['telepon']) ?></div>
                                    <div style="font-size:.75rem;color:var(--text2)"><?= htmlspecialchars($t['email']) ?></div>
                                </td>
                                <td>
                                    <?= htmlspecialchars($t['destinasi']) ?>
                                    <div style="font-size:.78rem;color:var(--text2)"><?= htmlspecialchars($t['paket']) ?></div>
                                </td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($t['tanggal']))) ?></td>
                                <td style="text-align:center"><?= htmlspecialchars($t['jumlah_orang']) ?></td>
                                <td style="font-size:.78rem; color:var(--text2); white-space:normal; max-width:160px;">
                                    <?= htmlspecialchars($t['catatan'] ?: '-') ?>
                                </td>
                                <td><span class="badge badge-<?= $t['status'] ?>"><?= $t['status'] ?></span></td>
                                <td>
                                    <?php if (in_array($t['status'], ['confirmed', 'paid'], true)): ?>
                                        <button class="btn btn-primary btn-sm" onclick="openReportModal(<?= $t['id'] ?>, '<?= htmlspecialchars($t['booking_code']) ?>')">
                                            ✔ Selesaikan Tour
                                        </button>
                                    <?php elseif ($t['status'] === 'completed'): ?>
                                        <span style="font-size:.78rem;color:var(--accent2)"> Tour Selesai</span>
                                    <?php else: ?>
                                        <span style="font-size:.78rem;color:var(--text2)">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="emoji">📅</div>
                    <p>Anda belum ditugaskan ke tour manapun.</p>
                    <a href="?tab=available" class="btn btn-primary">Cari & Klaim Tugas Tour</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ═══════════════════ AVAILABLE TOURS TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='available'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title"> Tugas Tour Tersedia (Self-Assignment)</div>
                        <div class="section-sub">Tour terkonfirmasi yang belum memiliki pemandu wisata</div>
                    </div>
                </div>

                <?php if ($availableTours): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Pelanggan</th>
                                <th>Destinasi Wisata</th>
                                <th>Paket Wisata</th>
                                <th>Tanggal Berangkat</th>
                                <th>Jumlah Peserta</th>
                                <th>Status Booking</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($availableTours as $t): ?>
                            <tr>
                                <td><b style="color:var(--accent2)"><?= htmlspecialchars($t['booking_code']) ?></b></td>
                                <td>
                                    <?= htmlspecialchars($t['nama']) ?>
                                    <div style="font-size:.75rem;color:var(--text2)"><?= htmlspecialchars($t['asal'] ?: 'Asal tidak diisi') ?></div>
                                </td>
                                <td><b><?= htmlspecialchars($t['destinasi']) ?></b></td>
                                <td><?= htmlspecialchars($t['paket']) ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($t['tanggal']))) ?></td>
                                <td style="text-align:center"><?= htmlspecialchars($t['jumlah_orang']) ?></td>
                                <td><span class="badge badge-<?= $t['status'] ?>"><?= $t['status'] ?></span></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengklaim tugas memandu tour <?= htmlspecialchars($t['booking_code']) ?> ke Bromo/Destinasi?')">
                                        <input type="hidden" name="booking_id" value="<?= $t['id'] ?>">
                                        <button type="submit" name="klaim_tour" class="btn btn-success btn-sm">
                                            🗺️ Klaim Tugas
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="emoji">🎉</div>
                    <p>Hebat! Seluruh tour yang terdaftar saat ini sudah memiliki pemandu wisata.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ═══════════════════ PROFILE TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='profil'?'active':'' ?>">
            <div class="card">
                <div style="display:flex;align-items:center;gap:18px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border)">
                    <div class="avatar" style="width:60px;height:60px;font-size:1.5rem">
                        <?= strtoupper(mb_substr($guideNama, 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-size:1.1rem;font-weight:700"><?= $guideNama ?></div>
                        <div style="font-size:.83rem;color:var(--text2)"><?= $guideEmail ?></div>
                        <span class="badge badge-guide" style="margin-top:6px;">
                            🗺️ Pemandu Wisata
                        </span>
                    </div>
                </div>

                <h4 style="font-size:.9rem;font-weight:700;margin-bottom:18px">✏️ Edit Informasi Pemandu</h4>
                <form method="POST">
                    <div class="profile-grid">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama"
                                   value="<?= htmlspecialchars($guideUser['nama'] ?? '') ?>"
                                   placeholder="Nama pemandu Anda" required>
                        </div>
                        <div class="form-group">
                            <label>Email (tidak bisa diubah)</label>
                            <input type="email" value="<?= $guideEmail ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Nomor Telepon Kontak</label>
                            <input type="text" name="telepon"
                                   value="<?= htmlspecialchars($guideUser['telepon'] ?? '') ?>"
                                   placeholder="+62 812-xxxx-xxxx">
                        </div>
                        <div class="form-group">
                            <label>Peran Akun (Role)</label>
                            <input type="text" value="Tour Guide / Pemandu Wisata" disabled>
                        </div>
                    </div>
                    <br>
                    <button type="submit" name="update_profil" class="btn btn-primary">
                         Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        <!-- ═══════════════════ TEAM TAB ═══════════════════ -->
        <div class="tab-section <?= $tab==='team'?'active':'' ?>">
            <div class="card">
                <div class="section-header">
                    <div>
                        <div class="section-title">👥 Daftar Kontak Rekan Kerja & Tim Support</div>
                        <div class="section-sub">Daftar administrator dan tour guide lain untuk koordinasi lapangan</div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Nomor Telepon</th>
                                <th>Peran (Role)</th>
                                <th>Status Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($team): foreach ($team as $member): ?>
                            <?php
                            $isMe = ($member['email'] === $_SESSION['user_email']);
                            $mRole = $member['role'];
                            ?>
                            <tr <?= $isMe ? 'style="background: rgba(16, 185, 129, 0.03)"' : '' ?>>
                                <td>
                                    <b><?= htmlspecialchars($member['nama'] ?: strstr($member['email'], '@', true)) ?></b>
                                    <?= $isMe ? ' <span style="font-size:0.75rem; color:var(--accent2)">(Saya)</span>' : '' ?>
                                </td>
                                <td><?= htmlspecialchars($member['email']) ?></td>
                                <td><?= htmlspecialchars($member['telepon'] ?: '-') ?></td>
                                <td>
                                    <span class="badge badge-<?= $mRole === 'admin' ? 'admin' : 'guide' ?>">
                                        <?= $mRole === 'admin' ? '⚙️ Admin' : '🗺️ Guide' ?>
                                    </span>
                                </td>
                                <td style="font-size: 0.8rem; color: var(--text2)">
                                    <?= $member['last_login'] ? 'Aktif: ' . date('d/m/Y H:i', strtotime($member['last_login'])) : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--text2)">Tidak ada tim terdaftar.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /content -->
</main>

<!-- ── MODAL: LAPORAN PERJALANAN ── -->
<div class="modal" id="reportModal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-title">📝 Laporan Perjalanan Selesai</div>
            <button class="close-modal-btn" onclick="closeReportModal()">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="booking_id" id="modalBookingId">
            <p style="font-size:0.85rem; color:var(--text2); margin-bottom:12px;">
                Tuliskan catatan singkat mengenai hasil perjalanan untuk kode booking <b style="color:var(--accent2)" id="modalBookingCode"></b>.
            </p>
            <div class="form-group">
                <label>Laporan Perjalanan / Catatan Lapangan</label>
                <textarea name="laporan" placeholder="Tuliskan di sini... (Contoh: Berjalan lancar, cuaca cerah di Bromo, pelanggan puas.)" required rows="4"></textarea>
            </div>
            <br>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-secondary" onclick="closeReportModal()">Batal</button>
                <button type="submit" name="selesaikan_tour" class="btn btn-primary">Kirim & Selesaikan</button>
            </div>
        </form>
    </div>
</div>

<script>
// ── Clock ────────────────────────────────────────────────
function updateClock() {
    const now = new Date();
    document.getElementById('clock').textContent =
        now.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
updateClock();
setInterval(updateClock, 1000);

// ── Modal Laporan ────────────────────────────────────────
function openReportModal(bookingId, bookingCode) {
    document.getElementById('modalBookingId').value = bookingId;
    document.getElementById('modalBookingCode').textContent = bookingCode;
    document.getElementById('reportModal').classList.add('active');
}

function closeReportModal() {
    document.getElementById('reportModal').classList.remove('active');
}
</script>
</body>
</html>
