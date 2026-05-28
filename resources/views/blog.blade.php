<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Wisata — TravelIndo</title>
    <meta name="description" content="Tips perjalanan, cerita wisata, dan panduan destinasi terbaik Indonesia dari para ahli TravelIndo.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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

        .blog-page { padding: 5rem 0 6rem; background: var(--bg-light); }

        /* Search & Filter */
        .blog-controls { display:flex; flex-direction:column; align-items:center; gap:1.5rem; margin-bottom:3rem; }
        .blog-search-wrap { position:relative; width:100%; max-width:520px; }
        .blog-search-wrap i { position:absolute; left:1.1rem; top:50%; transform:translateY(-50%); color:var(--text-light); }
        #blogSearch { width:100%; padding:.85rem 1rem .85rem 2.8rem; border:1.5px solid var(--border); border-radius:var(--radius-full); font-family:var(--font-body); font-size:.95rem; outline:none; transition:border-color var(--transition); background:var(--white); }
        #blogSearch:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,107,53,.12); }
        .cat-tabs { display:flex; gap:.5rem; flex-wrap:wrap; justify-content:center; }
        .cat-tab { padding:.4rem 1.1rem; border:1.5px solid var(--border); border-radius:var(--radius-full); background:var(--white); color:var(--text-muted); font-family:var(--font-body); font-size:.82rem; font-weight:600; cursor:pointer; transition:var(--transition); }
        .cat-tab:hover { border-color:var(--primary); color:var(--primary); }
        .cat-tab.active { background:var(--gradient); border-color:var(--primary); color:var(--white); }

        /* Featured */
        .featured-article { display:grid; grid-template-columns:1.2fr 1fr; gap:0; border-radius:var(--radius-lg); overflow:hidden; box-shadow:var(--shadow-xl); margin-bottom:3.5rem; }
        .feat-img { background:url(https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg) center/cover no-repeat; min-height:380px; position:relative; }
        .feat-body { background:var(--white); padding:2.5rem; display:flex; flex-direction:column; justify-content:center; }
        .feat-badge { display:inline-block; background:var(--gradient); color:var(--white); font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; padding:.3rem .8rem; border-radius:var(--radius-full); margin-bottom:1.2rem; }
        .feat-body h2 { font-family:var(--font-display); font-size:clamp(1.4rem,2.5vw,2rem); line-height:1.3; margin-bottom:1rem; }
        .feat-body h2 a { color:var(--text-dark); text-decoration:none; transition:color var(--transition); }
        .feat-body h2 a:hover { color:var(--primary); }
        .feat-body p { color:var(--text-muted); font-size:.95rem; line-height:1.8; margin-bottom:1.5rem; }
        .feat-meta { display:flex; gap:1rem; font-size:.78rem; color:var(--text-light); margin-bottom:1.5rem; }
        .feat-meta i { color:var(--primary); margin-right:.25rem; }

        /* Article Grid */
        .blog-full-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.75rem; }
        .blog-card.hidden { display: none; }

        /* No results */
        .no-results { text-align:center; padding:3rem; color:var(--text-muted); display:none; }
        .no-results i { font-size:2.5rem; color:var(--text-light); margin-bottom:1rem; display:block; }

        @media(max-width:991px) { .featured-article { grid-template-columns:1fr; } .feat-img { min-height:260px; } .blog-full-grid { grid-template-columns:1fr 1fr; } }
        @media(max-width:600px) { .blog-full-grid { grid-template-columns:1fr; } }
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
                <li><a href="blog.html" class="active-link">Blog</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container"><div class="page-hero-content">
            <nav class="breadcrumb">
                <a href="travel.html">Home</a><span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Blog</span>
            </nav>
            <h1>Artikel & <span class="gradient-text">Tips Wisata</span></h1>
            <p>Inspirasi perjalanan, panduan destinasi, dan cerita seru dari seluruh penjuru nusantara.</p>
        </div></div>
    </section>

    <section class="blog-page">
        <div class="container">
            <!-- Search & Category Filter -->
            <div class="blog-controls reveal">
                <div class="blog-search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" id="blogSearch" placeholder="Cari artikel...">
                </div>
                <div class="cat-tabs">
                    <button class="cat-tab active" data-cat="all">Semua</button>
                    <button class="cat-tab" data-cat="alam">🏔️ Alam</button>
                    <button class="cat-tab" data-cat="budaya">🏛️ Budaya</button>
                    <button class="cat-tab" data-cat="wisata">✈️ Wisata</button>
                    <button class="cat-tab" data-cat="tips">💡 Tips</button>
                    <button class="cat-tab" data-cat="kuliner">🍜 Kuliner</button>
                </div>
            </div>

            <!-- FEATURED ARTICLE -->
            <div class="featured-article reveal" data-blogcat="alam">
                <div class="feat-img"></div>
                <div class="feat-body">
                    <span class="feat-badge">Featured · Alam</span>
                    <div class="feat-meta">
                        <span><i class="fas fa-calendar"></i> Februari 2025</span>
                        <span><i class="fas fa-clock"></i> 5 menit baca</span>
                        <span><i class="fas fa-user"></i> John Doe</span>
                    </div>
                    <h2><a href="blog-bromo.html">Kondisi Terkini Gunung Bromo yang Memukau di 2025</a></h2>
                    <p>Gunung Bromo terus memukau ribuan wisatawan dengan hamparan lautan pasir dan panorama matahari terbit yang dramatis. Temukan semua yang perlu Anda ketahui sebelum berkunjung.</p>
                    <a href="blog-bromo.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- ARTICLE GRID -->
            <div class="blog-full-grid">
                <article class="blog-card reveal" data-blogcat="budaya">
                    <div class="blog-img" style="background-image:url(https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg)">
                        <span class="blog-cat">Budaya</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Januari 2025</span>
                            <span><i class="fas fa-clock"></i> 7 menit baca</span>
                        </div>
                        <h3><a href="blog-jogja.html">Pesona Yogyakarta: Kota Budaya yang Tak Lekang</a></h3>
                        <p>Yogyakarta menyimpan kekayaan budaya yang tak ternilai — dari kemegahan Keraton hingga pertunjukan seni lintas generasi.</p>
                        <a href="blog-jogja.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card reveal" data-blogcat="wisata">
                    <div class="blog-img" style="background-image:url(https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg)">
                        <span class="blog-cat">Wisata</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Desember 2024</span>
                            <span><i class="fas fa-clock"></i> 6 menit baca</span>
                        </div>
                        <h3><a href="blog-pantai.html">10 Pantai Tersembunyi di Indonesia Wajib Dikunjungi</a></h3>
                        <p>Temukan surga tersembunyi dengan pasir putih, air jernih, dan ketenangan yang sesungguhnya jauh dari hiruk-pikuk.</p>
                        <a href="blog-pantai.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card reveal" data-blogcat="tips">
                    <div class="blog-img" style="background-image:url(assets/images/tas.png)">
                        <span class="blog-cat">Tips</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> November 2024</span>
                            <span><i class="fas fa-clock"></i> 4 menit baca</span>
                        </div>
                        <h3><a href="blog-bromo.html">Packing Guide: 15 Item Wajib untuk Pendaki Pemula</a></h3>
                        <p>Jangan sampai perjalanan impian Anda terhambat karena perlengkapan yang salah. Simak daftar lengkapnya di sini.</p>
                        <a href="blog-bromo.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card reveal" data-blogcat="kuliner">
                    <div class="blog-img" style="background-image:url(https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/Nasi_Goreng_Kampung_%2811967588375%29.jpg/960px-Nasi_Goreng_Kampung_%2811967588375%29.jpg)">
                        <span class="blog-cat">Kuliner</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Oktober 2024</span>
                            <span><i class="fas fa-clock"></i> 5 menit baca</span>
                        </div>
                        <h3><a href="blog-jogja.html">Wisata Kuliner Jogja: 12 Makanan yang Harus Dicoba</a></h3>
                        <p>Dari Gudeg tradisional hingga street food modern — panduan lengkap menjelajahi cita rasa autentik Yogyakarta.</p>
                        <a href="blog-jogja.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card reveal" data-blogcat="alam">
                    <div class="blog-img" style="background-image:url(https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg)">
                        <span class="blog-cat">Alam</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> September 2024</span>
                            <span><i class="fas fa-clock"></i> 8 menit baca</span>
                        </div>
                        <h3><a href="blog-bromo.html">Raja Ampat: Surga Bawah Laut yang Wajib Dikunjungi</a></h3>
                        <p>Salah satu spot diving terbaik di dunia dengan keanekaragaman hayati bawah laut yang tiada duanya.</p>
                        <a href="blog-bromo.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card reveal" data-blogcat="wisata">
                    <div class="blog-img" style="background-image:url(https://upload.wikimedia.org/wikipedia/commons/thumb/4/45/Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg/960px-Labuan_Bajo%2C_a_port_in_West_Flores%2C_Nusa_Tenggara%2C_Indonesia%3B_January_2020.jpg)">
                        <span class="blog-cat">Wisata</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Agustus 2024</span>
                            <span><i class="fas fa-clock"></i> 6 menit baca</span>
                        </div>
                        <h3><a href="blog-pantai.html">Road Trip Flores: Dari Labuan Bajo hingga Ende</a></h3>
                        <p>Perjalanan epik menyisiri keindahan Pulau Flores yang masih bersih dan autentik — petualangan sejati menanti.</p>
                        <a href="blog-pantai.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            <div class="no-results" id="noResults">
                <i class="fas fa-search"></i>
                <p>Tidak ada artikel yang ditemukan. Coba kata kunci lain.</p>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
        // Category filter for blog
        $(".cat-tab").on("click", function () {
            $(".cat-tab").removeClass("active");
            $(this).addClass("active");
            const cat = $(this).data("cat");
            let shown = 0;
            $(".blog-card, .featured-article").each(function () {
                const blogcat = $(this).data("blogcat");
                if (cat === "all" || blogcat === cat) { $(this).show(); shown++; }
                else { $(this).hide(); }
            });
            $("#noResults").toggle(shown === 0);
        });

        // Search filter
        $("#blogSearch").on("input", function () {
            const q = $(this).val().toLowerCase();
            let shown = 0;
            $(".blog-card").each(function () {
                const text = $(this).text().toLowerCase();
                const matches = text.includes(q);
                $(this).toggle(matches);
                if (matches) shown++;
            });
            $("#noResults").toggle(q.length > 0 && shown === 0);
        });
    </script>
</body>
</html>
