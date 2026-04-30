<?php
/**
 * TravelIndo - Admin Security Gate
 * -------------------------------------------------------------
 * Lapisan keamanan EKSTRA sebelum masuk ke Admin Dashboard.
 *
 * Alur keamanan:
 *   1. Harus sudah login
 *   2. Role harus = 'admin'
 *   3. Harus memasukkan ADMIN_SECRET_KEY yang hanya ada di .env
 *      (hanya orang yang punya akses ke server/database yang tahu)
 *
 * Tanpa ketiga syarat ini, akses ke admin_dashboard.php DITOLAK.
 */

session_start();

// -- Helper: Baca nilai dari .env -----------------------------
function readEnv(string $key): string
{
    // Coba dari environment system dulu
    $val = getenv($key);
    if ($val !== false && $val !== '') return $val;

    $envPath = dirname(__DIR__) . '/.env';
    if (!is_readable($envPath)) return '';

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (!str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        if (trim($k) !== $key) continue;
        $v = trim($v);
        // Strip surrounding quotes
        if (preg_match('/^(["\'])(.*)\1$/', $v, $m)) $v = $m[2];
        return $v;
    }
    return '';
}

// -- Ambil secret key dari .env -------------------------------
$adminSecretKey = readEnv('ADMIN_SECRET_KEY');

// Jika .env tidak memiliki ADMIN_SECRET_KEY → tolak akses total
if ($adminSecretKey === '') {
    http_response_code(503);
    die('<h2 style="font-family:sans-serif;text-align:center;margin-top:60px;color:#c0392b">
         Admin tidak dapat diakses.<br>
        <small style="font-size:.6em;color:#888">ADMIN_SECRET_KEY belum dikonfigurasi di .env</small>
    </h2>');
}

// -- Cek 1: Harus sudah login ----------------------------------
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.html?redirect=admin_gate');
    exit;
}

// -- Cek 2: Harus role admin -----------------------------------
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    // User biasa yang mencoba akses → redirect ke dashboard user
    header('Location: user_dashboard.php?error=akses_ditolak');
    exit;
}

// -- Cek 3: Sudah verifikasi secret key sesi ini? -------------
if (isset($_SESSION['admin_gate_verified']) && $_SESSION['admin_gate_verified'] === true) {
    header('Location: admin_dashboard.php');
    exit;
}

// -- Proses submit kunci ---------------------------------------
$error    = '';
$attempts = (int)($_SESSION['gate_attempts'] ?? 0);
$locked   = isset($_SESSION['gate_locked_until']) && time() < $_SESSION['gate_locked_until'];

// Brute-force lock: 5 kali salah → kunci 3 menit
if ($locked) {
    $remaining = ceil(($_SESSION['gate_locked_until'] - time()) / 60);
    $error = "Terlalu banyak percobaan gagal. Coba lagi dalam <b>{$remaining} menit</b>.";
}

if (!$locked && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['secret_key'])) {
    $inputKey = trim($_POST['secret_key'] ?? '');

    // Bandingkan dengan hash-safe comparison (anti timing-attack)
    if (hash_equals($adminSecretKey, $inputKey)) {
        // ✅ Kunci benar
        $_SESSION['admin_gate_verified'] = true;
        $_SESSION['gate_attempts']       = 0;
        unset($_SESSION['gate_locked_until']);

        // Log waktu verifikasi
        $_SESSION['admin_gate_time'] = date('Y-m-d H:i:s');

        header('Location: admin_dashboard.php');
        exit;
    } else {
        // ❌ Kunci salah
        $attempts++;
        $_SESSION['gate_attempts'] = $attempts;
        $remaining = 5 - $attempts;

        if ($attempts >= 5) {
            $_SESSION['gate_locked_until'] = time() + (3 * 60); // kunci 3 menit
            $error = ' Terlalu banyak percobaan gagal. Akses dikunci <b>3 menit</b>.';
        } else {
            $error = "❌ Kunci rahasia salah. Sisa percobaan: <b>{$remaining}</b>";
        }
    }
}

