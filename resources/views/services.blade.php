<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Wisata — TravelIndo</title>
    <meta name="description" content="Pilih paket wisata terbaik sesuai budget dan kebutuhan Anda bersama TravelIndo. Ada 6 pilihan paket dari hemat hingga luxury.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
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
        .breadcrumb-sep { color: rgba(255,255,255,.25); font-size: .7rem; }
        .breadcrumb-current { color: var(--primary); font-weight: 600; }
        .page-hero h1 { font-family: var(--font-display); font-size: clamp(2.2rem,5vw,3.8rem); color: var(--white); line-height: 1.15; margin-bottom: 1rem; }
        .page-hero p { font-size: 1.1rem; color: rgba(255,255,255,.65); max-width: 560px; margin-inline: auto; }

        /* ── Packages ── */
        .packages-section { padding: 5rem 0 6rem; background: var(--bg-light); }
        .packages-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .pkg-card {
            background: var(--white); border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md); overflow: hidden;
            transition: var(--transition); border: 2px solid transparent; position: relative;
        }
        .pkg-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-xl); }
        .pkg-card.popular { border-color: var(--primary); }
        .pkg-badge {
            position: absolute; top: 1rem; right: 1rem;
            background: var(--gradient); color: var(--white);
            font-size: .72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; padding: .3rem .8rem; border-radius: var(--radius-full);
        }
        .pkg-header { padding: 2rem; background: var(--bg-dark); text-align: center; }
        .pkg-icon { font-size: 2.2rem; margin-bottom: 1rem; display: block; }
        .pkg-header h3 { color: var(--white); font-size: 1.2rem; font-weight: 700; margin-bottom: .3rem; }
        .pkg-header .pkg-sub { color: rgba(255,255,255,.50); font-size: .82rem; }
        .pkg-price { margin-top: 1rem; }
        .pkg-price .amount { font-size: 2rem; font-weight: 800; color: var(--primary); line-height: 1; }
        .pkg-price .per { font-size: .8rem; color: rgba(255,255,255,.50); }
        .pkg-body { padding: 1.75rem; }
        .pkg-features { list-style: none; display: flex; flex-direction: column; gap: .7rem; margin-bottom: 1.5rem; }
        .pkg-features li { font-size: .9rem; color: var(--text-muted); display: flex; align-items: center; gap: .6rem; }
        .pkg-features li i { color: var(--primary); width: 16px; flex-shrink: 0; }
        .pkg-features li.no { color: var(--text-light); }
        .pkg-features li.no i { color: var(--text-light); }
        .pkg-cta { display: block; text-align: center; }

        /* ── Includes ── */
        .includes-section { padding: 5rem 0; }
        .includes-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 2rem; text-align: center; }
        .inc-item .inc-icon {
            width: 72px; height: 72px; background: rgba(255,107,53,.08); border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: var(--primary); margin: 0 auto 1rem;
        }
        .inc-item h4 { font-size: 1rem; font-weight: 700; margin-bottom: .4rem; }
        .inc-item p { font-size: .88rem; color: var(--text-muted); }

        /* ── FAQ ── */
        .faq-section { padding: 5rem 0; background: var(--bg-light); }
        .faq-list { max-width: 760px; margin-inline: auto; display: flex; flex-direction: column; gap: 1rem; }
        .faq-item { background: var(--white); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border: 1px solid var(--border); overflow: hidden; }
        .faq-question {
            width: 100%; background: none; border: none; text-align: left;
            padding: 1.25rem 1.5rem; font-family: var(--font-body); font-size: .95rem;
            font-weight: 600; color: var(--text-dark); cursor: pointer;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .faq-question i { color: var(--primary); transition: transform .3s; flex-shrink: 0; }
        .faq-item.open .faq-question i { transform: rotate(180deg); }
        .faq-answer { padding: 0 1.5rem; display: none; }
        .faq-answer p { font-size: .9rem; color: var(--text-muted); line-height: 1.8; padding-bottom: 1.25rem; }

        /* ── CTA ── */
        .cta-section { padding: 5rem 0; background: var(--bg-dark); text-align: center; }
        .cta-section h2 { font-family: var(--font-display); font-size: clamp(1.8rem,3.5vw,2.6rem); color: var(--white); margin-bottom: 1rem; }
        .cta-section p { color: rgba(255,255,255,.60); font-size: 1.05rem; margin-bottom: 2rem; }
        .cta-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

        @media(max-width:991px) { .packages-grid { grid-template-columns: 1fr 1fr; } .includes-grid { grid-template-columns: 1fr 1fr; } }
        @media(max-width:600px) { .packages-grid { grid-template-columns: 1fr; } .includes-grid { grid-template-columns: 1fr 1fr; } }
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
                <li><a href="services.html" class="active-link">Services</a></li>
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

    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <nav class="breadcrumb">
                    <a href="travel.html">Home</a>
                    <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                    <span class="breadcrumb-current">Services</span>
                </nav>
                <h1>Paket <span class="gradient-text">Wisata Kami</span></h1>
                <p>6 pilihan paket untuk semua jenis traveler — dari yang baru pertama kali hingga petualang berpengalaman.</p>
            </div>
        </div>
    </section>

    <!-- PACKAGES -->
    <section class="packages-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Pilih Paket</span>
                <h2>Temukan Paket yang <span class="gradient-text">Tepat untuk Anda</span></h2>
                <p class="section-desc">Semua paket sudah termasuk akomodasi, transportasi, dan panduan lokal berpengalaman.</p>
            </div>
            <div class="packages-grid">
                <!-- Hemat -->
                <div class="pkg-card reveal">
                    <div class="pkg-header">
                        <span class="pkg-icon">🌴</span>
                        <h3>Paket Hemat</h3>
                        <span class="pkg-sub">Untuk budget traveler</span>
                        <div class="pkg-price">
                            <span class="amount">Rp 2,5 Jt</span>
                            <span class="per">/orang · 3D2N</span>
                        </div>
                    </div>
                    <div class="pkg-body">
                        <ul class="pkg-features">
                            <li><i class="fas fa-check"></i> Akomodasi bintang 2–3</li>
                            <li><i class="fas fa-check"></i> Transportasi antar jemput</li>
                            <li><i class="fas fa-check"></i> Panduan lokal</li>
                            <li><i class="fas fa-check"></i> 2x sarapan & makan siang</li>
                            <li class="no"><i class="fas fa-times"></i> Tiket pesawat</li>
                            <li class="no"><i class="fas fa-times"></i> Asuransi perjalanan</li>
                        </ul>
                        <a href="booking.html?paket=hemat" class="btn-primary pkg-cta">Pesan Sekarang</a>
                    </div>
                </div>
                <!-- Standar -->
                <div class="pkg-card reveal">
                    <div class="pkg-header">
                        <span class="pkg-icon">⛵</span>
                        <h3>Paket Standar</h3>
                        <span class="pkg-sub">Pilihan paling populer</span>
                        <div class="pkg-price">
                            <span class="amount">Rp 4,5 Jt</span>
                            <span class="per">/orang · 4D3N</span>
                        </div>
                    </div>
                    <div class="pkg-body">
                        <ul class="pkg-features">
                            <li><i class="fas fa-check"></i> Akomodasi bintang 3–4</li>
                            <li><i class="fas fa-check"></i> Transportasi premium</li>
                            <li><i class="fas fa-check"></i> Panduan bilingual</li>
                            <li><i class="fas fa-check"></i> 3x makan (sarapan, siang, malam)</li>
                            <li><i class="fas fa-check"></i> Asuransi perjalanan</li>
                            <li class="no"><i class="fas fa-times"></i> Tiket pesawat</li>
                        </ul>
                        <a href="booking.html?paket=standar" class="btn-primary pkg-cta">Pesan Sekarang</a>
                    </div>
                </div>
                <!-- Premium -->
                <div class="pkg-card popular reveal">
                    <span class="pkg-badge">Terpopuler ⭐</span>
                    <div class="pkg-header">
                        <span class="pkg-icon">🏔️</span>
                        <h3>Paket Premium</h3>
                        <span class="pkg-sub">Pengalaman eksklusif</span>
                        <div class="pkg-price">
                            <span class="amount">Rp 7,5 Jt</span>
                            <span class="per">/orang · 5D4N</span>
                        </div>
                    </div>
                    <div class="pkg-body">
                        <ul class="pkg-features">
                            <li><i class="fas fa-check"></i> Akomodasi bintang 4–5</li>
                            <li><i class="fas fa-check"></i> Transportasi VIP</li>
                            <li><i class="fas fa-check"></i> Pemandu senior berpengalaman</li>
                            <li><i class="fas fa-check"></i> Full board (semua makan)</li>
                            <li><i class="fas fa-check"></i> Asuransi lengkap</li>
                            <li><i class="fas fa-check"></i> Aktivitas premium termasuk</li>
                        </ul>
                        <a href="booking.html?paket=premium" class="btn-primary pkg-cta">Pesan Sekarang</a>
                    </div>
                </div>
                <!-- Luxury -->
                <div class="pkg-card reveal">
                    <div class="pkg-header">
                        <span class="pkg-icon">👑</span>
                        <h3>Paket Luxury</h3>
                        <span class="pkg-sub">Ultimate experience</span>
                        <div class="pkg-price">
                            <span class="amount">Rp 12 Jt</span>
                            <span class="per">/orang · 7D6N</span>
                        </div>
                    </div>
                    <div class="pkg-body">
                        <ul class="pkg-features">
                            <li><i class="fas fa-check"></i> Resort & villa bintang 5</li>
                            <li><i class="fas fa-check"></i> Private charter & helicopter</li>
                            <li><i class="fas fa-check"></i> Butlerservice 24 jam</li>
                            <li><i class="fas fa-check"></i> Fine dining & spa termasuk</li>
                            <li><i class="fas fa-check"></i> Tiket pesawat bisnis</li>
                            <li><i class="fas fa-check"></i> Fotografi professional</li>
                        </ul>
                        <a href="booking.html?paket=luxury" class="btn-primary pkg-cta">Pesan Sekarang</a>
                    </div>
                </div>
                <!-- Grup -->
                <div class="pkg-card reveal">
                    <div class="pkg-header">
                        <span class="pkg-icon">👥</span>
                        <h3>Paket Grup</h3>
                        <span class="pkg-sub">Min. 10 orang</span>
                        <div class="pkg-price">
                            <span class="amount">Rp 3,5 Jt</span>
                            <span class="per">/orang · 4D3N</span>
                        </div>
                    </div>
                    <div class="pkg-body">
                        <ul class="pkg-features">
                            <li><i class="fas fa-check"></i> Akomodasi bintang 3</li>
                            <li><i class="fas fa-check"></i> Bus pariwisata AC</li>
                            <li><i class="fas fa-check"></i> Tour leader + guide lokal</li>
                            <li><i class="fas fa-check"></i> 2x makan per hari</li>
                            <li><i class="fas fa-check"></i> Tiket masuk wisata</li>
                            <li class="no"><i class="fas fa-times"></i> Tiket pesawat</li>
                        </ul>
                        <a href="booking.html?paket=grup" class="btn-primary pkg-cta">Pesan Sekarang</a>
                    </div>
                </div>
                <!-- Custom -->
                <div class="pkg-card reveal">
                    <div class="pkg-header">
                        <span class="pkg-icon">✨</span>
                        <h3>Paket Custom</h3>
                        <span class="pkg-sub">Rancang sendiri</span>
                        <div class="pkg-price">
                            <span class="amount">Nego</span>
                            <span class="per">sesuai kebutuhan</span>
                        </div>
                    </div>
                    <div class="pkg-body">
                        <ul class="pkg-features">
                            <li><i class="fas fa-check"></i> Semua bisa dikustomisasi</li>
                            <li><i class="fas fa-check"></i> Durasi bebas pilih</li>
                            <li><i class="fas fa-check"></i> Destinasi sesuai keinginan</li>
                            <li><i class="fas fa-check"></i> Budget menyesuaikan</li>
                            <li><i class="fas fa-check"></i> Konsultasi gratis</li>
                            <li><i class="fas fa-check"></i> Pendampingan penuh</li>
                        </ul>
                        <a href="booking.html?paket=custom" class="btn-primary pkg-cta">Konsultasi Gratis</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INCLUDES -->
    <section class="includes-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Yang Kami Sediakan</span>
                <h2>Semua <span class="gradient-text">Sudah Termasuk</span></h2>
            </div>
            <div class="includes-grid">
                <div class="inc-item reveal">
                    <div class="inc-icon"><i class="fas fa-hotel"></i></div>
                    <h4>Akomodasi</h4>
                    <p>Hotel &amp; resort pilihan dari bintang 2 hingga 5 sesuai paket yang dipilih.</p>
                </div>
                <div class="inc-item reveal">
                    <div class="inc-icon"><i class="fas fa-bus-alt"></i></div>
                    <h4>Transportasi</h4>
                    <p>Antar jemput bandara, kendaraan AC sepanjang tur, dan armada berlisensi resmi.</p>
                </div>
                <div class="inc-item reveal">
                    <div class="inc-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <h4>Panduan Lokal</h4>
                    <p>Pemandu wisata bersertifikat, fasih Bahasa Indonesia & Inggris, berpengalaman 5+ tahun.</p>
                </div>
                <div class="inc-item reveal">
                    <div class="inc-icon"><i class="fas fa-shield-alt"></i></div>
                    <h4>Asuransi</h4>
                    <p>Asuransi perjalanan komprehensif untuk ketenangan pikiran selama liburan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">FAQ</span>
                <h2>Pertanyaan yang <span class="gradient-text">Sering Ditanyakan</span></h2>
            </div>
            <div class="faq-list">
                <div class="faq-item reveal">
                    <button class="faq-question">Apakah harga sudah termasuk tiket pesawat? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Untuk paket Hemat, Standar, Grup, dan Custom, harga belum termasuk tiket pesawat. Namun untuk paket Luxury, tiket pesawat kelas bisnis sudah termasuk. Kami bisa membantu pemesanan tiket pesawat dengan harga terbaik atas permintaan.</p></div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question">Berapa minimal peserta untuk paket grup? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Paket Grup dirancang untuk minimal 10 orang. Semakin banyak peserta, semakin besar diskon yang bisa kami berikan. Hubungi tim kami untuk penawaran khusus grup di atas 20 orang.</p></div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question">Apakah bisa minta itinerary custom? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Tentu saja! Paket Custom kami dirancang khusus untuk Anda yang ingin perjalanan sesuai keinginan. Kami akan duduk bersama, mendengarkan kebutuhan Anda, dan merancang itinerary sempurna.</p></div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question">Bagaimana cara pembayaran dan apakah ada DP? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Kami menerima transfer bank (BCA, Mandiri, BRI), kartu kredit, dan dompet digital (GoPay, OVO, Dana). DP sebesar 30% dari total harga paket. Pelunasan dilakukan H-7 sebelum keberangkatan.</p></div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question">Bagaimana kebijakan pembatalan? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Pembatalan H-30: refund 80%. Pembatalan H-14: refund 50%. Pembatalan H-7: refund 25%. Untuk force majeure (bencana alam, pandemi), kami memberikan full reschedule tanpa biaya tambahan.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container reveal">
            <span class="section-tag">Siap Berlibur?</span>
            <h2>Pesan Paket Wisata <span class="gradient-text">Impian Anda</span></h2>
            <p>Konsultasi gratis dengan tim kami — tidak ada biaya apapun sebelum booking.</p>
            <div class="cta-btns">
                <a href="booking.html" class="btn-primary">Booking Sekarang <i class="fas fa-arrow-right"></i></a>
                <a href="about.html" class="btn-ghost">Tentang Kami</a>
            </div>
        </div>
    </section>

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
</body>
</html>
