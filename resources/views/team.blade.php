<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Kami — TravelIndo</title>
    <meta name="description" content="Kenali tim profesional di balik TravelIndo — para ahli yang berdedikasi membuat perjalanan Anda sempurna.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        .page-hero { background: linear-gradient(135deg,#0f0f1a 0%,#16213e 60%,#1a1a3e 100%); padding: calc(var(--nav-h) + 4rem) 0 5rem; text-align: center; position: relative; overflow: hidden; }
        .page-hero::before { content:''; position:absolute; width:600px; height:600px; background:radial-gradient(circle,rgba(255,107,53,.15) 0%,transparent 70%); top:-100px; left:50%; transform:translateX(-50%); }
        .page-hero-content { position: relative; z-index: 1; }
        .breadcrumb { display:flex; align-items:center; justify-content:center; gap:.5rem; font-size:.82rem; color:rgba(255,255,255,.50); margin-bottom:1.2rem; }
        .breadcrumb a { color:rgba(255,255,255,.50); text-decoration:none; } .breadcrumb a:hover { color:var(--primary); }
        .breadcrumb-sep { color:rgba(255,255,255,.25); } .breadcrumb-current { color:var(--primary); font-weight:600; }
        .page-hero h1 { font-family:var(--font-display); font-size:clamp(2.2rem,5vw,3.8rem); color:var(--white); line-height:1.15; margin-bottom:1rem; }
        .page-hero p { font-size:1.1rem; color:rgba(255,255,255,.65); max-width:560px; margin-inline:auto; }

        .team-page { padding: 5rem 0 6rem; }
        .team-full-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 2rem; }

        /* Extended team card */
        .team-card-ext { background: var(--white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md); transition: var(--transition); }
        .team-card-ext:hover { transform: translateY(-8px); box-shadow: var(--shadow-xl); }
        .tc-img { position: relative; height: 300px; overflow: hidden; }
        .tc-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
        .team-card-ext:hover .tc-img img { transform: scale(1.06); }
        .tc-overlay { position: absolute; inset: 0; background: rgba(10,10,30,.60); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .75rem; opacity: 0; transition: opacity var(--transition); }
        .team-card-ext:hover .tc-overlay { opacity: 1; }
        .tc-overlay .tc-bio { color: rgba(255,255,255,.85); font-size: .82rem; text-align: center; padding: 0 1.2rem; line-height: 1.6; }
        .tc-soc { display: flex; gap: .6rem; }
        .tc-soc a { width:36px; height:36px; background:var(--white); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--text-dark); font-size:.9rem; text-decoration:none; transition:var(--transition); }
        .tc-soc a:hover { background:var(--primary); color:var(--white); }
        .tc-info { padding: 1.5rem; }
        .tc-info h4 { font-size:1.1rem; font-weight:700; margin-bottom:.25rem; }
        .tc-role { font-size:.82rem; color:var(--primary); font-weight:600; display:block; margin-bottom:.5rem; }
        .tc-skills { display:flex; flex-wrap:wrap; gap:.4rem; margin-top:.75rem; }
        .tc-skill { font-size:.72rem; padding:.25rem .7rem; background:rgba(255,107,53,.10); color:var(--primary); border-radius:var(--radius-full); font-weight:600; }

        /* Culture section */
        .culture-section { padding: 5rem 0; background: var(--bg-dark); }
        .culture-section h2 { font-family:var(--font-display); font-size:clamp(1.8rem,3.5vw,2.6rem); color:var(--white); margin-bottom:1rem; }
        .culture-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.5rem; }
        .cult-card { background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08); border-radius:var(--radius-lg); padding:2rem 1.5rem; text-align:center; transition:var(--transition); }
        .cult-card:hover { background:rgba(255,107,53,.08); border-color:rgba(255,107,53,.3); }
        .cult-icon { font-size:2rem; margin-bottom:1rem; display:block; }
        .cult-card h4 { color:var(--white); font-size:1rem; font-weight:700; margin-bottom:.5rem; }
        .cult-card p { color:rgba(255,255,255,.55); font-size:.88rem; line-height:1.7; }

        /* Join CTA */
        .join-section { padding:5rem 0; text-align:center; }
        .join-section h2 { font-family:var(--font-display); font-size:clamp(1.8rem,3.5vw,2.5rem); margin-bottom:1rem; }
        .join-section p { color:var(--text-muted); max-width:550px; margin-inline:auto 0; margin-bottom:2rem; }
        .join-section .cta-btns { display:flex; gap:1rem; justify-content:center; flex-wrap:wrap; }

        @media(max-width:991px) { .team-full-grid { grid-template-columns:1fr 1fr; } .culture-grid { grid-template-columns:1fr 1fr; } }
        @media(max-width:600px) { .team-full-grid { grid-template-columns:1fr; } .culture-grid { grid-template-columns:1fr 1fr; } }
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
                <li><a href="team.html" class="active-link">Team</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="login.html"><i class="fas fa-user"></i> Login</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container"><div class="page-hero-content">
            <nav class="breadcrumb">
                <a href="travel.html">Home</a><span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Team</span>
            </nav>
            <h1>Tim di Balik <span class="gradient-text">TravelIndo</span></h1>
            <p>Para profesional berdedikasi yang memastikan setiap perjalanan Anda menjadi pengalaman tak terlupakan.</p>
        </div></div>
    </section>

    <!-- TEAM GRID -->
    <section class="team-page">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Tim Profesional</span>
                <h2>Orang-orang <span class="gradient-text">Hebat Kami</span></h2>
            </div>
            <div class="team-full-grid">
                <div class="team-card-ext reveal">
                    <div class="tc-img">
                        <img src="assets/images/team1.png" alt="John Doe">
                        <div class="tc-overlay">
                            <p class="tc-bio">Travel expert dengan 10 tahun pengalaman memandu wisatawan ke destinasi terpencil Indonesia.</p>
                            <div class="tc-soc">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tc-info">
                        <h4>John Doe</h4>
                        <span class="tc-role"><i class="fas fa-map-marker-alt"></i> Lead Travel Expert</span>
                        <p style="font-size:.88rem;color:var(--text-muted)">Spesialis rute off-the-beaten-path di Sulawesi, Papua, dan Flores.</p>
                        <div class="tc-skills">
                            <span class="tc-skill">Guiding</span>
                            <span class="tc-skill">Fotografi</span>
                            <span class="tc-skill">Survival</span>
                        </div>
                    </div>
                </div>
                <div class="team-card-ext reveal">
                    <div class="tc-img">
                        <img src="assets/images/team2.png" alt="John Brown">
                        <div class="tc-overlay">
                            <p class="tc-bio">Tour manager berpengalaman yang mengkoordinasikan lebih dari 200 tur sukses per tahun.</p>
                            <div class="tc-soc">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tc-info">
                        <h4>John Brown</h4>
                        <span class="tc-role"><i class="fas fa-map-marker-alt"></i> Tour Manager · France</span>
                        <p style="font-size:.88rem;color:var(--text-muted)">Ahli manajemen tur internasional dengan sertifikasi IATA dan PATA.</p>
                        <div class="tc-skills">
                            <span class="tc-skill">Management</span>
                            <span class="tc-skill">Logistik</span>
                            <span class="tc-skill">Negosiasi</span>
                        </div>
                    </div>
                </div>
                <div class="team-card-ext reveal">
                    <div class="tc-img">
                        <img src="assets/images/team3.png" alt="Michaell">
                        <div class="tc-overlay">
                            <p class="tc-bio">Cultural specialist yang memahami adat dan tradisi lebih dari 50 suku di Indonesia.</p>
                            <div class="tc-soc">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tc-info">
                        <h4>Michaell Santana</h4>
                        <span class="tc-role"><i class="fas fa-map-marker-alt"></i> Cultural Specialist · Spain</span>
                        <p style="font-size:.88rem;color:var(--text-muted)">Peneliti budaya & antropolog yang mencintai keanekaragaman nusantara.</p>
                        <div class="tc-skills">
                            <span class="tc-skill">Budaya</span>
                            <span class="tc-skill">Bahasa Daerah</span>
                            <span class="tc-skill">Riset</span>
                        </div>
                    </div>
                </div>
                <div class="team-card-ext reveal">
                    <div class="tc-img">
                        <img src="assets/images/team4.png" alt="Sari Dewi">
                        <div class="tc-overlay">
                            <p class="tc-bio">Customer success specialist yang memastikan setiap wisatawan mendapat pengalaman terbaik.</p>
                            <div class="tc-soc"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin"></i></a></div>
                        </div>
                    </div>
                    <div class="tc-info">
                        <h4>Sari Dewi</h4>
                        <span class="tc-role"><i class="fas fa-map-marker-alt"></i> Customer Success · Jakarta</span>
                        <p style="font-size:.88rem;color:var(--text-muted)">Memastikan setiap feedback wisatawan ditindaklanjuti dengan cepat dan tepat.</p>
                        <div class="tc-skills"><span class="tc-skill">CRM</span><span class="tc-skill">Komunikasi</span><span class="tc-skill">Problem Solving</span></div>
                    </div>
                </div>
                <div class="team-card-ext reveal">
                    <div class="tc-img">
                        <img src="assets/images/team5.png" alt="Budi Santoso">
                        <div class="tc-overlay">
                            <p class="tc-bio">Fotografer profesional yang mengabadikan setiap momen indah perjalanan wisatawan.</p>
                            <div class="tc-soc"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin"></i></a></div>
                        </div>
                    </div>
                    <div class="tc-info">
                        <h4>Budi Santoso</h4>
                        <span class="tc-role"><i class="fas fa-map-marker-alt"></i> Travel Photographer · Lombok</span>
                        <p style="font-size:.88rem;color:var(--text-muted)">Fotografer berpengalaman dengan 500K+ followers di Instagram.</p>
                        <div class="tc-skills"><span class="tc-skill">Fotografi</span><span class="tc-skill">Editing</span><span class="tc-skill">Drone</span></div>
                    </div>
                </div>
                <div class="team-card-ext reveal">
                    <div class="tc-img">
                        <img src="assets/images/team6.png" alt="Anisa Rahman">
                        <div class="tc-overlay">
                            <p class="tc-bio">Finance & operations manager yang memastikan transparansi dan efisiensi operasional.</p>
                            <div class="tc-soc"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin"></i></a></div>
                        </div>
                    </div>
                    <div class="tc-info">
                        <h4>Anisa Rahman</h4>
                        <span class="tc-role"><i class="fas fa-map-marker-alt"></i> Operations Manager · Bandung</span>
                        <p style="font-size:.88rem;color:var(--text-muted)">Menggeluti operasional TravelIndo selama 7 tahun dengan penuh dedikasi.</p>
                        <div class="tc-skills"><span class="tc-skill">Finance</span><span class="tc-skill">Ops</span><span class="tc-skill">Leadership</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CULTURE -->
    <section class="culture-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag" style="background:rgba(255,107,53,.20)">Budaya Kerja</span>
                <h2 class="gradient-text">Mengapa Bekerja di TravelIndo?</h2>
            </div>
            <div class="culture-grid">
                <div class="cult-card reveal"><span class="cult-icon">🌍</span><h4>Travel Gratis</h4><p>Setiap karyawan mendapat 2 trip gratis per tahun ke destinasi pilihan kami.</p></div>
                <div class="cult-card reveal"><span class="cult-icon">📈</span><h4>Tumbuh Bersama</h4><p>Program development dan mentoring untuk setiap anggota tim secara rutin.</p></div>
                <div class="cult-card reveal"><span class="cult-icon">💪</span><h4>Fleksibel</h4><p>Remote-friendly, jadwal fleksibel, dan budaya kerja yang menghargai work-life balance.</p></div>
                <div class="cult-card reveal"><span class="cult-icon">🎯</span><h4>Berdampak</h4><p>Setiap pekerjaan kami berkontribusi pada kemajuan pariwisata dan ekonomi lokal Indonesia.</p></div>
            </div>
        </div>
    </section>

    <!-- JOIN CTA -->
    <section class="join-section">
        <div class="container reveal">
            <span class="section-tag">Karir</span>
            <h2>Bergabung dengan <span class="gradient-text">Tim Kami</span></h2>
            <p>Kami selalu mencari talenta baru yang bersemangat tentang pariwisata dan ingin membuat perbedaan.</p>
            <div class="cta-btns">
                <a href="booking.html" class="btn-primary">Kirim CV Anda <i class="fas fa-arrow-right"></i></a>
                <a href="about.html" class="btn-primary" style="background:var(--gradient-cool)">Tentang Perusahaan</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-top"><div class="container"><div class="footer-grid">
            <div class="footer-brand"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a><p>Mewujudkan impian perjalanan Anda ke berbagai destinasi indah di Indonesia.</p><div class="social-links"><a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a><a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a><a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a><a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a></div></div>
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
