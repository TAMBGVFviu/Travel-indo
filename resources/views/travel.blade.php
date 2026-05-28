<!DOCTYPE html>
<!-- ===========================================================================================
     travel.html — HALAMAN UTAMA (HOME) WEBSITE TRAVELINDO
     File ini adalah halaman utama yang berisi semua section utama website:
     - Welcome Popup: Popup sambutan saat pertama kali buka website
     - Promo Popup: Popup flash sale/diskon yang muncul setelah 10 detik
     - Gallery Lightbox: Modal untuk memperbesar foto galeri
     - Navbar: Menu navigasi atas dengan logo dan link halaman
     - Hero/Header: Banner utama dengan video background dan teks sambutan
     - About Us: Bagian penjelasan tentang perusahaan TravelIndo
     - Services: Bagian layanan yang ditawarkan (3 kartu layanan)
     - Gallery: Grid foto-foto destinasi wisata
     - Quote/Parallax: Kutipan inspiratif dengan background parallax
     - Team: Profil anggota tim TravelIndo
     - Testimonials: Testimoni/ulasan dari wisatawan sebelumnya
     - Blog: Artikel terbaru tentang wisata
     - Contact: Formulir kontak dan informasi kontak
     - Footer: Bagian bawah halaman dengan link dan info
     - Back to Top: Tombol kembali ke atas
     - Floating WhatsApp: Tombol chat WhatsApp melayang
     
     DEPENDENSI: assets/css/travel.css (styling), assets/js/travel.js (interaktivitas), jQuery
========================================================================================== -->
<html lang="en">
<head>
    <!-- Bagian HEAD: Mengatur metadata untuk mesin pencari dan browser -->
    <meta charset="UTF-8"> <!-- Menentukan encoding karakter ke UTF-8 agar browser bisa membaca semua simbol (termasuk emoji) -->
    
    <!-- Meta Viewport: SANGAT PENTING untuk Responsif! 
         Membuat lebar website menyesuaikan dengan lebar layar HP/Tablet (width=device-width)
         dan initial-scale=1.0 agar zoom awalnya normal. Tanpa ini, website di HP akan terlihat kecil seperti di PC. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>TravelIndo — Explore Indonesia</title> <!-- Judul yang muncul di tab browser -->
    <meta name="description" content="Discover the exotic beauty of Indonesian islands, culture, and nature with TravelIndo — your premium travel companion.">
    
    <!-- Preconnect ke server Google Fonts agar pemuatan font (huruf) lebih cepat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- URL import font dari Google Fonts (Outfit untuk teks biasa, Playfair Display untuk judul) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    
    <!-- CDN untuk Font Awesome (library ikon). Digunakan untuk menampilkan ikon-ikon seperti bintang, pesawat, dll -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Menghubungkan file ini dengan styling eksternal CSS kita -->
    <link rel="stylesheet" href="assets/css/travel.css">
