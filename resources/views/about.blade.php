<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami — TravelIndo</title>
    <meta name="description" content="Kenali TravelIndo lebih dalam — perjalanan kami, tim kami, dan nilai-nilai yang mendorong kami untuk memberikan pengalaman wisata terbaik.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        /* ── Page Styles ── */
        .page-hero {
            background: linear-gradient(135deg, #0f0f1a 0%, #16213e 60%, #1a1a3e 100%);
            padding: calc(var(--nav-h) + 4rem) 0 5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .page-hero::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,107,53,0.15) 0%, transparent 70%);
            top: -100px; left: 50%; transform: translateX(-50%);
        }
        .page-hero-content { position: relative; z-index: 1; }
        .breadcrumb {
            display: flex; align-items: center; justify-content: center;
            gap: .5rem; font-size: .82rem; color: rgba(255,255,255,.50);
            margin-bottom: 1.2rem;
        }
        .breadcrumb a { color: rgba(255,255,255,.50); text-decoration: none; transition: color .3s; }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb-sep { color: rgba(255,255,255,.25); font-size: .7rem; }
        .breadcrumb-current { color: var(--primary); font-weight: 600; }
        .page-hero h1 {
            font-family: var(--font-display);
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            color: var(--white); line-height: 1.15; margin-bottom: 1rem;
        }
        .page-hero p { font-size: 1.1rem; color: rgba(255,255,255,.65); max-width: 550px; margin-inline: auto; }

        /* ── Stats Bar ── */
        .stats-bar { background: var(--gradient); padding: 3rem 0; }
        .stats-bar-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 2rem; text-align: center;
        }
        .stats-bar-item .num { font-size: 2.5rem; font-weight: 800; color: var(--white); display: block; line-height: 1; }
        .stats-bar-item .label { font-size: .82rem; color: rgba(255,255,255,.80); text-transform: uppercase; letter-spacing: .08em; margin-top: .4rem; }

        /* ── Story ── */
        .story-section { padding: 6rem 0; }
        .story-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center; }
        .story-text h2 { font-family: var(--font-display); font-size: clamp(1.8rem, 3vw, 2.5rem); margin-bottom: 1.5rem; line-height: 1.3; }
        .story-text p { color: var(--text-muted); line-height: 1.9; margin-bottom: 1.2rem; }
        .story-img-wrap { position: relative; }
        .story-img-wrap img { width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-xl); }
        .story-badge {
            position: absolute; bottom: -1.5rem; left: -1.5rem;
            background: var(--gradient); color: var(--white);
            border-radius: var(--radius-md); padding: 1.2rem 1.5rem; text-align: center;
            box-shadow: 0 8px 30px rgba(255,107,53,.40);
        }
        .story-badge .b-num { font-size: 2rem; font-weight: 800; display: block; line-height: 1; }
        .story-badge .b-txt { font-size: .78rem; opacity: .85; text-transform: uppercase; letter-spacing: .06em; }

        /* ── Values ── */
        .values-section { padding: 5rem 0; background: var(--bg-light); }
        .values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .value-card {
            background: var(--white); border-radius: var(--radius-lg); padding: 2rem;
            text-align: center; box-shadow: var(--shadow-sm);
            border: 1px solid var(--border); transition: var(--transition);
        }
        .value-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
        .value-icon {
            width: 64px; height: 64px; background: rgba(255,107,53,.10);
            border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem; font-size: 1.6rem; color: var(--primary); transition: var(--transition);
        }
        .value-card:hover .value-icon { background: var(--primary); color: var(--white); }
        .value-card h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: .5rem; }
        .value-card p { font-size: .9rem; color: var(--text-muted); line-height: 1.7; }

        /* ── Timeline ── */
        .timeline-section { padding: 6rem 0; }
        .timeline { position: relative; max-width: 760px; margin-inline: auto; }
        .timeline::before {
            content: ''; position: absolute; left: 50%; top: 0; bottom: 0;
            width: 2px; background: rgba(255,107,53,.20); transform: translateX(-50%);
        }
        .tl-item { display: flex; gap: 2rem; margin-bottom: 3rem; align-items: flex-start; }
        .tl-item:nth-child(even) { flex-direction: row-reverse; }
        .tl-dot {
            width: 48px; height: 48px; background: var(--gradient); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--white); font-weight: 800; font-size: .85rem;
            flex-shrink: 0; box-shadow: 0 4px 20px rgba(255,107,53,.35); z-index: 1;
        }
        .tl-content { flex: 1; background: var(--white); border-radius: var(--radius-md); padding: 1.5rem; box-shadow: var(--shadow-md); }
        .tl-content h4 { font-size: 1rem; font-weight: 700; margin-bottom: .5rem; }
        .tl-content p { font-size: .88rem; color: var(--text-muted); line-height: 1.7; }

        /* ── CTA ── */
        .cta-section {
            padding: 5rem 0; background: var(--bg-dark); text-align: center;
        }
        .cta-section h2 { font-family: var(--font-display); font-size: clamp(1.8rem,3.5vw,2.6rem); color: var(--white); margin-bottom: 1rem; }
        .cta-section p { color: rgba(255,255,255,.60); font-size: 1.05rem; margin-bottom: 2rem; }
        .cta-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

        @media(max-width:991px) {
            .story-grid { grid-template-columns: 1fr; gap: 3rem; }
            .values-grid { grid-template-columns: 1fr 1fr; }
            .stats-bar-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media(max-width:600px) {
            .values-grid { grid-template-columns: 1fr; }
            .timeline::before { left: 24px; }
            .tl-item, .tl-item:nth-child(even) { flex-direction: row; }
        }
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
                <li><a href="about.html" class="active-link">About</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="gallery.html">Gallery</a></li>
                <li><a href="team.html">Team</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span class="bar"></span><span class="bar"></span><span class="bar"></span>
            </button>
        </div>
    </nav>

    <!-- PAGE HERO -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <nav class="breadcrumb">
                    <a href="travel.html">Home</a>
                    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                    <span class="breadcrumb-current">About</span>
                </nav>
                <h1>Tentang <span class="gradient-text">TravelIndo</span></h1>
                <p>Kami bukan sekadar agen wisata. Kami adalah teman perjalanan Anda yang berdedikasi menciptakan kenangan tak terlupakan.</p>
            </div>
        </div>
    </section>

    <!-- STATS BAR -->
    <div class="stats-bar">
        <div class="container">
            <div class="stats-bar-grid reveal">
                <div class="stats-bar-item">
                    <span class="num">500+</span>
                    <span class="label">Destinasi</span>
                </div>
                <div class="stats-bar-item">
                    <span class="num">12K+</span>
                    <span class="label">Wisatawan Puas</span>
                </div>
                <div class="stats-bar-item">
                    <span class="num">10+</span>
                    <span class="label">Tahun Pengalaman</span>
                </div>
                <div class="stats-bar-item">
                    <span class="num">4.9★</span>
                    <span class="label">Rating Rata-rata</span>
                </div>
            </div>
        </div>
    </div>

    <!-- STORY -->
    <section class="story-section">
        <div class="container">
            <div class="story-grid">
                <div class="story-text reveal">
                    <span class="section-tag">Kisah Kami</span>
                    <h2>Berawal dari <span class="gradient-text">Mimpi Sederhana</span></h2>
                    <p>TravelIndo lahir pada tahun 2014 dari mimpi dua anak muda yang jatuh cinta pada keindahan Indonesia. Mereka ingin dunia tahu bahwa Indonesia jauh lebih dari sekadar Bali — ada ribuan surga tersembunyi yang menunggu untuk dijelajahi.</p>
                    <p>Dalam satu dekade, kami tumbuh dari tim kecil menjadi salah satu platform wisata premium paling terpercaya di Indonesia, melayani lebih dari 12.000 wisatawan domestik dan mancanegara setiap tahunnya.</p>
                    <p>Setiap perjalanan yang kami rancang adalah ekspresi cinta kami terhadap nusantara — dari puncak Bromo hingga kedalaman Raja Ampat.</p>
                    <a href="booking.html" class="btn-primary" style="margin-top:.5rem">Mulai Perjalanan Anda <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="story-img-wrap reveal">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg" alt="Tim TravelIndo">
                    <div class="story-badge">
                        <span class="b-num">10+</span>
                        <span class="b-txt">Tahun Melayani</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VALUES -->
    <section class="values-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Nilai Kami</span>
                <h2>Apa yang <span class="gradient-text">Mendorong Kami</span></h2>
                <p class="section-desc">Enam prinsip utama yang menjadi fondasi setiap keputusan dan layanan kami.</p>
            </div>
            <div class="values-grid">
                <div class="value-card reveal">
                    <div class="value-icon"><i class="fas fa-heart"></i></div>
                    <h3>Penuh Dedikasi</h3>
                    <p>Setiap detail perjalanan Anda kami persiapkan dengan sepenuh hati — dari perencanaan hingga kepulangan.</p>
                </div>
                <div class="value-card reveal">
                    <div class="value-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Keamanan Utama</h3>
                    <p>Standar keamanan tertinggi diterapkan di setiap destinasi. Anda berlibur, kami yang menjaga.</p>
                </div>
                <div class="value-card reveal">
                    <div class="value-icon"><i class="fas fa-leaf"></i></div>
                    <h3>Ramah Lingkungan</h3>
                    <p>Wisata berkelanjutan bukan pilihan, tapi komitmen kami untuk menjaga keindahan alam Indonesia.</p>
                </div>
                <div class="value-card reveal">
                    <div class="value-icon"><i class="fas fa-users"></i></div>
                    <h3>Komunitas Lokal</h3>
                    <p>Kami bermitra dengan panduan dan pelaku usaha lokal, memperkuat ekonomi komunitas setempat.</p>
                </div>
                <div class="value-card reveal">
                    <div class="value-icon"><i class="fas fa-star"></i></div>
                    <h3>Kualitas Premium</h3>
                    <p>Setiap layanan kami dirancang untuk melampaui ekspektasi — tidak ada kompromi soal kualitas.</p>
                </div>
                <div class="value-card reveal">
                    <div class="value-icon"><i class="fas fa-headset"></i></div>
                    <h3>Selalu Siap</h3>
                    <p>Tim kami siap 24/7 selama perjalanan Anda berlangsung. Satu pesan, kami langsung merespons.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TIMELINE -->
    <section class="timeline-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Perjalanan Kami</span>
                <h2>Milestone <span class="gradient-text">TravelIndo</span></h2>
            </div>
            <div class="timeline">
                <div class="tl-item reveal">
                    <div class="tl-dot">2014</div>
                    <div class="tl-content">
                        <h4>Awal Mula</h4>
                        <p>TravelIndo didirikan oleh 2 orang pemuda yang bersemangat mempromosikan wisata Indonesia kepada dunia.</p>
                    </div>
                </div>
                <div class="tl-item reveal">
                    <div class="tl-dot">2016</div>
                    <div class="tl-content">
                        <h4>Ekspansi Pertama</h4>
                        <p>Membuka kantor di Bali dan Yogyakarta, melayani 500+ wisatawan dalam tahun pertama ekspansi.</p>
                    </div>
                </div>
                <div class="tl-item reveal">
                    <div class="tl-dot">2018</div>
                    <div class="tl-content">
                        <h4>Platform Digital</h4>
                        <p>Meluncurkan website dan sistem booking online pertama, mempermudah reservasi paket wisata secara digital.</p>
                    </div>
                </div>
                <div class="tl-item reveal">
                    <div class="tl-dot">2020</div>
                    <div class="tl-content">
                        <h4>Adaptasi & Inovasi</h4>
                        <p>Di tengah pandemi, kami mengembangkan paket virtual tour dan staycation eksklusif untuk tetap melayani pelanggan.</p>
                    </div>
                </div>
                <div class="tl-item reveal">
                    <div class="tl-dot">2023</div>
                    <div class="tl-content">
                        <h4>10K Wisatawan</h4>
                        <p>Merayakan pencapaian 10.000 wisatawan terlayani dengan membuka rute baru ke Raja Ampat dan Flores.</p>
                    </div>
                </div>
                <div class="tl-item reveal">
                    <div class="tl-dot">2025</div>
                    <div class="tl-content">
                        <h4>TravelIndo Premium</h4>
                        <p>Meluncurkan layanan Premium dengan panduan pribadi, akomodasi bintang 5, dan pengalaman eksklusif.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <div class="reveal">
                <span class="section-tag">Bergabung Bersama Kami</span>
                <h2>Siap Memulai Petualangan <span class="gradient-text">Impian Anda?</span></h2>
                <p>Lebih dari 12.000 wisatawan sudah mempercayakan perjalanan mereka kepada TravelIndo. Giliran Anda!</p>
                <div class="cta-btns">
                    <a href="booking.html" class="btn-primary">Booking Sekarang <i class="fas fa-arrow-right"></i></a>
                    <a href="services.html" class="btn-ghost">Lihat Paket Wisata</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-brand">
                        <a href="travel.html" class="logo-link">
                            <i class="fas fa-paper-plane logo-icon"></i>
                            <span class="logo-text">Travel<span class="logo-accent">Indo</span></span>
                        </a>
                        <p>Mewujudkan impian perjalanan Anda ke berbagai destinasi indah di Indonesia dengan layanan premium dan profesional.</p>
                        <div class="social-links">
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <div class="footer-col">
                        <h5>Halaman</h5>
                        <ul>
                            <li><a href="travel.html">Home</a></li>
                            <li><a href="about.html">About</a></li>
                            <li><a href="services.html">Services</a></li>
                            <li><a href="gallery.html">Gallery</a></li>
                            <li><a href="blog.html">Blog</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h5>Destinasi</h5>
                        <ul>
                            <li><a href="gallery.html">Bali</a></li>
                            <li><a href="gallery.html">Yogyakarta</a></li>
                            <li><a href="gallery.html">Bromo</a></li>
                            <li><a href="gallery.html">Komodo</a></li>
                            <li><a href="gallery.html">Raja Ampat</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h5>Kontak</h5>
                        <ul class="contact-list">
                            <li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 1, Jakarta</li>
                            <li><i class="fas fa-phone"></i> +62 812-3456-7890</li>
                            <li><i class="fas fa-envelope"></i> hello@travelindo.id</li>
                            <li><i class="fas fa-clock"></i> Senin–Jumat, 09.00–17.00</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; 2025 TravelIndo. All rights reserved. Made with <i class="fas fa-heart"></i> in Indonesia.</p>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
</body>
</html>
