<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto — TravelIndo</title>
    <meta name="description" content="Jelajahi koleksi foto indah destinasi wisata Indonesia. Filter berdasarkan kategori: Alam, Budaya, Pantai, dan Kuliner.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        /* ── Page Hero ── */
        .page-hero {
            background: linear-gradient(135deg, #0f0f1a 0%, #16213e 60%, #1a1a3e 100%);
            padding: calc(var(--nav-h) + 4rem) 0 5rem;
            text-align: center; position: relative; overflow: hidden;
        }
        .page-hero::before {
            content: ''; position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,107,53,.15) 0%, transparent 70%);
            top: -100px; left: 50%; transform: translateX(-50%);
        }
        .page-hero-content { position: relative; z-index: 1; }
        .breadcrumb { display: flex; align-items: center; justify-content: center; gap: .5rem; font-size: .82rem; color: rgba(255,255,255,.50); margin-bottom: 1.2rem; }
        .breadcrumb a { color: rgba(255,255,255,.50); text-decoration: none; transition: color .3s; }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb-sep { color: rgba(255,255,255,.25); }
        .breadcrumb-current { color: var(--primary); font-weight: 600; }
        .page-hero h1 { font-family: var(--font-display); font-size: clamp(2.2rem,5vw,3.8rem); color: var(--white); line-height: 1.15; margin-bottom: 1rem; }
        .page-hero p { font-size: 1.1rem; color: rgba(255,255,255,.65); max-width: 560px; margin-inline: auto; }

        /* ── Gallery Page ── */
        .gallery-page { padding: 4rem 0 6rem; }
        .filter-bar { display: flex; justify-content: center; gap: .5rem; flex-wrap: wrap; margin-bottom: 2.5rem; }
        .filter-btn {
            padding: .5rem 1.4rem; border: 2px solid var(--border);
            border-radius: var(--radius-full); background: var(--white);
            color: var(--text-muted); font-family: var(--font-body);
            font-size: .88rem; font-weight: 600; cursor: pointer;
            transition: var(--transition);
        }
        .filter-btn:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-2px); }
        .filter-btn.active { background: var(--gradient); border-color: var(--primary); color: var(--white); }

        .gallery-full-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 230px;
            gap: .75rem;
        }

        /* ── Gallery Card ── */
        .gallery-filterable {
            position: relative; border-radius: var(--radius-md); overflow: hidden; cursor: pointer;
            transform: translateY(40px); opacity: 0;
            transition: transform 0.55s cubic-bezier(.22,.68,0,1.2), opacity 0.55s ease, box-shadow 0.3s;
        }
        .gallery-filterable.in-view { transform: translateY(0); opacity: 1; }
        .gallery-filterable.tall { grid-row: span 2; }
        .gallery-filterable.wide { grid-column: span 2; }
        .gallery-filterable img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(.4,0,.2,1); display: block; }
        .gallery-filterable:hover img { transform: scale(1.1); }
        .gallery-filterable:hover { box-shadow: 0 12px 40px rgba(255,107,53,.3); }

        /* ── Label overlay ── */
        .gal-label {
            position: absolute; bottom: 0; left: 0; right: 0;
            padding: .8rem 1rem;
            background: linear-gradient(to top, rgba(10,10,30,.88) 0%, transparent 100%);
            color: var(--white); font-size: .82rem; font-weight: 600;
            display: flex; align-items: center; gap: .4rem;
            transform: translateY(100%);
            transition: transform 0.35s ease;
        }
        .gallery-filterable:hover .gal-label { transform: translateY(0); }

        /* ── Click-to-open badge ── */
        .gal-badge {
            position: absolute; top: .75rem; right: .75rem;
            background: rgba(255,107,53,.85); color: #fff;
            font-size: .7rem; font-weight: 700; padding: .2rem .6rem;
            border-radius: var(--radius-full); letter-spacing: .05em;
            opacity: 0; transition: opacity .3s;
            pointer-events: none;
        }
        .gallery-filterable:hover .gal-badge { opacity: 1; }

        .gallery-count { text-align: center; margin-bottom: 1.25rem; color: var(--text-muted); font-size: .9rem; }

        /* ── Filter hide/show animation ── */
        .gallery-filterable.hidden {
            pointer-events: none;
            transform: scale(0.85) translateY(20px);
            opacity: 0;
        }

        /* ── POPUP / MODAL ── */
        .photo-modal-overlay {
            position: fixed; inset: 0; z-index: 9000;
            background: rgba(5,5,20,0.85);
            backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none;
            transition: opacity .35s ease;
        }
        .photo-modal-overlay.open { opacity: 1; pointer-events: all; }

        .photo-modal {
            background: #fff; border-radius: 20px;
            max-width: 860px; width: 92%;
            max-height: 90vh; overflow-y: auto;
            display: grid; grid-template-columns: 1fr 1fr;
            transform: scale(.88) translateY(30px);
            transition: transform .4s cubic-bezier(.22,.68,0,1.2);
            position: relative; box-shadow: 0 30px 80px rgba(0,0,0,.5);
        }
        .photo-modal-overlay.open .photo-modal { transform: scale(1) translateY(0); }

        .photo-modal-img {
            position: relative; overflow: hidden;
            border-radius: 20px 0 0 20px; min-height: 340px;
        }
        .photo-modal-img img {
            width: 100%; height: 100%; object-fit: cover; display: block;
        }
        .photo-modal-img .modal-cat-badge {
            position: absolute; top: 1rem; left: 1rem;
            background: var(--gradient); color: #fff;
            font-size: .72rem; font-weight: 700; padding: .3rem .9rem;
            border-radius: var(--radius-full); letter-spacing: .06em;
        }

        .photo-modal-body {
            padding: 2.2rem 2rem;
            display: flex; flex-direction: column; gap: 1rem;
        }
        .photo-modal-body .modal-tag {
            font-size: .72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .12em; color: var(--primary);
        }
        .photo-modal-body h2 {
            font-family: var(--font-display); font-size: 1.7rem;
            color: #0f0f1a; line-height: 1.25; margin: 0;
        }
        .modal-location {
            display: flex; align-items: center; gap: .5rem;
            font-size: .88rem; color: #666; font-weight: 500;
        }
        .modal-location i { color: var(--primary); }
        .modal-description {
            font-size: .92rem; line-height: 1.8; color: #444; flex: 1;
        }
        .modal-facts {
            display: grid; grid-template-columns: 1fr 1fr; gap: .75rem;
            border-top: 1.5px solid #f0f0f0; padding-top: 1rem;
        }
        .modal-fact { display: flex; flex-direction: column; gap: .18rem; }
        .modal-fact span:first-child { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #999; }
        .modal-fact span:last-child { font-size: .9rem; font-weight: 600; color: #1a1a2e; }
        .modal-actions { display: flex; gap: .75rem; margin-top: .5rem; }
        .modal-btn-book {
            flex: 1; background: var(--gradient); color: #fff;
            border: none; border-radius: var(--radius-full);
            padding: .7rem 1.2rem; font-family: var(--font-body);
            font-size: .88rem; font-weight: 700; cursor: pointer;
            transition: transform .25s, box-shadow .25s;
            text-decoration: none; display: flex; align-items: center; justify-content: center; gap: .4rem;
        }
        .modal-btn-book:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(255,107,53,.4); }
        .modal-btn-close-bottom {
            padding: .7rem 1.2rem; border: 2px solid #e5e7eb; border-radius: var(--radius-full);
            background: transparent; color: #666; font-family: var(--font-body);
            font-size: .88rem; font-weight: 600; cursor: pointer;
            transition: border-color .25s, color .25s;
        }
        .modal-btn-close-bottom:hover { border-color: var(--primary); color: var(--primary); }

        .modal-close-btn {
            position: absolute; top: 1rem; right: 1rem; z-index: 10;
            width: 36px; height: 36px; border-radius: 50%;
            background: rgba(0,0,0,.45); border: none; color: #fff;
            font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: background .25s, transform .25s;
        }
        .modal-close-btn:hover { background: var(--primary); transform: rotate(90deg); }

        @media(max-width:640px) {
            .photo-modal { grid-template-columns: 1fr; }
            .photo-modal-img { border-radius: 20px 20px 0 0; min-height: 220px; }
            .photo-modal-body { padding: 1.5rem; }
        }

        @media(max-width:991px) { .gallery-full-grid { grid-template-columns: repeat(2,1fr); } .gallery-filterable.wide { grid-column: span 1; } }
        @media(max-width:480px) { .gallery-full-grid { grid-template-columns: repeat(2,1fr); grid-auto-rows: 150px; } .gallery-filterable.tall { grid-row: span 1; } }
    </style>
</head>
<body>
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo">
                <a href="travel.html" class="logo-link">
                    <i class="fas fa-paper-plane logo-icon"></i>
                    <span class="logo-text">Travel<span class="logo-accent">Indo</span></span>
                </a>
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="travel.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="gallery.html" class="active-link">Gallery</a></li>
                <li><a href="team.html">Team</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span class="bar"></span><span class="bar"></span><span class="bar"></span>
            </button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <nav class="breadcrumb">
                    <a href="travel.html">Home</a>
                    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                    <span class="breadcrumb-current">Gallery</span>
                </nav>
                <h1>Keindahan <span class="gradient-text">Nusantara</span></h1>
                <p>Setiap foto adalah undangan untuk menjelajahi keajaiban alam dan budaya Indonesia yang tak ada habisnya.</p>
            </div>
        </div>
    </section>

    <!-- GALLERY WITH FILTER -->
    <section class="gallery-page">
        <div class="container">
            <div class="filter-bar reveal">
                <button class="filter-btn active" data-filter="all">🌐 Semua</button>
                <button class="filter-btn" data-filter="alam">🏔️ Alam</button>
                <button class="filter-btn" data-filter="budaya">🏛️ Budaya</button>
                <button class="filter-btn" data-filter="pantai">🏖️ Pantai</button>
                <button class="filter-btn" data-filter="kuliner">🍜 Kuliner</button>
            </div>

            <p class="gallery-count" id="galCount">Menampilkan <strong>16</strong> foto</p>

            <div class="gallery-full-grid" id="galleryGrid">
                <!-- Klik foto untuk lihat popup deskripsi -->
                <div class="gallery-filterable tall" data-cat="alam"
                     data-title="Gunung Bromo"
                     data-location="Probolinggo, Jawa Timur"
                     data-cat-label="Alam"
                     data-desc="Gunung Bromo adalah gunung berapi aktif yang terletak di Taman Nasional Bromo Tengger Semeru. Kawah eksotis dan lautan pasir vulkanik yang membentang luas menjadikannya salah satu destinasi paling ikonik di Indonesia. Pesona matahari terbit di Bromo tidak ada tandingannya."
                     data-best-time="April – Oktober"
                     data-highlight="Lautan Pasir, Kawah, Sunrise"
                     data-altitude="2.329 mdpl"
                     data-img="assets/images/bromo.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg" alt="Gunung Bromo" loading="lazy">
                    <div class="gal-label"><i class="fas fa-mountain"></i> Gunung Bromo · Jawa Timur</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="pantai"
                     data-title="Pantai Kuta"
                     data-location="Kuta, Bali"
                     data-cat-label="Pantai"
                     data-desc="Pantai Kuta adalah pantai paling terkenal di Bali dengan hamparan pasir putih yang panjang dan ombak yang sempurna untuk berselancar. Setiap sore hari, sunset di Pantai Kuta memancarkan warna jingga yang memukau ribuan pengunjung."
                     data-best-time="Mei – September"
                     data-highlight="Surfing, Sunset, Kuliner Tepi Pantai"
                     data-altitude="0 mdpl (Tepi Laut)"
                     data-img="assets/images/foto2.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Pantai Bali" loading="lazy">
                    <div class="gal-label"><i class="fas fa-umbrella-beach"></i> Pantai Kuta · Bali</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="budaya"
                     data-title="Candi Prambanan"
                     data-location="Klaten, Yogyakarta"
                     data-cat-label="Budaya"
                     data-desc="Candi Prambanan adalah kompleks candi Hindu terbesar di Indonesia, dibangun pada abad ke-9. Tiga menara utama yang menjulang tinggi didedikasikan untuk Trimurti: Brahma, Wisnu, dan Siwa. Warisan UNESCO ini memukau dengan ukiran reliefnya yang sangat detail."
                     data-best-time="Mei – Oktober"
                     data-highlight="Arsitektur Hindu, Relief Ramayana, Sunset"
                     data-altitude="154 mdpl"
                     data-img="assets/images/prambanan.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg" alt="Prambanan" loading="lazy">
                    <div class="gal-label"><i class="fas fa-landmark"></i> Candi Prambanan · Yogyakarta</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="alam"
                     data-title="Hutan Tropis Kalimantan"
                     data-location="Kalimantan Tengah"
                     data-cat-label="Alam"
                     data-desc="Kalimantan memiliki salah satu hutan hujan tropis tertua dan terluas di dunia. Di sini, orangutan liar masih berkeliaran bebas di antara pepohonan raksasa. Ekosistem unik ini menjadi paru-paru dunia sekaligus rumah bagi ribuan spesies flora dan fauna langka."
                     data-best-time="Juni – Agustus"
                     data-highlight="Orangutan, Hutan Primer, River Cruise"
                     data-altitude="50–500 mdpl"
                     data-img="hutan.jpeg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Alam Indonesia" loading="lazy">
                    <div class="gal-label"><i class="fas fa-leaf"></i> Hutan Tropis · Kalimantan</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable wide" data-cat="pantai"
                     data-title="Raja Ampat"
                     data-location="Sorong, Papua Barat"
                     data-cat-label="Pantai"
                     data-desc="Raja Ampat adalah surga bawah laut yang tak tertandingi. Dengan lebih dari 1.500 spesies ikan dan 600 spesies karang, perairan ini diakui sebagai pusat keanekaragaman hayati laut terkaya di planet Bumi. Pulau-pulau karst yang menjulang dari laut biru kehijauan menciptakan pemandangan yang tiada duanya."
                     data-best-time="Oktober – April"
                     data-highlight="Diving, Snorkeling, Island Hopping"
                     data-altitude="0 mdpl (Kepulauan)"
                     data-img="assets/images/foto5.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Raja Ampat" loading="lazy">
                    <div class="gal-label"><i class="fas fa-water"></i> Raja Ampat · Papua Barat</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="budaya"
                     data-title="Tari Kecak"
                     data-location="Uluwatu, Bali"
                     data-cat-label="Budaya"
                     data-desc="Tari Kecak adalah pertunjukan seni eksotis yang dipentaskan oleh puluhan penari pria yang melantunkan 'cak' secara harmonis. Dipentaskan di tepi tebing Pura Uluwatu saat matahari terbenam, tarian ini bercerita tentang kisah Ramayana dengan latar langit oranye yang dramatis."
                     data-best-time="Sepanjang Tahun"
                     data-highlight="Seni Pertunjukan, Budaya Hindu-Bali, Sunset"
                     data-altitude="95 mdpl (Tebing Uluwatu)"
                     data-img="assets/images/tarikecak.jpeg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg" alt="Tari Bali" loading="lazy">
                    <div class="gal-label"><i class="fas fa-music"></i> Tari Kecak · Bali</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="alam"
                     data-title="Pulau Komodo"
                     data-location="Labuan Bajo, NTT"
                     data-cat-label="Alam"
                     data-desc="Pulau Komodo adalah rumah bagi Komodo, kadal terbesar di dunia yang hanya ada di Indonesia. Taman Nasional Komodo yang ditetapkan UNESCO ini juga memiliki pantai berpasir merah muda yang fenomenal, serta spot snorkeling dan diving kelas dunia dengan arus yang jernih."
                     data-best-time="April – Desember"
                     data-highlight="Komodo Dragon, Pink Beach, Diving"
                     data-altitude="0–735 mdpl"
                     data-img="assets/images/foto7.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Komodo_Island_north_aerial.jpg/960px-Komodo_Island_north_aerial.jpg" alt="Komodo" loading="lazy">
                    <div class="gal-label"><i class="fas fa-dragon"></i> Pulau Komodo · NTT</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="pantai"
                     data-title="Gili Air"
                     data-location="Lombok, Nusa Tenggara Barat"
                     data-cat-label="Pantai"
                     data-desc="Gili Air adalah yang paling tenang di antara tiga Gili bersaudara. Airnya sebening kristal dengan gradasi warna toska yang memanjakan mata. Tidak ada kendaraan bermotor di sini — hanya cidomo (kereta kuda) dan sepeda yang menemani liburan santai Anda."
                     data-best-time="Mei – Oktober"
                     data-highlight="Snorkeling, Penyu Laut, Sunset Bar"
                     data-altitude="0 mdpl (Pulau Kecil)"
                     data-img="assets/images/foto8.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/bd/Camping_above_the_clouds_at_Rinjani.jpg/960px-Camping_above_the_clouds_at_Rinjani.jpg" alt="Lombok" loading="lazy">
                    <div class="gal-label"><i class="fas fa-umbrella-beach"></i> Gili Air · Lombok</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="kuliner"
                     data-title="Sate Madura"
                     data-location="Pamekasan, Jawa Timur"
                     data-cat-label="Kuliner"
                     data-desc="Sate Madura adalah kuliner legendaris Indonesia yang telah mendunia. Daging ayam atau kambing yang dibakar dengan bumbu kacang manis khas Madura menghasilkan cita rasa yang tak tertandingi. Disajikan dengan lontong atau nasi, kuliner ini menjadi warisan gastronomi Nusantara."
                     data-best-time="Tersedia Sepanjang Tahun"
                     data-highlight="Sate Ayam, Sate Kambing, Bumbu Kacang"
                     data-altitude="— (Kuliner Khas)"
                     data-img="assets/images/satemadura.jpg">
                    <img src="assets/images/satemadura.jpg" alt="Kuliner Lokal" loading="lazy">
                    <div class="gal-label"><i class="fas fa-utensils"></i> Sate Madura · Jawa Timur</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable tall" data-cat="budaya"
                     data-title="Batik Yogyakarta"
                     data-location="Kotagede, Yogyakarta"
                     data-cat-label="Budaya"
                     data-desc="Batik Yogyakarta adalah warisan seni tekstil adiluhung yang telah diakui UNESCO sebagai Warisan Budaya Tak Benda Dunia. Motif-motif klasik seperti Parang, Kawung, dan Sido Mukti mengandung filosofi mendalam tentang kehidupan dan nilai luhur kebudayaan Jawa."
                     data-best-time="Sepanjang Tahun"
                     data-highlight="Workshop Batik, Galeri Seni, Kain Tradisional"
                     data-altitude="113 mdpl"
                     data-img="assets/images/batik.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5f/Batik_Trusmi_Cirebon_%2823%29.jpg/960px-Batik_Trusmi_Cirebon_%2823%29.jpg" alt="Batik Yogyakarta" loading="lazy">
                    <div class="gal-label"><i class="fas fa-palette"></i> Batik Yogyakarta</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="alam"
                     data-title="Danau Toba"
                     data-location="Sumatera Utara"
                     data-cat-label="Alam"
                     data-desc="Danau Toba adalah danau vulkanik terbesar di dunia, terbentuk dari letusan supervulkano sekitar 74.000 tahun lalu. Di tengahnya berdiri Pulau Samosir yang dihuni suku Batak dengan budaya yang kaya. Pemandangan danau yang tenang dikelilingi pegunungan hijau menciptakan suasana yang magis."
                     data-best-time="Mei – September"
                     data-highlight="Danau Supervolcano, Pulau Samosir, Budaya Batak"
                     data-altitude="905 mdpl"
                     data-img="assets/images/foto4.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg" alt="Danau Toba" loading="lazy">
                    <div class="gal-label"><i class="fas fa-water"></i> Danau Toba · Sumatera Utara</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable wide" data-cat="pantai"
                     data-title="Pantai Tanjung Tinggi"
                     data-location="Belitung, Bangka Belitung"
                     data-cat-label="Pantai"
                     data-desc="Pantai Tanjung Tinggi terkenal dengan batu-batu granit raksasa yang tersebar indah di tepi pantai berpasir putih bersih. Lokasi syuting film Laskar Pelangi ini menawarkan air laut yang ultra-jernih berwarna toska dengan ombak yang sangat tenang, sempurna untuk berenang keluarga."
                     data-best-time="Juni – Agustus"
                     data-highlight="Batu Granit, Snorkeling, Wisata Keluarga"
                     data-altitude="0 mdpl (Tepi Laut)"
                     data-img="assets/images/foto5.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Belitung" loading="lazy">
                    <div class="gal-label"><i class="fas fa-sun"></i> Pantai Tanjung Tinggi · Belitung</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="kuliner"
                     data-title="Nasi Goreng"
                     data-location="Jakarta & Seluruh Indonesia"
                     data-cat-label="Kuliner"
                     data-desc="Nasi Goreng adalah ikon kuliner Indonesia yang telah mendunia dan pernah dinobatkan sebagai makanan terlezat di dunia. Dari versi pinggir jalan yang sederhana hingga sajian mewah restoran bintang lima, cita rasa nasi goreng selalu mampu memanjakan lidah siapapun yang mencicipinya."
                     data-best-time="Tersedia 24 Jam"
                     data-highlight="Nasi Goreng Kampung, Seafood, Special"
                     data-altitude="— (Kuliner Nasional)"
                     data-img="assets/images/nasigoreng.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/Nasi_Goreng_Kampung_%2811967588375%29.jpg/960px-Nasi_Goreng_Kampung_%2811967588375%29.jpg" alt="Nasi Goreng" loading="lazy">
                    <div class="gal-label"><i class="fas fa-utensils"></i> Nasi Goreng · Jakarta</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="budaya"
                     data-title="Wayang Kulit"
                     data-location="Surakarta (Solo), Jawa Tengah"
                     data-cat-label="Budaya"
                     data-desc="Wayang Kulit adalah seni pertunjukan bayangan yang telah berlangsung selama ribuan tahun di Jawa. Setiap pagelaran semalam suntuk, sang Dalang memainkan ratusan karakter sambil bercerita tentang kisah Mahabharata dan Ramayana. UNESCO menetapkannya sebagai Mahakarya Warisan Budaya Takbenda."
                     data-best-time="Sepanjang Tahun"
                     data-highlight="Dalang, Gamelan, Filosofi Jawa"
                     data-altitude="98 mdpl"
                     data-img="assets/images/wayangkulit.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/99/Wayang_sejarah.jpg" alt="Wayang" loading="lazy">
                    <div class="gal-label"><i class="fas fa-theater-masks"></i> Wayang Kulit · Solo</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="alam"
                     data-title="Tegalalang Rice Terrace"
                     data-location="Ubud, Bali"
                     data-cat-label="Alam"
                     data-desc="Tegalalang adalah hamparan sawah bertingkat yang membentuk panorama hijau berundak-undak yang menakjubkan di Ubud, Bali. Sistem irigasi tradisional Subak yang menjaga sawah ini telah diakui UNESCO. Spot foto terbaik ini menawarkan ketenangan dan keindahan alam Bali yang sesungguhnya."
                     data-best-time="Sepanjang Tahun"
                     data-highlight="Foto Sunrise, Swing, Trekking Sawah"
                     data-altitude="600 mdpl"
                     data-img="assets/images/ubud.jpeg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5d/Ubud_%2849818456887%29.jpg/960px-Ubud_%2849818456887%29.jpg" alt="Sawah Ubud" loading="lazy">
                    <div class="gal-label"><i class="fas fa-seedling"></i> Tegalalang · Ubud, Bali</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>

                <div class="gallery-filterable" data-cat="kuliner"
                     data-title="Rendang Padang"
                     data-location="Padang, Sumatera Barat"
                     data-cat-label="Kuliner"
                     data-desc="Rendang adalah masakan daging sapi yang dimasak dengan santan dan rempah-rempah pilihan selama berjam-jam hingga bumbu meresap sempurna. CNN Travel pernah menempatkannya sebagai makanan terlezat di dunia. Cita rasa pedas, gurih, dan aroma rempahnya sangat khas dan menggoda."
                     data-best-time="Tersedia Sepanjang Tahun"
                     data-highlight="Rendang Sapi, Rendang Ayam, Rumah Makan Padang"
                     data-altitude="— (Kuliner Sumatera Barat)"
                     data-img="assets/images/rendang.jpg">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/70/Rendang_daging_sapi_asli_Padang.JPG/960px-Rendang_daging_sapi_asli_Padang.JPG" alt="Rendang" loading="lazy">
                    <div class="gal-label"><i class="fas fa-fire"></i> Rendang · Padang, Sumatera</div>
                    <div class="gal-badge">LIHAT INFO</div>
                </div>
            </div>
        </div>
    </section>

    <!-- PHOTO MODAL POPUP -->
    <div class="photo-modal-overlay" id="photoModalOverlay">
        <div class="photo-modal" id="photoModal">
            <button class="modal-close-btn" id="modalCloseBtn"><i class="fas fa-times"></i></button>
            <div class="photo-modal-img">
                <img src="" alt="" id="modalImg">
                <span class="modal-cat-badge" id="modalCatBadge"></span>
            </div>
            <div class="photo-modal-body">
                <span class="modal-tag" id="modalTag"></span>
                <h2 id="modalTitle"></h2>
                <div class="modal-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="modalLocation"></span>
                </div>
                <p class="modal-description" id="modalDesc"></p>
                <div class="modal-facts">
                    <div class="modal-fact">
                        <span>Waktu Terbaik</span>
                        <span id="modalBestTime"></span>
                    </div>
                    <div class="modal-fact">
                        <span>Ketinggian</span>
                        <span id="modalAltitude"></span>
                    </div>
                    <div class="modal-fact" style="grid-column: span 2;">
                        <span>Highlight</span>
                        <span id="modalHighlight"></span>
                    </div>
                </div>
                <div class="modal-actions">
                    <a href="booking.html" class="modal-btn-book" id="modalBookBtn">
                        <i class="fas fa-calendar-check"></i> Booking Sekarang
                    </a>
                    <button class="modal-btn-close-bottom" id="modalCloseBtnBottom">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-top"><div class="container"><div class="footer-grid">
            <div class="footer-brand">
                <a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a>
                <p>Mewujudkan impian perjalanan Anda ke berbagai destinasi indah di Indonesia.</p>
                <div class="social-links">
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-col"><h5>Halaman</h5><ul>
                <li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li><li><a href="gallery.html">Gallery</a></li>
                <li><a href="blog.html">Blog</a></li>
            </ul></div>
            <div class="footer-col"><h5>Destinasi</h5><ul>
                <li><a href="gallery.html">Bali</a></li><li><a href="gallery.html">Yogyakarta</a></li>
                <li><a href="gallery.html">Bromo</a></li><li><a href="gallery.html">Komodo</a></li>
                <li><a href="gallery.html">Raja Ampat</a></li>
            </ul></div>
            <div class="footer-col"><h5>Kontak</h5><ul class="contact-list">
                <li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 1, Jakarta</li>
                <li><i class="fas fa-phone"></i> +62 812-3456-7890</li>
                <li><i class="fas fa-envelope"></i> hello@travelindo.id</li>
                <li><i class="fas fa-clock"></i> Senin–Jumat, 09.00–17.00</li>
            </ul></div>
        </div></div></div>
        <div class="footer-bottom"><div class="container">
            <p>&copy; 2025 TravelIndo. All rights reserved. Made with <i class="fas fa-heart"></i> in Indonesia.</p>
        </div></div>
    </footer>
    <a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
    // ── Animate gallery items on scroll ──
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const delay = el.dataset.delay || 0;
                setTimeout(() => el.classList.add('in-view'), delay);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.gallery-filterable').forEach((el, i) => {
        el.dataset.delay = (i % 4) * 80;
        observer.observe(el);
    });

    // ── Filter ──
    $(".filter-btn").on("click", function () {
        $(".filter-btn").removeClass("active");
        $(this).addClass("active");
        const filter = $(this).data("filter");

        $(".gallery-filterable").each(function () {
            const cat = $(this).data("cat");
            if (filter === "all" || cat === filter) {
                $(this).removeClass("hidden").css({ display: '' });
                setTimeout(() => $(this).addClass("in-view"), 50);
            } else {
                $(this).addClass("hidden");
                setTimeout(() => $(this).css({ display: 'none' }), 400);
            }
        });

        setTimeout(() => {
            const visible = $(".gallery-filterable:not(.hidden)").length;
            $("#galCount strong").text(visible);
        }, 420);
    });

    // ── Photo Modal ──
    const overlay = document.getElementById('photoModalOverlay');

    document.querySelectorAll('.gallery-filterable').forEach(card => {
        card.addEventListener('click', () => {
            document.getElementById('modalImg').src = card.dataset.img;
            document.getElementById('modalImg').alt = card.dataset.title;
            document.getElementById('modalCatBadge').textContent = card.dataset.catLabel;
            document.getElementById('modalTag').textContent = '📍 ' + card.dataset.catLabel;
            document.getElementById('modalTitle').textContent = card.dataset.title;
            document.getElementById('modalLocation').textContent = card.dataset.location;
            document.getElementById('modalDesc').textContent = card.dataset.desc;
            document.getElementById('modalBestTime').textContent = card.dataset.bestTime;
            document.getElementById('modalAltitude').textContent = card.dataset.altitude;
            document.getElementById('modalHighlight').textContent = card.dataset.highlight;
            // Pass destination to booking
            document.getElementById('modalBookBtn').href =
                'booking.html?destinasi=' + encodeURIComponent(card.dataset.title);
            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeModal() {
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    }
    document.getElementById('modalCloseBtn').addEventListener('click', closeModal);
    document.getElementById('modalCloseBtnBottom').addEventListener('click', closeModal);
    overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
    </script>
</body>
</html>