</head>
<body>

    <!-- ===== WELCOME POPUP =====
         Fungsi: Popup sambutan yang muncul otomatis 2 detik setelah halaman dibuka
         - Hanya muncul 1x per sesi browser (disimpan di sessionStorage)
         - Berisi gambar, teks selamat datang, dan tombol "Mulai Jelajahi"
         - Bisa ditutup dengan klik tombol X, klik di luar popup, atau tekan Escape
    -->
    <div id="welcomePopup" class="popup-overlay">
        <div class="popup-content popup-welcome">
            <button class="popup-close" id="welcomeClose">&times;</button>
            <div class="popup-img" style="background-image:url(https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg)"></div>
            <div class="popup-body">
                <span class="popup-badge">🌴 Selamat Datang!</span>
                <h2>Siap Menjelajahi <span class="gradient-text">Indonesia?</span></h2>
                <p>Temukan destinasi eksotis, pengalaman budaya, dan petualangan alam terbaik bersama TravelIndo.</p>
                <a href="#aboutus" class="btn-primary popup-cta" id="welcomeStart">Mulai Jelajahi <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- ===== PROMO POPUP =====
         Fungsi: Popup promosi/flash sale yang muncul setelah 10 detik
         - Menampilkan diskon hingga 50% dengan hitungan mundur waktu (countdown)
         - Countdown menghitung mundur sampai tengah malam hari ini
         - Hanya muncul 1x per sesi browser
         - Tombol "Booking Sekarang" mengarahkan ke halaman booking.html
    -->
    <div id="promoPopup" class="popup-overlay">
        <div class="popup-content popup-promo">
            <button class="popup-close" id="promoClose">&times;</button>
            <div class="promo-icon"><i class="fas fa-fire"></i></div>
            <span class="promo-label">FLASH SALE!</span>
            <h2>Diskon Hingga <span class="gradient-text">50%</span></h2>
            <p>Pesan paket wisata sekarang dan dapatkan potongan harga spesial! Penawaran terbatas.</p>
            <div class="countdown-wrap">
                <div class="countdown-item"><span id="cdHours">23</span><small>Jam</small></div>
                <div class="countdown-sep">:</div>
                <div class="countdown-item"><span id="cdMinutes">59</span><small>Menit</small></div>
                <div class="countdown-sep">:</div>
                <div class="countdown-item"><span id="cdSeconds">59</span><small>Detik</small></div>
            </div>
            <a href="booking.html" class="btn-primary popup-cta">Booking Sekarang <i class="fas fa-bolt"></i></a>
        </div>
    </div>

    <!-- ===== GALLERY LIGHTBOX MODAL =====
         Fungsi: Modal untuk menampilkan foto galeri dalam ukuran besar (fullscreen)
         - Memiliki navigasi prev/next untuk berpindah antar foto
         - Menampilkan counter (misal: 1/8) di bagian bawah
         - Bisa ditutup dengan klik X, klik di luar gambar, atau tekan Escape
         - Mendukung navigasi keyboard (Arrow Left/Right)
    -->
    <div id="galleryLightbox" class="popup-overlay lightbox-modal">
        <button class="popup-close lightbox-close" id="lbClose">&times;</button>
        <button class="lb-nav lb-prev" id="lbPrev"><i class="fas fa-chevron-left"></i></button>
        <img id="lbImage" src="" alt="Gallery">
        <button class="lb-nav lb-next" id="lbNext"><i class="fas fa-chevron-right"></i></button>
        <div class="lb-counter"><span id="lbCurrent">1</span> / <span id="lbTotal">8</span></div>
    </div>

    <!-- ===== NAVBAR =====
         Fungsi: Menu navigasi utama di bagian atas halaman (fixed/tetap saat scroll)
         - Logo TravelIndo di sebelah kiri (klik untuk kembali ke home)
         - Link navigasi: Home, About, Services, Gallery, Team, Blog, Booking
         - Tombol hamburger (3 garis) muncul di layar kecil/mobile
         - Saat di-scroll ke bawah, navbar berubah jadi putih transparan (glassmorphism)
    -->
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo">
                <a href="travel.html" class="logo-link">
                    <i class="fas fa-paper-plane logo-icon"></i>
                    <span class="logo-text">Travel<span class="logo-accent">Indo</span></span>
                </a>
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="travel.html" class="active-link">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="gallery.html">Gallery</a></li>
                <li><a href="destinasi.html">Destinasi</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="profile.html"><i class="fas fa-user-circle"></i> Profil</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </nav>

    <!-- ===== HERO / HEADER =====
         Fungsi: Banner utama halaman dengan video background Indonesia
         - Video autoplay dari file assets/videos/video-indonesia.mp4 sebagai background
         - Overlay gelap semi-transparan agar teks terlihat jelas
         - Floating decorations: ikon pesawat, bintang, gunung, pantai melayang
         - Judul besar "Discover The Magic of Indonesia"
         - 3 tombol CTA: Mulai Jelajahi, Lihat Galeri, Booking Sekarang
         - Statistik angka: 500+ Destinasi, 12K+ Wisatawan, 4.9★ Rating (animasi counter)
         - Scroll indicator (animasi mouse scroll) di bagian bawah
    -->
    <header id="home">
        <!-- Overlay transparan untuk menggelapkan video, penjelasan ada di assets/css/travel.css -->
        <div class="overlay"></div> 
        
        <!-- Video Background. 
             autoplay = langsung main otomatis 
             muted = wajib untuk autoplay di browser modern (tanpa suara)
             loop = diulang terus menerus
             playsinline = menjaga video tetap jalan di tempat di HP (iOS/iPhone) tidak layar penuh -->
        <video autoplay muted loop playsinline>
            <source src="assets/videos/video-indonesia.mp4" type="video/mp4">
        </video>
        
        <!-- Floating Decorations: Ikon-ikon dekorasi yang akan dibuat bergerak parallax saat disekrol -->
        <div class="hero-float hero-float-1"><i class="fas fa-plane"></i></div>
        <div class="hero-float hero-float-2"><i class="fas fa-star"></i></div>
        <div class="hero-float hero-float-3"><i class="fas fa-mountain"></i></div>
        <div class="hero-float hero-float-4"><i class="fas fa-umbrella-beach"></i></div>
        <div class="hero-content">
            <span class="hero-badge reveal">Jelajahi Keindahan Indonesia</span>
            <h1 class="hero-title reveal shimmer-text">Discover The Magic<br>of <span class="gradient-text">Indonesia</span></h1>
            <p class="hero-desc reveal" id="heroTyping">Wisata eksotis tropis dengan flora &amp; fauna yang menakjubkan.<br>Biarkan petualangan dimulai dari sini.</p>
            <div class="hero-buttons reveal">
                <a href="about.html" class="btn-primary btn-ripple">Mulai Jelajahi <i class="fas fa-arrow-right"></i></a>
                <a href="gallery.html" class="btn-ghost btn-ripple">Lihat Galeri</a>
                <a href="booking.html" class="btn-ghost btn-ripple"><i class="fas fa-calendar-check"></i> Booking Sekarang</a>
            </div>
            <div class="hero-stats reveal">
                <div class="stat">
                    <span class="stat-num counter" data-target="500" data-suffix="+">0</span>
                    <span class="stat-label">Destinasi</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-num counter" data-target="12000" data-suffix="+" data-display="12K+">0</span>
                    <span class="stat-label">Wisatawan</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-num counter" data-target="49" data-suffix="★" data-decimal="true">0</span>
                    <span class="stat-label">Rating</span>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <span></span>
        </div>
    </header>

    <!-- ===== ABOUT US =====
         Fungsi: Bagian tentang perusahaan TravelIndo
         - Section header: judul "Mengapa Memilih TravelIndo?"
         - Teks deskripsi tentang perusahaan dan pengalaman 10+ tahun
         - Grid gambar (4 foto destinasi) di sebelah kanan teks
         - 2 tombol CTA: "Selengkapnya" (ke about.html) dan "Layanan Kami" (ke services.html)
    -->
    <section id="aboutus">
        <div class="container">
            <div class="section-header reveal-scale">
                <span class="section-tag">Tentang Kami</span>
                <h2>Mengapa Memilih <span class="gradient-text">TravelIndo?</span></h2>
                <p class="section-desc">Kami hadir untuk memastikan setiap perjalanan Anda menjadi kenangan tak terlupakan. Dengan pengalaman lebih dari 10 tahun, kami memahami apa yang Anda butuhkan.</p>
            </div>
            <div class="about-grid">
                <div class="about-text reveal-left">
                    <p>TravelIndo adalah platform perjalanan wisata terpercaya yang menghadirkan pengalaman eksklusif ke berbagai destinasi eksotis Indonesia. Dari keindahan alam Bali hingga keajaiban budaya Yogyakarta, kami siap menemani setiap langkah petualangan Anda.</p>
                    <p>Dengan tim profesional dan dedikasi tinggi, kami memastikan kenyamanan, keamanan, dan kepuasan Anda sebagai prioritas utama dalam setiap perjalanan.</p>
                    <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:.5rem">
                        <a href="about.html" class="btn-primary btn-ripple">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                        <a href="services.html" class="btn-primary btn-ripple" style="background:var(--gradient-cool)">Layanan Kami <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="about-image-grid reveal-right">
                    <div class="about-img-card" style="background-image: url(https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg)"></div>
                    <div class="about-img-card tall" style="background-image: url(https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg)"></div>
                    <div class="about-img-card" style="background-image: url(https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Komodo_Island_north_aerial.jpg/960px-Komodo_Island_north_aerial.jpg)"></div>
                    <div class="about-img-card" style="background-image: url(https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg)"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SERVICES =====
         Fungsi: Bagian layanan yang ditawarkan TravelIndo (background gelap)
         - 3 kartu layanan dengan ikon gambar:
           1. "Di Setiap Keadaan" — siap di segala cuaca dan kondisi
           2. "Profesional Kelompok" — tim profesional berpengalaman (kartu featured/unggulan)
           3. "Menentukan Arah" — panduan navigasi dan peta interaktif
         - Setiap kartu memiliki efek 3D tilt saat dihover (class tilt-card)
         - Link "Pelajari" di setiap kartu mengarah ke services.html
    -->
    <section id="support" class="section-dark">
        <div class="container">
            <div class="section-header reveal-scale">
                <span class="section-tag">Layanan</span>
                <h2>Kami Siap Membantu <span class="gradient-text">Anda</span></h2>
                <p class="section-desc">Nikmati layanan terbaik kami yang dirancang khusus untuk kenyamanan perjalanan Anda.</p>
            </div>
            <div class="services-grid">
                <div class="service-card reveal-left tilt-card">
                    <div class="service-icon-wrap">
                        <img src="assets/images/matahari.png" alt="Di Setiap Keadaan" class="service-icon-img">
                    </div>
                    <h3>Di Setiap Keadaan</h3>
                    <p>Kami selalu siap mendampingi perjalanan Anda dalam segala cuaca dan kondisi, memastikan keamanan dan kenyamanan Anda.</p>
                    <a href="services.html" class="service-link">Pelajari <i class="fas fa-chevron-right"></i></a>
                </div>
                <div class="service-card reveal-scale featured tilt-card">
                    <div class="service-icon-wrap">
                        <img src="assets/images/tas.png" alt="Profesional Kelompok" class="service-icon-img">
                    </div>
                    <h3>Profesional Kelompok</h3>
                    <p>Tim kami terdiri dari para profesional berpengalaman yang siap memandu Anda ke destinasi impian dengan pelayanan terbaik.</p>
                    <a href="services.html" class="service-link">Pelajari <i class="fas fa-chevron-right"></i></a>
                </div>
                <div class="service-card reveal-right tilt-card">
                    <div class="service-icon-wrap">
                        <img src="assets/images/kompas.png" alt="Menentukan Arah" class="service-icon-img">
                    </div>
                    <h3>Menentukan Arah</h3>
                    <p>Dengan panduan navigasi akurat dan peta interaktif, kami membantu Anda menemukan rute terbaik ke setiap destinasi.</p>
                    <a href="services.html" class="service-link">Pelajari <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== GALLERY =====
         Fungsi: Grid foto-foto destinasi wisata Indonesia
         - 8 foto (assets/images/foto1.jpg - assets/images/foto8.jpg) ditampilkan dalam layout masonry
         - Beberapa item memiliki class "tall" (2 baris) atau "wide" (2 kolom)
         - Saat dihover, foto di-zoom dan muncul overlay dengan teks "Explore"
         - Klik foto membuka lightbox modal untuk melihat foto ukuran besar
         - Menggunakan lazy loading (loading="lazy") agar halaman lebih cepat
    -->
    <section id="gallery">
        <div class="container">
            <div class="section-header reveal-scale">
                <span class="section-tag">Galeri</span>
                <h2>Keindahan <span class="gradient-text">Nusantara</span></h2>
                <p class="section-desc">Sepenggal keindahan dari berbagai penjuru Indonesia yang menanti untuk Anda jelajahi.</p>
            </div>
        </div>
        <div class="gallery-masonry reveal">
            <div class="gallery-item"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg" alt="Destinasi 1" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
            <div class="gallery-item tall"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg" alt="Destinasi 2" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
            <div class="gallery-item"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Komodo_Island_north_aerial.jpg/960px-Komodo_Island_north_aerial.jpg" alt="Destinasi 3" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
            <div class="gallery-item"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg" alt="Destinasi 4" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
            <div class="gallery-item wide"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Destinasi 5" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
            <div class="gallery-item"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d9/Wakatobi_beach_2006.jpg/960px-Wakatobi_beach_2006.jpg" alt="Destinasi 6" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
            <div class="gallery-item"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/bd/Camping_above_the_clouds_at_Rinjani.jpg/960px-Camping_above_the_clouds_at_Rinjani.jpg" alt="Destinasi 7" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
            <div class="gallery-item"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg" alt="Destinasi 8" loading="lazy"><div class="gallery-overlay"><span>Explore</span></div></div>
        </div>
    </section>

    <!-- ===== QUOTE / PARALLAX =====
         Fungsi: Bagian kutipan inspiratif dengan efek parallax (background fixed)
         - Background menggunakan foto Bromo (assets/images/background-assets/images/bromo.jpg) yang tetap saat di-scroll
         - Overlay gradient gelap agar teks kutipan terlihat jelas
         - Ikon kutipan dan teks quote tentang Jogja
    -->
    <section class="quote-section">
        <div class="quote-overlay"></div>
        <div class="container">
            <div class="quote-content reveal">
                <i class="fas fa-quote-left quote-icon"></i>
                <blockquote>Jogja terbuat dari rindu, wisata, dan kebudayaannya yang tak pernah padam.</blockquote>
                <cite>— TravelIndo</cite>
            </div>
        </div>
    </section>

    <!-- ===== TEAM =====
         Fungsi: Menampilkan profil anggota tim TravelIndo
         - 3 kartu tim: John Doe, John Brown, Michaell
         - Setiap kartu memiliki foto, nama, asal negara, dan jabatan
         - Saat dihover, muncul overlay dengan link sosial media (Instagram, LinkedIn)
         - Kartu memiliki efek naik (translateY) saat dihover
    -->
    <section id="team">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Tim Kami</span>
                <h2>Orang-orang di Balik <span class="gradient-text">TravelIndo</span></h2>
                <p class="section-desc">Bertemu dengan tim profesional kami yang berdedikasi untuk membuat perjalanan Anda sempurna.</p>
            </div>
            <div class="team-grid">
                <div class="team-card reveal">
                    <div class="team-img-wrap">
                        <img src="assets/images/team1.png" alt="John Doe">
                        <div class="team-socials">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="team-info">
                        <h4>John Doe</h4>
                        <span class="team-role"><i class="fas fa-map-marker-alt"></i> Indonesia</span>
                        <p>Travel Expert & Guide</p>
                    </div>
                </div>
                <div class="team-card reveal">
                    <div class="team-img-wrap">
                        <img src="assets/images/team2.png" alt="John Brown">
                        <div class="team-socials">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="team-info">
                        <h4>John Brown</h4>
                        <span class="team-role"><i class="fas fa-map-marker-alt"></i> France</span>
                        <p>Tour Manager</p>
                    </div>
                </div>
                <div class="team-card reveal">
                    <div class="team-img-wrap">
                        <img src="assets/images/team3.png" alt="Michaell">
                        <div class="team-socials">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="team-info">
                        <h4>Michaell</h4>
                        <span class="team-role"><i class="fas fa-map-marker-alt"></i> Spain</span>
                        <p>Cultural Specialist</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TESTIMONIALS =====
         Fungsi: Slider testimoni dari wisatawan yang pernah menggunakan TravelIndo
         - 4 testimoni dari: Andi Prasetyo, Sarah Chen, Michael Torres, Dewi Lestari
         - Menggunakan slider horizontal otomatis (autoplay setiap 4.5 detik)
         - Navigasi: tombol prev/next dan dots indicator
         - Setiap card menampilkan: rating bintang, teks testimoni, foto & nama pengirim
    -->
    <section id="testimonials" class="section-dark">
        <div class="container">
            <div class="section-header reveal-scale">
                <span class="section-tag">Testimoni</span>
                <h2>Apa Kata <span class="gradient-text">Mereka?</span></h2>
                <p class="section-desc">Pengalaman nyata dari para traveler yang telah menjelajahi Indonesia bersama kami.</p>
            </div>
            <div class="testimonial-slider reveal">
                <div class="testimonial-track" id="testimonialTrack">
                    <div class="testimonial-card">
                        <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testi-text">"Pengalaman luar biasa! TravelIndo membantu kami merencanakan trip ke Raja Ampat dengan sempurna. Pemandu sangat ramah dan profesional."</p>
                        <div class="testi-author">
                            <img src="assets/images/team1.png" alt="Andi Prasetyo">
                            <div><strong>Andi Prasetyo</strong><span>Jakarta, Indonesia</span></div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testi-text">"Sudah 3 kali pakai TravelIndo dan selalu puas! Trip ke Bromo kemarin benar-benar tak terlupakan. Highly recommended!"</p>
                        <div class="testi-author">
                            <img src="assets/images/team2.png" alt="Sarah Chen">
                            <div><strong>Sarah Chen</strong><span>Singapore</span></div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i></div>
                        <p class="testi-text">"Yogyakarta trip was magical! The cultural experiences and friendly guides made our family vacation truly special. Thank you TravelIndo!"</p>
                        <div class="testi-author">
                            <img src="assets/images/team3.png" alt="Michael Torres">
                            <div><strong>Michael Torres</strong><span>Madrid, Spain</span></div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testi-text">"Bali bersama TravelIndo adalah pengalaman terbaik! Snorkeling, temple tour, sunset dinner — semua tertata rapi dan tanpa ribet."</p>
                        <div class="testi-author">
                            <img src="assets/images/team4.png" alt="Dewi Lestari">
                            <div><strong>Dewi Lestari</strong><span>Bandung, Indonesia</span></div>
                        </div>
                    </div>
                </div>
                <div class="testi-dots" id="testiDots"></div>
                <div class="testi-nav">
                    <button class="testi-btn" id="testiPrev"><i class="fas fa-chevron-left"></i></button>
                    <button class="testi-btn" id="testiNext"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== BLOG =====
         Fungsi: Menampilkan 3 artikel blog terbaru dari TravelIndo
         - Artikel 1: Gunung Bromo (kategori Alam) → link ke blog-bromo.html
         - Artikel 2: Pesona Yogyakarta (kategori Budaya) → link ke blog-jogja.html
         - Artikel 3: 10 Pantai Tersembunyi (kategori Wisata) → link ke blog-pantai.html
         - Setiap kartu blog memiliki: gambar, label kategori, tanggal, estimasi baca, judul, deskripsi
    -->
    <section id="blog" class="section-light">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Blog</span>
                <h2>Artikel <span class="gradient-text">Terbaru</span></h2>
                <p class="section-desc">Tips, cerita perjalanan, dan panduan wisata terbaru langsung dari para ahli kami.</p>
            </div>
            <div class="blog-grid">
                <article class="blog-card reveal">
                    <div class="blog-img" style="background-image: url(https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg)">
                        <span class="blog-cat">Alam</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Februari 2025</span>
                            <span><i class="fas fa-clock"></i> 5 menit baca</span>
                        </div>
                        <h3><a href="blog-bromo.html">Kondisi Terkini Gunung Bromo yang Memukau</a></h3>
                        <p>Gunung Bromo terus memukau ribuan wisatawan dengan hamparan lautan pasir dan panorama matahari terbit yang dramatis di atas kaldera raksasanya.</p>
                        <a href="blog-bromo.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card reveal">
                    <div class="blog-img" style="background-image: url(https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg)">
                        <span class="blog-cat">Budaya</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Januari 2025</span>
                            <span><i class="fas fa-clock"></i> 7 menit baca</span>
                        </div>
                        <h3><a href="blog-jogja.html">Pesona Yogyakarta: Kota Budaya yang Tak Lekang</a></h3>
                        <p>Yogyakarta menyimpan kekayaan budaya yang tak ternilai — dari kemegahan Keraton, batik khas, hingga pertunjukan seni yang terus hidup lintas generasi.</p>
                        <a href="blog-jogja.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card reveal">
                    <div class="blog-img" style="background-image: url(https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/Kuta_Beach_%286924448550%29.jpg/960px-Kuta_Beach_%286924448550%29.jpg)">
                        <span class="blog-cat">Wisata</span>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Desember 2024</span>
                            <span><i class="fas fa-clock"></i> 6 menit baca</span>
                        </div>
                        <h3><a href="blog-pantai.html">10 Pantai Tersembunyi di Indonesia Wajib Dikunjungi</a></h3>
                        <p>Indonesia menyembunyikan ratusan pantai perawan yang belum banyak diketahui. Temukan surga tersembunyi dengan pasir putih, air jernih, dan ketenangan yang sesungguhnya.</p>
                        <a href="blog-pantai.html" class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ===== CONTACT FORM =====
         Fungsi: Formulir kontak dan informasi kontak perusahaan
         - Panel kiri (contact-info): Alamat, Telepon, Email, Jam Kerja, dan link sosial media
         - Panel kanan (contact-form): Formulir berisi:
           * Nama Lengkap (wajib), Email (wajib), No. Telepon, Destinasi Pilihan (wajib)
           * Tanggal Keberangkatan, Pesan/Permintaan Khusus (wajib)
         - Form dikirim via AJAX ke travel.php (method POST)
         - Hidden input form_type="contact" untuk membedakan tipe formulir di server
         - Validasi client-side di assets/js/travel.js sebelum dikirim
    -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Hubungi Kami</span>
                <h2>Rencanakan <span class="gradient-text">Perjalanan Anda</span></h2>
                <p class="section-desc">Isi formulir di bawah dan tim kami akan segera menghubungi Anda untuk merencanakan perjalanan impian.</p>
            </div>
            <div class="contact-wrapper reveal">
                <div class="contact-info">
                    <h3>Informasi Kontak</h3>
                    <ul class="contact-detail-list">
                        <li>
                            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <strong>Alamat</strong>
                                <span>Jl. Sudirman No. 1, Jakarta Pusat</span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <strong>Telepon</strong>
                                <span>+62 812-3456-7890</span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <strong>Email</strong>
                                <span>hello@travelindo.id</span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-clock"></i></div>
                            <div>
                                <strong>Jam Kerja</strong>
                                <span>Senin–Jumat, 09.00–17.00 WIB</span>
                            </div>
                        </li>
                    </ul>
                    <div class="social-links" style="margin-top:2rem">
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="contact-form-wrap">
                    <!-- Form ini dikirim ke travel.php -->
                    <form id="contactForm" action="travel.php" method="POST" class="contact-form" novalidate>
                        <input type="hidden" name="form_type" value="contact">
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
                                <label for="telepon">Nomor Telepon</label>
                                <input type="tel" id="telepon" name="telepon" placeholder="+62 812-xxxx-xxxx">
                            </div>
                            <div class="form-group">
                                <label for="destinasi">Destinasi Pilihan <span class="req">*</span></label>
                                <select id="destinasi" name="destinasi" required>
                                    <option value="" disabled selected>Pilih destinasi...</option>
                                    <option value="Bali">Bali</option>
                                    <option value="Yogyakarta">Yogyakarta</option>
                                    <option value="Bromo">Gunung Bromo</option>
                                    <option value="Komodo">Pulau Komodo</option>
                                    <option value="Raja Ampat">Raja Ampat</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal Keberangkatan</label>
                            <input type="date" id="tanggal" name="tanggal">
                        </div>
                        <div class="form-group">
                            <label for="pesan">Pesan / Permintaan Khusus <span class="req">*</span></label>
                            <textarea id="pesan" name="pesan" rows="4" placeholder="Ceritakan rencana perjalanan Anda..." required></textarea>
                        </div>
                        <!-- Tombol Submit. type="submit" akan mengirimkan data di dalam form ini ke form 'action' (travel.php)
                             Di javascript, kita mencegat tombol ini (e.preventDefault()) agar bisa menggunakan AJAX agar tidak me-refresh halaman -->
                        <button type="submit" class="btn-submit" id="submitBtn">
                            <span>Kirim Pesan</span> <i class="fas fa-paper-plane"></i>
                        </button>
                        
                        <!-- Area kosongan untuk menampilkan pesan error/sukses dari response Server/Javascript nantinya -->
                        <div id="formMsg" class="form-message" style="display:none"></div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER (Tag Semantik) =====
         Fungsi: Bagian bawah halaman; secara standar semantic web diletakkan di dalam tag <footer> 
         - Footer brand: Logo, deskripsi singkat, dan link sosial media
         - Kolom Destinasi dan Perusahaan
    -->
    <footer>
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-brand">
                        <a href="#home" class="logo-link">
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
                        <h5>Destinasi</h5>
                        <ul>
                            <li><a href="#gallery" data-page="gallery">Bali</a></li>
                            <li><a href="#gallery" data-page="gallery">Yogyakarta</a></li>
                            <li><a href="#gallery" data-page="gallery">Bromo</a></li>
                            <li><a href="#gallery" data-page="gallery">Komodo</a></li>
                            <li><a href="#gallery" data-page="gallery">Raja Ampat</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h5>Perusahaan</h5>
                        <ul>
                            <li><a href="#aboutus" data-page="aboutus">Tentang Kami</a></li>
                            <li><a href="#team" data-page="team">Tim Kami</a></li>
                            <li><a href="#blog" data-page="blog">Blog</a></li>
                            <li><a href="#contact" data-page="contact">Karir</a></li>
                            <li><a href="#contact" data-page="contact">Press Kit</a></li>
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

    <!-- Tombol Back to Top: Muncul saat scroll > 400px, klik untuk kembali ke atas -->
    <a href="#home" class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </a>

    <!-- ===== FLOATING WHATSAPP =====
         Fungsi: Tombol WhatsApp melayang di pojok kiri bawah
         - Muncul setelah scroll > 300px
         - Klik untuk langsung chat ke nomor WhatsApp TravelIndo
         - Ada tooltip "Chat Kami!" saat dihover
         - Animasi pulse (berdenyut) hijau untuk menarik perhatian
    -->
    <a href="https://wa.me/6281234567890?text=Halo%20TravelIndo!" target="_blank" class="fab-whatsapp" id="fabWA" aria-label="Chat WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="fab-tooltip">Chat Kami!</span>
    </a>

    <!-- SCRIPT: jQuery library (wajib dimuat sebelum assets/js/travel.js) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- SCRIPT: assets/js/travel.js — File JavaScript utama khusus halaman home (berisi semua interaktivitas) -->
    <script src="assets/js/travel.js"></script>
</body>
</html>