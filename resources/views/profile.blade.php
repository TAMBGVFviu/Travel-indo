<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — TravelIndo</title>
    <meta name="description" content="Kelola profil, pengaturan bahasa, tema, dan preferensi perjalanan Anda di TravelIndo.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/travel.css">
    <style>
        /* ── Dark Mode Variables ── */
        [data-theme="dark"] {
            --bg-page: #0f0f1a;
            --bg-card: rgba(255,255,255,0.04);
            --bg-card-solid: #1a1a2e;
            --text-primary: #ffffff;
            --text-secondary: rgba(255,255,255,.65);
            --text-tertiary: rgba(255,255,255,.40);
            --border-color: rgba(255,255,255,.10);
            --input-bg: rgba(255,255,255,.06);
            --shadow-card: 0 10px 40px rgba(0,0,0,.30);
        }
        [data-theme="light"] {
            --bg-page: #f5f6fa;
            --bg-card: #ffffff;
            --bg-card-solid: #ffffff;
            --text-primary: #1a1a2e;
            --text-secondary: #6b7280;
            --text-tertiary: #9ca3af;
            --border-color: rgba(0,0,0,.08);
            --input-bg: #f9fafb;
            --shadow-card: 0 4px 20px rgba(0,0,0,.08);
        }

        body { background: var(--bg-page); transition: background .4s ease; }
        [data-theme="light"] #navbar { background:rgba(255,255,255,.95); backdrop-filter:blur(20px); box-shadow:0 2px 20px rgba(0,0,0,.08); }
        [data-theme="light"] .logo-text { color:var(--text-dark) !important; }
        [data-theme="light"] .nav-links li a { color:var(--text-dark); }
        [data-theme="light"] .bar { background:var(--text-dark); }

        .page-hero { background:linear-gradient(135deg,#0f0f1a 0%,#16213e 60%,#1a1a3e 100%); padding:calc(var(--nav-h) + 3rem) 0 4rem; text-align:center; position:relative; overflow:hidden; }
        .page-hero::before { content:''; position:absolute; width:600px; height:600px; background:radial-gradient(circle,rgba(255,107,53,.15) 0%,transparent 70%); top:-100px; left:50%; transform:translateX(-50%); }
        .page-hero-content { position:relative; z-index:1; }
        .page-hero h1 { font-family:var(--font-display); font-size:clamp(1.8rem,4vw,2.8rem); color:#fff; margin-bottom:.5rem; }
        .page-hero p { font-size:1rem; color:rgba(255,255,255,.55); }

        /* ── Profile Layout ── */
        .profile-section { padding:3rem 0 5rem; }
        .profile-layout { display:grid; grid-template-columns:320px 1fr; gap:2rem; align-items:start; }

        /* Sidebar */
        .profile-sidebar {
            background:var(--bg-card-solid); border-radius:var(--radius-lg);
            padding:2rem; box-shadow:var(--shadow-card); border:1px solid var(--border-color);
            position:sticky; top:calc(var(--nav-h) + 1.5rem); text-align:center;
        }
        .avatar-wrap { position:relative; display:inline-block; margin-bottom:1.25rem; }
        .avatar {
            width:100px; height:100px; border-radius:50%; border:4px solid var(--primary);
            object-fit:cover; background:linear-gradient(135deg,#ff6b35,#f7931e);
            display:flex; align-items:center; justify-content:center;
            font-size:2.5rem; font-weight:800; color:#fff;
        }
        .avatar-badge {
            position:absolute; bottom:4px; right:4px;
            width:28px; height:28px; border-radius:50%; background:var(--primary);
            display:flex; align-items:center; justify-content:center;
            color:#fff; font-size:.7rem; cursor:pointer; border:3px solid var(--bg-card-solid);
            transition:transform .3s;
        }
        .avatar-badge:hover { transform:scale(1.15); }
        .sidebar-name { font-size:1.2rem; font-weight:700; color:var(--text-primary); margin-bottom:.25rem; }
        .sidebar-email { font-size:.85rem; color:var(--text-tertiary); margin-bottom:.3rem; }
        .sidebar-joined { font-size:.75rem; color:var(--text-tertiary); margin-bottom:1.5rem; }
        .sidebar-stats { display:grid; grid-template-columns:1fr 1fr 1fr; gap:.5rem; margin-bottom:1.5rem; }
        .sb-stat { padding:.6rem .3rem; background:var(--input-bg); border-radius:var(--radius-sm); }
        .sb-stat .num { font-size:1.1rem; font-weight:800; color:var(--primary); display:block; }
        .sb-stat .lbl { font-size:.68rem; color:var(--text-tertiary); text-transform:uppercase; }

        .sidebar-nav { list-style:none; display:flex; flex-direction:column; gap:.3rem; }
        .sidebar-nav li a {
            display:flex; align-items:center; gap:.75rem; padding:.75rem 1rem;
            border-radius:var(--radius-sm); font-size:.9rem; font-weight:500;
            color:var(--text-secondary); text-decoration:none; transition:all .3s;
        }
        .sidebar-nav li a:hover { background:rgba(255,107,53,.08); color:var(--primary); }
        .sidebar-nav li a.active { background:rgba(255,107,53,.12); color:var(--primary); font-weight:600; }
        .sidebar-nav li a i { width:18px; text-align:center; }

        /* Main Content */
        .profile-main { display:flex; flex-direction:column; gap:1.5rem; }
        .profile-card {
            background:var(--bg-card-solid); border-radius:var(--radius-lg);
            padding:2rem; box-shadow:var(--shadow-card); border:1px solid var(--border-color);
        }
        .card-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; }
        .card-header h3 { font-size:1.15rem; font-weight:700; color:var(--text-primary); display:flex; align-items:center; gap:.5rem; }
        .card-header h3 i { color:var(--primary); }
        .card-header .edit-btn {
            background:none; border:1px solid var(--border-color); border-radius:var(--radius-full);
            padding:.4rem .9rem; font-size:.78rem; font-weight:600; color:var(--text-secondary);
            cursor:pointer; transition:all .3s; font-family:var(--font-body);
        }
        .card-header .edit-btn:hover { border-color:var(--primary); color:var(--primary); }

        /* Form Styles */
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
        .form-group { display:flex; flex-direction:column; gap:.35rem; }
        .form-group.full { grid-column:span 2; }
        .form-group label { font-size:.82rem; font-weight:600; color:var(--text-secondary); }
        .form-group input, .form-group select, .form-group textarea {
            padding:.75rem 1rem; border:1.5px solid var(--border-color); border-radius:var(--radius-sm);
            background:var(--input-bg); font-family:var(--font-body); font-size:.9rem;
            color:var(--text-primary); outline:none; transition:all .3s;
        }
        .form-group input:focus, .form-group select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,107,53,.12); }
        .form-group textarea { resize:vertical; min-height:80px; }
        .form-actions { display:flex; gap:.75rem; margin-top:1rem; justify-content:flex-end; }
        .btn-save {
            background:var(--gradient); color:#fff; border:none; border-radius:var(--radius-full);
            padding:.65rem 1.5rem; font-family:var(--font-body); font-size:.88rem; font-weight:600;
            cursor:pointer; transition:all .3s; box-shadow:0 4px 15px rgba(255,107,53,.25);
        }
        .btn-save:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(255,107,53,.40); }
        .btn-cancel {
            background:none; border:1.5px solid var(--border-color); border-radius:var(--radius-full);
            padding:.65rem 1.5rem; font-family:var(--font-body); font-size:.88rem; font-weight:600;
            cursor:pointer; color:var(--text-secondary); transition:all .3s;
        }
        .btn-cancel:hover { border-color:var(--primary); color:var(--primary); }

        /* ── Settings Toggles ── */
        .setting-row {
            display:flex; align-items:center; justify-content:space-between;
            padding:1rem 0; border-bottom:1px solid var(--border-color);
        }
        .setting-row:last-child { border:none; }
        .setting-info { flex:1; }
        .setting-info h4 { font-size:.95rem; font-weight:600; color:var(--text-primary); margin-bottom:.15rem; }
        .setting-info p { font-size:.82rem; color:var(--text-tertiary); }

        /* Toggle Switch */
        .toggle-switch { position:relative; width:50px; height:28px; flex-shrink:0; }
        .toggle-switch input { opacity:0; width:0; height:0; }
        .toggle-slider {
            position:absolute; inset:0; background:var(--border-color); border-radius:28px;
            cursor:pointer; transition:all .4s;
        }
        .toggle-slider::before {
            content:''; position:absolute; width:22px; height:22px; border-radius:50%;
            background:#fff; left:3px; top:3px; transition:all .4s;
            box-shadow:0 2px 5px rgba(0,0,0,.2);
        }
        .toggle-switch input:checked + .toggle-slider { background:var(--primary); }
        .toggle-switch input:checked + .toggle-slider::before { transform:translateX(22px); }

        /* Language Select */
        .lang-select {
            padding:.5rem 1rem; border:1.5px solid var(--border-color); border-radius:var(--radius-full);
            background:var(--input-bg); font-family:var(--font-body); font-size:.85rem;
            color:var(--text-primary); cursor:pointer; outline:none; min-width:160px;
            transition:all .3s; appearance:none;
            background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%236b7280' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
            background-repeat:no-repeat; background-position:right 1rem center; padding-right:2.2rem;
        }
        .lang-select:focus { border-color:var(--primary); }

        /* Theme Cards */
        .theme-options { display:flex; gap:1rem; flex-wrap:wrap; }
        .theme-card {
            flex:1; min-width:140px; padding:1.25rem; border:2px solid var(--border-color);
            border-radius:var(--radius-md); cursor:pointer; transition:all .3s;
            text-align:center;
        }
        .theme-card:hover { border-color:rgba(255,107,53,.3); }
        .theme-card.active { border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,107,53,.12); }
        .theme-card .theme-preview {
            width:60px; height:40px; border-radius:8px; margin:0 auto .75rem;
            display:flex; overflow:hidden;
        }
        .theme-card .theme-preview .tp-left { flex:1; }
        .theme-card .theme-preview .tp-right { flex:2; display:flex; flex-direction:column; gap:3px; padding:5px; }
        .theme-card .theme-preview .tp-right span { display:block; height:4px; border-radius:2px; }
        .theme-card.dark-theme .theme-preview { border:1px solid rgba(255,255,255,.15); }
        .theme-card.dark-theme .theme-preview .tp-left { background:#1a1a2e; }
        .theme-card.dark-theme .theme-preview .tp-right { background:#0f0f1a; }
        .theme-card.dark-theme .theme-preview .tp-right span { background:rgba(255,255,255,.15); }
        .theme-card.light-theme .theme-preview { border:1px solid #e5e7eb; }
        .theme-card.light-theme .theme-preview .tp-left { background:#f3f4f6; }
        .theme-card.light-theme .theme-preview .tp-right { background:#ffffff; }
        .theme-card.light-theme .theme-preview .tp-right span { background:#e5e7eb; }
        .theme-card.auto-theme .theme-preview { border:1px solid #d1d5db; }
        .theme-card.auto-theme .theme-preview .tp-left { background:linear-gradient(180deg,#1a1a2e 50%,#f3f4f6 50%); }
        .theme-card.auto-theme .theme-preview .tp-right { background:linear-gradient(180deg,#0f0f1a 50%,#fff 50%); }
        .theme-card.auto-theme .theme-preview .tp-right span { background:linear-gradient(90deg,rgba(255,255,255,.15) 50%,#e5e7eb 50%); }
        .theme-name { font-size:.85rem; font-weight:600; color:var(--text-primary); }

        /* Booking History */
        .history-item {
            display:flex; gap:1rem; padding:1rem; border-radius:var(--radius-md);
            background:var(--input-bg); border:1px solid var(--border-color);
            margin-bottom:.75rem; transition:all .3s;
        }
        .history-item:hover { border-color:rgba(255,107,53,.3); }
        .history-thumb { width:80px; height:60px; border-radius:8px; object-fit:cover; flex-shrink:0; }
        .history-info { flex:1; }
        .history-info h5 { font-size:.92rem; font-weight:600; color:var(--text-primary); margin-bottom:.15rem; }
        .history-info span { font-size:.78rem; color:var(--text-tertiary); display:block; }
        .history-status {
            font-size:.72rem; font-weight:700; padding:.25rem .6rem; border-radius:var(--radius-full);
            text-transform:uppercase; letter-spacing:.05em; align-self:flex-start;
        }
        .status-confirmed { background:rgba(16,185,129,.12); color:#10b981; }
        .status-pending { background:rgba(245,158,11,.12); color:#f59e0b; }
        .status-completed { background:rgba(59,130,246,.12); color:#3b82f6; }

        /* Toast Notification */
        .toast {
            position:fixed; bottom:2rem; right:2rem; background:var(--bg-dark);
            color:#fff; padding:1rem 1.5rem; border-radius:var(--radius-md);
            font-size:.88rem; box-shadow:var(--shadow-lg); z-index:9999;
            display:flex; align-items:center; gap:.75rem;
            transform:translateY(120px); opacity:0; transition:all .4s ease;
        }
        .toast.show { transform:translateY(0); opacity:1; }
        .toast i { color:var(--primary); }

        /* Danger Zone */
        .danger-zone { border-color:rgba(239,68,68,.20) !important; }
        .danger-zone .card-header h3 i { color:#ef4444; }
        .btn-danger {
            background:rgba(239,68,68,.10); color:#ef4444; border:1px solid rgba(239,68,68,.30);
            border-radius:var(--radius-full); padding:.6rem 1.2rem; font-family:var(--font-body);
            font-size:.85rem; font-weight:600; cursor:pointer; transition:all .3s;
        }
        .btn-danger:hover { background:rgba(239,68,68,.20); }

        /* ══════════════════════════════════════════════════
           ANIMATIONS & VISUAL ENHANCEMENTS
           ══════════════════════════════════════════════════ */

        /* ── 1. Hero Particle Field ── */
        .hero-particles { position:absolute; inset:0; overflow:hidden; pointer-events:none; z-index:0; }
        .hero-particle {
            position:absolute; border-radius:50%; opacity:0;
            animation: particleFloat linear infinite;
        }
        @keyframes particleFloat {
            0%   { transform:translateY(0) scale(0); opacity:0; }
            10%  { opacity:1; }
            90%  { opacity:.6; }
            100% { transform:translateY(-400px) scale(1); opacity:0; }
        }

        /* ── 2. Morphing Background Blobs ── */
        .hero-blob {
            position:absolute; border-radius:50%; filter:blur(80px); opacity:.18;
            animation: blobMorph 12s ease-in-out infinite alternate;
        }
        .hero-blob-1 { width:350px; height:350px; background:#ff6b35; top:-80px; left:10%; animation-delay:0s; }
        .hero-blob-2 { width:250px; height:250px; background:#00d2ff; bottom:-60px; right:15%; animation-delay:-4s; }
        .hero-blob-3 { width:200px; height:200px; background:#764ba2; top:20%; right:5%; animation-delay:-8s; }
        @keyframes blobMorph {
            0%   { border-radius:42% 58% 70% 30% / 45% 45% 55% 55%; transform:rotate(0deg) scale(1); }
            33%  { border-radius:70% 30% 46% 54% / 30% 60% 40% 70%; }
            66%  { border-radius:30% 70% 55% 45% / 55% 35% 65% 45%; }
            100% { border-radius:58% 42% 30% 70% / 55% 55% 45% 45%; transform:rotate(360deg) scale(1.15); }
        }

        /* ── 3. Hero Text Animations ── */
        .page-hero h1 {
            animation: heroTitleIn .8s cubic-bezier(.16,1,.3,1) both;
        }
        .page-hero p {
            animation: heroSubIn .8s cubic-bezier(.16,1,.3,1) .2s both;
        }
        @keyframes heroTitleIn {
            from { opacity:0; transform:translateY(30px) scale(.95); filter:blur(8px); }
            to   { opacity:1; transform:translateY(0) scale(1); filter:blur(0); }
        }
        @keyframes heroSubIn {
            from { opacity:0; transform:translateY(20px); filter:blur(4px); }
            to   { opacity:1; transform:translateY(0); filter:blur(0); }
        }

        /* ── 4. Glowing Rotating Avatar Ring ── */
        .avatar-wrap::before {
            content:''; position:absolute; inset:-6px; border-radius:50%;
            background:conic-gradient(from 0deg, #ff6b35, #f7931e, #ff6b35, #00d2ff, #764ba2, #ff6b35);
            animation: avatarSpin 4s linear infinite;
            z-index:-1; opacity:.8;
        }
        .avatar-wrap::after {
            content:''; position:absolute; inset:-6px; border-radius:50%;
            background:conic-gradient(from 0deg, #ff6b35, #f7931e, #ff6b35, #00d2ff, #764ba2, #ff6b35);
            animation: avatarSpin 4s linear infinite;
            z-index:-1; filter:blur(15px); opacity:.4;
        }
        @keyframes avatarSpin { to { transform:rotate(360deg); } }
        .avatar {
            position:relative; z-index:1;
            animation: avatarPop .6s cubic-bezier(.16,1,.3,1) .3s both;
        }
        @keyframes avatarPop {
            from { transform:scale(0) rotate(-180deg); opacity:0; }
            to   { transform:scale(1) rotate(0deg); opacity:1; }
        }

        /* ── 5. Sidebar Slide-In Stagger ── */
        .profile-sidebar {
            animation: sidebarSlide .7s cubic-bezier(.16,1,.3,1) .1s both;
        }
        @keyframes sidebarSlide {
            from { opacity:0; transform:translateX(-40px); }
            to   { opacity:1; transform:translateX(0); }
        }
        .sidebar-nav li {
            animation: navItemSlide .5s cubic-bezier(.16,1,.3,1) both;
        }
        .sidebar-nav li:nth-child(1) { animation-delay:.3s; }
        .sidebar-nav li:nth-child(2) { animation-delay:.38s; }
        .sidebar-nav li:nth-child(3) { animation-delay:.46s; }
        .sidebar-nav li:nth-child(4) { animation-delay:.54s; }
        .sidebar-nav li:nth-child(5) { animation-delay:.62s; }
        .sidebar-nav li:nth-child(6) { animation-delay:.70s; }
        @keyframes navItemSlide {
            from { opacity:0; transform:translateX(-25px); }
            to   { opacity:1; transform:translateX(0); }
        }
        .sidebar-nav li a {
            position:relative; overflow:hidden;
        }
        .sidebar-nav li a::before {
            content:''; position:absolute; left:0; top:0; width:3px; height:100%;
            background:var(--primary); transform:scaleY(0); transition:transform .3s;
            border-radius:0 3px 3px 0;
        }
        .sidebar-nav li a:hover::before,
        .sidebar-nav li a.active::before { transform:scaleY(1); }

        /* ── 6. Profile Card Entrance ── */
        .profile-card {
            animation: cardSlideUp .6s cubic-bezier(.16,1,.3,1) both;
            position:relative; overflow:hidden;
        }
        .profile-card::before {
            content:''; position:absolute; top:0; left:-100%; width:100%; height:2px;
            background:linear-gradient(90deg,transparent,var(--primary),transparent);
            animation: shimmerLine 3s ease-in-out infinite;
        }
        @keyframes cardSlideUp {
            from { opacity:0; transform:translateY(40px) scale(.97); }
            to   { opacity:1; transform:translateY(0) scale(1); }
        }
        @keyframes shimmerLine {
            0%   { left:-100%; }
            50%  { left:100%; }
            100% { left:100%; }
        }

        /* ── 7. Card Hover 3D Tilt ── */
        .profile-card { transition: transform .4s ease, box-shadow .4s ease, border-color .3s; }
        .profile-card:hover {
            box-shadow:0 20px 60px rgba(0,0,0,.15);
            border-color:rgba(255,107,53,.15);
        }

        /* ── 8. Stats Pulse on Load ── */
        .sb-stat {
            animation: statPop .5s cubic-bezier(.16,1,.3,1) both;
            transition: transform .3s, box-shadow .3s;
        }
        .sb-stat:nth-child(1) { animation-delay:.5s; }
        .sb-stat:nth-child(2) { animation-delay:.6s; }
        .sb-stat:nth-child(3) { animation-delay:.7s; }
        @keyframes statPop {
            from { opacity:0; transform:scale(.5); }
            to   { opacity:1; transform:scale(1); }
        }
        .sb-stat:hover {
            transform:translateY(-4px) scale(1.05);
            box-shadow:0 8px 20px rgba(255,107,53,.15);
        }
        .sb-stat .num {
            background:linear-gradient(135deg,#ff6b35,#f7931e);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
            background-clip:text;
        }

        /* ── 9. Button Ripple Effect ── */
        .btn-save, .btn-cancel, .btn-danger, .edit-btn {
            position:relative; overflow:hidden;
        }
        .btn-ripple-fx {
            position:absolute; border-radius:50%; background:rgba(255,255,255,.35);
            transform:scale(0); animation:rippleFx .6s ease-out forwards; pointer-events:none;
        }
        @keyframes rippleFx {
            to { transform:scale(4); opacity:0; }
        }

        /* ── 10. Theme Card Animated Border ── */
        .theme-card.active {
            position:relative;
            border-color:transparent;
            background-clip:padding-box;
        }
        .theme-card.active::after {
            content:''; position:absolute; inset:-2px; border-radius:inherit; z-index:-1;
            background:conic-gradient(from var(--angle,0deg),#ff6b35,#f7931e,#00d2ff,#764ba2,#ff6b35);
            animation:borderRotate 3s linear infinite;
        }
        @property --angle { syntax:"<angle>"; initial-value:0deg; inherits:false; }
        @keyframes borderRotate { to { --angle:360deg; } }

        /* ── 11. Toggle Switch Glow ── */
        .toggle-switch input:checked + .toggle-slider {
            box-shadow:0 0 15px rgba(255,107,53,.40);
        }
        .toggle-slider::before {
            transition:all .4s cubic-bezier(.68,-.55,.27,1.55);
        }

        /* ── 12. History Item Hover Slide ── */
        .history-item {
            transition:all .4s cubic-bezier(.16,1,.3,1);
        }
        .history-item:hover {
            transform:translateX(8px);
            box-shadow:0 8px 25px rgba(0,0,0,.1);
        }
        .history-item:hover .history-thumb {
            transform:scale(1.08);
        }
        .history-thumb { transition:transform .4s ease; }

        /* ── 13. Toast Bounce ── */
        .toast.show {
            animation: toastBounce .5s cubic-bezier(.68,-.55,.27,1.55);
        }
        @keyframes toastBounce {
            0%   { transform:translateY(120px) scale(.8); opacity:0; }
            60%  { transform:translateY(-10px) scale(1.02); opacity:1; }
            100% { transform:translateY(0) scale(1); opacity:1; }
        }

        /* ── 14. Floating Decorative Orbs ── */
        .profile-section { position:relative; overflow:hidden; }
        .decor-orb {
            position:absolute; border-radius:50%; pointer-events:none; opacity:.06;
            animation:orbFloat 20s ease-in-out infinite alternate;
        }
        .decor-orb-1 { width:300px; height:300px; background:var(--primary); top:10%; right:-100px; animation-delay:0s; }
        .decor-orb-2 { width:200px; height:200px; background:#00d2ff; bottom:20%; left:-60px; animation-delay:-7s; }
        .decor-orb-3 { width:150px; height:150px; background:#764ba2; top:50%; right:20%; animation-delay:-14s; }
        @keyframes orbFloat {
            0%   { transform:translate(0,0) scale(1); }
            50%  { transform:translate(30px,-50px) scale(1.2); }
            100% { transform:translate(-20px,30px) scale(.9); }
        }

        /* ── 15. Form Input Focus Glow ── */
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            box-shadow:0 0 0 3px rgba(255,107,53,.12), 0 4px 15px rgba(255,107,53,.08);
            transform:translateY(-1px);
        }

        /* ── 16. Color Dot Bounce ── */
        .color-dot { transition:transform .3s cubic-bezier(.68,-.55,.27,1.55) !important; }
        .color-dot:hover { transform:scale(1.3) !important; }
        .color-dot:active { transform:scale(.9) !important; }

        /* ── 17. Setting Row Hover ── */
        .setting-row {
            transition:background .3s, padding .3s;
            border-radius:var(--radius-sm); padding-left:.5rem; padding-right:.5rem;
            margin:0 -.5rem;
        }
        .setting-row:hover {
            background:rgba(255,107,53,.03);
        }

        /* ── 18. Smooth Tab Crossfade ── */
        .tab-content {
            animation: tabFadeIn .4s cubic-bezier(.16,1,.3,1);
        }
        @keyframes tabFadeIn {
            from { opacity:0; transform:translateY(15px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ── 19. Lang Select Hover ── */
        .lang-select { transition:all .3s cubic-bezier(.16,1,.3,1); }
        .lang-select:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,.1); }

        /* ── 20. Danger Zone Pulse ── */
        .danger-zone { animation: dangerPulse 3s ease-in-out infinite; }
        @keyframes dangerPulse {
            0%, 100% { border-color:rgba(239,68,68,.15); }
            50%      { border-color:rgba(239,68,68,.35); }
        }

        @media(max-width:991px) { .profile-layout { grid-template-columns:1fr; } .profile-sidebar { position:static; } }
        @media(max-width:600px) { .form-grid { grid-template-columns:1fr; } .form-group.full { grid-column:span 1; } .theme-options { flex-direction:column; } }
    </style>
</head>
<body data-theme="dark">
    <nav id="navbar">
        <div class="nav-container">
            <div class="logo"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a></div>
            <ul class="nav-links" id="navLinks">
                <li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li><li><a href="gallery.html">Gallery</a></li>
                <li><a href="destinasi.html">Destinasi</a></li><li><a href="blog.html">Blog</a></li>
                <li><a href="profile.html" class="active-link"><i class="fas fa-user-circle"></i> Profil</a></li>
                <li><a href="booking.html" class="nav-cta">Booking</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
        </div>
    </nav>

    <section class="page-hero">
        <div class="container"><div class="page-hero-content">
            <h1>Profil <span class="gradient-text">Saya</span></h1>
            <p>Kelola akun, pengaturan bahasa, tema, dan preferensi perjalanan Anda</p>
        </div></div>
    </section>

    <section class="profile-section">
        <div class="container">
            <div class="profile-layout">
                <!-- SIDEBAR -->
                <div class="profile-sidebar reveal">
                    <div class="avatar-wrap">
                        <div class="avatar" id="profileAvatar">T</div>
                        <div class="avatar-badge" title="Ganti foto"><i class="fas fa-camera"></i></div>
                    </div>
                    <div class="sidebar-name" id="profileName">Traveler</div>
                    <div class="sidebar-email" id="profileEmail">traveler@email.com</div>
                    <div class="sidebar-joined" id="profileJoined"><i class="fas fa-calendar"></i> Bergabung sejak Apr 2026</div>

                    <div class="sidebar-stats">
                        <div class="sb-stat"><span class="num" id="statTrips">3</span><span class="lbl">Trip</span></div>
                        <div class="sb-stat"><span class="num" id="statReviews">5</span><span class="lbl">Review</span></div>
                        <div class="sb-stat"><span class="num" id="statPhotos">24</span><span class="lbl">Foto</span></div>
                    </div>

                    <ul class="sidebar-nav">
                        <li><a href="#info" class="active" data-tab="info"><i class="fas fa-user"></i> Informasi Profil</a></li>
                        <li><a href="#appearance" data-tab="appearance"><i class="fas fa-palette"></i> Tampilan & Tema</a></li>
                        <li><a href="#language" data-tab="language"><i class="fas fa-globe"></i> Bahasa</a></li>
                        <li><a href="#history" data-tab="history"><i class="fas fa-history"></i> Riwayat Booking</a></li>
                        <li><a href="#notif" data-tab="notif"><i class="fas fa-bell"></i> Notifikasi</a></li>
                        <li><a href="#security" data-tab="security"><i class="fas fa-shield-alt"></i> Keamanan</a></li>
                    </ul>
                </div>

                <!-- MAIN -->
                <div class="profile-main">
                    <!-- Tab: Info Profil -->
                    <div class="profile-card tab-content" id="tab-info">
                        <div class="card-header">
                            <h3><i class="fas fa-user-edit"></i> Informasi Profil</h3>
                            <button class="edit-btn" id="editProfileBtn"><i class="fas fa-pen"></i> Edit</button>
                        </div>
                        <div class="form-grid" id="profileForm">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" id="inputNama" value="Traveler" disabled>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" id="inputEmail" value="traveler@email.com" disabled>
                            </div>
                            <div class="form-group">
                                <label>No. Telepon</label>
                                <input type="tel" id="inputTelp" value="+62 812-3456-7890" disabled>
                            </div>
                            <div class="form-group">
                                <label>Kota Asal</label>
                                <input type="text" id="inputKota" value="Jakarta" disabled>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" id="inputTgl" value="1995-06-15" disabled>
                            </div>
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select id="inputGender" disabled>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group full">
                                <label>Bio / Tentang Saya</label>
                                <textarea id="inputBio" disabled>Pecinta alam dan budaya Indonesia. Suka traveling ke destinasi off-the-beaten-path.</textarea>
                            </div>
                        </div>
                        <div class="form-actions" id="profileActions" style="display:none">
                            <button class="btn-cancel" id="cancelEditBtn">Batal</button>
                            <button class="btn-save" id="saveProfileBtn"><i class="fas fa-check"></i> Simpan</button>
                        </div>
                    </div>

                    <!-- Tab: Tampilan & Tema -->
                    <div class="profile-card tab-content" id="tab-appearance" style="display:none">
                        <div class="card-header">
                            <h3><i class="fas fa-palette"></i> Tampilan & Tema</h3>
                        </div>
                        <p style="font-size:.9rem;color:var(--text-secondary);margin-bottom:1.5rem">Sesuaikan tampilan website sesuai preferensi Anda. Pengaturan disimpan otomatis di browser.</p>

                        <h4 style="font-size:.92rem;font-weight:700;color:var(--text-primary);margin-bottom:1rem">Pilih Tema</h4>
                        <div class="theme-options" id="themeOptions">
                            <div class="theme-card dark-theme active" data-theme="dark">
                                <div class="theme-preview"><div class="tp-left"></div><div class="tp-right"><span></span><span></span><span></span></div></div>
                                <div class="theme-name">🌙 Gelap</div>
                            </div>
                            <div class="theme-card light-theme" data-theme="light">
                                <div class="theme-preview"><div class="tp-left"></div><div class="tp-right"><span></span><span></span><span></span></div></div>
                                <div class="theme-name">☀️ Terang</div>
                            </div>
                            <div class="theme-card auto-theme" data-theme="auto">
                                <div class="theme-preview"><div class="tp-left"></div><div class="tp-right"><span></span><span></span><span></span></div></div>
                                <div class="theme-name">🔄 Otomatis</div>
                            </div>
                        </div>

                        <div style="margin-top:2rem">
                            <div class="setting-row">
                                <div class="setting-info">
                                    <h4>Animasi & Efek</h4>
                                    <p>Aktifkan transisi dan animasi halus di seluruh halaman</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="toggleAnimations" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                            <div class="setting-row">
                                <div class="setting-info">
                                    <h4>Font Besar</h4>
                                    <p>Perbesar ukuran font untuk aksesibilitas yang lebih baik</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="toggleLargeFont">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                            <div class="setting-row">
                                <div class="setting-info">
                                    <h4>Warna Aksen</h4>
                                    <p>Pilih warna utama website</p>
                                </div>
                                <div style="display:flex;gap:.5rem">
                                    <div class="color-dot" data-color="#ff6b35" style="width:28px;height:28px;border-radius:50%;background:#ff6b35;cursor:pointer;border:3px solid var(--primary);transition:all .3s"></div>
                                    <div class="color-dot" data-color="#3b82f6" style="width:28px;height:28px;border-radius:50%;background:#3b82f6;cursor:pointer;border:3px solid transparent;transition:all .3s"></div>
                                    <div class="color-dot" data-color="#10b981" style="width:28px;height:28px;border-radius:50%;background:#10b981;cursor:pointer;border:3px solid transparent;transition:all .3s"></div>
                                    <div class="color-dot" data-color="#8b5cf6" style="width:28px;height:28px;border-radius:50%;background:#8b5cf6;cursor:pointer;border:3px solid transparent;transition:all .3s"></div>
                                    <div class="color-dot" data-color="#ef4444" style="width:28px;height:28px;border-radius:50%;background:#ef4444;cursor:pointer;border:3px solid transparent;transition:all .3s"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: Bahasa -->
                    <div class="profile-card tab-content" id="tab-language" style="display:none">
                        <div class="card-header">
                            <h3><i class="fas fa-globe"></i> Pengaturan Bahasa</h3>
                        </div>
                        <p style="font-size:.9rem;color:var(--text-secondary);margin-bottom:1.5rem">Pilih bahasa yang Anda inginkan untuk menampilkan konten website.</p>

                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Bahasa Utama</h4>
                                <p>Bahasa yang digunakan di seluruh website</p>
                            </div>
                            <select class="lang-select" id="langSelect">
                                <option value="id" selected>🇮🇩 Bahasa Indonesia</option>
                                <option value="en">🇬🇧 English</option>
                                <option value="ja">🇯🇵 日本語 (Japanese)</option>
                                <option value="ko">🇰🇷 한국어 (Korean)</option>
                                <option value="zh">🇨🇳 中文 (Chinese)</option>
                                <option value="ar">🇸🇦 العربية (Arabic)</option>
                                <option value="ms">🇲🇾 Bahasa Melayu</option>
                            </select>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Mata Uang</h4>
                                <p>Mata uang untuk menampilkan harga paket</p>
                            </div>
                            <select class="lang-select" id="currencySelect">
                                <option value="IDR" selected>🇮🇩 IDR — Rupiah</option>
                                <option value="USD">🇺🇸 USD — Dollar</option>
                                <option value="EUR">🇪🇺 EUR — Euro</option>
                                <option value="JPY">🇯🇵 JPY — Yen</option>
                                <option value="SGD">🇸🇬 SGD — Dollar</option>
                                <option value="MYR">🇲🇾 MYR — Ringgit</option>
                            </select>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Terjemahan Otomatis</h4>
                                <p>Otomatis terjemahkan konten blog dan deskripsi</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="toggleAutoTranslate">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Format Tanggal</h4>
                                <p>Format tanggal yang ditampilkan</p>
                            </div>
                            <select class="lang-select" id="dateFormatSelect" style="min-width:180px">
                                <option value="dd/mm/yyyy">DD/MM/YYYY (15/04/2026)</option>
                                <option value="mm/dd/yyyy">MM/DD/YYYY (04/15/2026)</option>
                                <option value="yyyy-mm-dd">YYYY-MM-DD (2026-04-15)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tab: Riwayat Booking -->
                    <div class="profile-card tab-content" id="tab-history" style="display:none">
                        <div class="card-header">
                            <h3><i class="fas fa-history"></i> Riwayat Booking</h3>
                        </div>
                        <div class="history-item">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Pura_Ulun_Danu_Bratan%2C_2022.jpg/960px-Pura_Ulun_Danu_Bratan%2C_2022.jpg" alt="Bali" class="history-thumb">
                            <div class="history-info">
                                <h5>Bali — Paket Premium</h5>
                                <span><i class="fas fa-calendar"></i> 15 Apr 2026 · 5D4N · 2 Orang</span>
                                <span><i class="fas fa-money-bill"></i> Rp 15.000.000</span>
                            </div>
                            <span class="history-status status-confirmed">Dikonfirmasi</span>
                        </div>
                        <div class="history-item">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Prambanan_Temple_Yogyakarta_Indonesia.jpg/960px-Prambanan_Temple_Yogyakarta_Indonesia.jpg" alt="Yogyakarta" class="history-thumb">
                            <div class="history-info">
                                <h5>Yogyakarta — Paket Standar</h5>
                                <span><i class="fas fa-calendar"></i> 20 Mei 2026 · 4D3N · 3 Orang</span>
                                <span><i class="fas fa-money-bill"></i> Rp 13.500.000</span>
                            </div>
                            <span class="history-status status-pending">Menunggu DP</span>
                        </div>
                        <div class="history-item">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Bromo-Semeru-Batok-Widodaren.jpg/960px-Bromo-Semeru-Batok-Widodaren.jpg" alt="Bromo" class="history-thumb">
                            <div class="history-info">
                                <h5>Gunung Bromo — Paket Hemat</h5>
                                <span><i class="fas fa-calendar"></i> 10 Jan 2026 · 3D2N · 1 Orang</span>
                                <span><i class="fas fa-money-bill"></i> Rp 2.500.000</span>
                            </div>
                            <span class="history-status status-completed">Selesai</span>
                        </div>
                    </div>

                    <!-- Tab: Notifikasi -->
                    <div class="profile-card tab-content" id="tab-notif" style="display:none">
                        <div class="card-header">
                            <h3><i class="fas fa-bell"></i> Pengaturan Notifikasi</h3>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info"><h4>Email Promo</h4><p>Terima penawaran & diskon spesial via email</p></div>
                            <label class="toggle-switch"><input type="checkbox" id="notifPromo" checked><span class="toggle-slider"></span></label>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info"><h4>Konfirmasi Booking</h4><p>Notifikasi saat booking diterima atau diubah</p></div>
                            <label class="toggle-switch"><input type="checkbox" id="notifBooking" checked><span class="toggle-slider"></span></label>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info"><h4>Pengingat Perjalanan</h4><p>Reminder H-7 dan H-1 sebelum keberangkatan</p></div>
                            <label class="toggle-switch"><input type="checkbox" id="notifReminder" checked><span class="toggle-slider"></span></label>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info"><h4>Newsletter Blog</h4><p>Terima artikel wisata terbaru setiap minggu</p></div>
                            <label class="toggle-switch"><input type="checkbox" id="notifBlog"><span class="toggle-slider"></span></label>
                        </div>
                    </div>

                    <!-- Tab: Keamanan -->
                    <div class="profile-card tab-content" id="tab-security" style="display:none">
                        <div class="card-header">
                            <h3><i class="fas fa-shield-alt"></i> Keamanan Akun</h3>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Password Lama</label>
                                <input type="password" placeholder="Masukkan password lama">
                            </div>
                            <div class="form-group">
                                <label>Password Baru</label>
                                <input type="password" placeholder="Masukkan password baru">
                            </div>
                            <div class="form-group full">
                                <label>Konfirmasi Password Baru</label>
                                <input type="password" placeholder="Ulangi password baru">
                            </div>
                        </div>
                        <div class="form-actions"><button class="btn-save"><i class="fas fa-key"></i> Ubah Password</button></div>

                        <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--border-color)">
                            <div class="setting-row">
                                <div class="setting-info"><h4>Two-Factor Auth (2FA)</h4><p>Tambahkan lapisan keamanan ekstra</p></div>
                                <label class="toggle-switch"><input type="checkbox" id="toggle2FA"><span class="toggle-slider"></span></label>
                            </div>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="profile-card danger-zone tab-content" id="tab-danger" style="display:none">
                        <div class="card-header">
                            <h3><i class="fas fa-exclamation-triangle"></i> Zona Berbahaya</h3>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info"><h4>Logout dari Semua Perangkat</h4><p>Keluar dari semua sesi yang aktif</p></div>
                            <button class="btn-danger" onclick="showToast('Berhasil logout dari semua perangkat')"><i class="fas fa-sign-out-alt"></i> Logout Semua</button>
                        </div>
                        <div class="setting-row">
                            <div class="setting-info"><h4>Hapus Akun</h4><p>Hapus akun dan semua data secara permanen</p></div>
                            <button class="btn-danger" onclick="if(confirm('Yakin ingin menghapus akun? Tindakan ini tidak bisa dibatalkan.')) showToast('Permintaan penghapusan akun dikirim')"><i class="fas fa-trash"></i> Hapus Akun</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="toast" id="toast"><i class="fas fa-check-circle"></i> <span id="toastMsg">Perubahan berhasil disimpan!</span></div>

    <footer>
        <div class="footer-top"><div class="container"><div class="footer-grid">
            <div class="footer-brand"><a href="travel.html" class="logo-link"><i class="fas fa-paper-plane logo-icon"></i><span class="logo-text">Travel<span class="logo-accent">Indo</span></span></a><p>Mewujudkan impian perjalanan Anda.</p><div class="social-links"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-youtube"></i></a></div></div>
            <div class="footer-col"><h5>Halaman</h5><ul><li><a href="travel.html">Home</a></li><li><a href="about.html">About</a></li><li><a href="services.html">Services</a></li><li><a href="destinasi.html">Destinasi</a></li><li><a href="booking.html">Booking</a></li></ul></div>
            <div class="footer-col"><h5>Akun</h5><ul><li><a href="login.html">Login</a></li><li><a href="register.html">Daftar</a></li><li><a href="profile.html">Profil</a></li><li><a href="booking.html">Booking</a></li></ul></div>
            <div class="footer-col"><h5>Kontak</h5><ul class="contact-list"><li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 1</li><li><i class="fas fa-phone"></i> +62 812-3456-7890</li><li><i class="fas fa-envelope"></i> hello@travelindo.id</li></ul></div>
        </div></div></div>
        <div class="footer-bottom"><div class="container"><p>&copy; 2025 TravelIndo. All rights reserved.</p></div></div>
    </footer>
    <a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/shared.js"></script>
    <script>
    // ══════ TRANSLATION SYSTEM ══════
    var LANG = {
        id: {
            heroTitle:'Profil',heroAccent:'Saya',heroDesc:'Kelola akun, pengaturan bahasa, tema, dan preferensi perjalanan Anda',
            navInfo:'Informasi Profil',navAppearance:'Tampilan & Tema',navLang:'Bahasa',navHistory:'Riwayat Booking',navNotif:'Notifikasi',navSecurity:'Keamanan',
            joined:'Bergabung sejak',trip:'Trip',review:'Review',foto:'Foto',
            infoTitle:'Informasi Profil',editBtn:'Edit',lblNama:'Nama Lengkap',lblEmail:'Email',lblTelp:'No. Telepon',lblKota:'Kota Asal',lblTgl:'Tanggal Lahir',lblGender:'Jenis Kelamin',lblBio:'Bio / Tentang Saya',
            genderL:'Laki-laki',genderP:'Perempuan',btnCancel:'Batal',btnSave:'Simpan',
            themeTitle:'Tampilan & Tema',themeDesc:'Sesuaikan tampilan website sesuai preferensi Anda.',pickTheme:'Pilih Tema',
            dark:'Gelap',light:'Terang',auto:'Otomatis',
            animTitle:'Animasi & Efek',animDesc:'Aktifkan transisi dan animasi halus',fontTitle:'Font Besar',fontDesc:'Perbesar ukuran font untuk aksesibilitas',
            colorTitle:'Warna Aksen',colorDesc:'Pilih warna utama website',
            langTitle:'Pengaturan Bahasa',langDesc:'Pilih bahasa yang Anda inginkan.',mainLang:'Bahasa Utama',mainLangDesc:'Bahasa yang digunakan di seluruh website',
            currency:'Mata Uang',currencyDesc:'Mata uang untuk menampilkan harga',autoTranslate:'Terjemahan Otomatis',autoTranslateDesc:'Otomatis terjemahkan konten',
            dateFormat:'Format Tanggal',dateFormatDesc:'Format tanggal yang ditampilkan',
            historyTitle:'Riwayat Booking',notifTitle:'Pengaturan Notifikasi',
            emailPromo:'Email Promo',emailPromoDesc:'Terima penawaran & diskon via email',
            confirmBook:'Konfirmasi Booking',confirmBookDesc:'Notifikasi saat booking diterima',
            reminder:'Pengingat Perjalanan',reminderDesc:'Reminder H-7 dan H-1 sebelum keberangkatan',
            newsletter:'Newsletter Blog',newsletterDesc:'Terima artikel wisata terbaru',
            secTitle:'Keamanan Akun',oldPw:'Password Lama',newPw:'Password Baru',confirmPw:'Konfirmasi Password Baru',changePw:'Ubah Password',
            twoFA:'Two-Factor Auth (2FA)',twoFADesc:'Tambahkan lapisan keamanan ekstra',
            dangerTitle:'Zona Berbahaya',logoutAll:'Logout dari Semua Perangkat',logoutAllDesc:'Keluar dari semua sesi aktif',deleteAcc:'Hapus Akun',deleteAccDesc:'Hapus akun dan data secara permanen',
            notLoggedIn:'Anda Belum Login',pleaseLogin:'Silakan login terlebih dahulu.',loginNow:'Login Sekarang',
            toastSaved:'Profil berhasil diperbarui!',toastTheme:'Tema berhasil diubah',toastLang:'Bahasa diubah ke',toastFont:'Ukuran font diperbarui',toastColor:'Warna aksen diubah',toastSetting:'Pengaturan disimpan',toastPw:'Password berhasil diubah!',
            logoutBtn:'Logout',logoutConfirm:'Yakin ingin logout?'
        },
        en: {
            heroTitle:'My',heroAccent:'Profile',heroDesc:'Manage your account, language settings, theme, and travel preferences',
            navInfo:'Profile Info',navAppearance:'Appearance & Theme',navLang:'Language',navHistory:'Booking History',navNotif:'Notifications',navSecurity:'Security',
            joined:'Member since',trip:'Trip',review:'Review',foto:'Photo',
            infoTitle:'Profile Information',editBtn:'Edit',lblNama:'Full Name',lblEmail:'Email',lblTelp:'Phone Number',lblKota:'City',lblTgl:'Date of Birth',lblGender:'Gender',lblBio:'Bio / About Me',
            genderL:'Male',genderP:'Female',btnCancel:'Cancel',btnSave:'Save',
            themeTitle:'Appearance & Theme',themeDesc:'Customize the website appearance to your preference.',pickTheme:'Choose Theme',
            dark:'Dark',light:'Light',auto:'Auto',
            animTitle:'Animations & Effects',animDesc:'Enable smooth transitions and animations',fontTitle:'Large Font',fontDesc:'Increase font size for better accessibility',
            colorTitle:'Accent Color',colorDesc:'Choose the main website color',
            langTitle:'Language Settings',langDesc:'Choose your preferred language.',mainLang:'Primary Language',mainLangDesc:'Language used across the website',
            currency:'Currency',currencyDesc:'Currency for displaying prices',autoTranslate:'Auto Translate',autoTranslateDesc:'Automatically translate content',
            dateFormat:'Date Format',dateFormatDesc:'Date format displayed',
            historyTitle:'Booking History',notifTitle:'Notification Settings',
            emailPromo:'Promo Email',emailPromoDesc:'Receive offers & discounts via email',
            confirmBook:'Booking Confirmation',confirmBookDesc:'Notification when booking is received',
            reminder:'Travel Reminder',reminderDesc:'Reminder D-7 and D-1 before departure',
            newsletter:'Blog Newsletter',newsletterDesc:'Receive latest travel articles',
            secTitle:'Account Security',oldPw:'Old Password',newPw:'New Password',confirmPw:'Confirm New Password',changePw:'Change Password',
            twoFA:'Two-Factor Auth (2FA)',twoFADesc:'Add an extra layer of security',
            dangerTitle:'Danger Zone',logoutAll:'Logout All Devices',logoutAllDesc:'Sign out from all active sessions',deleteAcc:'Delete Account',deleteAccDesc:'Permanently delete account and data',
            notLoggedIn:'Not Logged In',pleaseLogin:'Please login first to access profile.',loginNow:'Login Now',
            toastSaved:'Profile updated successfully!',toastTheme:'Theme changed',toastLang:'Language changed to',toastFont:'Font size updated',toastColor:'Accent color changed',toastSetting:'Settings saved',toastPw:'Password changed!',
            logoutBtn:'Logout',logoutConfirm:'Are you sure you want to logout?'
        },
        ja: {
            heroTitle:'マイ',heroAccent:'プロフィール',heroDesc:'アカウント、言語設定、テーマ、旅行の設定を管理',
            navInfo:'プロフィール情報',navAppearance:'外観とテーマ',navLang:'言語',navHistory:'予約履歴',navNotif:'通知',navSecurity:'セキュリティ',
            joined:'加入日',trip:'旅行',review:'レビュー',foto:'写真',
            infoTitle:'プロフィール情報',editBtn:'編集',lblNama:'氏名',lblEmail:'メール',lblTelp:'電話番号',lblKota:'都市',lblTgl:'生年月日',lblGender:'性別',lblBio:'自己紹介',
            genderL:'男性',genderP:'女性',btnCancel:'キャンセル',btnSave:'保存',
            themeTitle:'外観とテーマ',themeDesc:'ウェブサイトの外観をカスタマイズ',pickTheme:'テーマを選択',
            dark:'ダーク',light:'ライト',auto:'自動',
            animTitle:'アニメーション',animDesc:'スムーズなトランジションを有効にする',fontTitle:'大きいフォント',fontDesc:'フォントサイズを大きくする',
            colorTitle:'アクセントカラー',colorDesc:'メインカラーを選択',
            langTitle:'言語設定',langDesc:'ご希望の言語を選択してください',mainLang:'主要言語',mainLangDesc:'サイト全体で使用される言語',
            currency:'通貨',currencyDesc:'価格表示の通貨',autoTranslate:'自動翻訳',autoTranslateDesc:'コンテンツを自動翻訳',
            dateFormat:'日付形式',dateFormatDesc:'表示される日付形式',
            historyTitle:'予約履歴',notifTitle:'通知設定',
            emailPromo:'プロモメール',emailPromoDesc:'メールで特典を受け取る',
            confirmBook:'予約確認',confirmBookDesc:'予約受付時の通知',
            reminder:'旅行リマインダー',reminderDesc:'出発前のリマインダー',
            newsletter:'ブログニュースレター',newsletterDesc:'最新の旅行記事を受け取る',
            secTitle:'アカウントセキュリティ',oldPw:'現在のパスワード',newPw:'新しいパスワード',confirmPw:'新しいパスワード確認',changePw:'パスワード変更',
            twoFA:'二段階認証',twoFADesc:'追加のセキュリティレイヤー',
            dangerTitle:'危険ゾーン',logoutAll:'全デバイスからログアウト',logoutAllDesc:'すべてのセッションからログアウト',deleteAcc:'アカウント削除',deleteAccDesc:'アカウントとデータを完全に削除',
            notLoggedIn:'未ログイン',pleaseLogin:'プロフィールにアクセスするにはログインしてください',loginNow:'ログイン',
            toastSaved:'プロフィールを更新しました',toastTheme:'テーマを変更しました',toastLang:'言語を変更しました',toastFont:'フォントサイズを更新',toastColor:'アクセントカラーを変更',toastSetting:'設定を保存しました',toastPw:'パスワードを変更しました',
            logoutBtn:'ログアウト',logoutConfirm:'ログアウトしますか？'
        },
        ko:{heroTitle:'내',heroAccent:'프로필',heroDesc:'계정, 언어, 테마 및 여행 설정을 관리하세요',navInfo:'프로필 정보',navAppearance:'외관 및 테마',navLang:'언어',navHistory:'예약 내역',navNotif:'알림',navSecurity:'보안',joined:'가입일',trip:'여행',review:'리뷰',foto:'사진',infoTitle:'프로필 정보',editBtn:'편집',lblNama:'이름',lblEmail:'이메일',lblTelp:'전화번호',lblKota:'도시',lblTgl:'생년월일',lblGender:'성별',lblBio:'자기소개',genderL:'남성',genderP:'여성',btnCancel:'취소',btnSave:'저장',themeTitle:'외관 및 테마',themeDesc:'웹사이트 외관을 맞춤 설정하세요.',pickTheme:'테마 선택',dark:'다크',light:'라이트',auto:'자동',animTitle:'애니메이션',animDesc:'부드러운 전환 활성화',fontTitle:'큰 글꼴',fontDesc:'접근성을 위해 글꼴 크기 확대',colorTitle:'강조 색상',colorDesc:'기본 색상 선택',langTitle:'언어 설정',langDesc:'원하는 언어를 선택하세요.',mainLang:'기본 언어',mainLangDesc:'웹사이트 전체에서 사용되는 언어',currency:'통화',currencyDesc:'가격 표시 통화',autoTranslate:'자동 번역',autoTranslateDesc:'콘텐츠 자동 번역',dateFormat:'날짜 형식',dateFormatDesc:'표시되는 날짜 형식',historyTitle:'예약 내역',notifTitle:'알림 설정',emailPromo:'프로모션 이메일',emailPromoDesc:'이메일로 혜택 수신',confirmBook:'예약 확인',confirmBookDesc:'예약 접수 시 알림',reminder:'여행 알림',reminderDesc:'출발 전 알림',newsletter:'블로그 뉴스레터',newsletterDesc:'최신 여행 기사 수신',secTitle:'계정 보안',oldPw:'이전 비밀번호',newPw:'새 비밀번호',confirmPw:'새 비밀번호 확인',changePw:'비밀번호 변경',twoFA:'2단계 인증',twoFADesc:'추가 보안 계층',dangerTitle:'위험 영역',logoutAll:'모든 기기에서 로그아웃',logoutAllDesc:'모든 활성 세션에서 로그아웃',deleteAcc:'계정 삭제',deleteAccDesc:'계정과 데이터를 영구 삭제',notLoggedIn:'로그인되지 않음',pleaseLogin:'프로필에 접근하려면 로그인하세요.',loginNow:'로그인',toastSaved:'프로필이 업데이트되었습니다',toastTheme:'테마가 변경되었습니다',toastLang:'언어가 변경되었습니다',toastFont:'글꼴 크기 업데이트',toastColor:'강조 색상 변경',toastSetting:'설정 저장됨',toastPw:'비밀번호 변경됨',logoutBtn:'로그아웃',logoutConfirm:'로그아웃 하시겠습니까?'},
        zh:{heroTitle:'我的',heroAccent:'个人资料',heroDesc:'管理您的账户、语言设置、主题和旅行偏好',navInfo:'个人信息',navAppearance:'外观和主题',navLang:'语言',navHistory:'预订记录',navNotif:'通知',navSecurity:'安全',joined:'加入于',trip:'旅行',review:'评论',foto:'照片',infoTitle:'个人信息',editBtn:'编辑',lblNama:'全名',lblEmail:'邮箱',lblTelp:'电话',lblKota:'城市',lblTgl:'出生日期',lblGender:'性别',lblBio:'个人简介',genderL:'男',genderP:'女',btnCancel:'取消',btnSave:'保存',themeTitle:'外观和主题',themeDesc:'自定义网站外观',pickTheme:'选择主题',dark:'深色',light:'浅色',auto:'自动',animTitle:'动画效果',animDesc:'启用平滑过渡动画',fontTitle:'大字体',fontDesc:'增大字体以提高可读性',colorTitle:'强调色',colorDesc:'选择网站主色调',langTitle:'语言设置',langDesc:'选择您偏好的语言',mainLang:'主要语言',mainLangDesc:'整个网站使用的语言',currency:'货币',currencyDesc:'价格显示货币',autoTranslate:'自动翻译',autoTranslateDesc:'自动翻译内容',dateFormat:'日期格式',dateFormatDesc:'显示的日期格式',historyTitle:'预订记录',notifTitle:'通知设置',emailPromo:'促销邮件',emailPromoDesc:'通过邮件接收优惠',confirmBook:'预订确认',confirmBookDesc:'预订接收时通知',reminder:'旅行提醒',reminderDesc:'出发前提醒',newsletter:'博客通讯',newsletterDesc:'接收最新旅行文章',secTitle:'账户安全',oldPw:'旧密码',newPw:'新密码',confirmPw:'确认新密码',changePw:'修改密码',twoFA:'两步验证',twoFADesc:'添加额外安全层',dangerTitle:'危险区域',logoutAll:'登出所有设备',logoutAllDesc:'从所有活动会话登出',deleteAcc:'删除账户',deleteAccDesc:'永久删除账户和数据',notLoggedIn:'未登录',pleaseLogin:'请先登录以访问个人资料',loginNow:'立即登录',toastSaved:'个人资料已更新',toastTheme:'主题已更改',toastLang:'语言已更改为',toastFont:'字体大小已更新',toastColor:'强调色已更改',toastSetting:'设置已保存',toastPw:'密码已更改',logoutBtn:'登出',logoutConfirm:'确定要登出吗？'},
        ar:{heroTitle:'ملفي',heroAccent:'الشخصي',heroDesc:'إدارة الحساب واللغة والمظهر وتفضيلات السفر',navInfo:'المعلومات الشخصية',navAppearance:'المظهر',navLang:'اللغة',navHistory:'سجل الحجوزات',navNotif:'الإشعارات',navSecurity:'الأمان',joined:'عضو منذ',trip:'رحلة',review:'مراجعة',foto:'صورة',infoTitle:'المعلومات الشخصية',editBtn:'تعديل',lblNama:'الاسم الكامل',lblEmail:'البريد',lblTelp:'الهاتف',lblKota:'المدينة',lblTgl:'تاريخ الميلاد',lblGender:'الجنس',lblBio:'نبذة عني',genderL:'ذكر',genderP:'أنثى',btnCancel:'إلغاء',btnSave:'حفظ',themeTitle:'المظهر',themeDesc:'تخصيص مظهر الموقع',pickTheme:'اختر المظهر',dark:'داكن',light:'فاتح',auto:'تلقائي',animTitle:'الرسوم المتحركة',animDesc:'تفعيل التأثيرات',fontTitle:'خط كبير',fontDesc:'تكبير حجم الخط',colorTitle:'لون التمييز',colorDesc:'اختر اللون الرئيسي',langTitle:'إعدادات اللغة',langDesc:'اختر لغتك المفضلة',mainLang:'اللغة الرئيسية',mainLangDesc:'اللغة المستخدمة في الموقع',currency:'العملة',currencyDesc:'عملة عرض الأسعار',autoTranslate:'ترجمة تلقائية',autoTranslateDesc:'ترجمة المحتوى تلقائياً',dateFormat:'تنسيق التاريخ',dateFormatDesc:'تنسيق التاريخ المعروض',historyTitle:'سجل الحجوزات',notifTitle:'إعدادات الإشعارات',emailPromo:'بريد العروض',emailPromoDesc:'استلام العروض عبر البريد',confirmBook:'تأكيد الحجز',confirmBookDesc:'إشعار عند استلام الحجز',reminder:'تذكير السفر',reminderDesc:'تذكير قبل السفر',newsletter:'النشرة الإخبارية',newsletterDesc:'استلام أحدث المقالات',secTitle:'أمان الحساب',oldPw:'كلمة المرور القديمة',newPw:'كلمة المرور الجديدة',confirmPw:'تأكيد كلمة المرور',changePw:'تغيير كلمة المرور',twoFA:'المصادقة الثنائية',twoFADesc:'إضافة طبقة أمان',dangerTitle:'منطقة الخطر',logoutAll:'تسجيل الخروج من الكل',logoutAllDesc:'الخروج من جميع الجلسات',deleteAcc:'حذف الحساب',deleteAccDesc:'حذف الحساب نهائياً',notLoggedIn:'غير مسجل',pleaseLogin:'يرجى تسجيل الدخول أولاً',loginNow:'تسجيل الدخول',toastSaved:'تم تحديث الملف الشخصي',toastTheme:'تم تغيير المظهر',toastLang:'تم تغيير اللغة إلى',toastFont:'تم تحديث حجم الخط',toastColor:'تم تغيير لون التمييز',toastSetting:'تم حفظ الإعدادات',toastPw:'تم تغيير كلمة المرور',logoutBtn:'خروج',logoutConfirm:'هل تريد تسجيل الخروج؟'},
        ms:{heroTitle:'Profil',heroAccent:'Saya',heroDesc:'Urus akaun, tetapan bahasa, tema dan pilihan perjalanan anda',navInfo:'Maklumat Profil',navAppearance:'Penampilan & Tema',navLang:'Bahasa',navHistory:'Sejarah Tempahan',navNotif:'Notifikasi',navSecurity:'Keselamatan',joined:'Ahli sejak',trip:'Trip',review:'Ulasan',foto:'Foto',infoTitle:'Maklumat Profil',editBtn:'Edit',lblNama:'Nama Penuh',lblEmail:'Emel',lblTelp:'No. Telefon',lblKota:'Bandar',lblTgl:'Tarikh Lahir',lblGender:'Jantina',lblBio:'Bio / Tentang Saya',genderL:'Lelaki',genderP:'Perempuan',btnCancel:'Batal',btnSave:'Simpan',themeTitle:'Penampilan & Tema',themeDesc:'Sesuaikan penampilan laman web anda.',pickTheme:'Pilih Tema',dark:'Gelap',light:'Cerah',auto:'Auto',animTitle:'Animasi & Kesan',animDesc:'Aktifkan peralihan lancar',fontTitle:'Fon Besar',fontDesc:'Besarkan saiz fon',colorTitle:'Warna Aksen',colorDesc:'Pilih warna utama',langTitle:'Tetapan Bahasa',langDesc:'Pilih bahasa pilihan anda.',mainLang:'Bahasa Utama',mainLangDesc:'Bahasa yang digunakan di seluruh laman',currency:'Mata Wang',currencyDesc:'Mata wang untuk paparan harga',autoTranslate:'Terjemah Auto',autoTranslateDesc:'Terjemah kandungan secara automatik',dateFormat:'Format Tarikh',dateFormatDesc:'Format tarikh yang dipaparkan',historyTitle:'Sejarah Tempahan',notifTitle:'Tetapan Notifikasi',emailPromo:'Emel Promosi',emailPromoDesc:'Terima tawaran melalui emel',confirmBook:'Pengesahan Tempahan',confirmBookDesc:'Notifikasi apabila tempahan diterima',reminder:'Peringatan Perjalanan',reminderDesc:'Peringatan sebelum perjalanan',newsletter:'Surat Berita Blog',newsletterDesc:'Terima artikel perjalanan terkini',secTitle:'Keselamatan Akaun',oldPw:'Kata Laluan Lama',newPw:'Kata Laluan Baru',confirmPw:'Sahkan Kata Laluan Baru',changePw:'Tukar Kata Laluan',twoFA:'Pengesahan Dua Faktor',twoFADesc:'Tambah lapisan keselamatan',dangerTitle:'Zon Bahaya',logoutAll:'Log Keluar Semua Peranti',logoutAllDesc:'Log keluar dari semua sesi',deleteAcc:'Padam Akaun',deleteAccDesc:'Padam akaun dan data secara kekal',notLoggedIn:'Belum Log Masuk',pleaseLogin:'Sila log masuk terlebih dahulu.',loginNow:'Log Masuk Sekarang',toastSaved:'Profil berjaya dikemas kini',toastTheme:'Tema berjaya ditukar',toastLang:'Bahasa ditukar kepada',toastFont:'Saiz fon dikemas kini',toastColor:'Warna aksen ditukar',toastSetting:'Tetapan disimpan',toastPw:'Kata laluan ditukar',logoutBtn:'Log Keluar',logoutConfirm:'Pasti mahu log keluar?'}
    };

    function t(key){ var lang = localStorage.getItem('travelindo_lang')||'id'; return (LANG[lang]&&LANG[lang][key]) || LANG.id[key] || key; }

    function applyTranslation(){
        // Hero
        $('.page-hero h1').html(t('heroTitle')+' <span class="gradient-text">'+t('heroAccent')+'</span>');
        $('.page-hero p').text(t('heroDesc'));
        // Sidebar nav
        $('[data-tab="info"] i').next().remove(); $('[data-tab="info"]').append(' '+t('navInfo'));
        $('[data-tab="appearance"] i').next().remove(); $('[data-tab="appearance"]').append(' '+t('navAppearance'));
        $('[data-tab="language"] i').next().remove(); $('[data-tab="language"]').append(' '+t('navLang'));
        $('[data-tab="history"] i').next().remove(); $('[data-tab="history"]').append(' '+t('navHistory'));
        $('[data-tab="notif"] i').next().remove(); $('[data-tab="notif"]').append(' '+t('navNotif'));
        $('[data-tab="security"] i').next().remove(); $('[data-tab="security"]').append(' '+t('navSecurity'));
        // Sidebar nav — rewrite link text properly
        $('.sidebar-nav a').each(function(){
            var icon = $(this).find('i').prop('outerHTML');
            var tab = $(this).data('tab');
            var map = {info:'navInfo',appearance:'navAppearance',language:'navLang',history:'navHistory',notif:'navNotif',security:'navSecurity'};
            if(map[tab]) $(this).html(icon+' '+t(map[tab]));
        });
        // Stats
        $('.sb-stat .lbl').eq(0).text(t('trip'));
        $('.sb-stat .lbl').eq(1).text(t('review'));
        $('.sb-stat .lbl').eq(2).text(t('foto'));
        // Tab Info
        $('#tab-info .card-header h3').html('<i class="fas fa-user-edit"></i> '+t('infoTitle'));
        $('#profileForm label').eq(0).text(t('lblNama'));
        $('#profileForm label').eq(1).text(t('lblEmail'));
        $('#profileForm label').eq(2).text(t('lblTelp'));
        $('#profileForm label').eq(3).text(t('lblKota'));
        $('#profileForm label').eq(4).text(t('lblTgl'));
        $('#profileForm label').eq(5).text(t('lblGender'));
        $('#profileForm label').eq(6).text(t('lblBio'));
        $('#inputGender option').eq(0).text(t('genderL'));
        $('#inputGender option').eq(1).text(t('genderP'));
        $('#cancelEditBtn').text(t('btnCancel'));
        $('#saveProfileBtn').html('<i class="fas fa-check"></i> '+t('btnSave'));
        // Tab Appearance
        $('#tab-appearance .card-header h3').html('<i class="fas fa-palette"></i> '+t('themeTitle'));
        $('#tab-appearance > p').text(t('themeDesc'));
        $('#tab-appearance h4').first().text(t('pickTheme'));
        $('.dark-theme .theme-name').text('🌙 '+t('dark'));
        $('.light-theme .theme-name').text('☀️ '+t('light'));
        $('.auto-theme .theme-name').text('🔄 '+t('auto'));
        // Tab Language
        $('#tab-language .card-header h3').html('<i class="fas fa-globe"></i> '+t('langTitle'));
        $('#tab-language > p').text(t('langDesc'));
        // Tab History
        $('#tab-history .card-header h3').html('<i class="fas fa-history"></i> '+t('historyTitle'));
        // Tab Notif
        $('#tab-notif .card-header h3').html('<i class="fas fa-bell"></i> '+t('notifTitle'));
        // Tab Security
        $('#tab-security .card-header h3').html('<i class="fas fa-shield-alt"></i> '+t('secTitle'));
        // Danger
        $('#tab-danger .card-header h3').html('<i class="fas fa-exclamation-triangle"></i> '+t('dangerTitle'));
        // Logout btn text
        $('#sidebarLogout').text(t('logoutBtn'));
    }

    $(document).ready(function() {
        var LS_CURRENT_USER_KEY = 'travelindo_current_user';
        var user = JSON.parse(localStorage.getItem(LS_CURRENT_USER_KEY) || 'null');

        function renderNotLoggedIn() {
            $('.profile-layout').html(
                '<div style="text-align:center;padding:4rem 2rem;grid-column:span 2">'+
                '<i class="fas fa-user-lock" style="font-size:4rem;color:var(--primary);margin-bottom:1.5rem;display:block"></i>'+
                '<h2 style="color:var(--text-primary);font-family:var(--font-display);margin-bottom:.75rem">'+t('notLoggedIn')+'</h2>'+
                '<p style="color:var(--text-tertiary);margin-bottom:2rem;font-size:1rem">'+t('pleaseLogin')+'</p>'+
                '<a href="login.html" class="btn-save" style="text-decoration:none;display:inline-flex;align-items:center;gap:.5rem;padding:.9rem 2rem;font-size:1rem">'+
                '<i class="fas fa-sign-in-alt"></i> '+t('loginNow')+'</a></div>'
            );
        }

        function persistCurrentUser(u) {
            if (!u || !u.email) return;
            try {
                localStorage.setItem(LS_CURRENT_USER_KEY, JSON.stringify({
                    nama: u.nama || u.email.split('@')[0],
                    email: u.email,
                    telepon: u.telepon || null,
                    provider: u.provider || 'db',
                    loginAt: new Date().toISOString()
                }));
            } catch (e) {}
        }

        function checkSessionThenContinue(done) {
            $.ajax({
                url: 'auth.php',
                method: 'POST',
                dataType: 'json',
                data: { action: 'check' }
            }).done(function(res) {
                if (res && res.success && res.logged_in && res.user) {
                    persistCurrentUser(res.user);
                    try { user = JSON.parse(localStorage.getItem(LS_CURRENT_USER_KEY) || 'null'); } catch (e) {}
                    done(true);
                } else {
                    done(false);
                }
            }).fail(function() {
                done(false);
            });
        }

        if (!user) {
            checkSessionThenContinue(function(ok) {
                if (!ok || !user) {
                    renderNotLoggedIn();
                    return;
                }
                initProfile();
            });
            return;
        }

        initProfile();

        function initProfile() {

            // Fill user data
            var nama = user.nama || user.email.split('@')[0];
            var initial = nama[0].toUpperCase();
            var provider = user.provider === 'google' ? '🔗 Google' : '📧 Email';
            var joinDate = user.loginAt ? new Date(user.loginAt).toLocaleDateString('id-ID',{month:'long',year:'numeric'}) : 'Apr 2026';

            $('#profileName,.sidebar-name').text(nama);
            $('#profileEmail,.sidebar-email').text(user.email);
            $('#profileJoined').html('<i class="fas fa-calendar"></i> '+t('joined')+' '+joinDate+' · '+provider);
            $('#inputNama').val(nama); $('#inputEmail').val(user.email);
            if(user.telepon) $('#inputTelp').val(user.telepon);
            $('#profileAvatar').text(initial);

            // Add logout button to sidebar
            if(!$('#sidebarLogout').length){
                $('.sidebar-nav').after('<button id="sidebarLogout" style="margin-top:1rem;width:100%;padding:.75rem;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:var(--radius-full);color:#ef4444;font-family:var(--font-body);font-size:.88rem;font-weight:600;cursor:pointer;transition:all .3s"><i class="fas fa-sign-out-alt"></i> '+t('logoutBtn')+'</button>');
            }
            $('#sidebarLogout').off('click').on('click',function(){
                if(confirm(t('logoutConfirm'))){
                    try { localStorage.removeItem(LS_CURRENT_USER_KEY); } catch (e) {}
                    // also clear server session (best-effort)
                    $.ajax({ url:'auth.php', method:'POST', dataType:'json', data:{ action:'logout' } })
                        .always(function(){ window.location.href='login.html'; });
                }
            });

            // Tab Navigation
            $('.sidebar-nav a').off('click').on('click',function(e){
                e.preventDefault();
                var tab=$(this).data('tab');
                $('.sidebar-nav a').removeClass('active'); $(this).addClass('active');
                $('.tab-content').hide(); $('#tab-'+tab).fadeIn(300);
                if(tab==='security') $('#tab-danger').fadeIn(300);
            });

            // Edit Profile
            var isEditing=false;
            $('#editProfileBtn').off('click').on('click',function(){
                isEditing=!isEditing;
                if(isEditing){
                    $('#profileForm input,#profileForm select,#profileForm textarea').prop('disabled',false);
                    $(this).html('<i class="fas fa-times"></i> '+t('btnCancel'));
                    $('#profileActions').show();
                } else {
                    $('#profileForm input,#profileForm select,#profileForm textarea').prop('disabled',true);
                    $(this).html('<i class="fas fa-pen"></i> '+t('editBtn'));
                    $('#profileActions').hide();
                }
            });
            $('#cancelEditBtn').off('click').on('click',function(){
                isEditing=false;
                $('#profileForm input,#profileForm select,#profileForm textarea').prop('disabled',true);
                $('#editProfileBtn').html('<i class="fas fa-pen"></i> '+t('editBtn'));
                $('#profileActions').hide();
            });
            $('#saveProfileBtn').off('click').on('click',function(){
                var upd={...user,nama:$('#inputNama').val(),email:$('#inputEmail').val(),telepon:$('#inputTelp').val()};
                try { localStorage.setItem(LS_CURRENT_USER_KEY,JSON.stringify(upd)); } catch (e) {}
                $('#profileName,.sidebar-name').text(upd.nama);
                $('#profileEmail,.sidebar-email').text(upd.email);
                $('#profileAvatar').text(upd.nama[0].toUpperCase());
                isEditing=false;
                $('#profileForm input,#profileForm select,#profileForm textarea').prop('disabled',true);
                $('#editProfileBtn').html('<i class="fas fa-pen"></i> '+t('editBtn'));
                $('#profileActions').hide();
                showToast(t('toastSaved'));
            });

            // Theme
            var savedTheme=localStorage.getItem('travelindo_theme')||'dark';
            applyTheme(savedTheme);
            $('.theme-card[data-theme="'+savedTheme+'"]').addClass('active').siblings().removeClass('active');

            $('.theme-card').off('click').on('click',function(){
                var th=$(this).data('theme');
                $(this).addClass('active').siblings().removeClass('active');
                applyTheme(th);
                localStorage.setItem('travelindo_theme',th);
                showToast(t('toastTheme')+' '+$(this).find('.theme-name').text());
            });

        function applyTheme(th){
            if(th==='auto'){
                var prefersDark=window.matchMedia('(prefers-color-scheme:dark)').matches;
                $('body').attr('data-theme',prefersDark?'dark':'light');
            } else { $('body').attr('data-theme',th); }
        }

            // Language
            var savedLang=localStorage.getItem('travelindo_lang')||'id';
            $('#langSelect').val(savedLang);
            applyTranslation();

            $('#langSelect').off('change').on('change',function(){
                localStorage.setItem('travelindo_lang',$(this).val());
                applyTranslation();
                var names={id:'Bahasa Indonesia',en:'English',ja:'日本語',ko:'한국어',zh:'中文',ar:'العربية',ms:'Bahasa Melayu'};
                showToast(t('toastLang')+' '+names[$(this).val()]);
            });

            // Currency
            $('#currencySelect').off('change').on('change',function(){
                localStorage.setItem('travelindo_currency',$(this).val());
                showToast(t('toastSetting'));
            });

            // Large Font
            $('#toggleLargeFont').off('change').on('change',function(){
                $('html').css('font-size',$(this).is(':checked')?'18px':'16px');
                localStorage.setItem('travelindo_largefont',$(this).is(':checked')?'true':'false');
                showToast(t('toastFont'));
            });
            if(localStorage.getItem('travelindo_largefont')==='true'){
                $('#toggleLargeFont').prop('checked',true);$('html').css('font-size','18px');
            }

            // Color Accent
            $('.color-dot').off('click').on('click',function(){
                var c=$(this).data('color');
                document.documentElement.style.setProperty('--primary',c);
                $('.color-dot').css('border-color','transparent');
                $(this).css('border-color',c);
                localStorage.setItem('travelindo_accent',c);
                showToast(t('toastColor'));
            });
            var savedAccent=localStorage.getItem('travelindo_accent');
            if(savedAccent){
                document.documentElement.style.setProperty('--primary',savedAccent);
                $('.color-dot').css('border-color','transparent');
                $('.color-dot[data-color="'+savedAccent+'"]').css('border-color',savedAccent);
            }

            // Notification & setting toggles
            $('[id^="notif"],[id^="toggle"]').off('change').on('change',function(){ showToast(t('toastSetting')); });
            $('#tab-security .btn-save').off('click').on('click',function(){ showToast(t('toastPw')); });
        }
    });

    function showToast(msg){
        var $t=$('#toast');$('#toastMsg').text(msg);$t.addClass('show');
        setTimeout(function(){$t.removeClass('show');},3000);
    }
    </script>
</body>
</html>
