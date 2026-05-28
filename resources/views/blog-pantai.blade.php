<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>10 Pantai Tersembunyi di Indonesia — TravelIndo</title>
    <meta name="description" content="Temukan 10 pantai tersembunyi terbaik di Indonesia dengan pasir putih, air jernih, dan ketenangan yang sesungguhnya. Panduan lengkap dari TravelIndo.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        .article-hero { position:relative; height:500px; overflow:hidden; margin-top:var(--nav-h); }
        .article-hero img { width:100%; height:100%; object-fit:cover; }
        .article-hero-overlay { position:absolute; inset:0; background:linear-gradient(to bottom,transparent 30%,rgba(10,10,30,.85) 100%); display:flex; align-items:flex-end; padding:3rem; }
        .article-hero-content { color:var(--white); max-width:800px; }
        .article-cat { display:inline-block; background:var(--gradient); color:var(--white); font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; padding:.3rem .8rem; border-radius:var(--radius-full); margin-bottom:1rem; }
        .article-hero-content h1 { font-family:var(--font-display); font-size:clamp(1.8rem,4vw,2.8rem); line-height:1.2; margin-bottom:.75rem; }
        .article-meta { display:flex; gap:1.25rem; font-size:.82rem; color:rgba(255,255,255,.70); flex-wrap:wrap; }
        .article-meta i { color:var(--primary); margin-right:.3rem; }
        .article-layout { display:grid; grid-template-columns:1fr 320px; gap:3rem; padding:4rem 0 6rem; }
        .article-content { min-width:0; }
        .article-content p { color:var(--text-muted); line-height:1.95; margin-bottom:1.5rem; font-size:1.02rem; }
        .article-content h2 { font-family:var(--font-display); font-size:clamp(1.4rem,2.5vw,1.9rem); color:var(--text-dark); margin:2.5rem 0 1rem; }
        .article-content .tip-box { background:rgba(255,107,53,.06); border-left:3px solid var(--primary); border-radius:0 var(--radius-sm) var(--radius-sm) 0; padding:1.25rem 1.5rem; margin:2rem 0; }
        .article-content .tip-box strong { color:var(--primary); }
        .article-content img { width:100%; border-radius:var(--radius-md); margin:1.5rem 0; box-shadow:var(--shadow-md); }

        /* Pantai Cards */
        .pantai-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin:2rem 0; }
        .pantai-card { border-radius:var(--radius-md); overflow:hidden; position:relative; height:180px; }
        .pantai-card img { width:100%; height:100%; object-fit:cover; transition:transform .5s; }
        .pantai-card:hover img { transform:scale(1.06); }
        .pantai-label { position:absolute; bottom:0; left:0; right:0; padding:.75rem 1rem; background:linear-gradient(to top,rgba(10,10,30,.85),transparent); color:var(--white); font-size:.82rem; font-weight:600; }

        .beach-list { list-style:none; counter-reset:beach-counter; display:flex; flex-direction:column; gap:1.25rem; margin:1.5rem 0; }
        .beach-list li { counter-increment:beach-counter; display:flex; align-items:flex-start; gap:1rem; padding:1rem; background:var(--bg-light); border-radius:var(--radius-md); }
        .beach-list li::before { content:counter(beach-counter); display:flex; align-items:center; justify-content:center; width:32px; height:32px; background:var(--gradient); color:var(--white); border-radius:50%; font-weight:800; font-size:.82rem; flex-shrink:0; }
        .beach-info strong { display:block; font-size:.95rem; color:var(--text-dark); margin-bottom:.25rem; }
        .beach-info span { font-size:.85rem; color:var(--text-muted); }

        .share-section { margin-top:3rem; padding-top:2rem; border-top:1px solid var(--border); }
        .share-section h4 { font-size:.9rem; font-weight:700; margin-bottom:1rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:.08em; }
        .share-btns { display:flex; gap:.5rem; flex-wrap:wrap; }
        .share-btn { padding:.5rem 1.1rem; border-radius:var(--radius-full); font-size:.82rem; font-weight:600; text-decoration:none; color:var(--white); display:inline-flex; align-items:center; gap:.4rem; }
        .share-btn.ig { background:#E1306C; } .share-btn.fb { background:#1877F2; } .share-btn.wa { background:#25D366; } .share-btn.tw { background:#1DA1F2; }
        .sidebar { display:flex; flex-direction:column; gap:2rem; }
        .sidebar-card { background:var(--bg-light); border-radius:var(--radius-md); padding:1.5rem; }
        .sidebar-card h4 { font-size:.95rem; font-weight:700; margin-bottom:1.25rem; padding-bottom:.75rem; border-bottom:2px solid var(--primary); }
        .related-list { list-style:none; display:flex; flex-direction:column; gap:1rem; }
        .related-list li a { display:flex; gap:1rem; text-decoration:none; color:var(--text-dark); }
        .related-list li a:hover { color:var(--primary); }
        .related-thumb { width:64px; height:64px; border-radius:var(--radius-sm); object-fit:cover; flex-shrink:0; }
        .related-info span { font-size:.82rem; color:var(--text-light); display:block; }
        .related-info p { font-size:.88rem; font-weight:600; line-height:1.4; margin-top:.2rem; }
        .sidebar-cta { background:var(--gradient); border-radius:var(--radius-md); padding:1.75rem; text-align:center; }
        .sidebar-cta h4 { color:var(--white); border:none; padding:0; margin:0 0 .75rem; }
        .sidebar-cta p { color:rgba(255,255,255,.80); font-size:.88rem; margin-bottom:1.25rem; }
        @media(max-width:991px) { .article-layout { grid-template-columns:1fr; } .article-hero { height:300px; } .pantai-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a></div>
            <ul class="nav-links" id="navLinks">
                <li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li><li><a href="gallery.html">Gallery</a></li>
                <li><a href="team.html">Team</a></li><li><a href="blog.html" class="active-link">Blog</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <div class="article-hero">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Pantai tersembunyi Indonesia">
        <div class="article-hero-overlay">
            <div class="article-hero-content">
                <span class="article-cat">Wisata · 6 menit baca</span>
                <h1>10 Pantai Tersembunyi di Indonesia yang Wajib Dikunjungi</h1>
                <div class="article-meta">
                    <span><i class="fas fa-user"></i> John Brown</span>
                    <span><i class="fas fa-calendar"></i> 5 Desember 2024</span>
                    <span><i class="fas fa-eye"></i> 11.420 pembaca</span>
                    <span><a href="blog.html" style="color:rgba(255,255,255,.70);text-decoration:none"><i class="fas fa-arrow-left"></i> Kembali ke Blog</a></span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="article-layout">
            <article class="article-content">
                <p>Indonesia memiliki lebih dari 17.000 pulau dengan total garis pantai sepanjang 108.000 km — terpanjang kedua di dunia setelah Kanada. Di balik pantai-pantai populer seperti Kuta dan Senggigi, tersembunyi ratusan surga kecil yang masih perawan dan belum tersentuh wisata massal.</p>

                <div class="pantai-grid">
                    <div class="pantai-card"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Pantai Tanjung Bloam"><div class="pantai-label">🏖️ Tanjung Bloam, Lombok</div></div>
                    <div class="pantai-card"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Pantai Pink Komodo"><div class="pantai-label">🩷 Pink Beach, Komodo</div></div>
                </div>

                <h2>10 Pantai Tersembunyi Terbaik</h2>
                <ul class="beach-list">
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Tanjung Bloam — Lombok Timur</strong>
                            <span>Hamparan pasir putih terpencil tanpa warung dan kerumunan. Akses 1 jam dari Mataram via jalan tanah. Terbaik dikunjungi pagi hari.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pink Beach (Pantai Merah) — Pulau Komodo</strong>
                            <span>Salah satu dari 7 pantai berpasir merah muda di dunia. Warna uniknya berasal dari campuran pecahan terumbu karang merah.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Sotong Pasir — Kepulauan Riau</strong>
                            <span>Saat air surut, muncul hamparan pasir putih sepanjang 300 meter yang terlihat seperti membelah lautan.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pulau Pasir (Ashmore Reef) — NTT</strong>
                            <span>Beting pasir putih yang muncul saat surut terendah. Dihuni penyu dan duyung — surga bagi penyelam dan snorkeler.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Wairterang — Flores, NTT</strong>
                            <span>Air laut berwarna biru kehijauan dengan terumbu karang yang masih sangat terjaga. Sering dijadikan spot foto paling instagramable di Flores.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Tanjung Tinggi — Belitung</strong>
                            <span>Bebatuan granit raksasa yang tersusun sempurna dengan air jernih. Jadi lokasi syuting film Laskar Pelangi.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Batu Bergong — Maluku Utara</strong>
                            <span>Pantai tersembunyi dengan formasi batu karang unik dan air biru jernih yang memantulkan cahaya matahari.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Pasir Panjang — Kepulauan Kei, Maluku</strong>
                            <span>Diakui oleh majalah TIME sebagai salah satu pantai terbaik di Asia. Pasirnya halus seperti bedak dengan air seperti kaca.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Kolbano — Kupang, NTT</strong>
                            <span>Satu-satunya pantai dengan batu-batu kecil berwarna-warni seperti permata. Setiap batu memiliki warna berbeda — hitam, putih, abu, coklat.</span>
                        </div>
                    </li>
                    <li>
                        <div class="beach-info">
                            <strong>Pantai Nglambor — Gunungkidul, Yogyakarta</strong>
                            <span>Pantai tersembunyi di balik tebing karst dengan spot snorkeling alami yang dilindungi dua batu besar berbentuk penyu.</span>
                        </div>
                    </li>
                </ul>

                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Keindahan pantai tersembunyi Indonesia">

                <div class="tip-box">
                    <strong> Penting:</strong> Banyak pantai tersembunyi ini memerlukan perjalanan ekstra dan kondisi fisik yang baik. Selalu bawa bekal air minum, sunscreen, dan beritahu seseorang rencana perjalanan Anda. Jaga kebersihan — bawa kembali sampah Anda.
                </div>

                <h2>Tips Menemukan Pantai Tersembunyi</h2>
                <p>Cara terbaik menemukan pantai tersembunyi Indonesia adalah dengan bergabung bersama TravelIndo. Tim kami memiliki jaringan panduan lokal di seluruh Indonesia yang mengetahui akses ke lokasi-lokasi tersembunyi ini dengan aman.</p>
                <p>Alternatif lain: bergabung dengan komunitas traveler lokal, atau gunakan aplikasi trail-finding seperti Maps.me dan AllTrails untuk menemukan jalur tidak resmi yang membawa Anda ke pantai-pantai surga.</p>

                <div class="share-section">
                    <h4>Bagikan Artikel Ini</h4>
                    <div class="share-btns">
                        <a href="#" class="share-btn ig"><i class="fab fa-instagram"></i> Instagram</a>
                        <a href="#" class="share-btn fb"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="#" class="share-btn wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                        <a href="#" class="share-btn tw"><i class="fab fa-twitter"></i> Twitter</a>
                    </div>
                </div>
            </article>

            <aside class="sidebar">
                <div class="sidebar-card">
                    <h4>Artikel Terkait</h4>
                    <ul class="related-list">
                        <li><a href="blog-bromo.html"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg" alt="Bromo" class="related-thumb"><div class="related-info"><span>Alam · Februari 2025</span><p>Kondisi Terkini Gunung Bromo</p></div></a></li>
                        <li><a href="blog-jogja.html"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg" alt="Jogja" class="related-thumb"><div class="related-info"><span>Budaya · Januari 2025</span><p>Pesona Yogyakarta: Kota Budaya</p></div></a></li>
                        <li><a href="blog.html"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Raja Ampat" class="related-thumb"><div class="related-info"><span>Alam · September 2024</span><p>Raja Ampat: Surga Bawah Laut</p></div></a></li>
                    </ul>
                </div>
                <div class="sidebar-cta">
                    <h4>Mau ke Pantai?</h4>
                    <p>Kami punya paket wisata khusus ke pantai-pantai terbaik Indonesia.</p>
                    <a href="booking.html" class="btn-primary" style="width:100%;justify-content:center;display:flex">Booking Sekarang <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="sidebar-card">
                    <h4>Statistik Pantai Indonesia</h4>
                    <ul style="list-style:none;display:flex;flex-direction:column;gap:.75rem;font-size:.88rem;color:var(--text-muted)">
                        <li> <strong>17.000+</strong> pulau</li>
                        <li> <strong>108.000 km</strong> garis pantai</li>
                        <li> <strong>2.500+</strong> spesies ikan</li>
                        <li> <strong>76%</strong> terumbu karang dunia</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>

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
</body>
</html>