// Nama admin untuk sapaan
$adminNama = htmlspecialchars($_SESSION['user_nama'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Admin - TravelIndo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --accent: #ff6b35;
            --bg: #0f1117;
            --surface: #1a1d27;
            --border: rgba(255,255,255,.08);
            --text: #e2e8f0;
            --text2: #94a3b8;
            --danger: #ef4444;
            --success: #10b981;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Background orbs */
        .orb {
            position: fixed; border-radius: 50%;
            filter: blur(90px); opacity: .15; pointer-events: none;
        }
        .orb1 { width: 450px; height: 450px; background: #ff6b35; top: -150px; left: -100px; }
        .orb2 { width: 350px; height: 350px; background: #8b5cf6; bottom: -100px; right: -80px; }

        /* Card */
        .gate-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 44px 42px;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
            box-shadow: 0 25px 60px rgba(0,0,0,.45);
            animation: slideUp .4s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Lock icon */
        .lock-icon {
            width: 72px; height: 72px; border-radius: 20px;
            background: linear-gradient(135deg, rgba(255,107,53,.2), rgba(255,107,53,.06));
            border: 1.5px solid rgba(255,107,53,.35);
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin: 0 auto 22px;
        }

        h1 {
            text-align: center;
            font-size: 1.35rem; font-weight: 800;
            margin-bottom: 6px;
        }
        .subtitle {
            text-align: center;
            font-size: .84rem; color: var(--text2);
            margin-bottom: 28px;
            line-height: 1.6;
        }
        .user-chip {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,107,53,.1);
            border: 1px solid rgba(255,107,53,.25);
            border-radius: 20px;
            padding: 3px 12px;
            font-size: .78rem; font-weight: 600;
            color: var(--accent);
        }

        /* Form */
        label {
            display: block;
            font-size: .8rem; font-weight: 600;
            color: var(--text2); margin-bottom: 8px;
        }
        .input-wrap {
            position: relative; margin-bottom: 18px;
        }
        .input-wrap .ico {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            font-size: 1rem; color: var(--text2);
        }
        input[type="password"], input[type="text"] {
            width: 100%;
            padding: 12px 44px 12px 42px;
            background: rgba(255,255,255,.04);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: .9rem; font-family: inherit;
            letter-spacing: .08em;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255,107,53,.12);
        }
        .toggle-pw {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            cursor: pointer; color: var(--text2);
            user-select: none; font-size: .9rem;
        }
        .toggle-pw:hover { color: var(--accent); }

        .btn-verify {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, var(--accent), #ff8c5a);
            color: white; border: none; border-radius: 10px;
            font-size: .95rem; font-weight: 700;
            cursor: pointer; font-family: inherit;
            transition: all .25s;
            box-shadow: 0 4px 20px rgba(255,107,53,.3);
        }
        .btn-verify:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(255,107,53,.45);
        }
        .btn-verify:disabled {
            opacity: .4; cursor: not-allowed; transform: none;
        }

        /* Alert */
        .alert {
            padding: 11px 14px;
            border-radius: 9px;
            font-size: .84rem; font-weight: 500;
            margin-bottom: 18px;
        }
        .alert-error {
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.25);
            color: #fca5a5;
        }
        .alert-locked {
            background: rgba(245,158,11,.1);
            border: 1px solid rgba(245,158,11,.25);
            color: #fcd34d;
        }

        /* Info box */
        .info-box {
            margin-top: 22px;
            padding: 14px 16px;
            background: rgba(255,255,255,.03);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: .8rem;
            color: var(--text2);
            line-height: 1.65;
        }
        .info-box b { color: var(--text); }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 10px;
            margin: 20px 0; color: var(--text2); font-size: .75rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px;
            background: var(--border);
        }

        .back-link {
            display: block; text-align: center;
            font-size: .8rem; color: var(--text2);
            text-decoration: none; margin-top: 16px;
            transition: color .2s;
        }
        .back-link:hover { color: var(--accent); }

        /* Attempt dots */
        .attempt-track {
            display: flex; gap: 6px; justify-content: center;
            margin-bottom: 16px;
        }
        .attempt-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--border);
            transition: background .3s;
        }
        .attempt-dot.used  { background: var(--danger); }
        .attempt-dot.ok    { background: var(--success); }
    </style>
