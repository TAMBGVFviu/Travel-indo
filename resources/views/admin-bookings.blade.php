<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bookings — TravelIndo</title>
    <meta name="description" content="Halaman admin untuk melihat semua data booking dan transaksi TravelIndo.">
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

        .admin-section { padding: 4rem 0 6rem; }

        /* Stats Cards */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.25rem; margin-bottom:2.5rem; }
        .stat-card { background:var(--white); border-radius:var(--radius-lg); padding:1.5rem; box-shadow:var(--shadow-sm); border:1px solid var(--border); display:flex; align-items:center; gap:1rem; transition:var(--transition); }
        .stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); }
        .stat-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
        .stat-icon.blue { background:rgba(59,130,246,.12); color:#2563eb; }
        .stat-icon.green { background:rgba(16,185,129,.12); color:#059669; }
        .stat-icon.orange { background:rgba(245,158,11,.12); color:#d97706; }
        .stat-icon.purple { background:rgba(139,92,246,.12); color:#7c3aed; }
        .stat-info h4 { font-size:1.5rem; font-weight:800; color:var(--text-dark); margin-bottom:.15rem; }
        .stat-info span { font-size:.82rem; color:var(--text-muted); }

        /* Controls */
        .controls-bar { display:flex; gap:1rem; margin-bottom:2rem; flex-wrap:wrap; align-items:center; }
        .search-box { display:flex; align-items:center; background:var(--white); border:1.5px solid var(--border); border-radius:var(--radius-full); padding:.5rem 1.2rem; flex:1; min-width:220px; max-width:400px; transition:var(--transition); }
        .search-box:focus-within { border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,107,53,.12); }
        .search-box i { color:var(--text-light); margin-right:.6rem; }
        .search-box input { border:none; outline:none; background:transparent; font-family:var(--font-body); font-size:.9rem; width:100%; color:var(--text-dark); }
        .filter-pills { display:flex; gap:.4rem; flex-wrap:wrap; }
        .filter-pill { padding:.4rem 1rem; border:1.5px solid var(--border); border-radius:var(--radius-full); background:var(--white); font-family:var(--font-body); font-size:.8rem; font-weight:600; color:var(--text-muted); cursor:pointer; transition:var(--transition); }
        .filter-pill:hover { border-color:var(--primary); color:var(--primary); }
        .filter-pill.active { background:var(--gradient); border-color:var(--primary); color:var(--white); }
        .booking-count { font-size:.88rem; color:var(--text-muted); margin-left:auto; }

        /* Table */
        .table-wrap { background:var(--white); border-radius:var(--radius-lg); box-shadow:var(--shadow-md); border:1px solid var(--border); overflow:hidden; }
        .table-scroll { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; min-width:900px; }
        thead { background:var(--bg-dark); }
        thead th { padding:.9rem 1rem; text-align:left; font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:rgba(255,255,255,.80); white-space:nowrap; }
        tbody tr { border-bottom:1px solid var(--border); transition:background .2s; }
        tbody tr:hover { background:rgba(255,107,53,.03); }
        tbody td { padding:.85rem 1rem; font-size:.88rem; color:var(--text-dark); vertical-align:middle; }
        .td-name { font-weight:600; }
        .td-code { font-family:monospace; font-size:.82rem; font-weight:700; color:var(--primary); }
        .td-amount { font-weight:700; }

        /* Badges */
        .badge { display:inline-block; padding:.2rem .6rem; border-radius:var(--radius-full); font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.03em; }
        .badge-pending { background:rgba(245,158,11,.12); color:#d97706; }
        .badge-confirmed { background:rgba(59,130,246,.12); color:#2563eb; }
        .badge-paid { background:rgba(16,185,129,.12); color:#059669; }
        .badge-completed { background:rgba(139,92,246,.12); color:#7c3aed; }
        .badge-cancelled { background:rgba(239,68,68,.10); color:#dc2626; }
        .badge-unpaid { background:rgba(245,158,11,.12); color:#d97706; }
        .badge-dp_paid { background:rgba(59,130,246,.12); color:#2563eb; }
        .badge-fully_paid { background:rgba(16,185,129,.12); color:#059669; }
        .badge-refunded { background:rgba(239,68,68,.10); color:#dc2626; }

        .empty-state { text-align:center; padding:4rem 2rem; }
        .empty-state i { font-size:3rem; color:var(--border); margin-bottom:1rem; }
        .empty-state h4 { font-size:1.1rem; color:var(--text-muted); margin-bottom:.5rem; }
        .empty-state p { font-size:.88rem; color:var(--text-light); }

        .loading-spinner { text-align:center; padding:3rem; }
        .loading-spinner i { font-size:2rem; color:var(--primary); animation:spin 1s linear infinite; }
        @keyframes spin { to { transform:rotate(360deg); } }

        @media(max-width:991px) { .stats-grid { grid-template-columns:repeat(2,1fr); } }
        @media(max-width:600px) { .stats-grid { grid-template-columns:1fr; } .controls-bar { flex-direction:column; } .search-box { max-width:none; } .booking-count { margin-left:0; } }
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
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container"><div class="page-hero-content">
            <nav class="breadcrumb">
                <a href="travel.html">Home</a><span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Admin Bookings</span>
            </nav>
            <h1>Data <span class="gradient-text">Booking & Transaksi</span></h1>
            <p>Lihat semua orang yang sudah booking beserta detail transaksi pembayaran mereka.</p>
        </div></div>
    </section>

    <section class="admin-section">
        <div class="container">
            <!-- Stats -->
            <div class="stats-grid reveal">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
                    <div class="stat-info"><h4 id="statTotal">0</h4><span>Total Booking</span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                    <div class="stat-info"><h4 id="statPending">0</h4><span>Menunggu</span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info"><h4 id="statPaid">0</h4><span>Sudah Bayar</span></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-coins"></i></div>
                    <div class="stat-info"><h4 id="statRevenue">Rp 0</h4><span>Total Revenue</span></div>
                </div>
            </div>

            <!-- Controls -->
            <div class="controls-bar reveal">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari nama, kode, email, destinasi...">
                </div>
                <div class="filter-pills">
                    <button class="filter-pill active" data-status="all">Semua</button>
                    <button class="filter-pill" data-status="pending">Pending</button>
                    <button class="filter-pill" data-status="confirmed">Confirmed</button>
                    <button class="filter-pill" data-status="paid">Paid</button>
                    <button class="filter-pill" data-status="completed">Completed</button>
                    <button class="filter-pill" data-status="cancelled">Cancelled</button>
                </div>
                <span class="booking-count" id="bookingCount">Menampilkan <strong>0</strong> booking</span>
            </div>

            <!-- Table -->
            <div class="table-wrap reveal">
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Nama</th>
                                <th>Email / Telepon</th>
                                <th>Paket</th>
                                <th>Destinasi</th>
                                <th>Tanggal</th>
                                <th>Peserta</th>
                                <th>Status</th>
                                <th>Kode Transaksi</th>
                                <th>Total Harga</th>
                                <th>DP 30%</th>
                                <th>Metode Bayar</th>
                                <th>Status Bayar</th>
                            </tr>
                        </thead>
                        <tbody id="bookingTableBody">
                            <tr><td colspan="13"><div class="loading-spinner"><i class="fas fa-spinner"></i><p>Memuat data...</p></div></td></tr>
                        </tbody>
                    </table>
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
        let allBookings = [];

        // Harga paket untuk demo data
        const paketPrices = {
            'Paket Hemat': 2500000, 'Paket Standar': 4500000,
            'Paket Premium': 7500000, 'Paket Luxury': 12000000,
            'Paket Grup': 3500000, 'Paket Custom': 0
        };

        function formatRp(n) {
            return 'Rp ' + Number(n).toLocaleString('id-ID');
        }

        function formatDate(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        }

        const methodLabels = {
            'transfer_bank': '🏦 Transfer', 'ewallet': '📱 E-Wallet',
            'credit_card': '💳 Kartu Kredit', 'cash': '💵 Cash'
        };

        const statusBadge = (status) =>
            `<span class="badge badge-${status}">${status}</span>`;

        function renderTable(data) {
            const $tbody = $('#bookingTableBody');
            if (!data.length) {
                $tbody.html(`<tr><td colspan="13"><div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4>Belum ada booking</h4>
                    <p>Data booking akan muncul di sini setelah ada yang melakukan pemesanan.</p>
                </div></td></tr>`);
                return;
            }

            let html = '';
            data.forEach(b => {
                html += `<tr>
                    <td class="td-code">${b.booking_code}</td>
                    <td class="td-name">${b.nama}</td>
                    <td><div>${b.email}</div><div style="font-size:.78rem;color:var(--text-light)">${b.telepon}</div></td>
                    <td>${b.paket}</td>
                    <td>${b.destinasi}</td>
                    <td>${formatDate(b.tanggal)}</td>
                    <td>${b.jumlah_orang || b.peserta || '-'}</td>
                    <td>${statusBadge(b.status)}</td>
                    <td class="td-code" style="font-size:.75rem">${b.transaction_code || '-'}</td>
                    <td class="td-amount">${b.amount_formatted || formatRp(b.amount || 0)}</td>
                    <td>${b.dp_amount_formatted || formatRp(b.dp_amount || 0)}</td>
                    <td>${methodLabels[b.payment_method] || b.payment_method || '-'}</td>
                    <td>${b.payment_status ? statusBadge(b.payment_status) : '-'}</td>
                </tr>`;
            });
            $tbody.html(html);
            $('#bookingCount strong').text(data.length);
        }

        function updateStats(data) {
            $('#statTotal').text(data.length);
            $('#statPending').text(data.filter(b => b.status === 'pending').length);
            $('#statPaid').text(data.filter(b => b.payment_status === 'dp_paid' || b.payment_status === 'fully_paid').length);
            const revenue = data.reduce((sum, b) => {
                if (b.payment_status === 'fully_paid') return sum + Number(b.amount || 0);
                if (b.payment_status === 'dp_paid') return sum + Number(b.dp_amount || 0);
                return sum;
            }, 0);
            $('#statRevenue').text(formatRp(revenue));
        }

        function loadBookings() {
            $.ajax({
                url: 'api_bookings.php',
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        allBookings = res.data;
                        renderTable(allBookings);
                        updateStats(allBookings);
                    }
                },
                error: function() {
                    // Demo data jika tidak ada server PHP
                    allBookings = [
                        { booking_code:'TI-DEMO0001', nama:'Rani Kusuma', email:'rani@email.com', telepon:'+62 812-1111-2222', paket:'Paket Premium', destinasi:'Bromo', tanggal:'2026-04-15', jumlah_orang:'2', status:'confirmed', transaction_code:'TRX-DEMO00001', amount:7500000, dp_amount:2250000, payment_method:'transfer_bank', payment_status:'dp_paid' },
                        { booking_code:'TI-DEMO0002', nama:'Hendra Wijaya', email:'hendra@email.com', telepon:'+62 813-3333-4444', paket:'Paket Grup', destinasi:'Bali', tanggal:'2026-05-01', jumlah_orang:'10+', status:'paid', transaction_code:'TRX-DEMO00002', amount:3500000, dp_amount:3500000, payment_method:'ewallet', payment_status:'fully_paid' },
                        { booking_code:'TI-DEMO0003', nama:'Maya Sari', email:'maya@email.com', telepon:'+62 857-5555-6666', paket:'Paket Luxury', destinasi:'Raja Ampat', tanggal:'2026-06-10', jumlah_orang:'2', status:'pending', transaction_code:'TRX-DEMO00003', amount:12000000, dp_amount:0, payment_method:'credit_card', payment_status:'unpaid' },
                        { booking_code:'TI-DEMO0004', nama:'Budi Santoso', email:'budi@email.com', telepon:'+62 878-7777-8888', paket:'Paket Hemat', destinasi:'Yogyakarta', tanggal:'2026-04-20', jumlah_orang:'3-5', status:'pending', transaction_code:'TRX-DEMO00004', amount:2500000, dp_amount:0, payment_method:'transfer_bank', payment_status:'unpaid' },
                        { booking_code:'TI-DEMO0005', nama:'Sari Dewi', email:'sari@email.com', telepon:'+62 821-9999-0000', paket:'Paket Standar', destinasi:'Komodo', tanggal:'2026-07-05', jumlah_orang:'2', status:'completed', transaction_code:'TRX-DEMO00005', amount:4500000, dp_amount:4500000, payment_method:'ewallet', payment_status:'fully_paid' },
                    ];
                    allBookings.forEach(b => {
                        b.amount_formatted = formatRp(b.amount);
                        b.dp_amount_formatted = formatRp(b.dp_amount);
                    });
                    renderTable(allBookings);
                    updateStats(allBookings);
                }
            });
        }

        // Filter pills
        $('.filter-pill').on('click', function() {
            $('.filter-pill').removeClass('active');
            $(this).addClass('active');
            const status = $(this).data('status');
            const filtered = status === 'all'
                ? allBookings
                : allBookings.filter(b => b.status === status);
            renderTable(filtered);
        });

        // Search
        let searchTimeout;
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            const q = $(this).val().toLowerCase();
            searchTimeout = setTimeout(() => {
                const filtered = allBookings.filter(b =>
                    (b.nama || '').toLowerCase().includes(q) ||
                    (b.booking_code || '').toLowerCase().includes(q) ||
                    (b.email || '').toLowerCase().includes(q) ||
                    (b.destinasi || '').toLowerCase().includes(q) ||
                    (b.transaction_code || '').toLowerCase().includes(q)
                );
                renderTable(filtered);
                // Reset filter pills
                $('.filter-pill').removeClass('active');
                $('.filter-pill[data-status="all"]').addClass('active');
            }, 300);
        });

        // Load on ready
        loadBookings();
    </script>
</body>
</html>
