<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – TravelIndo</title>
    <meta name="description" content="Masuk ke akun TravelIndo Anda untuk mengakses booking, riwayat perjalanan, dan fitur eksklusif.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        :root {
            --orange:     #ff6b35;
            --orange2:    #f7931e;
            --green:      #10b981;
            --green2:     #34d399;
            --nav-h:      70px;
        }

        * { box-sizing: border-box; }

        body {
            background: linear-gradient(135deg, #0a0d1a 0%, #111827 60%, #0f172a 100%);
            min-height: 100vh;
            font-family: 'Outfit', sans-serif;
        }

        /* ── Wrapper ── */
        .auth-wrapper {
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh;
            padding: calc(var(--nav-h) + 2rem) 1.5rem 3rem;
        }

        /* ── Card ── */
        .auth-card {
            width: 100%; max-width: 460px;
            background: rgba(255,255,255,.035);
            backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 24px;
            padding: 2.8rem 2.4rem;
            position: relative; overflow: hidden;
            box-shadow: 0 30px 70px rgba(0,0,0,.55);
            animation: cardIn .55s cubic-bezier(.22,1,.36,1) both;
            transition: border-color .4s;
        }
        @keyframes cardIn { from{opacity:0;transform:translateY(32px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideInX { from{opacity:0;transform:translateX(28px)} to{opacity:1;transform:translateX(0)} }
        .slide-in { animation: slideInX .3s ease-out both; }

        /* glows */
        .auth-card::before {
            content:''; position:absolute; inset:0; pointer-events:none;
            background: radial-gradient(ellipse 280px 220px at 85% -10%, rgba(255,107,53,.13), transparent);
            transition: background .5s;
        }
        .auth-card::after {
            content:''; position:absolute; pointer-events:none;
            width:240px; height:240px; border-radius:50%;
            background: radial-gradient(circle, rgba(0,210,255,.06), transparent 70%);
            bottom:-80px; left:-60px;
        }
        .auth-card.guide-theme::before {
            background: radial-gradient(ellipse 280px 220px at 85% -10%, rgba(16,185,129,.18), transparent);
        }
        .auth-card.guide-theme { border-color: rgba(16,185,129,.22); }

        /* ── Logo ── */
        .auth-logo {
            text-align: center; margin-bottom: 2rem; position: relative; z-index: 2;
        }
        .auth-logo a {
            display: inline-flex; align-items: center; gap: .5rem; text-decoration: none; font-size: 1.45rem;
        }
        .auth-logo .li { color: var(--orange); font-size: 1.25rem; }
        .auth-logo .lt { color: #fff; font-weight: 700; }
        .auth-logo .la { color: var(--orange); }

        /* ─────────────────────────────────────
           STEP 1 ─ PILIH PERAN
        ───────────────────────────────────── */
        #stepRole { position:relative; z-index:2; }

        .step-title { text-align:center; margin-bottom:2rem; }
        .step-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem; color:#fff; margin-bottom:.45rem; font-weight:700;
        }
        .step-title p { color:rgba(255,255,255,.48); font-size:.9rem; line-height:1.5; }

        .role-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:1.8rem; }

        .role-card {
            border-radius:18px; padding:1.6rem 1rem 1.4rem;
            text-align:center; cursor:pointer;
            border: 2px solid rgba(255,255,255,.09);
            background: rgba(255,255,255,.04);
            transition: all .25s ease; user-select:none;
            position:relative; overflow:hidden;
        }
        .role-card:hover { transform:translateY(-4px); background:rgba(255,255,255,.08); }

        /* User card */
        .role-card.u-card.sel {
            background: rgba(255,107,53,.12);
            border-color: rgba(255,107,53,.65);
            box-shadow: 0 0 0 3px rgba(255,107,53,.2), 0 10px 28px rgba(255,107,53,.12);
        }
        /* Guide card */
        .role-card.g-card.sel {
            background: rgba(16,185,129,.12);
            border-color: rgba(16,185,129,.65);
            box-shadow: 0 0 0 3px rgba(16,185,129,.2), 0 10px 28px rgba(16,185,129,.1);
        }

        .rc-check {
            display:none; position:absolute; top:10px; right:10px;
            width:22px; height:22px; border-radius:50%;
            align-items:center; justify-content:center; font-size:.62rem; color:#fff; z-index:2;
        }
        .u-card.sel .rc-check { display:flex; background:var(--orange); }
        .g-card.sel .rc-check { display:flex; background:var(--green); }

        .rc-icon  { font-size:2.6rem; display:block; margin-bottom:.8rem; }
        .rc-label { font-size:1rem; font-weight:700; color:#fff; margin-bottom:.25rem; }
        .rc-desc  { font-size:.74rem; color:rgba(255,255,255,.42); line-height:1.45; }
        .u-card.sel .rc-label { color:var(--orange); }
        .g-card.sel .rc-label { color:var(--green); }

        /* Next button */
        .next-btn {
            width:100%; padding:1rem 1.5rem;
            border:none; border-radius:14px; color:#fff;
            font-size:.98rem; font-weight:700; font-family:inherit; cursor:pointer;
            display:flex; align-items:center; justify-content:center; gap:.6rem;
            background: linear-gradient(135deg, var(--orange), var(--orange2));
            opacity:.35; pointer-events:none; transition:all .3s;
        }
        .next-btn.on  { opacity:1; pointer-events:auto; }
        .next-btn.on:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(255,107,53,.4); }
        .next-btn.gm  { background:linear-gradient(135deg, var(--green), var(--green2)); }
        .next-btn.gm.on:hover { box-shadow:0 8px 28px rgba(16,185,129,.4); }

        .step1-foot { text-align:center; margin-top:1.4rem; color:rgba(255,255,255,.4); font-size:.86rem; }
        .step1-foot a { color:var(--orange); font-weight:600; text-decoration:none; }

        /* ─────────────────────────────────────
           STEP 2a ─ LOGIN PENGGUNA
        ───────────────────────────────────── */
        #stepUser { display:none; position:relative; z-index:2; }

        /* Top bar */
        .top-bar {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:1.5rem;
        }
        .role-pill {
            display:inline-flex; align-items:center; gap:.4rem;
            padding:.35rem .9rem; border-radius:30px; font-size:.76rem; font-weight:700;
        }
        .pill-user  { background:rgba(255,107,53,.15); color:var(--orange); border:1px solid rgba(255,107,53,.3); }
        .pill-guide { background:rgba(16,185,129,.15); color:var(--green);  border:1px solid rgba(16,185,129,.3); }
        .back-link {
            background:none; border:none; color:rgba(255,255,255,.35);
            font-size:.78rem; cursor:pointer; padding:0; font-family:inherit;
            display:flex; align-items:center; gap:.3rem; transition:color .2s;
        }
        .back-link:hover { color:rgba(255,255,255,.7); }

        /* User login title */
        .user-title { text-align:center; margin-bottom:1.6rem; }
        .user-title h1 { font-family:'Playfair Display',serif; font-size:1.65rem; color:#fff; margin-bottom:.4rem; }
        .user-title p  { color:rgba(255,255,255,.48); font-size:.88rem; }

        /* GOOGLE — primary for users */
        .google-primary {
            width:100%; padding:1rem;
            background: #fff; border:none; border-radius:14px;
            display:flex; align-items:center; justify-content:center; gap:.85rem;
            font-size:.98rem; font-weight:600; color:#1f2937;
            font-family:inherit; cursor:pointer; transition:all .25s;
            box-shadow:0 2px 12px rgba(0,0,0,.25);
            margin-bottom: .5rem;
        }
        .google-primary:hover { transform:translateY(-2px); box-shadow:0 6px 24px rgba(0,0,0,.35); }
        .google-primary img { width:22px; height:22px; }
        .google-primary:disabled { opacity:.55; cursor:not-allowed; transform:none; }

        #googleRenderWrap { display:flex; justify-content:center; margin-bottom:.5rem; }

        /* OR divider */
        .or-div {
            display:flex; align-items:center; gap:.9rem;
            margin:1.2rem 0; color:rgba(255,255,255,.28); font-size:.8rem;
        }
        .or-div::before,.or-div::after { content:''; flex:1; height:1px; background:rgba(255,255,255,.1); }

        /* Form fields (shared) */
        .f-group { margin-bottom:1rem; }
        .f-group label { display:block; color:rgba(255,255,255,.65); font-size:.82rem; font-weight:600; margin-bottom:.35rem; }
        .f-wrap { position:relative; }
        .f-icon  { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:rgba(255,255,255,.3); font-size:.85rem; pointer-events:none; }
        .f-wrap input {
            width:100%; padding:.86rem 1rem .86rem 2.75rem;
            background:rgba(255,255,255,.06); border:1.5px solid rgba(255,255,255,.1);
            border-radius:12px; color:#fff; font-size:.93rem;
            font-family:inherit; outline:none; transition:all .25s;
        }
        .f-wrap input::placeholder { color:rgba(255,255,255,.25); }
        .f-wrap input:focus {
            border-color:var(--orange); background:rgba(255,255,255,.09);
            box-shadow:0 0 0 3px rgba(255,107,53,.15);
        }
        .guide-theme .f-wrap input:focus {
            border-color:var(--green); box-shadow:0 0 0 3px rgba(16,185,129,.15);
        }
        .pw-eye {
            position:absolute; right:1rem; top:50%; transform:translateY(-50%);
            background:none; border:none; color:rgba(255,255,255,.3); cursor:pointer;
            font-size:.88rem; padding:0; transition:color .2s; z-index:3;
        }
        .pw-eye:hover { color:rgba(255,255,255,.7); }

        .f-options {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:1.3rem; font-size:.83rem;
        }
        .f-options label { display:flex; align-items:center; gap:.4rem; color:rgba(255,255,255,.52); cursor:pointer; }
        .f-options label input { accent-color:var(--orange); width:15px; height:15px; }
        .f-options a { color:var(--orange); text-decoration:none; font-weight:600; }

        /* Submit */
        .sub-btn {
            width:100%; padding:1rem;
            border:none; border-radius:13px; color:#fff;
            font-size:.97rem; font-weight:700; font-family:inherit; cursor:pointer;
            display:flex; align-items:center; justify-content:center; gap:.5rem;
            transition:all .3s;
        }
        .sub-btn.orange { background:linear-gradient(135deg, var(--orange), var(--orange2)); }
        .sub-btn.orange:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(255,107,53,.38); }
        .sub-btn.green  { background:linear-gradient(135deg, var(--green), var(--green2)); }
        .sub-btn.green:hover  { transform:translateY(-2px); box-shadow:0 8px 28px rgba(16,185,129,.4); }
        .sub-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; box-shadow:none; }

        .user-foot { text-align:center; margin-top:1.3rem; color:rgba(255,255,255,.4); font-size:.86rem; }
        .user-foot a { color:var(--orange); font-weight:600; text-decoration:none; }

        /* Alert */
        .a-msg {
            padding:.75rem 1rem; border-radius:12px;
            font-size:.84rem; margin-bottom:1rem; line-height:1.5; display:none;
        }
        .a-msg.s { background:rgba(16,185,129,.14); border:1px solid rgba(16,185,129,.3); color:#6ee7b7; display:block; }
        .a-msg.e { background:rgba(239,68,68,.13);  border:1px solid rgba(239,68,68,.3);  color:#fca5a5; display:block; }
        .a-msg.i { background:rgba(59,130,246,.13); border:1px solid rgba(59,130,246,.3); color:#93c5fd; display:block; }

        /* ─────────────────────────────────────
           STEP 2b ─ LOGIN TOUR GUIDE
           (Completely different dark green theme)
        ───────────────────────────────────── */
        #stepGuide { display:none; position:relative; z-index:2; }

        /* Guide header banner */
        .guide-banner {
            background: linear-gradient(135deg, rgba(16,185,129,.18) 0%, rgba(5,150,105,.1) 100%);
            border: 1px solid rgba(16,185,129,.2);
            border-radius:16px; padding:1.4rem 1.4rem 1.2rem;
            margin-bottom:1.6rem;
            display:flex; align-items:center; gap:1rem;
        }
        .guide-banner-icon {
            width:54px; height:54px; border-radius:14px; flex-shrink:0;
            background: linear-gradient(135deg, var(--green), var(--green2));
            display:flex; align-items:center; justify-content:center;
            font-size:1.7rem;
        }
        .guide-banner-text h2 { color:#fff; font-size:1.1rem; font-weight:700; margin-bottom:.25rem; }
        .guide-banner-text p  { color:rgba(255,255,255,.5); font-size:.8rem; line-height:1.45; }

        /* Guide badge features */
        .guide-features {
            display:flex; gap:8px; flex-wrap:wrap; margin-bottom:1.5rem;
        }
        .gf-chip {
            display:inline-flex; align-items:center; gap:.35rem;
            padding:.3rem .75rem; border-radius:20px; font-size:.73rem; font-weight:600;
            background:rgba(16,185,129,.1); border:1px solid rgba(16,185,129,.2); color:rgba(255,255,255,.65);
        }
        .gf-chip i { color:var(--green); font-size:.7rem; }

        .guide-form-title { color:rgba(255,255,255,.6); font-size:.82rem; font-weight:600; margin-bottom:.9rem; text-transform:uppercase; letter-spacing:.06em; }

        /* Guide input focus override */
        #stepGuide .f-wrap input:focus {
            border-color:var(--green); box-shadow:0 0 0 3px rgba(16,185,129,.15);
        }
        #stepGuide .f-options a { color:var(--green); }

        .guide-security {
            margin-top:1rem; padding:.65rem .9rem;
            background:rgba(16,185,129,.07); border:1px solid rgba(16,185,129,.15);
            border-radius:10px; font-size:.76rem; color:rgba(255,255,255,.48);
            display:flex; align-items:center; gap:.5rem;
        }
        .guide-security i { color:var(--green); }

        .guide-foot { text-align:center; margin-top:1.3rem; color:rgba(255,255,255,.35); font-size:.82rem; }

        /* ─────────────────────────────────────
           STEP 3 ─ PROFILE (sudah login)
        ───────────────────────────────────── */
        #stepProfile { display:none; position:relative; z-index:2; text-align:center; }

        .pa-wrap { margin-bottom:1rem; }
        .pa {
            width:86px; height:86px; border-radius:50%;
            background:linear-gradient(135deg,var(--orange),var(--orange2));
            margin:0 auto; display:flex; align-items:center; justify-content:center;
            font-size:2.2rem; font-weight:800; color:#fff;
            border:3px solid rgba(255,107,53,.35); box-shadow:0 6px 24px rgba(255,107,53,.2);
        }
        .pa.guide-av {
            background:linear-gradient(135deg,var(--green),var(--green2));
            border-color:rgba(16,185,129,.35); box-shadow:0 6px 24px rgba(16,185,129,.18);
        }
        #pName  { color:#fff; font-size:1.25rem; font-weight:700; margin-bottom:.3rem; }
        #pEmail { color:rgba(255,255,255,.45); font-size:.875rem; margin-bottom:.3rem; }
        #pRole  { color:rgba(255,255,255,.3);  font-size:.78rem; margin-bottom:2rem; }

        .p-actions { display:flex; gap:.75rem; justify-content:center; flex-wrap:wrap; }
        .pa-btn {
            padding:.75rem 1.4rem; border:none; border-radius:12px; cursor:pointer;
            font-family:inherit; font-size:.88rem; font-weight:600;
            display:inline-flex; align-items:center; gap:.4rem; text-decoration:none;
            transition:all .25s;
        }
        .pa-btn.o { background:linear-gradient(135deg,var(--orange),var(--orange2)); color:#fff; }
        .pa-btn.o:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(255,107,53,.35); }
        .pa-btn.p { background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; }
        .pa-btn.p:hover { transform:translateY(-2px); }
        .pa-btn.r { background:rgba(239,68,68,.12); border:1px solid rgba(239,68,68,.25); color:#fca5a5; }
        .pa-btn.r:hover { background:rgba(239,68,68,.25); }

        /* ─── Responsive ─── */
        @media(max-width:500px){
            .auth-card { padding:2rem 1.2rem; }
            .step-title h1, .user-title h1 { font-size:1.45rem; }
            .role-grid { gap:10px; }
        }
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
        <div class="auth-card" id="authCard">

            <!-- Logo -->
            <div class="auth-logo">
                <a href="travel.html">
                    <i class="fas fa-paper-plane li"></i>
                    <span class="lt">Travel<span class="la">Indo</span></span>
                </a>
            </div>

            <!-- ══════════════════════════════════
                 STEP 1 ─ PILIH PERAN
            ══════════════════════════════════ -->
            <div id="stepRole">
                <div class="step-title">
                    <h1>Masuk Sebagai <span class="gradient-text">Siapa?</span></h1>
                    <p>Pilih peran Anda untuk melanjutkan ke tampilan login yang sesuai</p>
                </div>

                <div class="role-grid">
                    <div class="role-card u-card" id="cardUser" onclick="pickRole('user')">
                        <span class="rc-check"><i class="fas fa-check"></i></span>
                        <span class="rc-icon">✈️</span>
                        <div class="rc-label">Pengguna</div>
                        <div class="rc-desc">Wisatawan yang ingin booking & kelola perjalanan</div>
                    </div>
                    <div class="role-card g-card" id="cardGuide" onclick="pickRole('guide')">
                        <span class="rc-check"><i class="fas fa-check"></i></span>
                        <span class="rc-icon">🗺️</span>
                        <div class="rc-label">Tour Guide</div>
                        <div class="rc-desc">Pemandu wisata profesional TravelIndo</div>
                    </div>
                </div>

                <button class="next-btn" id="nextBtn" onclick="goStep2()">
                    <span id="nextTxt">Pilih salah satu peran</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

                <div class="step1-foot">
                    Belum punya akun? <a href="register.html">Daftar Sekarang</a>
                </div>
            </div>

            <!-- ══════════════════════════════════
                 STEP 2a ─ LOGIN PENGGUNA
                 (Google sebagai opsi utama)
            ══════════════════════════════════ -->
            <div id="stepUser">
                <div class="top-bar">
                    <span class="role-pill pill-user">✈️ Pengguna</span>
                    <button class="back-link" onclick="goStep1()">
                        <i class="fas fa-chevron-left" style="font-size:.65rem"></i> Ganti Peran
                    </button>
                </div>

                <div class="user-title">
                    <h1>Selamat Datang <span class="gradient-text">Kembali</span></h1>
                    <p>Masuk ke akun Anda untuk melanjutkan perjalanan impian</p>
                </div>

                <div class="a-msg" id="msgUser"></div>

                <!-- ★ Google Login — PRIMARY BUTTON ★ -->
                <div id="googleRenderWrap"></div>
                <!-- Fallback button (shown if GOOGLE_CLIENT_ID not set) -->
                <button class="google-primary" id="googleFallbackBtn" style="display:none" onclick="onGoogleFallback()">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                    Lanjutkan dengan Google
                </button>

                <div class="or-div">atau masuk dengan email</div>

                <!-- Email + Password -->
                <form id="formUser" novalidate>
                    <div class="f-group">
                        <label>Email</label>
                        <div class="f-wrap">
                            <i class="fas fa-envelope f-icon"></i>
                            <input type="email" id="uEmail" placeholder="email@contoh.com" autocomplete="email" required>
                        </div>
                    </div>
                    <div class="f-group">
                        <label>Password</label>
                        <div class="f-wrap">
                            <i class="fas fa-lock f-icon"></i>
                            <input type="password" id="uPass" placeholder="masukkan password" autocomplete="current-password" required>
                            <button type="button" class="pw-eye" onclick="togglePw('uPass',this)"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="f-options">
                        <label><input type="checkbox" id="remU"> Ingat saya</label>
                        <a href="#" onclick="forgotPw(event,'msgUser')">Lupa password?</a>
                    </div>
                    <button type="submit" class="sub-btn orange" id="subUser">
                        <span id="subUserTxt">Masuk</span>
                        <i class="fas fa-arrow-right" id="subUserIco"></i>
                    </button>
                </form>

                <div class="user-foot">
                    Belum punya akun? <a href="register.html">Daftar Sekarang</a>
                </div>
            </div>

            <!-- ══════════════════════════════════
                 STEP 2b ─ LOGIN TOUR GUIDE
                 (Hanya Google Login)
            ══════════════════════════════════ -->
            <div id="stepGuide">
                <div class="top-bar">
                    <span class="role-pill pill-guide">🗺️ Tour Guide</span>
                    <button class="back-link" onclick="goStep1()">
                        <i class="fas fa-chevron-left" style="font-size:.65rem"></i> Ganti Peran
                    </button>
                </div>

                <div class="user-title" style="margin-bottom: 2rem;">
                    <h1>Portal <span class="gradient-text" style="background: linear-gradient(135deg, var(--green), var(--green2)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tour Guide</span></h1>
                    <p>Khusus pemandu wisata, silakan masuk menggunakan akun Google Anda</p>
                </div>

                <div class="a-msg" id="msgGuide"></div>

                <!-- Google login for guide -->
                <div id="googleGuideWrap" style="display: flex; justify-content: center; margin-bottom: 1.5rem;"></div>
                <button class="google-primary" id="googleGuideFallback" style="display:none" onclick="onGoogleGuideFallback()">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                    Lanjutkan dengan Google
                </button>

                <div class="guide-security" style="margin-top: 2rem;">
                    <i class="fas fa-shield-alt" style="color: var(--green);"></i>
                    <span>Login Tour Guide wajib menggunakan akun Google yang terdaftar/terhubung.</span>
                </div>
            </div>

            <!-- ══════════════════════════════════
                 STEP 3 ─ SUDAH LOGIN
            ══════════════════════════════════ -->
            <div id="stepProfile">
                <div class="pa-wrap">
                    <div class="pa" id="pAvatar"></div>
                </div>
                <p id="pName"></p>
                <p id="pEmail"></p>
                <p id="pRole"></p>
                <div class="p-actions">
                    <a href="profile.html" class="pa-btn o"><i class="fas fa-user-cog"></i> Ke Profil</a>
                    <a href="travel.html"  class="pa-btn p"><i class="fas fa-home"></i> Ke Beranda</a>
                    <button class="pa-btn r" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </div>
            </div>

        </div><!-- /.auth-card -->
    </div><!-- /.auth-wrapper -->

    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
    /* ════════════════════════════════════════════════════
       TravelIndo — Login
       Steps:
         stepRole   → pilih peran
         stepUser   → login Pengguna (Google + email/pw)
         stepGuide  → login Tour Guide (email/pw only, green theme)
         stepProfile → sudah login
    ════════════════════════════════════════════════════ */

    const EP  = 'auth.php';
    const LSK = 'travelindo_current_user';
    let role  = null;        // 'user' | 'guide'
    let GID   = '';          // Google Client ID

    /* ─── Utils ─── */
    const $id = id => document.getElementById(id);

    function show(id) {
        ['stepRole','stepUser','stepGuide','stepProfile'].forEach(s =>
            $id(s).style.display = (s === id) ? 'block' : 'none'
        );
    }

    function setMsg(elId, type, html) {
        const el = $id(elId);
        el.className = 'a-msg ' + type;
        el.innerHTML = html;
    }

    function clearMsg(elId) {
        const el = $id(elId);
        el.className = 'a-msg'; el.innerHTML = ''; el.style.display = 'none';
    }

    function post(data) { return $.ajax({ url:EP, method:'POST', data, dataType:'json' }); }

    function saveLS(u) {
        try { localStorage.setItem(LSK, JSON.stringify({
            nama: u.nama||u.email.split('@')[0], email:u.email,
            role:u.role, provider:u.provider||'db', loginAt:new Date().toISOString()
        })); } catch(_){}
    }
    function clearLS() { try { localStorage.removeItem(LSK); } catch(_){} }

    function togglePw(inpId, btn) {
        const inp = $id(inpId);
        const ico = btn.querySelector('i');
        inp.type = inp.type === 'password' ? 'text' : 'password';
        ico.classList.toggle('fa-eye', inp.type === 'password');
        ico.classList.toggle('fa-eye-slash', inp.type === 'text');
    }

    function forgotPw(e, msgId) {
        e.preventDefault();
        setMsg(msgId,'i','Fitur lupa password belum tersedia. Hubungi admin untuk reset password Anda.');
    }

    /* ─── STEP 1: Role Picker ─── */
    function pickRole(r) {
        role = r;
        $id('cardUser').classList.toggle('sel',  r === 'user');
        $id('cardGuide').classList.toggle('sel', r === 'guide');
        const btn = $id('nextBtn');
        btn.classList.add('on');
        btn.classList.toggle('gm', r === 'guide');
        $id('nextTxt').textContent = r === 'user' ? 'Lanjut sebagai Pengguna' : 'Lanjut sebagai Tour Guide';
    }

    function goStep2() {
        if (!role) return;
        if (role === 'user') {
            $id('authCard').classList.remove('guide-theme');
            clearMsg('msgUser');
            show('stepUser');
            $id('stepUser').classList.add('slide-in');
            $id('uEmail').focus();
        } else {
            $id('authCard').classList.add('guide-theme');
            clearMsg('msgGuide');
            show('stepGuide');
            $id('stepGuide').classList.add('slide-in');
        }
    }

    function goStep1() {
        $id('authCard').classList.remove('guide-theme');
        show('stepRole');
        $id('stepRole').classList.add('slide-in');
    }

    /* ─── STEP 2a: USER LOGIN ─── */

    /* Google primary */
    function onGoogleFallback() {
        setMsg('msgUser','i','Google Login belum aktif. Isi <strong>GOOGLE_CLIENT_ID</strong> di file <code>.env</code> lalu refresh.');
    }

    let googleInitialized = false;

    function initGoogle() {
        if (!GID) {
            $id('googleFallbackBtn').style.display = 'flex';
            $id('googleGuideFallback').style.display = 'flex';
            return;
        }
        if (!window.google || !google.accounts) { setTimeout(initGoogle, 300); return; }
        if (googleInitialized) return;
        googleInitialized = true;

        // Single callback handles both user & guide contexts
        google.accounts.id.initialize({
            client_id: GID,
            callback: function(resp) {
                const activeMsg = (role === 'guide') ? 'msgGuide' : 'msgUser';
                if (!resp.credential) { setMsg(activeMsg,'e','Gagal membaca credential Google.'); return; }
                post({ action:'google_login', credential: resp.credential, role: (role === 'guide' ? 'tour_guide' : 'user') })
                    .done(res => {
                        if (!res.success) { setMsg(activeMsg,'e', res.message||'Login Google gagal.'); return; }
                        setMsg(activeMsg,'s', res.message||'Login Google berhasil!');
                        saveLS(res.user);
                        if (res.redirect) setTimeout(()=>{ window.location.href = res.redirect; }, 900);
                        else setTimeout(()=> showProfile(res.user), 700);
                    })
                    .fail(()=> setMsg(activeMsg,'e','Gagal menghubungi server.'));
            }
        });

        // Render button for PENGGUNA
        google.accounts.id.renderButton($id('googleRenderWrap'), {
            type:'standard', theme:'filled_blue', size:'large',
            text:'signin_with', shape:'pill', width:390
        });

        // Render button for TOUR GUIDE
        google.accounts.id.renderButton($id('googleGuideWrap'), {
            type:'standard', theme:'filled_black', size:'large',
            text:'signin_with', shape:'pill', width:390
        });
    }

    function onGoogleGuideFallback() {
        setMsg('msgGuide','i','Google Login belum aktif. Isi <strong>GOOGLE_CLIENT_ID</strong> di file <code>.env</code> lalu refresh.');
    }

    /* User email/pw form */
    $id('formUser').addEventListener('submit', function(e) {
        e.preventDefault();
        clearMsg('msgUser');
        const email = $id('uEmail').value.trim();
        const pass  = $id('uPass').value;
        if (!email||!pass) { setMsg('msgUser','e','Isi email dan password terlebih dahulu.'); return; }

        const btn = $id('subUser');
        btn.disabled = true;
        $id('subUserTxt').textContent = 'Memproses...';
        $id('subUserIco').className   = 'fas fa-spinner fa-spin';

        post({ action:'login', email, password:pass, role:'user' })
            .done(res => {
                if (!res.success) { setMsg('msgUser','e', res.message||'Login gagal.'); return; }
                setMsg('msgUser','s', `${res.message}<br><small>Masuk sebagai <strong>Pengguna</strong>.</small>`);
                saveLS(res.user);
                if (res.redirect) setTimeout(()=>{ window.location.href = res.redirect; }, 900);
                else setTimeout(()=> showProfile(res.user), 700);
            })
            .fail(xhr => {
                const m = xhr.responseJSON?.message || 'Tidak dapat menghubungi server. Pastikan Laragon aktif.';
                setMsg('msgUser','e', m);
            })
            .always(()=>{
                btn.disabled = false;
                $id('subUserTxt').textContent = 'Masuk';
                $id('subUserIco').className   = 'fas fa-arrow-right';
            });
    });

    /* ─── STEP 2b: GUIDE LOGIN ─── */
    // Hanya menggunakan Google Login, form email/pw dinonaktifkan

    /* ─── STEP 3: Profile ─── */
    function showProfile(user) {
        const name = user.nama || user.email.split('@')[0];
        const av   = $id('pAvatar');
        av.textContent = name.charAt(0).toUpperCase();
        av.className = 'pa' + (user.role === 'tour_guide' ? ' guide-av' : '');

        $id('pName').textContent  = name;
        $id('pEmail').textContent = user.email;
        const rm = { tour_guide:'🗺️ Tour Guide', admin:'⚙️ Admin', user:'✈️ Pengguna' };
        $id('pRole').textContent  = rm[user.role] || 'Pengguna';

        $id('authCard').classList.remove('guide-theme');
        show('stepProfile');
    }

    $id('logoutBtn').addEventListener('click', function() {
        post({ action:'logout' }).always(()=>{ clearLS(); goStep1(); });
    });

    /* ─── Init ─── */
    function init() {
        show('stepRole'); // selalu mulai dari pilih peran

        // Cek session
        post({ action:'check' })
            .done(res => {
                if (res.success && res.logged_in && res.user) {
                    saveLS(res.user); showProfile(res.user);
                }
            });

        // Load Google
        post({ action:'config' })
            .done(res => { GID = res?.google?.client_id || ''; })
            .always(initGoogle);
    }

    // URL params
    const qp = new URLSearchParams(location.search);
    if (qp.get('logout') === '1') clearLS();

    init();
    </script>
</body>
</html>
