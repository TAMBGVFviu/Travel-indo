<?php
/**
 * TravelIndo — Halaman Login & Register Utama
 * Mengarahkan ke dashboard yang sesuai setelah login berhasil.
 */
session_start();

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if (($_SESSION['user_role'] ?? '') === 'admin') {
        header('Location: admin_dashboard.php');
    } else {
        header('Location: user_dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — TravelIndo</title>
    <meta name="description" content="Masuk ke akun TravelIndo Anda untuk mengatur perjalanan wisata impian.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --accent: #ff6b35;
            --accent2: #f7c59f;
            --bg: #0f1117;
            --surface: #1a1d27;
            --border: rgba(255,255,255,.08);
            --text: #e2e8f0;
            --text2: #94a3b8;
            --success: #10b981;
            --danger: #ef4444;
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

        /* ── Background orbs ── */
        .bg-orb {
            position: fixed; border-radius: 50%;
            filter: blur(80px); opacity: .18; pointer-events: none; z-index: 0;
        }
        .orb1 { width: 500px; height: 500px; background: var(--accent); top: -150px; left: -100px; }
        .orb2 { width: 400px; height: 400px; background: #8b5cf6;  bottom: -130px; right: -80px; }
        .orb3 { width: 250px; height: 250px; background: #3b82f6; top: 50%; left: 60%; }

        /* ── Split layout ── */
        .page-wrap {
            display: flex; width: 100%; max-width: 980px; min-height: 600px;
            border-radius: 24px; overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,.5);
            position: relative; z-index: 1;
        }

        /* ── Left panel (branding) ── */
        .left-panel {
            flex: 1; padding: 52px 48px;
            background: linear-gradient(135deg, #1a1234 0%, #0f1117 60%, #1a0a1f 100%);
            display: flex; flex-direction: column; justify-content: space-between;
            position: relative; overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1' fill='rgba(255,107,53,0.15)'/%3E%3C/svg%3E") repeat;
            z-index: 0;
        }
        .left-content { position: relative; z-index: 1; }
        .logo-brand {
            display: flex; align-items: center; gap: 12px;
            font-size: 1.4rem; font-weight: 800;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .logo-icon-big {
            width: 44px; height: 44px; border-radius: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; -webkit-text-fill-color: white;
        }
        .left-tagline {
            margin-top: 48px;
        }
        .left-tagline h1 {
            font-size: 2.1rem; font-weight: 800; line-height: 1.25;
            color: white; margin-bottom: 14px;
        }
        .left-tagline h1 span {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .left-tagline p {
            font-size: .95rem; color: var(--text2); line-height: 1.7;
        }

        /* Feature list */
        .feature-list { list-style: none; margin-top: 36px; }
        .feature-list li {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,.06);
            font-size: .88rem; color: var(--text2);
        }
        .feature-list li:last-child { border-bottom: none; }
        .feature-list li .fi { font-size: 1.1rem; }

        /* Role badges */
        .role-badges { display: flex; gap: 10px; margin-top: 32px; flex-wrap: wrap; }
        .role-badge {
            padding: 8px 16px; border-radius: 20px;
            font-size: .8rem; font-weight: 700;
            display: flex; align-items: center; gap: 6px;
        }
        .rb-admin {
            background: rgba(255,107,53,.15);
            border: 1px solid rgba(255,107,53,.3);
            color: var(--accent);
        }
        .rb-user {
            background: rgba(59,130,246,.12);
            border: 1px solid rgba(59,130,246,.25);
            color: #93c5fd;
        }

        /* ── Right panel (form) ── */
        .right-panel {
            width: 430px; flex-shrink: 0;
            background: var(--surface);
            padding: 48px 40px;
            display: flex; flex-direction: column;
        }

        /* ── Tab switcher ── */
        .tab-switch {
            display: flex; gap: 0;
            background: rgba(255,255,255,.04);
            border-radius: 10px; padding: 4px;
            margin-bottom: 30px;
        }
        .tab-btn {
            flex: 1; padding: 8px;
            border: none; border-radius: 8px;
            font-size: .86rem; font-weight: 600;
            cursor: pointer; transition: all .2s;
            background: transparent; color: var(--text2);
            font-family: inherit;
        }
        .tab-btn.active {
            background: var(--accent);
            color: white;
            box-shadow: 0 4px 12px rgba(255,107,53,.35);
        }

        /* ── Form ── */
        .form-panel { display: none; }
        .form-panel.active { display: block; }

        .form-title   { font-size: 1.3rem; font-weight: 800; margin-bottom: 4px; }
        .form-sub     { font-size: .82rem; color: var(--text2); margin-bottom: 24px; }

        .form-group   { margin-bottom: 16px; }
        label.fl {
            display: block; font-size: .78rem; font-weight: 600;
            color: var(--text2); margin-bottom: 6px;
        }
        .input-wrap   { position: relative; }
        .input-wrap .ico {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); color: var(--text2); font-size: .95rem;
        }
        input {
            width: 100%; padding: 11px 14px 11px 40px;
            background: rgba(255,255,255,.05);
            border: 1.5px solid var(--border);
            border-radius: 10px; color: var(--text);
            font-size: .88rem; font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255,107,53,.12);
        }
        input::placeholder { color: #4a5568; }

        /* Password toggle */
        .toggle-pw {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            cursor: pointer; color: var(--text2); font-size: .9rem;
            user-select: none;
        }
        .toggle-pw:hover { color: var(--accent); }

        /* Submit button */
        .btn-submit {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, var(--accent), #ff8c5a);
            color: white; border: none; border-radius: 10px;
            font-size: .95rem; font-weight: 700;
            cursor: pointer; font-family: inherit;
            transition: all .25s;
            box-shadow: 0 4px 20px rgba(255,107,53,.3);
            margin-top: 6px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(255,107,53,.45);
        }
        .btn-submit:disabled { opacity: .6; cursor: not-allowed; transform: none; }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 20px 0; color: var(--text2); font-size: .78rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px;
            background: var(--border);
        }

        /* Messages */
        .auth-msg {
            display: none; padding: 11px 14px;
            border-radius: 9px; font-size: .84rem;
            margin-bottom: 16px; font-weight: 500;
        }
        .auth-msg.success { background: rgba(16,185,129,.1); border: 1px solid rgba(16,185,129,.25); color: #6ee7b7; }
        .auth-msg.error   { background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.25); color: #fca5a5; }

        /* Footer links */
        .form-footer {
            margin-top: 20px; text-align: center;
            font-size: .8rem; color: var(--text2);
        }
        .form-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .form-footer a:hover { text-decoration: underline; }

        /* Back link */
        .back-link {
            display: flex; align-items: center; gap: 6px;
            color: var(--text2); text-decoration: none;
            font-size: .82rem; font-weight: 500;
            transition: color .2s;
        }
        .back-link:hover { color: var(--accent); }

        @media (max-width: 780px) {
            .page-wrap { flex-direction: column; border-radius: 0; max-width: 100%; min-height: 100vh; }
            .left-panel { padding: 32px 28px; }
            .left-tagline h1 { font-size: 1.5rem; }
            .feature-list { display: none; }
            .right-panel { width: 100%; padding: 32px 28px; }
        }
    </style>
</head>
<body>

<div class="bg-orb orb1"></div>
<div class="bg-orb orb2"></div>
<div class="bg-orb orb3"></div>

<div class="page-wrap">

    <!-- ── LEFT: Branding ── -->
    <div class="left-panel">
        <div class="left-content">
            <div class="logo-brand">
                <div class="logo-icon-big">✈</div>
                TravelIndo
            </div>

            <div class="left-tagline">
                <h1>Jelajahi <span>Indonesia</span> Bersama Kami</h1>
                <p>Masuk ke akun Anda untuk mengelola perjalanan wisata, melihat status booking, dan menikmati pengalaman terbaik bersama TravelIndo.</p>
            </div>

            <ul class="feature-list">
                <li><span class="fi">📋</span> Lihat & kelola status booking Anda</li>
                <li><span class="fi">💳</span> Riwayat pembayaran yang transparan</li>
                <li><span class="fi">✈️</span> Akses ribuan paket wisata pilihan</li>
                <li><span class="fi">🔔</span> Notifikasi konfirmasi real-time</li>
                <li><span class="fi">🔐</span> Akun aman & terenkripsi</li>
            </ul>

            <div>
                <p style="font-size:.78rem;color:var(--text2);margin-bottom:10px">Tipe akun tersedia:</p>
                <div class="role-badges">
                    <div class="role-badge rb-admin">⚙️ Admin — Kontrol penuh sistem</div>
                    <div class="role-badge rb-user">👤 User — Kelola perjalanan Anda</div>
                </div>
            </div>
        </div>

        <a href="index.php" class="back-link">← Kembali ke Website</a>
    </div>

    <!-- ── RIGHT: Form ── -->
    <div class="right-panel">

        <!-- Tab switcher -->
        <div class="tab-switch">
            <button class="tab-btn active" id="tabLoginBtn" onclick="switchTab('login')">Masuk</button>
            <button class="tab-btn" id="tabRegBtn" onclick="switchTab('register')">Daftar</button>
        </div>

        <!-- LOGIN FORM -->
        <div class="form-panel active" id="panelLogin">
            <div class="form-title">Selamat Datang Kembali 👋</div>
            <div class="form-sub">Masuk ke akun TravelIndo Anda</div>
            <div class="auth-msg" id="loginMsg"></div>

            <form id="loginForm" novalidate>
                <div class="form-group">
                    <label class="fl" for="loginEmail">Email</label>
                    <div class="input-wrap">
                        <span class="ico">📧</span>
                        <input type="email" id="loginEmail" name="email"
                               placeholder="nama@email.com" required autocomplete="email">
                    </div>
                </div>
                <div class="form-group">
                    <label class="fl" for="loginPassword">Password</label>
                    <div class="input-wrap">
                        <span class="ico">🔒</span>
                        <input type="password" id="loginPassword" name="password"
                               placeholder="••••••••" required autocomplete="current-password">
                        <span class="toggle-pw" onclick="togglePw('loginPassword', this)">👁</span>
                    </div>
                </div>
                <button type="submit" class="btn-submit" id="loginSubmit">
                    Masuk ke Akun
                </button>
            </form>

            <div class="divider">atau</div>

            <div style="text-align:center;font-size:.83rem;color:var(--text2)">
                Belum punya akun?
                <a href="#" onclick="switchTab('register'); return false;" style="color:var(--accent);font-weight:600">Daftar sekarang</a>
            </div>

            <div class="form-footer" style="margin-top:14px">
                <a href="db_login.php">Ke halaman login lama →</a>
            </div>
        </div>

        <!-- REGISTER FORM -->
        <div class="form-panel" id="panelRegister">
            <div class="form-title">Buat Akun Baru ✨</div>
            <div class="form-sub">Bergabung dan mulai perjalanan Anda</div>
            <div class="auth-msg" id="registerMsg"></div>

            <form id="registerForm" novalidate>
                <div class="form-group">
                    <label class="fl" for="regNama">Nama Lengkap *</label>
                    <div class="input-wrap">
                        <span class="ico">👤</span>
                        <input type="text" id="regNama" name="nama"
                               placeholder="Budi Santoso" required autocomplete="name">
                    </div>
                </div>
                <div class="form-group">
                    <label class="fl" for="regEmail">Email *</label>
                    <div class="input-wrap">
                        <span class="ico">📧</span>
                        <input type="email" id="regEmail" name="email"
                               placeholder="nama@email.com" required autocomplete="email">
                    </div>
                </div>
                <div class="form-group">
                    <label class="fl" for="regTelepon">Nomor Telepon</label>
                    <div class="input-wrap">
                        <span class="ico">📱</span>
                        <input type="text" id="regTelepon" name="telepon"
                               placeholder="+62 812-xxxx-xxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label class="fl" for="regPassword">Password * <small style="font-weight:400">(min. 6 karakter)</small></label>
                    <div class="input-wrap">
                        <span class="ico">🔒</span>
                        <input type="password" id="regPassword" name="password"
                               placeholder="••••••••" required autocomplete="new-password">
                        <span class="toggle-pw" onclick="togglePw('regPassword', this)">👁</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="fl" for="regConfirm">Konfirmasi Password *</label>
                    <div class="input-wrap">
                        <span class="ico">🔒</span>
                        <input type="password" id="regConfirm" name="password_confirm"
                               placeholder="••••••••" required autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn-submit" id="registerSubmit">
                    Buat Akun Sekarang
                </button>
            </form>

            <div style="text-align:center;margin-top:16px;font-size:.8rem;color:var(--text2)">
                Sudah punya akun?
                <a href="#" onclick="switchTab('login'); return false;" style="color:var(--accent);font-weight:600">Masuk di sini</a>
            </div>
        </div>

    </div><!-- /right-panel -->
</div><!-- /page-wrap -->

<script>
/* ── Tab Switcher ── */
function switchTab(tab) {
    document.getElementById('panelLogin').classList.toggle('active', tab === 'login');
    document.getElementById('panelRegister').classList.toggle('active', tab === 'register');
    document.getElementById('tabLoginBtn').classList.toggle('active', tab === 'login');
    document.getElementById('tabRegBtn').classList.toggle('active', tab === 'register');
}

/* ── Password Toggle ── */
function togglePw(inputId, icon) {
    var input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = '🙈';
    } else {
        input.type = 'password';
        icon.textContent = '👁';
    }
}

/* ── Show Message ── */
function showMsg(id, text, type) {
    var el = document.getElementById(id);
    if (!el) return;
    el.className = 'auth-msg ' + type;
    el.textContent = text;
    el.style.display = 'block';
    if (type === 'error') {
        setTimeout(function () { el.style.display = 'none'; }, 6000);
    }
}

/* ── AJAX Auth Handler ── */
function doAuth(action, payload, submitBtnId, msgId) {
    var btn = document.getElementById(submitBtnId);
    var orig = btn.textContent;
    btn.disabled = true;
    btn.textContent = '⏳ Memproses...';

    payload.action = action;
    var body = new URLSearchParams(payload).toString();

    fetch('auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body
    })
    .then(function (r) { return r.json(); })
    .then(function (res) {
        if (res && res.success) {
            showMsg(msgId, '✅ ' + res.message, 'success');
            setTimeout(function () {
                // Redirect berdasarkan field dari server
                if (res.redirect) {
                    window.location.href = res.redirect;
                } else if (res.user && res.user.role === 'admin') {
                    window.location.href = 'admin_dashboard.php';
                } else {
                    window.location.href = 'user_dashboard.php';
                }
            }, 900);
        } else {
            showMsg(msgId, '❌ ' + (res ? res.message : 'Terjadi kesalahan.'), 'error');
            btn.disabled = false;
            btn.textContent = orig;
        }
    })
    .catch(function () {
        showMsg(msgId, '❌ Tidak dapat terhubung ke server.', 'error');
        btn.disabled = false;
        btn.textContent = orig;
    });
}

/* ── Form Login Submit ── */
document.getElementById('loginForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var email    = document.getElementById('loginEmail').value.trim();
    var password = document.getElementById('loginPassword').value;
    if (!email || !password) {
        showMsg('loginMsg', '⚠️ Email dan password wajib diisi.', 'error');
        return;
    }
    doAuth('login', { email: email, password: password }, 'loginSubmit', 'loginMsg');
});

/* ── Form Register Submit ── */
document.getElementById('registerForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var nama     = document.getElementById('regNama').value.trim();
    var email    = document.getElementById('regEmail').value.trim();
    var telepon  = document.getElementById('regTelepon').value.trim();
    var password = document.getElementById('regPassword').value;
    var confirm  = document.getElementById('regConfirm').value;

    if (!nama || !email || !password || !confirm) {
        showMsg('registerMsg', '⚠️ Isi semua field bertanda *.', 'error');
        return;
    }
    if (password.length < 6) {
        showMsg('registerMsg', '⚠️ Password minimal 6 karakter.', 'error');
        return;
    }
    if (password !== confirm) {
        showMsg('registerMsg', '⚠️ Password dan konfirmasi tidak cocok.', 'error');
        return;
    }
    // Setelah register sukses → ke halaman login (belum auto-login)
    var payload = { nama: nama, email: email, telepon: telepon, password: password, password_confirm: confirm };
    var btn = document.getElementById('registerSubmit');
    var orig = btn.textContent;
    btn.disabled = true;
    btn.textContent = '⏳ Mendaftar...';

    var body = 'action=register&' + new URLSearchParams(payload).toString();
    fetch('auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body
    })
    .then(function (r) { return r.json(); })
    .then(function (res) {
        if (res && res.success) {
            showMsg('registerMsg', '✅ Akun berhasil dibuat! Silakan masuk.', 'success');
            document.getElementById('registerForm').reset();
            setTimeout(function () { switchTab('login'); }, 1500);
        } else {
            showMsg('registerMsg', '❌ ' + (res ? res.message : 'Gagal mendaftar.'), 'error');
        }
        btn.disabled = false;
        btn.textContent = orig;
    })
    .catch(function () {
        showMsg('registerMsg', '❌ Tidak dapat terhubung ke server.', 'error');
        btn.disabled = false;
        btn.textContent = orig;
    });
});
</script>
</body>
</html>
