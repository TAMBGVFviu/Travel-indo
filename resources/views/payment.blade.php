<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — TravelIndo</title>
    <meta name="description" content="Selesaikan pembayaran paket wisata Anda dengan aman dan mudah bersama TravelIndo. Tersedia berbagai metode pembayaran.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        .page-hero { background:linear-gradient(135deg,#0f0f1a 0%,#16213e 60%,#1a1a3e 100%); padding:calc(var(--nav-h) + 4rem) 0 5rem; text-align:center; position:relative; overflow:hidden; }
        .page-hero::before { content:''; position:absolute; width:600px; height:600px; background:radial-gradient(circle,rgba(255,107,53,.15) 0%,transparent 70%); top:-100px; left:50%; transform:translateX(-50%); }
        .page-hero-content { position:relative; z-index:1; }
        .breadcrumb { display:flex; align-items:center; justify-content:center; gap:.5rem; font-size:.82rem; color:rgba(255,255,255,.50); margin-bottom:1.2rem; }
        .breadcrumb a { color:rgba(255,255,255,.50); text-decoration:none; } .breadcrumb a:hover { color:var(--primary); }
        .breadcrumb-sep { color:rgba(255,255,255,.25); } .breadcrumb-current { color:var(--primary); font-weight:600; }
        .page-hero h1 { font-family:var(--font-display); font-size:clamp(2.2rem,5vw,3.8rem); color:var(--white); line-height:1.15; margin-bottom:1rem; }
        .page-hero p { font-size:1.1rem; color:rgba(255,255,255,.65); max-width:560px; margin-inline:auto; }

        /* ── Payment Section ── */
        .payment-section { padding: 5rem 0 6rem; }
        .payment-layout { display: grid; grid-template-columns: 1.5fr 1fr; gap: 3rem; align-items: start; }

        /* Steps Progress */
        .payment-steps { display: flex; justify-content: center; gap: 0; margin-bottom: 3rem; position: relative; }
        .payment-steps::before { content:''; position:absolute; top:20px; left:15%; right:15%; height:3px; background:var(--border); z-index:0; }
        .step-item { display:flex; flex-direction:column; align-items:center; gap:.5rem; position:relative; z-index:1; flex:1; }
        .step-circle {
            width:42px; height:42px; border-radius:50%;
            background:var(--bg-light); border:3px solid var(--border);
            display:flex; align-items:center; justify-content:center;
            font-size:.9rem; font-weight:700; color:var(--text-light);
            transition: all .4s ease;
        }
        .step-item.active .step-circle { background:var(--gradient); border-color:var(--primary); color:var(--white); box-shadow:0 4px 20px rgba(255,107,53,.35); }
        .step-item.done .step-circle { background:#10b981; border-color:#10b981; color:var(--white); }
        .step-label { font-size:.78rem; font-weight:600; color:var(--text-light); text-align:center; }
        .step-item.active .step-label { color:var(--primary); }
        .step-item.done .step-label { color:#10b981; }

        /* Payment Form */
        .payment-form-wrap {
            background:var(--white); border-radius:var(--radius-lg);
            padding:2.5rem; box-shadow:var(--shadow-lg); border:1px solid var(--border);
        }
        .payment-form-wrap h3 { font-size:1.3rem; font-weight:700; margin-bottom:1.75rem; padding-bottom:1rem; border-bottom:2px solid var(--bg-light); }
        .form-section-title { font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--text-light); margin:1.75rem 0 .75rem; }
        .form-section-title:first-of-type { margin-top: 0; }

        /* Payment Methods */
        .payment-methods { display:grid; grid-template-columns:1fr 1fr; gap:.75rem; margin-bottom:1.5rem; }
        .payment-method {
            border:2px solid var(--border); border-radius:var(--radius-md);
            padding:1rem 1.25rem; cursor:pointer; transition:all .3s ease;
            display:flex; align-items:center; gap:.85rem; position:relative;
            background:var(--white);
        }
        .payment-method:hover { border-color:rgba(255,107,53,.3); background:rgba(255,107,53,.03); }
        .payment-method.selected { border-color:var(--primary); background:rgba(255,107,53,.06); box-shadow:0 0 0 3px rgba(255,107,53,.12); }
        .payment-method input[type="radio"] { display:none; }
        .pm-radio {
            width:20px; height:20px; border-radius:50%; border:2px solid var(--border);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
            transition:all .3s ease;
        }
        .payment-method.selected .pm-radio { border-color:var(--primary); }
        .payment-method.selected .pm-radio::after { content:''; width:10px; height:10px; border-radius:50%; background:var(--primary); }
        .pm-icon { font-size:1.5rem; width:36px; text-align:center; flex-shrink:0; }
        .pm-info { flex:1; }
        .pm-name { font-size:.92rem; font-weight:700; color:var(--text-dark); display:block; }
        .pm-desc { font-size:.78rem; color:var(--text-muted); }

        /* Bank details */
        .bank-details {
            display:none; background:var(--bg-light); border-radius:var(--radius-md);
            padding:1.5rem; margin-top:1rem; border:1px solid var(--border);
            animation: fadeSlideIn .4s ease;
        }
        .bank-details.show { display:block; }
        @keyframes fadeSlideIn { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }

        .bank-card {
            display:flex; align-items:center; gap:1rem; padding:.85rem 1rem;
            background:var(--white); border-radius:var(--radius-sm); margin-bottom:.6rem;
            border:1px solid var(--border); cursor:pointer; transition:all .3s ease;
        }
        .bank-card:hover { border-color:var(--primary); background:rgba(255,107,53,.03); }
        .bank-card.selected-bank { border-color:var(--primary); background:rgba(255,107,53,.06); }
        .bank-card:last-child { margin-bottom:0; }
        .bank-logo { width:48px; height:30px; object-fit:contain; }
        .bank-name { font-weight:700; font-size:.9rem; }
        .bank-number { font-size:.82rem; color:var(--text-muted); font-family:monospace; }

        /* E-wallet */
        .ewallet-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:.6rem; margin-top:1rem; }
        .ewallet-item {
            border:2px solid var(--border); border-radius:var(--radius-sm);
            padding:.85rem; text-align:center; cursor:pointer; transition:all .3s ease;
            background:var(--white);
        }
        .ewallet-item:hover { border-color:rgba(255,107,53,.3); }
        .ewallet-item.selected-wallet { border-color:var(--primary); background:rgba(255,107,53,.06); box-shadow:0 0 0 3px rgba(255,107,53,.12); }
        .ewallet-item i { font-size:1.4rem; display:block; margin-bottom:.3rem; }
        .ewallet-item span { font-size:.78rem; font-weight:600; }

        /* Upload bukti */
        .upload-area {
            border:2px dashed var(--border); border-radius:var(--radius-md);
            padding:2rem; text-align:center; cursor:pointer; transition:all .3s ease;
            background:var(--bg-light); margin-top:1rem;
        }
        .upload-area:hover { border-color:var(--primary); background:rgba(255,107,53,.03); }
        .upload-area i { font-size:2rem; color:var(--primary); margin-bottom:.75rem; display:block; }
        .upload-area p { font-size:.88rem; color:var(--text-muted); }
        .upload-area .upload-hint { font-size:.78rem; color:var(--text-light); margin-top:.3rem; }
        .upload-preview { margin-top:1rem; display:none; }
        .upload-preview img { max-width:200px; border-radius:var(--radius-sm); border:2px solid var(--primary); }

        /* QRIS */
        .qris-box {
            text-align:center; padding:1.5rem; background:var(--white);
            border-radius:var(--radius-md); border:1px solid var(--border); margin-top:1rem;
        }
        .qris-box .qris-code {
            width:200px; height:200px; background:var(--bg-light);
            border-radius:var(--radius-md); margin:1rem auto;
            display:flex; align-items:center; justify-content:center;
            font-size:3rem; color:var(--text-light); border:2px solid var(--border);
        }

        /* Credit Card Form */
        .cc-form { margin-top:1rem; display:flex; flex-direction:column; gap:1rem; }
        .cc-form .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
        .cc-form .form-group { display:flex; flex-direction:column; gap:.4rem; }
        .cc-form label { font-size:.85rem; font-weight:600; color:var(--text-dark); }
        .cc-form input {
            width:100%; padding:.8rem 1rem; border:1.5px solid var(--border); border-radius:var(--radius-sm);
            font-family:var(--font-body); font-size:.92rem; color:var(--text-dark); background:var(--bg-light);
            transition:border-color .3s,box-shadow .3s; outline:none;
        }
        .cc-form input:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,107,53,.12); background:var(--white); }
        .cc-icons { display:flex; gap:.5rem; align-items:center; }
        .cc-icons i { font-size:1.5rem; color:var(--text-light); }

        /* Order Summary Sidebar */
        .order-summary {
            position:sticky; top:calc(var(--nav-h) + 1.5rem);
            display:flex; flex-direction:column; gap:1.5rem;
        }
        .summary-card {
            background:var(--bg-dark); border-radius:var(--radius-lg);
            padding:2rem; color:var(--white);
        }
        .summary-card h4 { font-size:1.1rem; font-weight:700; margin-bottom:1.25rem; color:var(--white); }

        .order-item { display:flex; gap:1rem; align-items:start; margin-bottom:1.25rem; padding-bottom:1.25rem; border-bottom:1px solid rgba(255,255,255,.10); }
        .order-item:last-of-type { border:none; margin:0; padding:0; }
        .order-thumb { width:80px; height:60px; border-radius:var(--radius-sm); object-fit:cover; flex-shrink:0; }
        .order-detail h5 { font-size:.92rem; color:var(--white); font-weight:600; margin-bottom:.2rem; }
        .order-detail span { font-size:.78rem; color:rgba(255,255,255,.55); display:block; }

        .order-breakdown { list-style:none; margin-top:1.25rem; padding-top:1.25rem; border-top:1px solid rgba(255,255,255,.10); }
        .order-breakdown li { display:flex; justify-content:space-between; font-size:.88rem; padding:.4rem 0; color:rgba(255,255,255,.70); }
        .order-breakdown li.total { border-top:2px solid rgba(255,255,255,.20); margin-top:.75rem; padding-top:.75rem; font-weight:800; font-size:1.05rem; color:var(--white); }
        .order-breakdown li .label-muted { color:rgba(255,255,255,.50); }

        /* Security badges */
        .security-badges { display:flex; flex-direction:column; gap:.75rem; }
        .sec-badge { display:flex; align-items:center; gap:.75rem; font-size:.85rem; color:rgba(255,255,255,.70); }
        .sec-badge i { color:var(--primary); width:18px; flex-shrink:0; }

        .timer-box {
            background:rgba(255,107,53,.15); border:1px solid rgba(255,107,53,.30);
            border-radius:var(--radius-md); padding:1rem 1.5rem; text-align:center;
        }
        .timer-box p { font-size:.82rem; color:rgba(255,255,255,.65); margin-bottom:.5rem; }
        .timer-display { font-size:1.5rem; font-weight:800; color:var(--primary); font-family:monospace; }

        /* Buttons */
        .btn-submit {
            display:inline-flex; align-items:center; justify-content:center; gap:.6rem;
            background:var(--gradient); color:var(--white); border:none; border-radius:var(--radius-full);
            padding:.9rem 2.2rem; font-family:var(--font-body); font-size:1rem; font-weight:700;
            cursor:pointer; transition:all .3s ease; box-shadow:0 4px 20px rgba(255,107,53,.35);
            width:100%; margin-top:1.5rem;
        }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 30px rgba(255,107,53,.50); }
        .btn-submit:disabled { opacity:.5; cursor:not-allowed; transform:none; }

        .btn-secondary {
            display:inline-flex; align-items:center; justify-content:center; gap:.6rem;
            background:transparent; color:var(--text-muted); border:2px solid var(--border);
            border-radius:var(--radius-full); padding:.7rem 1.8rem; font-family:var(--font-body);
            font-size:.92rem; font-weight:600; cursor:pointer; transition:all .3s ease; width:100%;
        }
        .btn-secondary:hover { border-color:var(--primary); color:var(--primary); }

        .form-message { padding:.9rem 1.2rem; border-radius:var(--radius-sm); font-size:.92rem; font-weight:500; margin-top:1rem; display:none; }
        .form-message.success { background:rgba(16,185,129,.10); border:1px solid rgba(16,185,129,.35); color:#059669; display:block; }
        .form-message.error { background:rgba(239,68,68,.10); border:1px solid rgba(239,68,68,.35); color:#dc2626; display:block; }

        /* Success Modal */
        .success-modal {
            position:fixed; inset:0; background:rgba(0,0,0,.7); backdrop-filter:blur(8px);
            display:none; align-items:center; justify-content:center; z-index:9999;
        }
        .success-modal.show { display:flex; }
        .success-content {
            background:var(--white); border-radius:var(--radius-lg); padding:3rem;
            text-align:center; max-width:480px; width:90%; animation:scaleIn .5s ease;
            box-shadow:var(--shadow-xl);
        }
        @keyframes scaleIn { from { transform:scale(.8); opacity:0; } to { transform:scale(1); opacity:1; } }
        .success-icon { font-size:4rem; color:#10b981; margin-bottom:1.5rem; display:block; animation:checkBounce .6s ease .3s both; }
        @keyframes checkBounce { 0% { transform:scale(0); } 50% { transform:scale(1.2); } 100% { transform:scale(1); } }
        .success-content h2 { font-family:var(--font-display); font-size:1.6rem; margin-bottom:.75rem; }
        .success-content p { color:var(--text-muted); font-size:.95rem; margin-bottom:.5rem; }
        .success-content .order-id { font-size:1.1rem; font-weight:800; color:var(--primary); font-family:monospace; margin:1rem 0; }

        /* Destinasi Preview Cards */
        .dest-preview { display:grid; grid-template-columns:1fr; gap:.75rem; margin-top:1.25rem; }
        .dest-mini-card {
            display:flex; align-items:center; gap:.75rem; padding:.6rem;
            background:rgba(255,255,255,.06); border-radius:var(--radius-sm);
            border:1px solid rgba(255,255,255,.08); transition:all .3s ease;
        }
        .dest-mini-card:hover { background:rgba(255,255,255,.10); }
        .dest-mini-img { width:50px; height:40px; border-radius:6px; object-fit:cover; flex-shrink:0; }
        .dest-mini-price { font-size:.75rem; color:var(--primary); }

        /* Promo UI */
        .promo-card:hover { border-color:var(--primary); background:rgba(255,107,53,.03); box-shadow:0 4px 12px rgba(255,107,53,.1); }
        .promo-msg { font-size:.85rem; font-weight:600; margin-top:.5rem; display:none; }
        .promo-msg.success { color:#10b981; display:block; }
        .promo-msg.error { color:#ef4444; display:block; }

        @media(max-width:991px) { .payment-layout { grid-template-columns:1fr; } .order-summary { position:static; } }
        @media(max-width:600px) {
            .payment-methods { grid-template-columns:1fr; }
            .ewallet-grid { grid-template-columns:1fr 1fr; }
            .cc-form .form-row { grid-template-columns:1fr; }
            .payment-steps { gap:0; }
            .step-label { font-size:.68rem; }
        }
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
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container"><div class="page-hero-content">
            <nav class="breadcrumb">
                <a href="travel.html">Home</a><span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <a href="booking.html">Booking</a><span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Pembayaran</span>
            </nav>
            <h1>Pembayaran <span class="gradient-text">Aman & Mudah</span></h1>
            <p>Selesaikan pembayaran Anda dengan metode yang tersedia. Semua transaksi dijamin aman dan terenkripsi.</p>
        </div></div>
    </section>

    <!-- PROGRESS STEPS -->
    <section style="padding:3rem 0 0;">
        <div class="container">
            <div class="payment-steps reveal">
                <div class="step-item done"><div class="step-circle"><i class="fas fa-check"></i></div><span class="step-label">Pilih Paket</span></div>
                <div class="step-item done"><div class="step-circle"><i class="fas fa-check"></i></div><span class="step-label">Isi Data</span></div>
                <div class="step-item active"><div class="step-circle">3</div><span class="step-label">Pembayaran</span></div>
                <div class="step-item"><div class="step-circle">4</div><span class="step-label">Konfirmasi</span></div>
                <div class="step-item"><div class="step-circle">5</div><span class="step-label">Selesai</span></div>
            </div>
        </div>
    </section>

    <!-- PAYMENT SECTION -->
    <section class="payment-section">
        <div class="container">
            <div class="payment-layout">
                <!-- Payment Form -->
                <div class="payment-form-wrap reveal">
                    <h3><i class="fas fa-credit-card" style="color:var(--primary);margin-right:.5rem"></i> Pilih Metode Pembayaran</h3>

                    <p class="form-section-title">Metode Pembayaran</p>
                    <div class="payment-methods" id="paymentMethods">
                        <label class="payment-method" data-method="bank">
                            <input type="radio" name="payment_method" value="bank">
                            <div class="pm-radio"></div>
                            <div class="pm-icon"><i class="fas fa-university" style="color:#1a56db"></i></div>
                            <div class="pm-info"><span class="pm-name">Transfer Bank</span><span class="pm-desc">BCA, Mandiri, BRI, BNI</span></div>
                        </label>
                        <label class="payment-method" data-method="ewallet">
                            <input type="radio" name="payment_method" value="ewallet">
                            <div class="pm-radio"></div>
                            <div class="pm-icon"><i class="fas fa-mobile-alt" style="color:#10b981"></i></div>
                            <div class="pm-info"><span class="pm-name">E-Wallet</span><span class="pm-desc">GoPay, OVO, Dana, ShopeePay</span></div>
                        </label>
                        <label class="payment-method" data-method="cc">
                            <input type="radio" name="payment_method" value="cc">
                            <div class="pm-radio"></div>
                            <div class="pm-icon"><i class="fas fa-credit-card" style="color:#8b5cf6"></i></div>
                            <div class="pm-info"><span class="pm-name">Kartu Kredit / Debit</span><span class="pm-desc">Visa, Mastercard, JCB</span></div>
                        </label>
                        <label class="payment-method" data-method="qris">
                            <input type="radio" name="payment_method" value="qris">
                            <div class="pm-radio"></div>
                            <div class="pm-icon"><i class="fas fa-qrcode" style="color:#f59e0b"></i></div>
                            <div class="pm-info"><span class="pm-name">QRIS</span><span class="pm-desc">Scan QR dari aplikasi manapun</span></div>
                        </label>
                        <label class="payment-method" data-method="va">
                            <input type="radio" name="payment_method" value="va">
                            <div class="pm-radio"></div>
                            <div class="pm-icon"><i class="fas fa-barcode" style="color:#ef4444"></i></div>
                            <div class="pm-info"><span class="pm-name">Virtual Account</span><span class="pm-desc">Bayar via ATM / Mobile Banking</span></div>
                        </label>
                        <label class="payment-method" data-method="cicilan">
                            <input type="radio" name="payment_method" value="cicilan">
                            <div class="pm-radio"></div>
                            <div class="pm-icon"><i class="fas fa-calendar-alt" style="color:#06b6d4"></i></div>
                            <div class="pm-info"><span class="pm-name">Cicilan 0%</span><span class="pm-desc">3, 6, atau 12 bulan</span></div>
                        </label>
                    </div>

                    <!-- Bank Transfer Details -->
                    <div id="bankDetails" class="bank-details">
                        <p class="form-section-title" style="margin-top:0">Pilih Bank Tujuan</p>
                        <div class="bank-card" data-bank="BCA">
                            <div style="width:48px;height:30px;background:linear-gradient(135deg,#003399,#0066cc);border-radius:6px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.7rem">BCA</div>
                            <div>
                                <div class="bank-name">Bank BCA</div>
                                <div class="bank-number">1234 5678 9012 — a.n TravelIndo Indonesia</div>
                            </div>
                        </div>
                        <div class="bank-card" data-bank="Mandiri">
                            <div style="width:48px;height:30px;background:linear-gradient(135deg,#003366,#336699);border-radius:6px;display:flex;align-items:center;justify-content:center;color:#ffd700;font-weight:800;font-size:.55rem">MANDIRI</div>
                            <div>
                                <div class="bank-name">Bank Mandiri</div>
                                <div class="bank-number">1320 0089 1234 — a.n TravelIndo Indonesia</div>
                            </div>
                        </div>
                        <div class="bank-card" data-bank="BRI">
                            <div style="width:48px;height:30px;background:linear-gradient(135deg,#003399,#0033cc);border-radius:6px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.7rem">BRI</div>
                            <div>
                                <div class="bank-name">Bank BRI</div>
                                <div class="bank-number">0987 6543 2100 — a.n TravelIndo Indonesia</div>
                            </div>
                        </div>
                        <div class="bank-card" data-bank="BNI">
                            <div style="width:48px;height:30px;background:linear-gradient(135deg,#ff6600,#cc5500);border-radius:6px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.7rem">BNI</div>
                            <div>
                                <div class="bank-name">Bank BNI</div>
                                <div class="bank-number">8812 3456 7890 — a.n TravelIndo Indonesia</div>
                            </div>
                        </div>

                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Klik atau drag & drop bukti transfer di sini</p>
                            <span class="upload-hint">Format: JPG, PNG, PDF — Maks. 5MB</span>
                            <input type="file" id="uploadFile" accept="image/*,.pdf" style="display:none">
                        </div>
                        <div class="upload-preview" id="uploadPreview">
                            <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:.5rem"><i class="fas fa-check-circle" style="color:#10b981"></i> Bukti transfer berhasil diunggah</p>
                            <img id="previewImg" src="" alt="Bukti Transfer">
                        </div>
                    </div>

                    <!-- E-Wallet Details -->
                    <div id="ewalletDetails" class="bank-details">
                        <p class="form-section-title" style="margin-top:0">Pilih E-Wallet</p>
                        <div class="ewallet-grid">
                            <div class="ewallet-item" data-wallet="GoPay">
                                <i class="fas fa-wallet" style="color:#00aed6"></i>
                                <span>GoPay</span>
                            </div>
                            <div class="ewallet-item" data-wallet="OVO">
                                <i class="fas fa-wallet" style="color:#4c3494"></i>
                                <span>OVO</span>
                            </div>
                            <div class="ewallet-item" data-wallet="Dana">
                                <i class="fas fa-wallet" style="color:#108ee9"></i>
                                <span>Dana</span>
                            </div>
                            <div class="ewallet-item" data-wallet="ShopeePay">
                                <i class="fas fa-wallet" style="color:#ee4d2d"></i>
                                <span>ShopeePay</span>
                            </div>
                            <div class="ewallet-item" data-wallet="LinkAja">
                                <i class="fas fa-wallet" style="color:#e42313"></i>
                                <span>LinkAja</span>
                            </div>
                            <div class="ewallet-item" data-wallet="Jenius">
                                <i class="fas fa-wallet" style="color:#00b4d8"></i>
                                <span>Jenius Pay</span>
                            </div>
                        </div>
                        <div style="margin-top:1rem;padding:1rem;background:var(--white);border-radius:var(--radius-sm);border:1px solid var(--border);text-align:center">
                            <p style="font-size:.88rem;color:var(--text-muted)">Setelah klik bayar, Anda akan diarahkan ke aplikasi e-wallet yang dipilih untuk menyelesaikan pembayaran.</p>
                        </div>
                    </div>

                    <!-- Credit Card Form -->
                    <div id="ccDetails" class="bank-details">
                        <p class="form-section-title" style="margin-top:0">Detail Kartu</p>
                        <div class="cc-icons" style="margin-bottom:1rem">
                            <i class="fab fa-cc-visa" style="color:#1a1f71;font-size:2rem"></i>
                            <i class="fab fa-cc-mastercard" style="color:#eb001b;font-size:2rem"></i>
                            <i class="fab fa-cc-jcb" style="color:#0b7a3e;font-size:2rem"></i>
                        </div>
                        <div class="cc-form">
                            <div class="form-group">
                                <label>Nama di Kartu</label>
                                <input type="text" placeholder="JOHN DOE" id="ccName">
                            </div>
                            <div class="form-group">
                                <label>Nomor Kartu</label>
                                <input type="text" placeholder="1234 5678 9012 3456" maxlength="19" id="ccNumber">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Masa Berlaku</label>
                                    <input type="text" placeholder="MM/YY" maxlength="5" id="ccExpiry">
                                </div>
                                <div class="form-group">
                                    <label>CVV</label>
                                    <input type="password" placeholder="•••" maxlength="4" id="ccCvv">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- QRIS Details -->
                    <div id="qrisDetails" class="bank-details">
                        <div class="qris-box">
                            <p style="font-size:.92rem;font-weight:700;color:var(--text-dark);margin-bottom:.5rem">Scan QR Code</p>
                            <p style="font-size:.82rem;color:var(--text-muted)">Gunakan aplikasi banking atau e-wallet manapun</p>
                            <div class="qris-code"><i class="fas fa-qrcode"></i></div>
                            <p style="font-size:.78rem;color:var(--text-light)">QR Code akan aktif selama 30 menit setelah dibuat</p>
                        </div>
                    </div>

                    <!-- Virtual Account -->
                    <div id="vaDetails" class="bank-details">
                        <p class="form-section-title" style="margin-top:0">Nomor Virtual Account</p>
                        <div style="background:var(--white);border-radius:var(--radius-sm);padding:1.25rem;border:1px solid var(--border);text-align:center">
                            <p style="font-size:.82rem;color:var(--text-muted);margin-bottom:.5rem">Nomor VA Anda</p>
                            <p style="font-size:1.5rem;font-weight:800;color:var(--text-dark);font-family:monospace;letter-spacing:.15em" id="vaNumber">8801 7654 3210 9876</p>
                            <button onclick="copyVA()" style="margin-top:.75rem;background:none;border:1px solid var(--primary);color:var(--primary);padding:.4rem 1rem;border-radius:var(--radius-full);font-size:.82rem;font-weight:600;cursor:pointer;transition:all .3s" id="copyBtn">
                                <i class="fas fa-copy"></i> Salin Nomor
                            </button>
                            <p style="font-size:.78rem;color:var(--text-light);margin-top:.75rem">Transfer sesuai nominal yang tertera. Pembayaran otomatis terverifikasi dalam 5 menit.</p>
                        </div>
                    </div>

                    <!-- Cicilan -->
                    <div id="cicilanDetails" class="bank-details">
                        <p class="form-section-title" style="margin-top:0">Pilih Tenor Cicilan</p>
                        <div style="display:flex;flex-direction:column;gap:.6rem">
                            <div class="bank-card selected-bank" data-tenor="3">
                                <i class="fas fa-calendar" style="color:var(--primary);font-size:1.2rem"></i>
                                <div style="flex:1">
                                    <div class="bank-name">3 Bulan — 0% Bunga</div>
                                    <div class="bank-number" id="cicilan3">Rp 833.333 /bulan</div>
                                </div>
                            </div>
                            <div class="bank-card" data-tenor="6">
                                <i class="fas fa-calendar" style="color:var(--primary);font-size:1.2rem"></i>
                                <div style="flex:1">
                                    <div class="bank-name">6 Bulan — 0% Bunga</div>
                                    <div class="bank-number" id="cicilan6">Rp 416.667 /bulan</div>
                                </div>
                            </div>
                            <div class="bank-card" data-tenor="12">
                                <i class="fas fa-calendar" style="color:var(--primary);font-size:1.2rem"></i>
                                <div style="flex:1">
                                    <div class="bank-name">12 Bulan — 0% Bunga</div>
                                    <div class="bank-number" id="cicilan12">Rp 208.333 /bulan</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <p class="form-section-title" style="margin-top:2rem">Kode Promo</p>
                    <div style="display:flex; gap:.5rem;">
                        <input type="text" id="promoInput" placeholder="Masukkan kode promo..." style="flex:1; padding:.8rem 1rem; border:1.5px solid var(--border); border-radius:var(--radius-sm); font-family:var(--font-body); font-size:.92rem; outline:none; transition:border-color .3s,box-shadow .3s; background:var(--bg-light);">
                        <button type="button" id="applyPromoBtn" style="background:var(--primary); color:#fff; border:none; padding:0 1.5rem; border-radius:var(--radius-sm); font-weight:600; cursor:pointer; transition:background .3s;">Gunakan</button>
                    </div>
                    <div id="promoMessage" class="promo-msg"></div>
                    <div style="margin-top: .75rem; margin-bottom: 1.5rem;">
                        <button type="button" id="showPromosBtn" style="background:none; border:none; color:var(--primary); font-size:.85rem; font-weight:600; cursor:pointer; padding:0; text-decoration:underline;">Lihat Promo Tersedia</button>
                    </div>

                    <!-- Payment Type: DP or Full -->
                    <p class="form-section-title" style="margin-top:2rem">Jenis Pembayaran</p>
                    <div class="payment-methods" id="paymentType" style="margin-bottom:.5rem">
                        <label class="payment-method selected" data-type="dp">
                            <input type="radio" name="payment_type" value="dp" checked>
                            <div class="pm-radio"></div>
                            <div class="pm-info">
                                <span class="pm-name">DP 30%</span>
                                <span class="pm-desc" id="dpAmount">Rp 750.000</span>
                            </div>
                        </label>
                        <label class="payment-method" data-type="full">
                            <input type="radio" name="payment_type" value="full">
                            <div class="pm-radio"></div>
                            <div class="pm-info">
                                <span class="pm-name">Bayar Lunas</span>
                                <span class="pm-desc" id="fullAmount">Rp 2.500.000</span>
                            </div>
                        </label>
                    </div>

                    <button type="button" class="btn-submit" id="payBtn" disabled>
                        <i class="fas fa-lock"></i> <span>Bayar Sekarang</span>
                    </button>
                    <button type="button" class="btn-secondary" style="margin-top:.75rem" onclick="window.location.href='booking.html'">
                        <i class="fas fa-arrow-left"></i> Kembali ke Booking
                    </button>

                    <div id="payMsg" class="form-message"></div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary reveal">
                    <div class="summary-card">
                        <h4><i class="fas fa-receipt" style="color:var(--primary);margin-right:.5rem"></i> Ringkasan Pesanan</h4>
                        <div class="order-item">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg" alt="Destinasi" class="order-thumb" id="orderThumb">
                            <div class="order-detail">
                                <h5 id="orderDest">Bali — Paket Premium</h5>
                                <span id="orderDate"><i class="fas fa-calendar"></i> 15 April 2026</span>
                                <span id="orderPax"><i class="fas fa-users"></i> 2 Orang</span>
                            </div>
                        </div>
                        <ul class="order-breakdown">
                            <li><span>Paket Wisata</span><span id="basePrice">Rp 7.500.000</span></li>
                            <li><span>Jumlah Peserta</span><span id="paxCount">×2</span></li>
                            <li><span class="label-muted">Subtotal</span><span id="subtotal">Rp 15.000.000</span></li>
                            <li id="discountRow"><span id="discountLabel">Diskon Flash Sale</span><span style="color:#10b981" id="discount">-Rp 2.500.000</span></li>
                            <li><span>Pajak & Biaya Admin</span><span id="tax">Rp 625.000</span></li>
                            <li class="total"><span>Total Bayar</span><span id="totalPrice">Rp 13.125.000</span></li>
                        </ul>
                    </div>

                    <div class="summary-card">
                        <h4><i class="fas fa-clock" style="color:var(--primary);margin-right:.5rem"></i> Batas Pembayaran</h4>
                        <div class="timer-box">
                            <p>Selesaikan pembayaran dalam</p>
                            <div class="timer-display" id="payTimer">23:59:59</div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <h4><i class="fas fa-map-marked-alt" style="color:var(--primary);margin-right:.5rem"></i> Destinasi Wisata</h4>
                        <div class="dest-preview">
                            <div class="dest-mini-card">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg" alt="Bali" class="dest-mini-img">
                                <div><div class="dest-mini-name">Bali</div><div class="dest-mini-price">Mulai Rp 2,5 Jt</div></div>
                            </div>
                            <div class="dest-mini-card">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg" alt="Yogyakarta" class="dest-mini-img">
                                <div><div class="dest-mini-name">Yogyakarta</div><div class="dest-mini-price">Mulai Rp 2 Jt</div></div>
                            </div>
                            <div class="dest-mini-card">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg" alt="Danau Toba" class="dest-mini-img">
                                <div><div class="dest-mini-name">Danau Toba</div><div class="dest-mini-price">Mulai Rp 3 Jt</div></div>
                            </div>
                            <div class="dest-mini-card">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/45/Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg/960px-Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg" alt="Labuan Bajo" class="dest-mini-img">
                                <div><div class="dest-mini-name">Labuan Bajo</div><div class="dest-mini-price">Mulai Rp 4,5 Jt</div></div>
                            </div>
                            <div class="dest-mini-card">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c9/Broken_Bay%2C_Nusa_Penida.jpg/960px-Broken_Bay%2C_Nusa_Penida.jpg" alt="Nusa Penida" class="dest-mini-img">
                                <div><div class="dest-mini-name">Nusa Penida</div><div class="dest-mini-price">Mulai Rp 2,8 Jt</div></div>
                            </div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <h4><i class="fas fa-shield-alt" style="color:var(--primary);margin-right:.5rem"></i> Keamanan Transaksi</h4>
                        <div class="security-badges">
                            <div class="sec-badge"><i class="fas fa-lock"></i> Transaksi terenkripsi SSL 256-bit</div>
                            <div class="sec-badge"><i class="fas fa-shield-alt"></i> Sertifikasi PCI DSS Compliant</div>
                            <div class="sec-badge"><i class="fas fa-check-circle"></i> Verifikasi 2 langkah (2FA)</div>
                            <div class="sec-badge"><i class="fas fa-undo"></i> Refund 100% jika kami batalkan</div>
                            <div class="sec-badge"><i class="fas fa-headset"></i> Support 24/7 via WhatsApp</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SUCCESS MODAL -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <i class="fas fa-check-circle success-icon"></i>
            <h2>Pembayaran <span class="gradient-text">Berhasil!</span></h2>
            <p>Terima kasih telah mempercayai TravelIndo</p>
            <div class="order-id" id="orderIdDisplay">TRV-2026-04150001</div>
            <p style="font-size:.85rem">Email konfirmasi telah dikirim ke alamat email Anda. Tim kami akan menghubungi Anda dalam 1×24 jam.</p>
            <div style="display:flex;gap:.75rem;margin-top:1.5rem;flex-wrap:wrap;justify-content:center">
                <a href="travel.html" class="btn-primary" style="font-size:.9rem;padding:.75rem 1.5rem">Kembali ke Home</a>
                <a href="destinasi.html" class="btn-ghost" style="color:var(--text-dark);border-color:var(--border);font-size:.9rem;padding:.75rem 1.5rem">Lihat Destinasi</a>
            </div>
        </div>
    </div>

    <!-- PROMO MODAL -->
    <div class="success-modal" id="promoModal">
        <div class="success-content" style="text-align:left; max-width:400px; padding: 2rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                <h3 style="font-family:var(--font-display); font-size:1.3rem; margin:0;">Promo Tersedia</h3>
                <i class="fas fa-times" id="closePromoModal" style="cursor:pointer; font-size:1.2rem; color:var(--text-muted);"></i>
            </div>
            
            <div style="display:flex; flex-direction:column; gap:1rem; max-height: 60vh; overflow-y: auto; padding-right: 10px;">
                <div class="promo-card" data-code="FLASHSALE" style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:1rem; cursor:pointer; transition:all .3s;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:.5rem;">
                        <strong style="color:var(--primary);">FLASHSALE</strong>
                        <span style="font-size:.8rem; background:rgba(16,185,129,.1); color:#10b981; padding:.2rem .5rem; border-radius:4px; font-weight:600;">Diskon 15%</span>
                    </div>
                    <p style="font-size:.85rem; color:var(--text-muted); margin:0;">Promo Flash Sale khusus hari ini! Diskon 15% tanpa batas maksimum.</p>
                </div>
                <div class="promo-card" data-code="MERDEKA45" style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:1rem; cursor:pointer; transition:all .3s;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:.5rem;">
                        <strong style="color:var(--primary);">MERDEKA45</strong>
                        <span style="font-size:.8rem; background:rgba(16,185,129,.1); color:#10b981; padding:.2rem .5rem; border-radius:4px; font-weight:600;">Diskon 45%</span>
                    </div>
                    <p style="font-size:.85rem; color:var(--text-muted); margin:0;">Rayakan kemerdekaan dengan liburan impian. Diskon besar 45%.</p>
                </div>
                <div class="promo-card" data-code="WELCOME20" style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:1rem; cursor:pointer; transition:all .3s;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:.5rem;">
                        <strong style="color:var(--primary);">WELCOME20</strong>
                        <span style="font-size:.8rem; background:rgba(16,185,129,.1); color:#10b981; padding:.2rem .5rem; border-radius:4px; font-weight:600;">Diskon 20%</span>
                    </div>
                    <p style="font-size:.85rem; color:var(--text-muted); margin:0;">Khusus untuk Anda yang baru pertama kali pesan di TravelIndo.</p>
                </div>
                <div class="promo-card" data-code="TRAVEL10" style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:1rem; cursor:pointer; transition:all .3s;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:.5rem;">
                        <strong style="color:var(--primary);">TRAVEL10</strong>
                        <span style="font-size:.8rem; background:rgba(16,185,129,.1); color:#10b981; padding:.2rem .5rem; border-radius:4px; font-weight:600;">Diskon 10%</span>
                    </div>
                    <p style="font-size:.85rem; color:var(--text-muted); margin:0;">Diskon 10% untuk semua paket wisata tanpa minimum transaksi.</p>
                </div>
                <div class="promo-card" data-code="HEMAT500" style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:1rem; cursor:pointer; transition:all .3s;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:.5rem;">
                        <strong style="color:var(--primary);">HEMAT500</strong>
                        <span style="font-size:.8rem; background:rgba(16,185,129,.1); color:#10b981; padding:.2rem .5rem; border-radius:4px; font-weight:600;">Diskon Rp 500K</span>
                    </div>
                    <p style="font-size:.85rem; color:var(--text-muted); margin:0;">Potongan langsung Rp 500.000 untuk paket liburan Anda.</p>
                </div>
                <div class="promo-card" data-code="SUPERDEAL" style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:1rem; cursor:pointer; transition:all .3s;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:.5rem;">
                        <strong style="color:var(--primary);">SUPERDEAL</strong>
                        <span style="font-size:.8rem; background:rgba(16,185,129,.1); color:#10b981; padding:.2rem .5rem; border-radius:4px; font-weight:600;">Diskon 1 Juta</span>
                    </div>
                    <p style="font-size:.85rem; color:var(--text-muted); margin:0;">Gunakan kode ini untuk mendapatkan potongan super Rp 1.000.000.</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-top"><div class="container"><div class="footer-grid">
            <div class="footer-brand"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a><p>Mewujudkan impian perjalanan Anda ke berbagai destinasi indah di Indonesia.</p><div class="social-links"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-youtube"></i></a></div></div>
            <div class="footer-col"><h5>Halaman</h5><ul><li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li><li><a href="services.html">Services</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="blog.html">Blog</a></li></ul></div>
            <div class="footer-col"><h5>Destinasi</h5><ul><li><a href="destinasi.html">Bali</a></li><li><a href="destinasi.html">Yogyakarta</a></li><li><a href="destinasi.html">Bromo</a></li><li><a href="destinasi.html">Raja Ampat</a></li><li><a href="destinasi.html">Labuan Bajo</a></li></ul></div>
            <div class="footer-col"><h5>Kontak</h5><ul class="contact-list"><li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 1, Jakarta</li><li><i class="fas fa-phone"></i> +62 812-3456-7890</li><li><i class="fas fa-envelope"></i> hello@travelindo.id</li><li><i class="fas fa-clock"></i> Senin–Jumat, 09.00–17.00</li></ul></div>
        </div></div></div>
        <div class="footer-bottom"><div class="container"><p>&copy; 2025 TravelIndo. All rights reserved. Made with <i class="fas fa-heart"></i> in Indonesia.</p></div></div>
    </footer>
    <a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
    $(document).ready(function() {
        // Get booking details from URL params
        const params = new URLSearchParams(window.location.search);
        const dest = params.get('destinasi') || 'Bali';
        const paket = params.get('paket') || 'Paket Premium';
        const pax = parseInt(params.get('pax')) || 2;
        const tanggal = params.get('tanggal') || '15 April 2026';

        // Price mapping
        const prices = {
            'Paket Hemat': 2500000,
            'Paket Standar': 4500000,
            'Paket Premium': 7500000,
            'Paket Luxury': 12000000,
            'Paket Grup': 3500000,
            'Paket Custom': 5000000
        };

        // Destination images
        const destImages = {
            'Bali': 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg',
            'Yogyakarta': 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg',
            'Bromo': 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg',
            'Komodo': 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Komodo_Island_north_aerial.jpg/960px-Komodo_Island_north_aerial.jpg',
            'Raja Ampat': 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg',
            'Labuan Bajo': 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/45/Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg/960px-Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg',
            'Danau Toba': 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg',
            'Nusa Penida': 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c9/Broken_Bay%2C_Nusa_Penida.jpg/960px-Broken_Bay%2C_Nusa_Penida.jpg'
        };

        const basePrice = prices[paket] || 7500000;
        const subtotal = basePrice * pax;
        let appliedPromo = ''; // No default promo
        let currentTotal = 0;
        let currentDp = 0;

        const availablePromos = {
            'TRAVEL10': { type: 'percent', value: 0.10, desc: 'Diskon 10%' },
            'HEMAT500': { type: 'fixed', value: 500000, desc: 'Diskon Rp 500.000' },
            'FLASHSALE': { type: 'percent', value: 0.15, desc: 'Flash Sale 15%' },
            'WELCOME20': { type: 'percent', value: 0.20, desc: 'Pengguna Baru 20%' },
            'MERDEKA45': { type: 'percent', value: 0.45, desc: 'Promo Merdeka 45%' },
            'SUPERDEAL': { type: 'fixed', value: 1000000, desc: 'Diskon Spesial 1 Jt' }
        };

        function formatRp(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function calculateTotal() {
            let discountAmount = 0;
            
            if (appliedPromo && availablePromos[appliedPromo]) {
                const promo = availablePromos[appliedPromo];
                if (promo.type === 'percent') {
                    discountAmount = Math.round(subtotal * promo.value);
                } else if (promo.type === 'fixed') {
                    discountAmount = promo.value;
                }
            }
            
            if (discountAmount > subtotal) discountAmount = subtotal;

            const tax = Math.round((subtotal - discountAmount) * 0.05);
            currentTotal = subtotal - discountAmount + tax;
            currentDp = Math.round(currentTotal * 0.3);

            // Update order summary
            $('#orderDest').text(dest + ' — ' + paket);
            $('#orderDate').html('<i class="fas fa-calendar"></i> ' + tanggal);
            $('#orderPax').html('<i class="fas fa-users"></i> ' + pax + ' Orang');
            $('#basePrice').text(formatRp(basePrice));
            $('#paxCount').text('×' + pax);
            $('#subtotal').text(formatRp(subtotal));
            
            if (discountAmount > 0) {
                $('#discountRow').show();
                let promoLabel = appliedPromo === 'FLASHSALE' ? 'Diskon Flash Sale' : `Diskon (${appliedPromo})`;
                $('#discountLabel').text(promoLabel);
                $('#discount').text('-' + formatRp(discountAmount));
            } else {
                $('#discountRow').hide();
            }
            
            $('#tax').text(formatRp(tax));
            $('#totalPrice').text(formatRp(currentTotal));
            $('#dpAmount').text(formatRp(currentDp));
            $('#fullAmount').text(formatRp(currentTotal));

            // Cicilan amounts
            $('#cicilan3').text(formatRp(Math.round(currentTotal / 3)) + ' /bulan');
            $('#cicilan6').text(formatRp(Math.round(currentTotal / 6)) + ' /bulan');
            $('#cicilan12').text(formatRp(Math.round(currentTotal / 12)) + ' /bulan');
            
            if (destImages[dest]) {
                $('#orderThumb').attr('src', destImages[dest]);
            }
        }
        
        calculateTotal();

        // Promo events
        $('#applyPromoBtn').on('click', function() {
            const code = $('#promoInput').val().trim().toUpperCase();
            if (!code) return;
            
            if (availablePromos[code]) {
                appliedPromo = code;
                calculateTotal();
                $('#promoMessage').removeClass('error').addClass('success').text('✅ Kode promo ' + code + ' berhasil diterapkan!').show();
            } else {
                $('#promoMessage').removeClass('success').addClass('error').text('❌ Kode promo tidak valid.').show();
            }
        });

        $('#showPromosBtn').on('click', function() {
            $('#promoModal').addClass('show');
            $('body').css('overflow', 'hidden');
        });

        $('#closePromoModal').on('click', function() {
            $('#promoModal').removeClass('show');
            $('body').css('overflow', '');
        });

        $('#promoModal').on('click', function(e) {
            if (e.target === this) {
                $(this).removeClass('show');
                $('body').css('overflow', '');
            }
        });

        $('.promo-card').on('click', function() {
            const code = $(this).data('code');
            $('#promoInput').val(code);
            $('#promoModal').removeClass('show');
            $('body').css('overflow', '');
            $('#applyPromoBtn').click();
        });

        // Payment method selection
        $('#paymentMethods .payment-method').on('click', function() {
            $('#paymentMethods .payment-method').removeClass('selected');
            $(this).addClass('selected');
            $(this).find('input').prop('checked', true);

            // Hide all details
            $('.bank-details').removeClass('show');

            // Show relevant details
            const method = $(this).data('method');
            if (method === 'bank') $('#bankDetails').addClass('show');
            else if (method === 'ewallet') $('#ewalletDetails').addClass('show');
            else if (method === 'cc') $('#ccDetails').addClass('show');
            else if (method === 'qris') $('#qrisDetails').addClass('show');
            else if (method === 'va') $('#vaDetails').addClass('show');
            else if (method === 'cicilan') $('#cicilanDetails').addClass('show');

            $('#payBtn').prop('disabled', false);
        });

        // Payment type selection
        $('#paymentType .payment-method').on('click', function() {
            $('#paymentType .payment-method').removeClass('selected');
            $(this).addClass('selected');
            $(this).find('input').prop('checked', true);
        });

        // Bank card selection
        $('.bank-card').on('click', function() {
            $(this).siblings('.bank-card').removeClass('selected-bank');
            $(this).addClass('selected-bank');
        });

        // E-wallet selection
        $('.ewallet-item').on('click', function() {
            $(this).siblings('.ewallet-item').removeClass('selected-wallet');
            $(this).addClass('selected-wallet');
        });

        // File upload
        $('#uploadArea').on('click', function() {
            $('#uploadFile').click();
        });

        $('#uploadFile').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    $('#previewImg').attr('src', ev.target.result);
                    $('#uploadPreview').show();
                };
                reader.readAsDataURL(file);
            }
        });

        // Drag & drop
        $('#uploadArea').on('dragover', function(e) {
            e.preventDefault();
            $(this).css('border-color', 'var(--primary)');
        }).on('dragleave', function() {
            $(this).css('border-color', '');
        }).on('drop', function(e) {
            e.preventDefault();
            $(this).css('border-color', '');
            const file = e.originalEvent.dataTransfer.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    $('#previewImg').attr('src', ev.target.result);
                    $('#uploadPreview').show();
                };
                reader.readAsDataURL(file);
            }
        });

        // Credit card number formatting
        $('#ccNumber').on('input', function() {
            let val = $(this).val().replace(/\D/g, '').substring(0, 16);
            val = val.replace(/(\d{4})/g, '$1 ').trim();
            $(this).val(val);
        });

        $('#ccExpiry').on('input', function() {
            let val = $(this).val().replace(/\D/g, '').substring(0, 4);
            if (val.length >= 2) val = val.substring(0, 2) + '/' + val.substring(2);
            $(this).val(val);
        });

        // Payment button
        $('#payBtn').on('click', function() {
            const method = $('input[name="payment_method"]:checked').val();
            if (!method) {
                showPayMsg('⚠️ Silakan pilih metode pembayaran terlebih dahulu.', 'error');
                return;
            }

            if (method === 'cc') {
                if (!$('#ccName').val() || !$('#ccNumber').val() || !$('#ccExpiry').val() || !$('#ccCvv').val()) {
                    showPayMsg('⚠️ Lengkapi semua data kartu kredit.', 'error');
                    return;
                }
            }

            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses Pembayaran...');

            const paymentType = $('input[name="payment_type"]:checked').val() || 'full';
            const reqData = {
                nama: params.get('nama') || 'User',
                email: params.get('email') || 'noemail@email.com',
                telepon: params.get('telepon') || '-',
                asal: params.get('asal') || '-',
                paket: params.get('paket') || 'Paket Premium',
                destinasi: params.get('destinasi') || 'Bali',
                tanggal: params.get('tanggal') || new Date().toISOString().split('T')[0],
                jumlah_orang: params.get('pax') || '2',
                durasi: params.get('durasi') || '-',
                budget: params.get('budget') || '-',
                catatan: params.get('catatan') || '',
                amount: currentTotal,
                dp_amount: paymentType === 'dp' ? currentDp : currentTotal,
                payment_method: method,
                payment_status: paymentType === 'dp' ? 'dp_paid' : 'fully_paid',
                notes: 'Pembayaran berhasil dikonfirmasi via web oleh klien.'
            };

            $.ajax({
                url: 'api_submit_booking.php',
                method: 'POST',
                data: reqData,
                success: function(resp) {
                    let res = typeof resp === 'string' ? JSON.parse(resp) : resp;
                    if(res.status === 'success') {
                        $('#orderIdDisplay').text(res.transaction_code);
                        $('#successModal').addClass('show');
                        $('body').css('overflow', 'hidden');
                    } else {
                        $('#payBtn').prop('disabled', false).html('<i class="fas fa-lock"></i> <span>Bayar Sekarang</span>');
                        showPayMsg('⚠️ ' + (res.message || 'Gagal menyimpan ke database.'), 'error');
                    }
                },
                error: function() {
                    $('#payBtn').prop('disabled', false).html('<i class="fas fa-lock"></i> <span>Bayar Sekarang</span>');
                    showPayMsg('⚠️ Gagal terhubung ke server. Pastikan koneksi lancar.', 'error');
                }
            });
        });

        function showPayMsg(text, type) {
            $('#payMsg').removeClass('success error').addClass(type).html(text).show();
            if (type === 'error') {
                setTimeout(function() { $('#payMsg').fadeOut(400); }, 5000);
            }
        }

        // Close modal
        $('#successModal').on('click', function(e) {
            if (e.target === this) {
                $(this).removeClass('show');
                $('body').css('overflow', '');
            }
        });

        // Payment timer countdown
        let totalSeconds = 24 * 60 * 60;
        function updateTimer() {
            const h = Math.floor(totalSeconds / 3600);
            const m = Math.floor((totalSeconds % 3600) / 60);
            const s = totalSeconds % 60;
            $('#payTimer').text(
                String(h).padStart(2, '0') + ':' +
                String(m).padStart(2, '0') + ':' +
                String(s).padStart(2, '0')
            );
            totalSeconds--;
            if (totalSeconds >= 0) setTimeout(updateTimer, 1000);
        }
        updateTimer();
    });

    function copyVA() {
        const va = document.getElementById('vaNumber').innerText.replace(/\s/g, '');
        navigator.clipboard.writeText(va).then(function() {
            const btn = document.getElementById('copyBtn');
            btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
            btn.style.background = 'var(--primary)';
            btn.style.color = '#fff';
            setTimeout(function() {
                btn.innerHTML = '<i class="fas fa-copy"></i> Salin Nomor';
                btn.style.background = 'none';
                btn.style.color = 'var(--primary)';
            }, 2000);
        });
    }
    </script>
</body>
</html>
