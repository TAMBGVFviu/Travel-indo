<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar â€” TravelIndo</title>
    <meta name="description" content="Buat akun TravelIndo gratis untuk menikmati booking mudah, promo eksklusif, dan fitur premium.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        body { background: linear-gradient(135deg, #0f0f1a 0%, #16213e 50%, #1a1a3e 100%); min-height: 100vh; }

        .auth-wrapper { display:flex; align-items:center; justify-content:center; min-height:100vh; padding:calc(var(--nav-h) + 2rem) 1.5rem 3rem; }
        .auth-card {
            background:rgba(255,255,255,0.03); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px);
            border:1px solid rgba(255,255,255,0.08); border-radius:20px;
            max-width:520px; width:100%; padding:3rem 2.5rem;
            position:relative; overflow:hidden;
            box-shadow:0 25px 60px rgba(0,0,0,0.4); animation:authFadeIn .6s ease-out;
        }
        @keyframes authFadeIn { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
        .auth-card::before { content:''; position:absolute; width:300px; height:300px; background:radial-gradient(circle,rgba(0,210,255,.10) 0%,transparent 70%); top:-100px; left:-100px; pointer-events:none; }
        .auth-card::after { content:''; position:absolute; width:250px; height:250px; background:radial-gradient(circle,rgba(255,107,53,.12) 0%,transparent 70%); bottom:-80px; right:-80px; pointer-events:none; }

        .auth-logo { text-align:center; margin-bottom:1.5rem; }
        .auth-logo .logo-link { display:inline-flex; align-items:center; gap:.5rem; text-decoration:none; font-size:1.5rem; }
        .auth-logo .logo-icon { color:var(--primary); font-size:1.3rem; }
        .auth-logo .logo-text { color:var(--white); font-weight:700; font-family:var(--font-display); }
        .auth-logo .logo-accent { color:var(--primary); }

        .auth-title { text-align:center; margin-bottom:.5rem; }
        .auth-title h1 { font-family:var(--font-display); font-size:1.8rem; color:var(--white); margin-bottom:.5rem; }
        .auth-title p { color:rgba(255,255,255,.55); font-size:.9rem; }

        .auth-form { position:relative; z-index:2; margin-top:1.5rem; }
        .auth-form .form-group { margin-bottom:1.1rem; }
        .auth-form .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
        .auth-form label { display:block; color:rgba(255,255,255,.75); font-size:.85rem; font-weight:500; margin-bottom:.4rem; }
        .auth-form .input-wrap { position:relative; }
        .auth-form .input-wrap i.field-icon { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:rgba(255,255,255,.35); font-size:.9rem; transition:color .3s; pointer-events:none; }

        .auth-form input[type="email"],
        .auth-form input[type="password"],
        .auth-form input[type="text"],
        .auth-form input[type="tel"] {
            width:100%; padding:.85rem 1rem .85rem 2.8rem;
            background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12);
            border-radius:12px; color:var(--white); font-size:.95rem;
            font-family:inherit; transition:all .3s ease; outline:none;
        }
        .auth-form input:focus { border-color:var(--primary); background:rgba(255,255,255,.08); box-shadow:0 0 0 3px rgba(255,107,53,.15); }
        .auth-form input::placeholder { color:rgba(255,255,255,.30); }

        .password-toggle { position:absolute; right:1rem; top:50%; transform:translateY(-50%); background:none; border:none; color:rgba(255,255,255,.35); cursor:pointer; font-size:.9rem; padding:0; transition:color .3s; z-index:3; }
        .password-toggle:hover { color:var(--primary); }

        .password-strength { margin-top:.4rem; height:4px; background:rgba(255,255,255,.08); border-radius:2px; overflow:hidden; }
        .password-strength .str-bar { height:100%; width:0; border-radius:2px; transition:width .4s ease, background .4s; }
        .strength-text { font-size:.72rem; color:rgba(255,255,255,.4); margin-top:.25rem; }

        .auth-terms { display:flex; align-items:flex-start; gap:.5rem; margin-bottom:1.5rem; font-size:.82rem; color:rgba(255,255,255,.5); }
        .auth-terms input { accent-color:var(--primary); width:16px; height:16px; margin-top:2px; flex-shrink:0; }
        .auth-terms label { margin-bottom:0; }
        .auth-terms a { color:var(--primary); text-decoration:none; }

        .auth-submit {
            width:100%; padding:1rem; background:linear-gradient(135deg,#ff6b35,#f7931e);
            border:none; border-radius:12px; color:#fff; font-size:1rem; font-weight:600;
            font-family:inherit; cursor:pointer; transition:all .3s ease;
            display:flex; align-items:center; justify-content:center; gap:.5rem;
        }
        .auth-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(255,107,53,.35); }
        .auth-submit:active { transform:translateY(0); }
        .auth-submit:disabled { opacity:.6; cursor:not-allowed; transform:none; }

        .auth-divider { display:flex; align-items:center; gap:1rem; margin:1.5rem 0; color:rgba(255,255,255,.3); font-size:.82rem; }
        .auth-divider::before, .auth-divider::after { content:''; flex:1; height:1px; background:rgba(255,255,255,.1); }

        .google-btn {
            width:100%; padding:.85rem 1rem;
            background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12);
            border-radius:12px; color:var(--white); font-size:.95rem; font-weight:500;
            font-family:inherit; cursor:pointer; transition:all .3s ease;
            display:flex; align-items:center; justify-content:center; gap:.75rem;
        }
        .google-btn:hover { background:rgba(255,255,255,.12); border-color:rgba(255,255,255,.25); transform:translateY(-1px); }
        .google-btn img { width:20px; height:20px; }

        .auth-footer { text-align:center; margin-top:1.8rem; color:rgba(255,255,255,.5); font-size:.88rem; }
        .auth-footer a { color:var(--primary); text-decoration:none; font-weight:600; }

        .auth-message { padding:.75rem 1rem; border-radius:12px; font-size:.85rem; margin-bottom:1rem; display:none; line-height:1.5; }
        .auth-message.success { background:rgba(16,185,129,.15); border:1px solid rgba(16,185,129,.3); color:#10b981; display:block; }
        .auth-message.error { background:rgba(239,68,68,.15); border:1px solid rgba(239,68,68,.3); color:#ef4444; display:block; }
        .auth-message.info { background:rgba(59,130,246,.15); border:1px solid rgba(59,130,246,.3); color:#60a5fa; display:block; }

        /* User count badge */
        .user-count { text-align:center; margin-top:1rem; font-size:.75rem; color:rgba(255,255,255,.25); }

        @media (max-width:600px) { .auth-card { padding:2rem 1.5rem; } .auth-title h1 { font-size:1.5rem; } .auth-form .form-row { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a></div>
            <ul class="nav-links" id="navLinks">
                <li><a href="travel.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="gallery.html">Gallery</a></li>
                <li><a href="team.html">Team</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="login.html"><i class="fas fa-user"></i> Login</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-logo">
                <a href="travel.html" class="logo-link">
                    <i class="fas fa-paper-plane logo-icon"></i>
                    <span class="logo-text">Travel<span class="logo-accent">Indo</span></span>
                </a>
            </div>

            <div class="auth-title">
                <h1>Buat Akun <span class="gradient-text">Baru</span></h1>
                <p>Daftar gratis dan mulai jelajahi Indonesia</p>
            </div>

            <div id="authMessage" class="auth-message"></div>

            <!-- REGISTER WITH GOOGLE -->
            <div id="googleRegBtn" style="display:flex;justify-content:center"></div>

            <div class="auth-divider">atau daftar dengan email</div>

            <form class="auth-form" id="registerForm" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="regNama">Nama Lengkap</label>
                        <div class="input-wrap">
                            <input type="text" id="regNama" placeholder="Nama lengkap Anda" required>
                            <i class="fas fa-user field-icon"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="regTelepon">No. Telepon</label>
                        <div class="input-wrap">
                            <input type="tel" id="regTelepon" placeholder="+62 812-xxxx">
                            <i class="fas fa-phone field-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <div class="input-wrap">
                        <input type="email" id="regEmail" placeholder="email@contoh.com" required>
                        <i class="fas fa-envelope field-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="regPassword" placeholder="Minimal 6 karakter" required minlength="6">
                        <i class="fas fa-lock field-icon"></i>
                        <button type="button" class="password-toggle" id="togglePw1"><i class="fas fa-eye"></i></button>
                    </div>
                    <div class="password-strength"><div class="str-bar" id="strengthBar"></div></div>
                    <div class="strength-text" id="strengthText"></div>
                </div>

                <div class="form-group">
                    <label for="regConfirm">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <input type="password" id="regConfirm" placeholder="Ulangi password" required>
                        <i class="fas fa-shield-alt field-icon"></i>
                        <button type="button" class="password-toggle" id="togglePw2"><i class="fas fa-eye"></i></button>
                    </div>
                </div>

                <div class="auth-terms">
                    <input type="checkbox" id="agreeTerms" required>
                    <label for="agreeTerms">Saya menyetujui <a href="#">Syarat & Ketentuan</a> serta <a href="#">Kebijakan Privasi</a> TravelIndo.</label>
                </div>

                <button type="submit" class="auth-submit" id="registerBtn">
                    <span>Daftar Sekarang</span> <i class="fas fa-user-plus"></i>
                </button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="login.html">Masuk</a>
            </div>

            <div class="user-count" id="userCount"></div>
        </div>
    </div>

    <!-- Google Identity Services -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
(function() {
    const authEndpoint = 'auth.php';
    const registerBtn = document.getElementById('registerBtn');
    const googleRegBtn = document.getElementById('googleRegBtn');
    const userCount = document.getElementById('userCount');
    const LS_CURRENT_USER_KEY = 'travelindo_current_user';
    let GOOGLE_CLIENT_ID = '';

    if (userCount) {
        userCount.textContent = 'Akun baru akan disimpan ke tabel db_login di phpMyAdmin Laragon.';
    }

    function showMessage(type, text) {
        const el = document.getElementById('authMessage');
        el.className = 'auth-message ' + type;
        el.innerHTML = text;
        el.style.display = 'block';
        el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function getErrorMessage(xhr, fallbackMessage) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON.message;
        }
        return fallbackMessage;
    }

    function postAuth(data) {
        return $.ajax({
            url: authEndpoint,
            method: 'POST',
            data: data,
            dataType: 'json'
        });
    }

    function loadConfig() {
        return postAuth({ action: 'config' })
            .done(function(res) {
                GOOGLE_CLIENT_ID = (res && res.google && res.google.client_id) ? String(res.google.client_id) : '';
            })
            .fail(function() {
                GOOGLE_CLIENT_ID = '';
            });
    }

    function persistCurrentUser(user) {
        if (!user || !user.email) return;
        try {
            localStorage.setItem(LS_CURRENT_USER_KEY, JSON.stringify({
                nama: user.nama || user.email.split('@')[0],
                email: user.email,
                telepon: user.telepon || null,
                provider: user.provider || 'db',
                loginAt: new Date().toISOString()
            }));
        } catch (e) {}
    }

    function initGoogleRegister() {
        if (!GOOGLE_CLIENT_ID || GOOGLE_CLIENT_ID.trim() === '') {
            googleRegBtn.innerHTML =
                '<button class="google-btn" type="button" id="googleRegFallbackBtn" style="max-width:360px">' +
                '<img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">' +
                '<span>Daftar dengan Google</span>' +
                '</button>';
            const fb = document.getElementById('googleRegFallbackBtn');
            if (fb) {
                fb.addEventListener('click', function() {
                    showMessage('info', 'Google Login belum aktif. Isi <strong>GOOGLE_CLIENT_ID</strong> di file <code>.env</code> (lihat <code>.env.example</code>), lalu refresh halaman.');
                });
            }
            return;
        }
        if (!window.google || !google.accounts || !google.accounts.id) {
            setTimeout(initGoogleRegister, 300);
            return;
        }

        google.accounts.id.initialize({
            client_id: GOOGLE_CLIENT_ID,
            callback: function(resp) {
                const credential = resp && resp.credential ? resp.credential : '';
                if (!credential) {
                    showMessage('error', 'Gagal membaca credential Google.');
                    return;
                }
                postAuth({ action: 'google_login', credential: credential })
                    .done(function(res) {
                        if (!res || !res.success) {
                            showMessage('error', (res && res.message) ? res.message : 'Daftar/Login Google gagal.');
                            return;
                        }
                        persistCurrentUser(res.user);
                        showMessage('success', (res.message || 'Berhasil.') + '<br><small>Akun disimpan ke tabel <strong>db_login</strong>.</small>');
                        setTimeout(function(){ window.location.href = 'profile.html'; }, 500);
                    })
                    .fail(function(xhr) {
                        showMessage('error', getErrorMessage(xhr, 'Tidak bisa menghubungi server login Google.'));
                    });
            }
        });

        google.accounts.id.renderButton(googleRegBtn, {
            type: 'standard',
            theme: 'outline',
            size: 'large',
            text: 'signup_with',
            shape: 'pill',
            width: 360
        });
    }

    function restoreRegisterButton() {
        registerBtn.disabled = false;
        registerBtn.innerHTML = '<span>Daftar Sekarang</span> <i class="fas fa-user-plus"></i>';
    }

    document.getElementById('togglePw1').addEventListener('click', function() {
        const inp = document.getElementById('regPassword');
        const ico = this.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            ico.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            inp.type = 'password';
            ico.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    document.getElementById('togglePw2').addEventListener('click', function() {
        const inp = document.getElementById('regConfirm');
        const ico = this.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            ico.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            inp.type = 'password';
            ico.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    document.getElementById('regPassword').addEventListener('input', function() {
        const val = this.value;
        const bar = document.getElementById('strengthBar');
        const txt = document.getElementById('strengthText');
        let score = 0;

        if (val.length >= 6) score++;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const levels = [
            { width: '0%', color: 'transparent', text: '' },
            { width: '20%', color: '#ef4444', text: 'Sangat lemah' },
            { width: '40%', color: '#f59e0b', text: 'Lemah' },
            { width: '60%', color: '#eab308', text: 'Cukup' },
            { width: '80%', color: '#22c55e', text: 'Kuat' },
            { width: '100%', color: '#10b981', text: 'Sangat kuat' }
        ];

        const level = levels[score];
        bar.style.width = level.width;
        bar.style.background = level.color;
        txt.textContent = level.text;
        txt.style.color = level.color;
    });

    loadConfig().always(function() {
        initGoogleRegister();
    });

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const nama = document.getElementById('regNama').value.trim();
        const email = document.getElementById('regEmail').value.trim();
        const telepon = document.getElementById('regTelepon').value.trim();
        const password = document.getElementById('regPassword').value;
        const confirm = document.getElementById('regConfirm').value;
        const agreeTerms = document.getElementById('agreeTerms').checked;

        if (!nama || !email || !password) {
            showMessage('error', 'Nama, email, dan password wajib diisi.');
            return;
        }

        if (!agreeTerms) {
            showMessage('error', 'Silakan setujui syarat dan ketentuan terlebih dahulu.');
            return;
        }

        registerBtn.disabled = true;
        registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        postAuth({
            action: 'register',
            nama: nama,
            email: email,
            telepon: telepon,
            password: password,
            password_confirm: confirm
        })
            .done(function(res) {
                if (!res.success) {
                    showMessage('error', res.message || 'Registrasi gagal.');
                    return;
                }

                showMessage('success', res.message + '<br><small>Mengalihkan ke halaman login...</small>');
                setTimeout(function() {
                    window.location.href = 'login.html?registered=true';
                }, 1500);
            })
            .fail(function(xhr) {
                showMessage('error', getErrorMessage(xhr, 'Tidak bisa menyimpan data ke server. Pastikan Laragon dan MySQL aktif.'));
            })
            .always(function() {
                restoreRegisterButton();
            });
    });

    postAuth({ action: 'check' })
        .done(function(res) {
            if (res.success && res.logged_in) {
                window.location.href = 'login.html';
            }
        });
})();
</script>
</body>
</html>

