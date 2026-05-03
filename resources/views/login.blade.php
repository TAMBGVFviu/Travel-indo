<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login â€” TravelIndo</title>
    <meta name="description" content="Masuk ke akun TravelIndo Anda untuk mengakses booking, riwayat perjalanan, dan fitur eksklusif.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        body { background: linear-gradient(135deg, #0f0f1a 0%, #16213e 50%, #1a1a3e 100%); min-height: 100vh; }

        .auth-wrapper {
            display:flex; align-items:center; justify-content:center;
            min-height:100vh; padding: calc(var(--nav-h) + 2rem) 1.5rem 3rem;
        }
        .auth-card {
            background:rgba(255,255,255,0.03); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px);
            border:1px solid rgba(255,255,255,0.08); border-radius:20px;
            max-width:480px; width:100%; padding:3rem 2.5rem;
            position:relative; overflow:hidden;
            box-shadow:0 25px 60px rgba(0,0,0,0.4); animation:authFadeIn .6s ease-out;
        }
        @keyframes authFadeIn { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
        .auth-card::before { content:''; position:absolute; width:300px; height:300px; background:radial-gradient(circle,rgba(255,107,53,.12) 0%,transparent 70%); top:-100px; right:-100px; pointer-events:none; }
        .auth-card::after { content:''; position:absolute; width:250px; height:250px; background:radial-gradient(circle,rgba(0,210,255,.08) 0%,transparent 70%); bottom:-80px; left:-80px; pointer-events:none; }

        .auth-logo { text-align:center; margin-bottom:2rem; }
        .auth-logo .logo-link { display:inline-flex; align-items:center; gap:.5rem; text-decoration:none; font-size:1.5rem; }
        .auth-logo .logo-icon { color:var(--primary); font-size:1.3rem; }
        .auth-logo .logo-text { color:var(--white); font-weight:700; font-family:var(--font-display); }
        .auth-logo .logo-accent { color:var(--primary); }

        .auth-title { text-align:center; margin-bottom:.5rem; }
        .auth-title h1 { font-family:var(--font-display); font-size:1.8rem; color:var(--white); margin-bottom:.5rem; }
        .auth-title p { color:rgba(255,255,255,.55); font-size:.9rem; }

        .auth-form { position:relative; z-index:2; margin-top:1.5rem; }
        .auth-form .form-group { margin-bottom:1.2rem; }
        .auth-form label { display:block; color:rgba(255,255,255,.75); font-size:.85rem; font-weight:500; margin-bottom:.4rem; }
        .auth-form .input-wrap { position:relative; }
        .auth-form .input-wrap i.field-icon { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:rgba(255,255,255,.35); font-size:.9rem; transition:color .3s; pointer-events:none; }

        .auth-form input[type="email"],
        .auth-form input[type="password"],
        .auth-form input[type="text"] {
            width:100%; padding:.85rem 1rem .85rem 2.8rem;
            background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12);
            border-radius:12px; color:var(--white); font-size:.95rem;
            font-family:inherit; transition:all .3s ease; outline:none;
        }
        .auth-form input:focus { border-color:var(--primary); background:rgba(255,255,255,.08); box-shadow:0 0 0 3px rgba(255,107,53,.15); }
        .auth-form input::placeholder { color:rgba(255,255,255,.30); }

        .password-toggle { position:absolute; right:1rem; top:50%; transform:translateY(-50%); background:none; border:none; color:rgba(255,255,255,.35); cursor:pointer; font-size:.9rem; padding:0; transition:color .3s; z-index:3; }
        .password-toggle:hover { color:var(--primary); }

        .auth-options { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; font-size:.85rem; }
        .auth-options label { display:flex; align-items:center; gap:.4rem; color:rgba(255,255,255,.6); cursor:pointer; margin-bottom:0; }
        .auth-options label input[type="checkbox"] { accent-color:var(--primary); width:16px; height:16px; }
        .auth-options a { color:var(--primary); text-decoration:none; font-weight:500; }

        .auth-submit {
            width:100%; padding:1rem;
            background:linear-gradient(135deg,#ff6b35,#f7931e);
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
        .google-btn:disabled { opacity:.6; cursor:not-allowed; transform:none; }

        .auth-footer { text-align:center; margin-top:1.8rem; color:rgba(255,255,255,.5); font-size:.88rem; }
        .auth-footer a { color:var(--primary); text-decoration:none; font-weight:600; }

        .auth-message { padding:.75rem 1rem; border-radius:12px; font-size:.85rem; margin-bottom:1rem; display:none; line-height:1.5; }
        .auth-message.success { background:rgba(16,185,129,.15); border:1px solid rgba(16,185,129,.3); color:#10b981; display:block; }
        .auth-message.error { background:rgba(239,68,68,.15); border:1px solid rgba(239,68,68,.3); color:#ef4444; display:block; }
        .auth-message.info { background:rgba(59,130,246,.15); border:1px solid rgba(59,130,246,.3); color:#60a5fa; display:block; }

        .user-profile { text-align:center; position:relative; z-index:2; }
        .user-profile img { width:80px; height:80px; border-radius:50%; border:3px solid var(--primary); margin-bottom:1rem; object-fit:cover; }
        .user-profile .user-initial { width:80px; height:80px; border-radius:50%; border:3px solid var(--primary); margin:0 auto 1rem; display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:700; color:#fff; background:linear-gradient(135deg,#ff6b35,#f7931e); }
        .user-profile h3 { color:var(--white); font-size:1.2rem; margin-bottom:.3rem; }
        .user-profile p { color:rgba(255,255,255,.5); font-size:.88rem; margin-bottom:1.5rem; }
        .logout-btn { padding:.6rem 1.5rem; background:rgba(239,68,68,.15); border:1px solid rgba(239,68,68,.3); color:#ef4444; border-radius:10px; cursor:pointer; font-family:inherit; font-size:.88rem; transition:all .3s; }
        .logout-btn:hover { background:rgba(239,68,68,.3); }

        @media (max-width:500px) { .auth-card { padding:2rem 1.5rem; } .auth-title h1 { font-size:1.5rem; } }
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
                <li><a href="destinasi.html">Destinasi</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="profile.html"><i class="fas fa-user-circle"></i> Profil</a></li>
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

            <!-- LOGIN FORM -->
            <div id="loginSection">
                <div class="auth-title">
                    <h1>Selamat Datang <span class="gradient-text">Kembali</span></h1>
                    <p>Masuk ke akun Anda untuk melanjutkan perjalanan</p>
                </div>

                <div id="authMessage" class="auth-message"></div>

                <form class="auth-form" id="loginForm" novalidate>
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <div class="input-wrap">
                            <input type="email" id="loginEmail" placeholder="masukkan email Anda" required>
                            <i class="fas fa-envelope field-icon"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <div class="input-wrap">
                            <input type="password" id="loginPassword" placeholder="masukkan password" required>
                            <i class="fas fa-lock field-icon"></i>
                            <button type="button" class="password-toggle" id="toggleLoginPw">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="auth-options">
                        <label><input type="checkbox" id="rememberMe"> Ingat saya</label>
                        <a href="#" id="forgotPw">Lupa password?</a>
                    </div>
                    <button type="submit" class="auth-submit" id="loginBtn">
                        <span>Masuk</span> <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="auth-divider">atau masuk dengan</div>

                <div id="googleLoginBtn" style="display:flex;justify-content:center"></div>

                <div class="auth-footer">
                    Belum punya akun? <a href="register.html">Daftar Sekarang</a>
                </div>
            </div>

            <!-- USER PROFILE (shown after login) -->
            <div id="profileSection" style="display:none">
                <div class="user-profile">
                    <div class="user-initial" id="userInitial"></div>
                    <img id="userAvatar" src="" alt="" style="display:none">
                    <h3 id="userName"></h3>
                    <p id="userEmail"></p>
                    <p style="color:rgba(255,255,255,.35);font-size:.78rem;margin-bottom:1.5rem" id="loginMethod"></p>
                    <div style="display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap">
                        <a href="profile.html" class="auth-submit" style="width:auto;padding:.7rem 1.5rem;font-size:.9rem;text-decoration:none">
                            <i class="fas fa-user-cog"></i> Ke Profil
                        </a>
                        <a href="travel.html" class="auth-submit" style="width:auto;padding:.7rem 1.5rem;font-size:.9rem;text-decoration:none;background:linear-gradient(135deg,#667eea,#764ba2)">
                            <i class="fas fa-home"></i> Ke Beranda
                        </a>
                        <button class="logout-btn" id="logoutBtn" type="button">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Identity Services -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
(function() {
    const authEndpoint = 'auth.php';
    const loginBtn = document.getElementById('loginBtn');
    const googleBtn = document.getElementById('googleLoginBtn');
    const logoutBtn = document.getElementById('logoutBtn');
    const LS_CURRENT_USER_KEY = 'travelindo_current_user';
    let GOOGLE_CLIENT_ID = '';

    function persistCurrentUser(user) {
        if (!user || !user.email) return;
        try {
            const payload = {
                nama: user.nama || user.email.split('@')[0],
                email: user.email,
                telepon: user.telepon || null,
                provider: user.provider || 'db',
                loginAt: new Date().toISOString()
            };
            localStorage.setItem(LS_CURRENT_USER_KEY, JSON.stringify(payload));
        } catch (e) {
            // ignore storage errors (private mode, quota, etc)
        }
    }

    function clearCurrentUser() {
        try {
            localStorage.removeItem(LS_CURRENT_USER_KEY);
        } catch (e) {
            // ignore
        }
    }

    function showMessage(type, text) {
        const el = document.getElementById('authMessage');
        el.className = 'auth-message ' + type;
        el.innerHTML = text;
        el.style.display = 'block';
    }

    function getErrorMessage(xhr, fallbackMessage) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON.message;
        }
        return fallbackMessage;
    }

    function showProfile(user) {
        const displayName = user.nama || user.email.split('@')[0];
        document.getElementById('loginSection').style.display = 'none';
        document.getElementById('profileSection').style.display = 'block';
        document.getElementById('userName').textContent = displayName;
        document.getElementById('userEmail').textContent = user.email;
        document.getElementById('userInitial').textContent = displayName.charAt(0).toUpperCase();
        document.getElementById('userInitial').style.display = 'flex';
        document.getElementById('userAvatar').style.display = 'none';
        document.getElementById('loginMethod').textContent = 'Login via database MySQL (tabel db_login)';
        persistCurrentUser(user);
    }

    function showLoginForm() {
        document.getElementById('loginSection').style.display = 'block';
        document.getElementById('profileSection').style.display = 'none';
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

    function initGoogleLogin() {
        if (!GOOGLE_CLIENT_ID || GOOGLE_CLIENT_ID.trim() === '') {
            // No config: still show a button with info
            googleBtn.innerHTML =
                '<button class="google-btn" type="button" id="googleLoginFallbackBtn" style="max-width:320px">' +
                '<img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">' +
                '<span>Masuk dengan Google</span>' +
                '</button>';
            const fb = document.getElementById('googleLoginFallbackBtn');
            if (fb) {
                fb.addEventListener('click', function() {
                    showMessage('info', 'Google Login belum aktif. Isi <strong>GOOGLE_CLIENT_ID</strong> di file <code>.env</code> (lihat <code>.env.example</code>), lalu refresh halaman.');
                });
            }
            return;
        }
        if (!window.google || !google.accounts || !google.accounts.id) {
            // Script not loaded yet; try again shortly
            setTimeout(initGoogleLogin, 300);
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

                // exchange credential -> session + db
                postAuth({ action: 'google_login', credential: credential })
                    .done(function(res) {
                        if (!res || !res.success) {
                            showMessage('error', (res && res.message) ? res.message : 'Login Google gagal.');
                            return;
                        }
                        showMessage('success', (res.message || 'Login Google berhasil.') + '<br><small>Akun disimpan ke tabel <strong>db_login</strong>.</small>');
                        setTimeout(function() { showProfile(res.user); }, 400);
                    })
                    .fail(function(xhr) {
                        showMessage('error', getErrorMessage(xhr, 'Tidak bisa menghubungi server login Google.'));
                    });
            }
        });

        google.accounts.id.renderButton(googleBtn, {
            type: 'standard',
            theme: 'outline',
            size: 'large',
            text: 'signin_with',
            shape: 'pill',
            width: 320
        });
    }

    function restoreLoginButton() {
        loginBtn.disabled = false;
        loginBtn.innerHTML = '<span>Masuk</span> <i class="fas fa-arrow-right"></i>';
    }

    function checkSession() {
        postAuth({ action: 'check' })
            .done(function(res) {
                if (res.success && res.logged_in && res.user) {
                    persistCurrentUser(res.user);
                    showProfile(res.user);
                } else {
                    showLoginForm();
                }
            })
            .fail(function() {
                showLoginForm();
            });
    }

    document.getElementById('toggleLoginPw').addEventListener('click', function() {
        const inp = document.getElementById('loginPassword');
        const ico = this.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            ico.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            inp.type = 'password';
            ico.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value;

        if (!email || !password) {
            showMessage('error', 'Silakan isi email dan password.');
            return;
        }

        loginBtn.disabled = true;
        loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        postAuth({
            action: 'login',
            email: email,
            password: password
        })
            .done(function(res) {
                if (!res.success) {
                    showMessage('error', res.message || 'Login gagal.');
                    return;
                }

                showMessage('success', res.message + '<br><small>Data dibaca dari tabel <strong>db_login</strong> di phpMyAdmin.</small>');
                setTimeout(function() {
                    persistCurrentUser(res.user);
                    showProfile(res.user);
                }, 700);
            })
            .fail(function(xhr) {
                showMessage('error', getErrorMessage(xhr, 'Tidak bisa menghubungi server login. Pastikan Laragon dan MySQL aktif.'));
            })
            .always(function() {
                restoreLoginButton();
            });
    });

    loadConfig().always(function() {
        initGoogleLogin();
    });

    logoutBtn.addEventListener('click', function() {
        postAuth({ action: 'logout' })
            .done(function(res) {
                clearCurrentUser();
                showLoginForm();
                showMessage('success', res.message || 'Anda telah logout.');
            })
            .fail(function() {
                showMessage('error', 'Logout gagal. Coba lagi.');
            });
    });

    document.getElementById('forgotPw').addEventListener('click', function(e) {
        e.preventDefault();
        showMessage('info', 'Fitur lupa password belum dibuat. Password di database disimpan aman dalam bentuk hash, jadi reset password perlu dibuat dari backend.');
    });

    const params = new URLSearchParams(window.location.search);
    if (params.get('registered') === 'true') {
        showMessage('success', 'Registrasi berhasil. Silakan login dengan akun yang sudah masuk ke tabel db_login.');
    }
    if (params.get('logout') === '1') {
        showMessage('success', 'Anda telah berhasil logout.');
    }

    checkSession();
})();
</script>
</body>
</html>

