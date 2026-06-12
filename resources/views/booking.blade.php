<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Paket Wisata — TravelIndo</title>
    <meta name="description" content="Pesan paket wisata impian Anda bersama TravelIndo. Isi formulir booking dan tim kami akan segera menghubungi Anda.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        /* ── Page Hero ── */
        .page-hero { background:linear-gradient(135deg,#0f0f1a 0%,#16213e 60%,#1a1a3e 100%); padding:calc(var(--nav-h) + 4rem) 0 5rem; text-align:center; position:relative; overflow:hidden; }
        .page-hero::before { content:''; position:absolute; width:600px; height:600px; background:radial-gradient(circle,rgba(255,107,53,.15) 0%,transparent 70%); top:-100px; left:50%; transform:translateX(-50%); animation: heroGlow 4s ease-in-out infinite alternate; }
        @keyframes heroGlow { from { transform: translateX(-50%) scale(1); opacity:.6; } to { transform: translateX(-50%) scale(1.2); opacity:1; } }
        .page-hero-content { position:relative; z-index:1; animation: fadeSlideDown .8s ease both; }
        @keyframes fadeSlideDown { from { opacity:0; transform:translateY(-30px); } to { opacity:1; transform:none; } }
        .breadcrumb { display:flex; align-items:center; justify-content:center; gap:.5rem; font-size:.82rem; color:rgba(255,255,255,.50); margin-bottom:1.2rem; }
        .breadcrumb a { color:rgba(255,255,255,.50); text-decoration:none; } .breadcrumb a:hover { color:var(--primary); }
        .breadcrumb-sep { color:rgba(255,255,255,.25); } .breadcrumb-current { color:var(--primary); font-weight:600; }
        .page-hero h1 { font-family:var(--font-display); font-size:clamp(2.2rem,5vw,3.8rem); color:var(--white); line-height:1.15; margin-bottom:1rem; }
        .page-hero p { font-size:1.1rem; color:rgba(255,255,255,.65); max-width:560px; margin-inline:auto; }

        /* ── Scroll reveal ── */
        .anim-in {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity .65s ease, transform .65s cubic-bezier(.22,.68,0,1.2);
        }
        .anim-in.visible { opacity: 1; transform: none; }
        .anim-in.delay-1 { transition-delay: .1s; }
        .anim-in.delay-2 { transition-delay: .2s; }
        .anim-in.delay-3 { transition-delay: .3s; }

        .booking-section { padding: 5rem 0 6rem; }
        .booking-layout { display: grid; grid-template-columns: 1.5fr 1fr; gap: 3.5rem; align-items: start; }

        /* ── Form ── */
        .booking-form-wrap {
            background:var(--white); border-radius:var(--radius-lg); padding:2.5rem;
            box-shadow:var(--shadow-lg); border:1px solid var(--border);
            transition: box-shadow .35s;
        }
        .booking-form-wrap:hover { box-shadow: 0 20px 60px rgba(255,107,53,.12); }
        .booking-form-wrap h3 { font-size:1.3rem; font-weight:700; margin-bottom:1.75rem; padding-bottom:1rem; border-bottom:2px solid var(--bg-light); }
        .form-section-title {
            font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em;
            color:var(--primary); margin:1.75rem 0 .75rem;
            display: flex; align-items: center; gap: .5rem;
        }
        .form-section-title::before { content:''; flex:1; height:1px; background: linear-gradient(to right,rgba(255,107,53,.3),transparent); }

        .contact-form { display:flex; flex-direction:column; gap:1.1rem; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1.1rem; }
        .form-group { display:flex; flex-direction:column; gap:.4rem; position: relative; }
        .form-group label { font-size:.85rem; font-weight:600; color:var(--text-dark); transition: color .25s; }
        .form-group:focus-within label { color: var(--primary); }
        .req { color:var(--primary); }
        .form-group input, .form-group select, .form-group textarea {
            width:100%; padding:.8rem 1rem; border:1.5px solid var(--border); border-radius:var(--radius-sm);
            font-family:var(--font-body); font-size:.92rem; color:var(--text-dark); background:var(--bg-light);
            transition:border-color .3s, box-shadow .3s, background .3s, transform .2s; outline:none; appearance:none; -webkit-appearance:none;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color:var(--primary); box-shadow:0 0 0 4px rgba(255,107,53,.13);
            background:var(--white); transform: scale(1.012);
        }
        .form-group select { background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%236b7280' d='M1 1l5 5 5-5'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 1rem center; padding-right:2.5rem; cursor:pointer; }
        .form-group textarea { resize:vertical; min-height:100px; }

        /* ── Submit Button ── */
        .btn-submit {
            display:inline-flex; align-items:center; justify-content:center; gap:.6rem;
            background:var(--gradient); color:var(--white); border:none; border-radius:var(--radius-full);
            padding:.9rem 2.2rem; font-family:var(--font-body); font-size:1rem; font-weight:700;
            cursor:pointer; transition: transform .3s, box-shadow .3s;
            box-shadow:0 4px 20px rgba(255,107,53,.35); width:100%;
            position: relative; overflow: hidden;
        }
        .btn-submit::before {
            content:''; position:absolute; inset:0;
            background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,.25) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform .6s;
        }
        .btn-submit:hover::before { transform: translateX(100%); }
        .btn-submit:hover { transform:translateY(-3px); box-shadow:0 12px 35px rgba(255,107,53,.55); }
        .btn-submit:active { transform: translateY(0) scale(.98); }

        .form-message { padding:.9rem 1.2rem; border-radius:var(--radius-sm); font-size:.92rem; font-weight:500; margin-top:.5rem; display:none; }
        .form-message.success { background:rgba(16,185,129,.10); border:1px solid rgba(16,185,129,.35); color:#059669; }
        .form-message.error { background:rgba(239,68,68,.10); border:1px solid rgba(239,68,68,.35); color:#dc2626; }

        /* ── Info Side ── */
        .booking-info { display:flex; flex-direction:column; gap:1.5rem; position:sticky; top:calc(var(--nav-h) + 1.5rem); }
        .info-card {
            background:var(--bg-dark); border-radius:var(--radius-lg); padding:2rem; color:var(--white);
            transition: transform .35s, box-shadow .35s;
        }
        .info-card:hover { transform: translateY(-4px); box-shadow: 0 20px 50px rgba(0,0,0,.4); }
        .info-card h4 { font-size:1.1rem; font-weight:700; margin-bottom:1.25rem; color:var(--white); }
        .info-steps { display:flex; flex-direction:column; gap:1rem; }
        .info-step { display:flex; gap:1rem; align-items:flex-start; }
        /* Animated step numbers */
        .step-num {
            width:32px; height:32px; background:rgba(255,107,53,.20); border:1px solid rgba(255,107,53,.40);
            border-radius:50%; display:flex; align-items:center; justify-content:center;
            font-size:.82rem; font-weight:800; color:var(--primary); flex-shrink:0;
            transition: background .3s, transform .3s;
        }
        .info-step:hover .step-num { background: var(--primary); color:#fff; transform: scale(1.2) rotate(10deg); }
        .step-text strong { display:block; font-size:.92rem; color:var(--white); margin-bottom:.2rem; }
        .step-text span { font-size:.82rem; color:rgba(255,255,255,.55); }

        .guarantee-list { list-style:none; display:flex; flex-direction:column; gap:.75rem; }
        .guarantee-list li {
            display:flex; align-items:center; gap:.75rem; font-size:.88rem; color:rgba(255,255,255,.80);
            transition: color .25s, transform .25s;
        }
        .guarantee-list li:hover { color:#fff; transform: translateX(4px); }
        .guarantee-list li i { color:var(--primary); width:16px; flex-shrink:0; }

        .pkg-preview { background:var(--white); border-radius:var(--radius-lg); padding:1.5rem; box-shadow:var(--shadow-md); transition: transform .3s, box-shadow .3s; }
        .pkg-preview:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
        .pkg-preview h4 { font-size:1rem; font-weight:700; margin-bottom:1rem; color:var(--text-dark); }
        .pkg-list { list-style:none; display:flex; flex-direction:column; gap:.5rem; }
        .pkg-list li { display:flex; justify-content:space-between; font-size:.88rem; padding:.5rem 0; border-bottom:1px solid var(--border); transition: background .25s, padding .25s; border-radius: 4px; }
        .pkg-list li:hover { padding-inline: .5rem; background: #fff8f5; }
        .pkg-list li:last-child { border:none; }
        .pkg-list li .pkg-name { color:var(--text-muted); }
        .pkg-list li .pkg-price { font-weight:700; color:var(--primary); }

        /* ── Payment Option Animation ── */
        .pay-option {
            border: 2px solid var(--border); border-radius: var(--radius-sm);
            padding: .85rem 1rem; cursor: pointer;
            display: flex; align-items: center; gap: .75rem;
            transition: border-color .3s, transform .3s, box-shadow .3s, background .3s;
        }
        .pay-option:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.1); }
        .pay-option.selected {
            border-color: var(--primary); background: #fff8f5;
            box-shadow: 0 0 0 3px rgba(255,107,53,.15);
            transform: translateY(-2px);
        }
        .pay-option i { font-size: 1.3rem; transition: transform .3s; }
        .pay-option:hover i { transform: scale(1.2) rotate(-5deg); }
        .pay-option.selected i { animation: popIn .4s cubic-bezier(.22,.68,0,1.4); }
        @keyframes popIn { 0%{transform:scale(.5)} 70%{transform:scale(1.15)} 100%{transform:scale(1)} }

        /* ── Testimonial ── */
        .testi-section { padding:4rem 0 5rem; background:var(--bg-light); }
        .testi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.5rem; }
        .testi-card {
            background:var(--white); border-radius:var(--radius-lg); padding:1.75rem;
            box-shadow:var(--shadow-sm); transition: transform .35s, box-shadow .35s;
        }
        .testi-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
        .testi-stars { color:#f59e0b; font-size:.9rem; margin-bottom:.75rem; }
        .testi-card p { font-size:.9rem; color:var(--text-muted); line-height:1.8; font-style:italic; margin-bottom:1.25rem; }
        .testi-author { display:flex; align-items:center; gap:.75rem; }
        .testi-img { width:40px; height:40px; border-radius:50%; object-fit:cover; transition: transform .3s; }
        .testi-card:hover .testi-img { transform: scale(1.15); }
        .testi-author strong { font-size:.9rem; display:block; }
        .testi-author span { font-size:.78rem; color:var(--text-light); }

        /* ── Success overlay ── */
        .booking-success-overlay {
            position: fixed; inset: 0; z-index: 8000;
            background: rgba(5,5,20,.85); backdrop-filter: blur(10px);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none; transition: opacity .4s;
        }
        .booking-success-overlay.show { opacity: 1; pointer-events: all; }
        .booking-success-box {
            background: #fff; border-radius: 24px; padding: 3rem 2.5rem;
            text-align: center; max-width: 420px; width: 90%;
            transform: scale(.8); transition: transform .5s cubic-bezier(.22,.68,0,1.3);
        }
        .booking-success-overlay.show .booking-success-box { transform: scale(1); }
        .success-icon {
            width: 80px; height: 80px; background: linear-gradient(135deg,#10b981,#059669);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 2.2rem; color: #fff; margin: 0 auto 1.5rem;
            animation: successPop .6s .2s cubic-bezier(.22,.68,0,1.4) both;
        }
        @keyframes successPop { from { transform: scale(0) rotate(-30deg); } to { transform: scale(1) rotate(0); } }
        .booking-success-box h3 { font-family: var(--font-display); font-size: 1.6rem; color: #0f0f1a; margin-bottom: .5rem; }
        .booking-success-box p { color: #666; font-size: .95rem; line-height: 1.7; margin-bottom: 1.5rem; }
        .success-close-btn {
            background: var(--gradient); color: #fff; border: none;
            border-radius: var(--radius-full); padding: .75rem 2rem;
            font-family: var(--font-body); font-size: 1rem; font-weight: 700;
            cursor: pointer; transition: transform .25s, box-shadow .25s;
        }
        .success-close-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(255,107,53,.4); }

        /* Confetti particle */
        .confetti-piece {
            position: fixed; width: 10px; height: 14px;
            pointer-events: none; z-index: 9000;
            animation: confettiFall linear forwards;
            border-radius: 2px;
        }
        @keyframes confettiFall {
            0% { transform: translateY(-60px) rotate(0deg); opacity: 1; }
            100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
        }

        @media(max-width:991px) { .booking-layout { grid-template-columns:1fr; } .booking-info { position:static; } .testi-grid { grid-template-columns:1fr 1fr; } }
        @media(max-width:600px) { .form-row { grid-template-columns:1fr; } .testi-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a></div>
            <ul class="nav-links" id="navLinks">
                <li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li><li><a href="gallery.html">Gallery</a></li>
                <li><a href="team.html">Team</a></li><li><a href="blog.html">Blog</a></li>
                <li><a href="destinasi.html">Destinasi</a></li>
                <li><a href="booking.html" class="nav-cta active-link">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container"><div class="page-hero-content">
            <nav class="breadcrumb">
                <a href="travel.html">Home</a><span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Booking</span>
            </nav>
            <h1>Booking <span class="gradient-text">Wisata Anda</span></h1>
            <p>Isi formulir di bawah dan tim kami akan menghubungi Anda dalam 1×24 jam untuk konfirmasi dan detail perjalanan.</p>
        </div></div>
    </section>

    <section class="booking-section">
        <div class="container">
            <div class="booking-layout">
                <!-- FORM -->
                <div class="booking-form-wrap reveal">
                    <h3><i class="fas fa-clipboard-list" style="color:var(--primary);margin-right:.5rem"></i> Formulir Pemesanan</h3>
                    <form id="mainForm" action="travel.php" method="POST" class="contact-form" novalidate>
                        <input type="hidden" name="form_type" value="booking">

                        <p class="form-section-title">Data Diri</p>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap <span class="req">*</span></label>
                                <input type="text" id="nama" name="nama" placeholder="John Doe" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="req">*</span></label>
                                <input type="email" id="email" name="email" placeholder="john@email.com" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="telepon">No. Telepon / WhatsApp <span class="req">*</span></label>
                                <input type="tel" id="telepon" name="telepon" placeholder="+62 812-xxxx-xxxx" required>
                            </div>
                            <div class="form-group">
                                <label for="asal">Kota Asal</label>
                                <input type="text" id="asal" name="asal" placeholder="Jakarta">
                            </div>
                        </div>

                        <p class="form-section-title">Detail Perjalanan</p>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="paket">Paket Wisata <span class="req">*</span></label>
                                <select id="paket" name="paket" required>
                                    <option value="" disabled selected>Pilih paket...</option>
                                    <option value="Paket Hemat">🌴 Paket Hemat (Rp 2,5 Jt)</option>
                                    <option value="Paket Standar">⛵ Paket Standar (Rp 4,5 Jt)</option>
                                    <option value="Paket Premium">🏔️ Paket Premium (Rp 7,5 Jt)</option>
                                    <option value="Paket Luxury">👑 Paket Luxury (Rp 12 Jt)</option>
                                    <option value="Paket Grup">👥 Paket Grup (Rp 3,5 Jt)</option>
                                    <option value="Paket Custom">✨ Paket Custom (Nego)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="destinasi">Destinasi Tujuan <span class="req">*</span></label>
                                <select id="destinasi" name="destinasi" required>
                                    <option value="" disabled selected>Pilih destinasi...</option>
                                    <option value="Bali">🌴 Bali</option>
                                    <option value="Yogyakarta">🏛️ Yogyakarta</option>
                                    <option value="Bromo">🌋 Gunung Bromo</option>
                                    <option value="Komodo">🦎 Pulau Komodo</option>
                                    <option value="Raja Ampat">🐠 Raja Ampat</option>
                                    <option value="Labuan Bajo">⛵ Labuan Bajo</option>
                                    <option value="Danau Toba">🏞️ Danau Toba</option>
                                    <option value="Nusa Penida">🏖️ Nusa Penida</option>
                                    <option value="Lombok">🏔️ Lombok</option>
                                    <option value="Wakatobi">🐚 Wakatobi</option>
                                    <option value="Derawan">🐢 Kepulauan Derawan</option>
                                    <option value="Toraja">🏘️ Tana Toraja</option>
                                    <option value="Lainnya">📍 Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="tanggal">Tanggal Keberangkatan <span class="req">*</span></label>
                                <input type="date" id="tanggal" name="tanggal" required>
                            </div>
                            <div class="form-group">
                                <label for="orang">Jumlah Peserta <span class="req">*</span></label>
                                <select id="orang" name="orang" required>
                                    <option value="" disabled selected>Pilih jumlah...</option>
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3-5">3–5 Orang</option>
                                    <option value="6-10">6–10 Orang</option>
                                    <option value="10+">10+ Orang (Grup)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="durasi">Durasi Perjalanan</label>
                                <select id="durasi" name="durasi">
                                    <option value="">Pilih durasi...</option>
                                    <option value="2D1N">2 Hari 1 Malam</option>
                                    <option value="3D2N">3 Hari 2 Malam</option>
                                    <option value="4D3N">4 Hari 3 Malam</option>
                                    <option value="5D4N">5 Hari 4 Malam</option>
                                    <option value="7D6N">7 Hari 6 Malam</option>
                                    <option value="Custom">Kustom</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="budget">Estimasi Budget</label>
                                <select id="budget" name="budget">
                                    <option value="">Pilih range...</option>
                                    <option value="<5jt">Di bawah Rp 5 Juta</option>
                                    <option value="5-10jt">Rp 5–10 Juta</option>
                                    <option value="10-20jt">Rp 10–20 Juta</option>
                                    <option value=">20jt">Di atas Rp 20 Juta</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pesan">Permintaan Khusus / Catatan <span class="req">*</span></label>
                            <textarea id="pesan" name="pesan" rows="4" placeholder="Ceritakan kebutuhan khusus Anda: alergi makanan, kebutuhan aksesibilitas, preferensi aktivitas, dll." required></textarea>
                        </div>

                        <p class="form-section-title">Metode Pembayaran</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem;margin-bottom:1.5rem" id="paymentGrid">
                            <div class="pay-option" data-pay="bank">
                                <i class="fas fa-university" style="color:#1a56db"></i>
                                <div><strong style="font-size:.85rem;display:block">Transfer Bank</strong><small style="color:var(--text-muted);font-size:.75rem">BCA, Mandiri, BRI, BNI</small></div>
                            </div>
                            <div class="pay-option" data-pay="ewallet">
                                <i class="fas fa-mobile-alt" style="color:#10b981"></i>
                                <div><strong style="font-size:.85rem;display:block">E-Wallet</strong><small style="color:var(--text-muted);font-size:.75rem">GoPay, OVO, Dana</small></div>
                            </div>
                            <div class="pay-option" data-pay="card">
                                <i class="fas fa-credit-card" style="color:#8b5cf6"></i>
                                <div><strong style="font-size:.85rem;display:block">Kartu Kredit/Debit</strong><small style="color:var(--text-muted);font-size:.75rem">Visa, Mastercard, JCB</small></div>
                            </div>
                            <div class="pay-option" data-pay="qris">
                                <i class="fas fa-qrcode" style="color:#f59e0b"></i>
                                <div><strong style="font-size:.85rem;display:block">QRIS</strong><small style="color:var(--text-muted);font-size:.75rem">Scan QR universal</small></div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit" id="submitBtn">
                            <span>Konfirmasi Booking</span> <i class="fas fa-paper-plane"></i>
                        </button>
                        <button type="button" class="btn-submit" id="payBtn" style="background:linear-gradient(135deg,#667eea,#764ba2);margin-top:.6rem;box-shadow:0 4px 20px rgba(102,126,234,.35)" onclick="goToPayment()">
                            <i class="fas fa-lock"></i> <span>Lanjut ke Pembayaran</span>
                        </button>
                        <div id="formMsg" class="form-message"></div>
                    </form>
                </div>

                <!-- INFO SIDE -->
                <div class="booking-info reveal">
                    <div class="info-card">
                        <h4><i class="fas fa-route" style="color:var(--primary);margin-right:.5rem"></i> Proses Booking</h4>
                        <div class="info-steps">
                            <div class="info-step">
                                <div class="step-num">1</div>
                                <div class="step-text"><strong>Isi Formulir</strong><span>Lengkapi semua data perjalanan Anda</span></div>
                            </div>
                            <div class="info-step">
                                <div class="step-num">2</div>
                                <div class="step-text"><strong>Konfirmasi Tim</strong><span>Kami hubungi dalam 1×24 jam</span></div>
                            </div>
                            <div class="info-step">
                                <div class="step-num">3</div>
                                <div class="step-text"><strong>Bayar DP 30%</strong><span>Via transfer / kartu kredit / e-wallet</span></div>
                            </div>
                            <div class="info-step">
                                <div class="step-num">4</div>
                                <div class="step-text"><strong>Itinerary Siap</strong><span>Terima jadwal lengkap H-7 keberangkatan</span></div>
                            </div>
                            <div class="info-step">
                                <div class="step-num">5</div>
                                <div class="step-text"><strong>Berangkat! 🎉</strong><span>Tim kami mendampingi dari awal hingga akhir</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="pkg-preview">
                        <h4>Perbandingan Paket</h4>
                        <ul class="pkg-list">
                            <li><span class="pkg-name">🌴 Paket Hemat</span><span class="pkg-price">Rp 2,5 Jt</span></li>
                            <li><span class="pkg-name">⛵ Paket Standar</span><span class="pkg-price">Rp 4,5 Jt</span></li>
                            <li><span class="pkg-name">🏔️ Paket Premium</span><span class="pkg-price">Rp 7,5 Jt</span></li>
                            <li><span class="pkg-name">👑 Paket Luxury</span><span class="pkg-price">Rp 12 Jt</span></li>
                            <li><span class="pkg-name">👥 Paket Grup</span><span class="pkg-price">Rp 3,5 Jt</span></li>
                        </ul>
                        <a href="services.html" class="btn-primary" style="display:block;text-align:center;margin-top:1rem;font-size:.88rem">Lihat Detail Paket</a>
                    </div>

                    <div class="info-card">
                        <h4><i class="fas fa-shield-alt" style="color:var(--primary);margin-right:.5rem"></i> Jaminan Kami</h4>
                        <ul class="guarantee-list">
                            <li><i class="fas fa-check-circle"></i> Refund 100% jika kami yang batalkan</li>
                            <li><i class="fas fa-check-circle"></i> Harga transparan, tanpa biaya tersembunyi</li>
                            <li><i class="fas fa-check-circle"></i> Support 24/7 selama perjalanan</li>
                            <li><i class="fas fa-check-circle"></i> Panduan bersertifikat resmi</li>
                            <li><i class="fas fa-check-circle"></i> Asuransi perjalanan termasuk</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="testi-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Testimoni</span>
                <h2>Apa Kata <span class="gradient-text">Wisatawan Kami</span></h2>
            </div>
            <div class="testi-grid">
                <div class="testi-card reveal">
                    <div class="testi-stars">★★★★★</div>
                    <p>"Pengalaman ke Bromo bersama TravelIndo luar biasa! Pemandunya sangat profesional dan ramah. Akan booking lagi untuk Raja Ampat!"</p>
                    <div class="testi-author">
                        <img src="assets/images/tim1.jpg" alt="Rani" class="testi-img">
                        <div><strong>Rani Kusuma</strong><span>Jakarta · Paket Premium</span></div>
                    </div>
                </div>
                <div class="testi-card reveal">
                    <div class="testi-stars">★★★★★</div>
                    <p>"Paket grup untuk keluarga 15 orang berjalan sangat lancar. Semua sudah diurus, kami tinggal menikmati. Terima kasih TravelIndo!"</p>
                    <div class="testi-author">
                        <img src="assets/images/tim2.jpg" alt="Hendra" class="testi-img">
                        <div><strong>Hendra Wijaya</strong><span>Surabaya · Paket Grup</span></div>
                    </div>
                </div>
                <div class="testi-card reveal">
                    <div class="testi-stars">★★★★★</div>
                    <p>"Honeymoon di Bali dengan paket Luxury — benar-benar romantis dan tak terlupakan. Setiap detail diperhatikan. Highly recommended!"</p>
                    <div class="testi-author">
                        <img src="assets/images/tim3.jpg" alt="Maya" class="testi-img">
                        <div><strong>Maya & Dito</strong><span>Bandung · Paket Luxury</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-top"><div class="container"><div class="footer-grid">
            <div class="footer-brand"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a><p>Mewujudkan impian perjalanan Anda ke berbagai destinasi indah di Indonesia.</p><div class="social-links"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-youtube"></i></a></div></div>
            <div class="footer-col"><h5>Halaman</h5><ul><li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li><li><a href="services.html">Services</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="blog.html">Blog</a></li></ul></div>
            <div class="footer-col"><h5>Destinasi</h5><ul><li><a href="gallery.html">Bali</a></li><li><a href="gallery.html">Yogyakarta</a></li><li><a href="gallery.html">Bromo</a></li><li><a href="gallery.html">Komodo</a></li><li><a href="gallery.html">Raja Ampat</a></li></ul></div>
            <div class="footer-col"><h5>Kontak</h5><ul class="contact-list"><li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 1, Jakarta</li><li><i class="fas fa-phone"></i> +62 812-3456-7890</li><li><i class="fas fa-envelope"></i> hello@travelindo.id</li><li><i class="fas fa-clock"></i> Senin–Jumat, 09.00–17.00</li></ul></div>
        </div></div></div>
        <div class="footer-bottom"><div class="container"><p>&copy; 2025 TravelIndo. All rights reserved. Made with <i class="fas fa-heart"></i> in Indonesia.</p></div></div>
    </footer>
    <a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>
    <!-- Booking Success Overlay -->
    <div class="booking-success-overlay" id="bookingSuccessOverlay">
        <div class="booking-success-box">
            <div class="success-icon"><i class="fas fa-check"></i></div>
            <h3>Booking Terkirim! 🎉</h3>
            <p>Terima kasih! Tim TravelIndo akan menghubungi Anda dalam <strong>1×24 jam</strong> untuk konfirmasi detail perjalanan.</p>
            <button class="success-close-btn" onclick="document.getElementById('bookingSuccessOverlay').classList.remove('show'); document.body.style.overflow=''">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </button>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
        // ── URL pre-select ──
        const urlParams = new URLSearchParams(window.location.search);
        const paketParam = urlParams.get('paket');
        const destParam  = urlParams.get('destinasi');
        if (paketParam) {
            $('#paket option').each(function() {
                if ($(this).val().toLowerCase().includes(paketParam.toLowerCase())) $(this).prop('selected', true);
            });
        }
        if (destParam) {
            $('#destinasi option').each(function() {
                if ($(this).val() === destParam) $(this).prop('selected', true);
            });
        }
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tanggal').setAttribute('min', today);

        // ── Scroll reveal animation ──
        const animEls = document.querySelectorAll('.booking-form-wrap, .booking-info > *, .testi-card, .section-header');
        animEls.forEach((el, i) => {
            el.classList.add('anim-in');
            el.classList.add('delay-' + (i % 4));
        });
        const revealObs = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revealObs.unobserve(e.target); } });
        }, { threshold: 0.1 });
        document.querySelectorAll('.anim-in').forEach(el => revealObs.observe(el));

        // ── Payment option selection ──
        document.querySelectorAll('.pay-option').forEach(opt => {
            opt.addEventListener('click', () => {
                document.querySelectorAll('.pay-option').forEach(o => o.classList.remove('selected'));
                opt.classList.add('selected');
            });
        });

        // ── Confetti ──
        function launchConfetti() {
            const colors = ['#ff6b35','#f7c59f','#efefd0','#004e89','#1a936f','#c84b31','#f4d35e'];
            for (let i = 0; i < 80; i++) {
                const p = document.createElement('div');
                p.classList.add('confetti-piece');
                p.style.cssText = [
                    'left:' + Math.random() * 100 + 'vw',
                    'top:-20px',
                    'background:' + colors[Math.floor(Math.random()*colors.length)],
                    'width:' + (6 + Math.random()*8) + 'px',
                    'height:' + (10 + Math.random()*12) + 'px',
                    'animation-duration:' + (1.5 + Math.random()*2) + 's',
                    'animation-delay:' + (Math.random()*.6) + 's',
                    'opacity:1'
                ].join(';');
                document.body.appendChild(p);
                p.addEventListener('animationend', () => p.remove());
            }
        }

        // ── Submit shows success overlay & saves to database ──
        document.getElementById('submitBtn').addEventListener('click', function(e) {
            e.preventDefault();
            const required = ['nama','email','telepon','paket','destinasi','tanggal','orang','pesan'];
            let valid = true;
            required.forEach(id => {
                const el = document.getElementById(id);
                if (!el.value) { valid = false; el.style.borderColor='#ef4444'; }
                else el.style.borderColor='';
            });
            if (!valid) {
                const msg = document.getElementById('formMsg');
                msg.className = 'form-message error'; msg.style.display='block';
                msg.textContent = '⚠️ Harap lengkapi semua field yang wajib diisi.';
                return;
            }
            
            const $btn = $(this);
            const originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan Booking...');

            const reqData = {
                nama: $('#nama').val().trim(),
                email: $('#email').val().trim(),
                telepon: $('#telepon').val().trim(),
                asal: $('#asal').val().trim(),
                paket: $('#paket').val(),
                destinasi: $('#destinasi').val(),
                tanggal: $('#tanggal').val(),
                jumlah_orang: $('#orang').val(),
                durasi: $('#durasi').val() || '-',
                budget: $('#budget').val() || '-',
                catatan: $('#pesan').val().trim(),
                amount: 0, // let backend calculate
                dp_amount: 0,
                payment_method: $('.pay-option.selected').data('pay') || 'bank',
                payment_status: 'unpaid',
                notes: 'Booking awal dikonfirmasi tanpa langsung bayar.'
            };

            $.ajax({
                url: 'api_submit_booking.php',
                method: 'POST',
                data: reqData,
                success: function(resp) {
                    let res = typeof resp === 'string' ? JSON.parse(resp) : resp;
                    $btn.prop('disabled', false).html(originalText);
                    if (res.status === 'success') {
                        launchConfetti();
                        // Update text modal dengan kode booking
                        const $successBox = $('#bookingSuccessOverlay .booking-success-box');
                        $successBox.find('p').html(`Terima kasih! Booking Anda berhasil disimpan dengan Kode: <strong style="color:var(--primary); font-size:1.1rem; display:block; margin:0.5rem 0;">${res.booking_code}</strong> Tim kami akan menghubungi Anda dalam <strong>1×24 jam</strong> untuk konfirmasi detail perjalanan.`);
                        
                        const overlay = document.getElementById('bookingSuccessOverlay');
                        overlay.classList.add('show');
                        document.body.style.overflow = 'hidden';
                    } else {
                        const msg = document.getElementById('formMsg');
                        msg.className = 'form-message error'; msg.style.display='block';
                        msg.textContent = '❌ Gagal menyimpan booking: ' + (res.message || 'Terjadi kesalahan server.');
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).html(originalText);
                    const msg = document.getElementById('formMsg');
                    msg.className = 'form-message error'; msg.style.display='block';
                    msg.textContent = '❌ Terjadi kesalahan jaringan. Gagal terhubung ke server.';
                }
            });
        });

        // ── Go to payment ──
        function goToPayment() {
            const paket = $('#paket').val(), destinasi = $('#destinasi').val();
            const tanggal = $('#tanggal').val(), orang = $('#orang').val();
            const nama = $('#nama').val(), email = $('#email').val();
            const telepon = $('#telepon').val(), asal = $('#asal').val();
            const durasi = $('#durasi').val() || '-', budget = $('#budget').val() || '-';
            const catatan = $('#pesan').val() || '-';

            if (!paket || !destinasi || !tanggal || !orang || !nama || !email || !telepon) {
                alert('⚠️ Harap lengkapi semua data wajib sebelum lanjut ke pembayaran.');
                return;
            }
            const params = new URLSearchParams({ 
                paket, destinasi, tanggal, pax: orang, 
                nama, email, telepon, asal, durasi, budget, catatan 
            });
            window.location.href = 'payment.html?' + params.toString();
        }
    </script>
</body>
</html>