</head>
<body>

<div class="orb orb1"></div>
<div class="orb orb2"></div>

<div class="gate-card">

    <div class="lock-icon"><?= $locked ? '' : '️' ?></div>

    <h1>Verifikasi Admin</h1>
    <p class="subtitle">
        Halo, <span class="user-chip">⚙️ <?= $adminNama ?></span><br><br>
        Masukkan <b>Kunci Rahasia Admin</b> untuk melanjutkan.<br>
        Kunci ini hanya tersedia di file <code style="color:var(--accent)">.env</code> server.
    </p>

    <!-- Error / Locked alert -->
    <?php if ($error): ?>
    <div class="alert <?= $locked ? 'alert-locked' : 'alert-error' ?>">
        <?= $error ?>
    </div>
    <?php endif; ?>

    <!-- Percobaan tracker (5 dots) -->
    <div class="attempt-track">
        <?php for ($i = 0; $i < 5; $i++): ?>
            <div class="attempt-dot <?= $i < $attempts ? 'used' : '' ?>"></div>
        <?php endfor; ?>
    </div>

    <!-- Form kunci -->
    <form method="POST" autocomplete="off">
        <label for="secret_key"> Kunci Rahasia Admin</label>
        <div class="input-wrap">
            <span class="ico"></span>
            <input
                type="password"
                id="secret_key"
                name="secret_key"
                placeholder="Masukkan kunci rahasia..."
                required
                autofocus
                <?= $locked ? 'disabled' : '' ?>
                autocomplete="off"
            >
            <span class="toggle-pw" onclick="togglePw()"></span>
        </div>

        <button type="submit" class="btn-verify" <?= $locked ? 'disabled' : '' ?>>
            <?= $locked ? ' Akses Dikunci Sementara' : '️ Verifikasi & Masuk Dashboard' ?>
        </button>
    </form>

    <div class="info-box">
        <b>ℹ️ Cara mendapatkan kunci:</b><br>
        Kunci rahasia disimpan di file <b>.env</b> pada baris:<br>
        <code style="color:var(--accent);font-size:.9em">ADMIN_SECRET_KEY=...</code><br><br>
        File ini hanya bisa diakses oleh <b>pemilik server / database</b>.<br>
        Setelah verifikasi, sesi akan aktif hingga Anda logout.
    </div>

    <div class="divider">atau</div>
    <a class="back-link" href="user_dashboard.php">← Kembali ke Dashboard User</a>
    <a class="back-link" href="login.html?logout=1" onclick="return doLogout(event)">🚪 Logout dari akun ini</a>
</div>

<script>
function togglePw() {
    var inp  = document.getElementById('secret_key');
    var icon = document.querySelector('.toggle-pw');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.textContent = '';
    } else {
        inp.type = 'password';
        icon.textContent = '';
    }
}

function doLogout(e) {
    e.preventDefault();
    if (!confirm('Yakin ingin logout?')) return false;
    fetch('auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=logout'
    }).finally(function () {
        window.location.href = 'login.html?logout=1';
    });
    return false;
}

// Auto-refresh countdown jika locked
<?php if ($locked && isset($_SESSION['gate_locked_until'])): ?>
(function countdown() {
    var until = <?= (int)$_SESSION['gate_locked_until'] ?> * 1000;
    var btn   = document.querySelector('.btn-verify');
    var timer = setInterval(function () {
        var remaining = Math.ceil((until - Date.now()) / 1000);
        if (remaining <= 0) {
            clearInterval(timer);
            location.reload();
        } else {
            var m = Math.floor(remaining / 60);
            var s = remaining % 60;
            btn.textContent = ' Coba lagi dalam ' + m + ':' + String(s).padStart(2,'0');
        }
    }, 1000);
})();
<?php endif; ?>
</script>
</body>
</html>
