<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinasi Wisata — TravelIndo</title>
    <meta name="description" content="Jelajahi berbagai destinasi wisata eksotis di Indonesia. Dari Bali, Yogyakarta, Bromo hingga Raja Ampat — semua menanti Anda.">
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
        .page-hero p { font-size:1.1rem; color:rgba(255,255,255,.65); max-width:600px; margin-inline:auto; }

        /* Search & Filter */
        .filter-bar { padding:2rem 0; background:var(--white); border-bottom:1px solid var(--border); position:sticky; top:var(--nav-h); z-index:50; }
        .filter-inner { display:flex; align-items:center; gap:1rem; flex-wrap:wrap; }
        .search-box {
            flex:1; min-width:250px; position:relative;
        }
        .search-box input {
            width:100%; padding:.75rem 1rem .75rem 2.8rem; border:1.5px solid var(--border);
            border-radius:var(--radius-full); font-family:var(--font-body); font-size:.92rem;
            color:var(--text-dark); background:var(--bg-light); outline:none; transition:all .3s;
        }
        .search-box input:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,107,53,.12); background:var(--white); }
        .search-box i { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:var(--text-light); }
        .filter-chips { display:flex; gap:.5rem; flex-wrap:wrap; }
        .filter-chip {
            padding:.5rem 1.1rem; border:1.5px solid var(--border); border-radius:var(--radius-full);
            font-size:.82rem; font-weight:600; color:var(--text-muted); cursor:pointer;
            transition:all .3s; background:var(--white);
        }
        .filter-chip:hover { border-color:var(--primary); color:var(--primary); }
        .filter-chip.active { background:var(--gradient); color:var(--white); border-color:transparent; box-shadow:0 4px 12px rgba(255,107,53,.25); }

        /* Destination Cards */
        .dest-section { padding:4rem 0 6rem; }
        .dest-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.5rem; }
        .dest-card {
            background:var(--white); border-radius:var(--radius-lg); overflow:hidden;
            box-shadow:var(--shadow-md); transition:all .4s ease; border:1px solid var(--border);
            position:relative;
        }
        .dest-card:hover { transform:translateY(-10px); box-shadow:var(--shadow-xl); }
        .dest-card-img {
            height:240px; position:relative; overflow:hidden;
        }
        .dest-card-img img { width:100%; height:100%; object-fit:cover; transition:transform .6s ease; }
        .dest-card:hover .dest-card-img img { transform:scale(1.08); }
        .dest-card-overlay {
            position:absolute; inset:0;
            background:linear-gradient(to top, rgba(10,10,30,.6) 0%, transparent 50%);
            display:flex; flex-direction:column; justify-content:flex-end; padding:1.25rem;
        }
        .dest-badge {
            position:absolute; top:1rem; left:1rem;
            background:rgba(255,255,255,.92); backdrop-filter:blur(8px);
            color:var(--primary); font-size:.72rem; font-weight:700;
            padding:.3rem .7rem; border-radius:var(--radius-full);
            text-transform:uppercase; letter-spacing:.06em;
        }
        .dest-rating {
            position:absolute; top:1rem; right:1rem;
            background:rgba(0,0,0,.5); backdrop-filter:blur(8px);
            color:#f59e0b; font-size:.82rem; font-weight:700;
            padding:.3rem .6rem; border-radius:var(--radius-full);
        }
        .dest-location { color:rgba(255,255,255,.9); font-size:.82rem; font-weight:500; }
        .dest-location i { margin-right:.3rem; }
        .dest-card-body { padding:1.5rem; }
        .dest-card-body h3 { font-size:1.15rem; font-weight:700; margin-bottom:.5rem; color:var(--text-dark); }
        .dest-card-body h3 a { color:inherit; text-decoration:none; transition:color .3s; }
        .dest-card-body h3 a:hover { color:var(--primary); }
        .dest-desc { font-size:.88rem; color:var(--text-muted); line-height:1.7; margin-bottom:1rem; display:-webkit-box; -webkit-line-clamp:3; line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
        .dest-meta { display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1.25rem; }
        .dest-meta-item { display:flex; align-items:center; gap:.35rem; font-size:.78rem; color:var(--text-light); }
        .dest-meta-item i { color:var(--primary); font-size:.75rem; }
        .dest-footer { display:flex; align-items:center; justify-content:space-between; padding-top:1rem; border-top:1px solid var(--border); }
        .dest-price { display:flex; flex-direction:column; }
        .dest-price .from { font-size:.75rem; color:var(--text-light); }
        .dest-price .amount { font-size:1.2rem; font-weight:800; color:var(--primary); }
        .dest-price .per { font-size:.75rem; color:var(--text-muted); }
        .dest-book-btn {
            display:inline-flex; align-items:center; gap:.4rem;
            background:var(--gradient); color:var(--white); text-decoration:none;
            padding:.55rem 1.2rem; border-radius:var(--radius-full);
            font-size:.82rem; font-weight:600; transition:all .3s;
            box-shadow:0 3px 12px rgba(255,107,53,.25);
        }
        .dest-book-btn:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(255,107,53,.40); }

        /* Featured Card */
        .dest-featured { grid-column:span 2; }
        .dest-featured .dest-card-img { height:320px; }

        /* Highlight/stat strip */
        .dest-stats-strip { padding:3rem 0; background:var(--bg-dark); }
        .stats-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:1.5rem; text-align:center; }
        .stat-box .stat-number { font-size:2rem; font-weight:800; color:var(--primary); display:block; }
        .stat-box .stat-text { font-size:.82rem; color:rgba(255,255,255,.55); }

        /* Map section */
        .map-section { padding:5rem 0; background:var(--bg-light); }
        .map-placeholder {
            background:var(--bg-dark); border-radius:var(--radius-lg); height:400px;
            display:flex; align-items:center; justify-content:center; flex-direction:column;
            color:rgba(255,255,255,.5); overflow:hidden; position:relative;
        }
        .map-placeholder i { font-size:4rem; margin-bottom:1rem; color:var(--primary); }

        /* CTA */
        .cta-section { padding:5rem 0; background:var(--bg-dark); text-align:center; }
        .cta-section h2 { font-family:var(--font-display); font-size:clamp(1.8rem,3.5vw,2.6rem); color:var(--white); margin-bottom:1rem; }
        .cta-section p { color:rgba(255,255,255,.60); font-size:1.05rem; margin-bottom:2rem; }
        .cta-btns { display:flex; gap:1rem; justify-content:center; flex-wrap:wrap; }

        /* Detail Modal */
        .detail-overlay { position:fixed;inset:0;background:rgba(0,0,0,.75);backdrop-filter:blur(6px);z-index:9998;display:none; }
        .detail-modal { position:fixed;top:0;right:-560px;width:min(560px,95vw);height:100vh;background:var(--white);z-index:9999;overflow-y:auto;transition:right .4s ease;box-shadow:-10px 0 40px rgba(0,0,0,.25); }
        .detail-modal.open { right:0; }
        .detail-overlay.open { display:block; }
        .dm-close { position:absolute;top:1rem;right:1rem;width:36px;height:36px;border-radius:50%;background:rgba(0,0,0,.4);border:none;color:#fff;font-size:1.1rem;cursor:pointer;z-index:2;display:flex;align-items:center;justify-content:center; }
        .dm-hero { height:220px;position:relative;overflow:hidden; }
        .dm-hero img { width:100%;height:100%;object-fit:cover; }
        .dm-hero-overlay { position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.7) 0%,transparent 50%);display:flex;flex-direction:column;justify-content:flex-end;padding:1.5rem; }
        .dm-hero-overlay h2 { color:#fff;font-family:var(--font-display);font-size:1.5rem;margin-bottom:.3rem; }
        .dm-hero-overlay span { color:rgba(255,255,255,.7);font-size:.85rem; }
        .dm-body { padding:1.5rem 2rem 3rem; }
        .dm-tabs { display:flex;gap:.5rem;margin-bottom:1.5rem;border-bottom:2px solid var(--border);padding-bottom:.5rem; }
        .dm-tab { background:none;border:none;padding:.5rem 1rem;font-family:var(--font-body);font-size:.85rem;font-weight:600;color:var(--text-muted);cursor:pointer;border-radius:var(--radius-full);transition:all .3s; }
        .dm-tab.active { background:var(--gradient);color:#fff; }
        .dm-tab-content { display:none; }
        .dm-tab-content.active { display:block; }
        .pack-grid { display:grid;grid-template-columns:1fr 1fr;gap:.6rem; }
        .pack-item { display:flex;align-items:center;gap:.6rem;padding:.65rem .8rem;background:var(--bg-light);border-radius:var(--radius-sm);font-size:.85rem;color:var(--text-dark);border:1px solid var(--border); }
        .pack-item i { color:var(--primary);width:16px;flex-shrink:0; }
        .pack-category { font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--primary);margin:1rem 0 .5rem;display:flex;align-items:center;gap:.4rem; }
        .food-card { display:flex;gap:1rem;padding:1rem;background:var(--bg-light);border-radius:var(--radius-md);border:1px solid var(--border);margin-bottom:.75rem; }
        .food-icon { width:50px;height:50px;border-radius:12px;background:rgba(255,107,53,.1);display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0; }
        .food-info h5 { font-size:.92rem;font-weight:700;color:var(--text-dark);margin-bottom:.2rem; }
        .food-info p { font-size:.8rem;color:var(--text-muted);line-height:1.5; }
        .food-tags { display:flex;gap:.3rem;margin-top:.4rem;flex-wrap:wrap; }
        .food-tag { font-size:.68rem;padding:.2rem .5rem;background:rgba(255,107,53,.08);color:var(--primary);border-radius:var(--radius-full);font-weight:600; }
        .dm-desc { font-size:.9rem;color:var(--text-muted);line-height:1.8;margin-bottom:1.25rem; }
        .dm-book-btn { display:block;text-align:center;background:var(--gradient);color:#fff;text-decoration:none;padding:.85rem;border-radius:var(--radius-full);font-weight:700;font-size:.95rem;margin-top:1.5rem;box-shadow:0 4px 20px rgba(255,107,53,.3);transition:all .3s; }
        .dm-book-btn:hover { transform:translateY(-2px);box-shadow:0 8px 30px rgba(255,107,53,.45); }

        @media(max-width:991px) { .dest-grid { grid-template-columns:1fr 1fr; } .dest-featured { grid-column:span 2; } .stats-grid { grid-template-columns:repeat(3,1fr); } }
        @media(max-width:600px) { .dest-grid { grid-template-columns:1fr; } .dest-featured { grid-column:span 1; } .stats-grid { grid-template-columns:1fr 1fr; } .filter-inner { flex-direction:column; } .pack-grid { grid-template-columns:1fr; } }
    
        /* --- BUNGKUSAN TOMBOL KARTU --- */
        .dest-action-btns { display: flex; gap: 0.5rem; align-items: center; }
        .dest-map-btn { display: inline-flex; align-items: center; gap: 0.4rem; background: #f8fafc; color: var(--primary, #ff6b35); border: 1px solid var(--primary, #ff6b35); padding: 0.55rem 1rem; border-radius: 50px; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .dest-map-btn:hover { background: var(--primary, #ff6b35); color: #fff; box-shadow: 0 4px 12px rgba(255, 107, 53, 0.25); }
        .maps-modal-overlay { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.75); backdrop-filter: blur(4px); z-index: 99999; display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: all 0.3s ease-in-out; }
        .maps-modal-overlay.active { opacity: 1; visibility: visible; }
        .maps-modal-content { background: #fff; width: 90%; max-width: 700px; border-radius: 12px; padding: 1.5rem; position: relative; transform: scale(0.9); transition: all 0.3s ease-in-out; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .maps-modal-overlay.active .maps-modal-content { transform: scale(1); }
        .maps-modal-title { margin-top: 0; margin-bottom: 1rem; font-size: 1.3rem; font-weight: 700; color: var(--text-dark, #1a1a1a); }
        .maps-modal-close { position: absolute; top: 1rem; right: 1.5rem; background: transparent; border: none; font-size: 2rem; line-height: 1; color: #666; cursor: pointer; transition: color 0.3s; }
        .maps-modal-close:hover { color: #e63946; }
        .maps-iframe-container { width: 100%; height: 400px; background: #f1f5f9; border-radius: 8px; overflow: hidden; }
        @media (max-width: 500px) { .maps-iframe-container { height: 300px; } .dest-action-btns { flex-direction: column; width: 100%; } .dest-map-btn, .dest-book-btn { width: 100%; justify-content: center; } }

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
                <li><a href="destinasi.html" class="active-link">Destinasi</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container"><div class="page-hero-content">
            <nav class="breadcrumb">
                <a href="travel.html">Home</a><span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Destinasi</span>
            </nav>
            <h1>Destinasi <span class="gradient-text">Wisata Indonesia</span></h1>
            <p>Temukan keajaiban alam, budaya, dan petualangan di berbagai penjuru Nusantara. Pilih destinasi impian Anda dan mulai petualangan!</p>
        </div></div>
    </section>

    <!-- Stats Strip -->
    <section class="dest-stats-strip">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-box reveal"><span class="stat-number">10+</span><span class="stat-text">Destinasi Wisata</span></div>
                <div class="stat-box reveal"><span class="stat-number">500+</span><span class="stat-text">Paket Tour</span></div>
                <div class="stat-box reveal"><span class="stat-number">12K+</span><span class="stat-text">Wisatawan Puas</span></div>
                <div class="stat-box reveal"><span class="stat-number">4.9★</span><span class="stat-text">Rating Rata-rata</span></div>
                <div class="stat-box reveal"><span class="stat-number">24/7</span><span class="stat-text">Customer Support</span></div>
            </div>
        </div>
    </section>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="container">
            <div class="filter-inner">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="destSearch" placeholder="Cari destinasi wisata...">
                </div>
                <div class="filter-chips">
                    <div class="filter-chip active" data-filter="all">Semua</div>
                    <div class="filter-chip" data-filter="alam">Alam</div>
                    <div class="filter-chip" data-filter="budaya">Budaya</div>
                    <div class="filter-chip" data-filter="pantai">Pantai</div>
                    <div class="filter-chip" data-filter="gunung">Gunung</div>
                    <div class="filter-chip" data-filter="pulau">Pulau</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Destinations Grid -->
    <section class="dest-section">
        <div class="container">
            <div class="dest-grid" id="destGrid">

                <!-- BALI (Featured) -->
                <div class="dest-card dest-featured reveal" data-cat="pantai alam budaya" data-dest="Bali">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg" alt="Bali" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Bali, Indonesia</span>
                        </div>
                        <span class="dest-badge">⭐ Terpopuler</span>
                        <span class="dest-rating">★ 4.9</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Bali">Bali — Pulau Dewata</a></h3>
                        <p class="dest-desc">Nikmati keindahan Bali yang tiada tara — dari sawah terasering Ubud yang ikonik, pantai Kuta yang memukau, hingga kuil-kuil megah Tanah Lot. Bali menawarkan kombinasi sempurna antara alam, budaya, dan kehidupan malam.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 3-7 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-users"></i> 12.5K+ Wisatawan</span>
                            <span class="dest-meta-item"><i class="fas fa-camera"></i> 50+ Spot Foto</span>
                            <span class="dest-meta-item"><i class="fas fa-utensils"></i> Kuliner Lokal</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 2,5 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/BTnkrqu2QtYL97Yn6" data-embed-link="https://www.google.com/maps?q=Bali&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Bali" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- YOGYAKARTA -->
                <div class="dest-card reveal" data-cat="budaya" data-dest="Yogyakarta">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg" alt="Yogyakarta" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Yogyakarta, Jawa Tengah</span>
                        </div>
                        <span class="dest-badge">Budaya</span>
                        <span class="dest-rating">★ 4.8</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Yogyakarta">Yogyakarta — Kota Budaya</a></h3>
                        <p class="dest-desc">Jelajahi kemegahan Borobudur dan Prambanan, rasakan filosofi kehidupan Keraton, dan nikmati kuliner khas gudeg yang legendaris. Jogja tak pernah gagal memikat hati.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 3-5 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-users"></i> 8.2K+ Wisatawan</span>
                            <span class="dest-meta-item"><i class="fas fa-landmark"></i> Warisan UNESCO</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 2 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/RH9bWksB4pmos97i6" data-embed-link="https://www.google.com/maps?q=Yogyakarta&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Yogyakarta" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BROMO -->
                <div class="dest-card reveal" data-cat="gunung alam" data-dest="Bromo">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg" alt="Gunung Bromo" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Jawa Timur</span>
                        </div>
                        <span class="dest-badge">Alam</span>
                        <span class="dest-rating">★ 4.9</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Bromo">Gunung Bromo — Pesona Sunrise</a></h3>
                        <p class="dest-desc">Saksikan matahari terbit di atas lautan pasir yang memukau. Gunung Bromo menawarkan pengalaman alam yang dramatis dan tak terlupakan bagi setiap pengunjung.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 2-4 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-mountain"></i> 2.329 mdpl</span>
                            <span class="dest-meta-item"><i class="fas fa-sun"></i> Best Sunrise</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 2,8 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/TWHTWFN93yAabxRHA" data-embed-link="https://www.google.com/maps?q=Gunung+Bromo&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Bromo" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RAJA AMPAT -->
                <div class="dest-card reveal" data-cat="pulau pantai alam" data-dest="Raja Ampat">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Raja Ampat" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Papua Barat</span>
                        </div>
                        <span class="dest-badge">Pulau</span>
                        <span class="dest-rating">★ 5.0</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Raja Ampat">Raja Ampat — Surga Bawah Laut</a></h3>
                        <p class="dest-desc">Surga para penyelam dengan keanekaragaman hayati laut terkaya di dunia. Air kristal jernih, terumbu karang warna-warni, dan ikan-ikan eksotis menanti Anda.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 5-7 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-fish"></i> 1.500+ Spesies</span>
                            <span class="dest-meta-item"><i class="fas fa-water"></i> Diving & Snorkeling</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 8 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/GVDDD3UH9aufLzUY6" data-embed-link="https://www.google.com/maps?q=Raja+Ampat&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Raja Ampat" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOMODO -->
                <div class="dest-card reveal" data-cat="pulau alam" data-dest="Komodo">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Komodo_Island_north_aerial.jpg/960px-Komodo_Island_north_aerial.jpg" alt="Komodo" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Nusa Tenggara Timur</span>
                        </div>
                        <span class="dest-badge">Alam</span>
                        <span class="dest-rating">★ 4.8</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Komodo">Pulau Komodo — Warisan Dunia</a></h3>
                        <p class="dest-desc">Temui komodo, hewan purba raksasa yang hanya ada di Indonesia. Pulau dengan pemandangan bukit savana, pantai pink, dan laut biru yang menakjubkan.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 3-5 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-paw"></i> Komodo Dragon</span>
                            <span class="dest-meta-item"><i class="fas fa-globe"></i> UNESCO Site</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 5 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/7x5JBJp3LCo1AJYV6" data-embed-link="https://www.google.com/maps?q=Pulau+Komodo&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Komodo" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DANAU TOBA -->
                <div class="dest-card reveal" data-cat="alam" data-dest="Danau Toba">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg" alt="Danau Toba" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Sumatera Utara</span>
                        </div>
                        <span class="dest-badge">Alam</span>
                        <span class="dest-rating">★ 4.7</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Danau Toba">Danau Toba — Danau Vulkanik Terbesar</a></h3>
                        <p class="dest-desc">Danau vulkanik terbesar di dunia dengan Pulau Samosir di tengahnya. Nikmati budaya Batak yang kaya, rumah adat yang ikonik, dan ketenangan alam yang mempesona.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 3-5 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-water"></i> 1.145 km²</span>
                            <span class="dest-meta-item"><i class="fas fa-home"></i> Budaya Batak</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 3 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/Z9T7MvBDaWVReZ3S7" data-embed-link="https://www.google.com/maps?q=Danau+Toba&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Danau Toba" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LABUAN BAJO -->
                <div class="dest-card reveal" data-cat="pulau pantai" data-dest="Labuan Bajo">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/45/Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg/960px-Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg" alt="Labuan Bajo" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Flores, NTT</span>
                        </div>
                        <span class="dest-badge">🔥 Trending</span>
                        <span class="dest-rating">★ 4.9</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Labuan Bajo">Labuan Bajo — Gerbang Surga</a></h3>
                        <p class="dest-desc">Gerbang menuju Taman Nasional Komodo. Sunset spektakuler, sailing trip antar pulau, snorkeling di perairan kristal, dan Pantai Pink yang eksotis.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 4-6 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-ship"></i> Sailing Trip</span>
                            <span class="dest-meta-item"><i class="fas fa-sunset"></i> Sunset Point</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 4,5 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/qAVTWBSQw1EVWZkk9" data-embed-link="https://www.google.com/maps?q=Labuan+Bajo&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Labuan Bajo" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NUSA PENIDA -->
                <div class="dest-card reveal" data-cat="pantai pulau" data-dest="Nusa Penida">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c9/Broken_Bay%2C_Nusa_Penida.jpg/960px-Broken_Bay%2C_Nusa_Penida.jpg" alt="Nusa Penida" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Bali, Indonesia</span>
                        </div>
                        <span class="dest-badge">Pantai</span>
                        <span class="dest-rating">★ 4.8</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Nusa Penida">Nusa Penida — Tebing Kelingking</a></h3>
                        <p class="dest-desc">Pulau eksotis dengan tebing ikonik T-Rex Kelingking Beach, Broken Beach, Angel's Billabong, dan Crystal Bay untuk snorkeling bersama manta ray.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 2-4 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-camera"></i> Instagram Famous</span>
                            <span class="dest-meta-item"><i class="fas fa-fish"></i> Manta Ray</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 2,8 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/2VwDPt5FxixhptLZ7" data-embed-link="https://www.google.com/maps?q=Nusa+Penida&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Nusa Penida" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LOMBOK -->
                <div class="dest-card reveal" data-cat="gunung pantai alam" data-dest="Lombok">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/bd/Camping_above_the_clouds_at_Rinjani.jpg/960px-Camping_above_the_clouds_at_Rinjani.jpg" alt="Lombok" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Nusa Tenggara Barat</span>
                        </div>
                        <span class="dest-badge">Gunung</span>
                        <span class="dest-rating">★ 4.7</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Lombok">Lombok — Pesona Rinjani</a></h3>
                        <p class="dest-desc">Pendakian Gunung Rinjani dengan danau kawah Segara Anak yang legendaris. Pantai Tanjung Aan, pantai Senggigi, dan Gili Islands menanti Anda.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 4-6 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-mountain"></i> 3.726 mdpl</span>
                            <span class="dest-meta-item"><i class="fas fa-hiking"></i> Trekking</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 3,5 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/aVVNpLUuuddJsgC87" data-embed-link="https://www.google.com/maps?q=Lombok&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Lombok" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WAKATOBI -->
                <div class="dest-card reveal" data-cat="pulau pantai alam" data-dest="Wakatobi">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d9/Wakatobi_beach_2006.jpg/960px-Wakatobi_beach_2006.jpg" alt="Wakatobi" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Sulawesi Tenggara</span>
                        </div>
                        <span class="dest-badge">Pulau</span>
                        <span class="dest-rating">★ 4.8</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Wakatobi">Wakatobi — Mutiara Sulawesi</a></h3>
                        <p class="dest-desc">Taman Nasional Laut Wakatobi menyimpan 750+ spesies terumbu karang. Wangi-Wangi, Kaledupa, Tomia, dan Binongko — empat pulau penuh keajaiban.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 4-6 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-fish"></i> 750+ Spesies Karang</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 6 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/8SQhVx6pAWLND1KW7" data-embed-link="https://www.google.com/maps?q=Wakatobi&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Wakatobi" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DERAWAN -->
                <div class="dest-card reveal" data-cat="pulau pantai" data-dest="Derawan">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4e/Derawan_Island_East_Kalimantan.jpg/960px-Derawan_Island_East_Kalimantan.jpg" alt="Derawan" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Kalimantan Timur</span>
                        </div>
                        <span class="dest-badge">Pantai</span>
                        <span class="dest-rating">★ 4.7</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Derawan">Kepulauan Derawan — Hidden Paradise</a></h3>
                        <p class="dest-desc">Danau ubur-ubur tanpa sengat yang unik, penyu hijau bertelur, dan terumbu karang yang masih perawan. Surga tersembunyi di timur Kalimantan.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 4-5 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-water"></i> Jellyfish Lake</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 5,5 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/K6ucmePRoyrQpaLg8" data-embed-link="https://www.google.com/maps?q=Kepulauan+Derawan&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Derawan" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TORAJA -->
                <div class="dest-card reveal" data-cat="budaya alam" data-dest="Toraja">
                    <div class="dest-card-img">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/dd/Ke%27te%27_Kesu%27_1.jpg/960px-Ke%27te%27_Kesu%27_1.jpg" alt="Toraja" loading="lazy">
                        <div class="dest-card-overlay">
                            <span class="dest-location"><i class="fas fa-map-marker-alt"></i> Sulawesi Selatan</span>
                        </div>
                        <span class="dest-badge">Budaya</span>
                        <span class="dest-rating">★ 4.6</span>
                    </div>
                    <div class="dest-card-body">
                        <h3><a href="booking.html?destinasi=Toraja">Tana Toraja — Negeri di Atas Awan</a></h3>
                        <p class="dest-desc">Keunikan rumah adat tongkonan, upacara Rambu Solo, dan pemandangan sawah bertingkat yang memukau. Budaya Toraja tak akan pernah Anda lupakan.</p>
                        <div class="dest-meta">
                            <span class="dest-meta-item"><i class="fas fa-clock"></i> 3-5 Hari</span>
                            <span class="dest-meta-item"><i class="fas fa-home"></i> Tongkonan</span>
                            <span class="dest-meta-item"><i class="fas fa-drumstick-bite"></i> Kuliner Unik</span>
                        </div>
                        <div class="dest-footer">
                            <div class="dest-price">
                                <span class="from">Mulai dari</span><br>
                                <span class="amount">Rp 4 Jt</span> <span class="per">/orang</span>
                            </div>
                            <div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="https://maps.app.goo.gl/skb5FgXfGx455HiQ9" data-embed-link="https://www.google.com/maps?q=Tana+Toraja&output=embed">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                <a href="booking.html?destinasi=Toraja" class="dest-book-btn"><i class="fas fa-calendar-check"></i> Booking</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Detail Modal -->
    <div class="detail-overlay" id="detailOverlay"></div>
    <div class="detail-modal" id="detailModal">
        <button class="dm-close" id="dmClose">&times;</button>
        <div class="dm-hero"><img id="dmImg" src="" alt=""><div class="dm-hero-overlay"><h2 id="dmTitle"></h2><span id="dmLoc"></span></div></div>
        <div class="dm-body">
            <div class="dm-tabs">
                <button class="dm-tab active" data-dtab="overview"><i class="fas fa-info-circle"></i> Overview</button>
                <button class="dm-tab" data-dtab="packing"><i class="fas fa-suitcase"></i> Barang Bawaan</button>
                <button class="dm-tab" data-dtab="food"><i class="fas fa-utensils"></i> Rekomendasi Makan</button>
            </div>
            <div class="dm-tab-content active" id="dtab-overview"><div id="dmOverview"></div></div>
            <div class="dm-tab-content" id="dtab-packing"><div id="dmPacking"></div></div>
            <div class="dm-tab-content" id="dtab-food"><div id="dmFood"></div></div>
            <a href="#" class="dm-book-btn" id="dmBookBtn"><i class="fas fa-calendar-check"></i> Booking Destinasi Ini</a>
        </div>
    </div>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container reveal">
            <span class="section-tag">Siap Berlibur?</span>
            <h2>Pesan <span class="gradient-text">Paket Wisata Impian</span> Anda</h2>
            <p>Konsultasi gratis dan dapatkan penawaran terbaik untuk destinasi pilihan Anda.</p>
            <div class="cta-btns">
                <a href="booking.html" class="btn-primary">Booking Sekarang <i class="fas fa-arrow-right"></i></a>
                <a href="services.html" class="btn-ghost">Lihat Paket</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-top"><div class="container"><div class="footer-grid">
            <div class="footer-brand"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a><p>Mewujudkan impian perjalanan Anda ke berbagai destinasi indah di Indonesia.</p><div class="social-links"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-youtube"></i></a></div></div>
            <div class="footer-col"><h5>Halaman</h5><ul><li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li><li><a href="services.html">Services</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="blog.html">Blog</a></li></ul></div>
            <div class="footer-col"><h5>Destinasi</h5><ul><li><a href="destinasi.html">Bali</a></li><li><a href="destinasi.html">Yogyakarta</a></li><li><a href="destinasi.html">Bromo</a></li><li><a href="destinasi.html">Raja Ampat</a></li><li><a href="destinasi.html">Labuan Bajo</a></li></ul></div>
            <div class="footer-col"><h5>Kontak</h5><ul class="contact-list"><li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 1, Jakarta</li><li><i class="fas fa-phone"></i> +62 812-3456-7890</li><li><a href="mailto:hello@travelindo.id"><i class="fas fa-envelope"></i> hello@travelindo.id</a></li><li><i class="fas fa-clock"></i> Senin–Jumat, 09.00–17.00</li></ul></div>
        </div></div></div>
        <div class="footer-bottom"><div class="container"><p>&copy; 2025 TravelIndo. All rights reserved. Made with <i class="fas fa-heart"></i> in Indonesia.</p></div></div>
    </footer>
    <a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
    $(document).ready(function() {
        // Filter chips
        $('.filter-chip').on('click', function() {
            $('.filter-chip').removeClass('active');
            $(this).addClass('active');
            const filter = $(this).data('filter');

            $('.dest-card').each(function() {
                const cats = $(this).data('cat') || '';
                if (filter === 'all' || cats.includes(filter)) {
                    $(this).stop(true).fadeIn(400);
                } else {
                    $(this).stop(true).fadeOut(300);
                }
            });
        });

        // Search
        $('#destSearch').on('input', function() {
            const q = $(this).val().toLowerCase();
            $('.dest-card').each(function() {
                const text = $(this).text().toLowerCase();
                const dest = ($(this).data('dest') || '').toLowerCase();
                $(this).toggle(text.includes(q) || dest.includes(q));
            });
            // Reset filter chips
            if (q) {
                $('.filter-chip').removeClass('active');
            } else {
                $('.filter-chip').first().addClass('active');
            }
        });
    });
    </script>

    <!-- Modal Maps -->
    <div id="mapsModal" class="maps-modal-overlay">
        <div class="maps-modal-content">
            <button id="closeMapsModal" class="maps-modal-close">&times;</button>
            <h3 class="maps-modal-title">Lokasi Destinasi</h3>
            <div style="margin-bottom: 12px; text-align: right;">
                <a id="mapsExternalLink" href="#" target="_blank" style="font-size: 0.9rem; color: var(--primary); text-decoration: none; font-weight: 600;"><i class="fas fa-external-link-alt"></i> Buka di Google Maps</a>
            </div>
            <div class="maps-iframe-container">
                <iframe id="mapsIframe" src="" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const mapsModal = document.getElementById('mapsModal');
        const closeMapsModal = document.getElementById('closeMapsModal');
        const mapsIframe = document.getElementById('mapsIframe');
        const openMapButtons = document.querySelectorAll('.open-map-modal');

        const mapsExternalLink = document.getElementById('mapsExternalLink');

        openMapButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault(); 
                const shortUrl = button.getAttribute('data-map-link');
                const embedUrl = button.getAttribute('data-embed-link');
                
                if (embedUrl) { 
                    mapsIframe.src = embedUrl; 
                } else if (shortUrl) {
                    mapsIframe.src = shortUrl;
                } else { 
                    mapsIframe.src = ''; 
                }
                
                if (shortUrl && mapsExternalLink) {
                    mapsExternalLink.href = shortUrl;
                    mapsExternalLink.style.display = 'inline-block';
                } else if (mapsExternalLink) {
                    mapsExternalLink.style.display = 'none';
                }
                
                mapsModal.classList.add('active');
            });
        });

        const closeModal = () => {
            mapsModal.classList.remove('active');
            setTimeout(() => { mapsIframe.src = ''; }, 300);
        };

        if(closeMapsModal) closeMapsModal.addEventListener('click', closeModal);

        if(mapsModal) {
            mapsModal.addEventListener('click', (e) => {
                if (e.target === mapsModal) closeModal();
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mapsModal && mapsModal.classList.contains('active')) closeModal();
        });
    });
    </script>

</body>
</html>
