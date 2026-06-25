<?php
/**
 * Halaman sementara - CEK AKUN TOUR GUIDE
 * Hapus file ini setelah selesai dipakai!
 */
require_once __DIR__ . '/db_connect.php';
$pdo = getDB();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Akun Tour Guide</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; padding: 40px 20px; }
        .wrap { max-width: 700px; margin: 0 auto; }
        h1 { font-size: 1.5rem; font-weight: 800; color: #10b981; margin-bottom: .4rem; }
        .sub { color: #64748b; font-size: .88rem; margin-bottom: 2rem; }
        .warn { background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.3); color: #fca5a5;
                border-radius: 12px; padding: .8rem 1rem; font-size: .85rem; margin-bottom: 1.5rem; }
        .card {
            background: #1e293b; border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px; padding: 1.5rem; margin-bottom: 1rem;
            border-left: 4px solid #10b981;
        }
        .card-header { display: flex; align-items: center; gap: .75rem; margin-bottom: 1rem; }
        .avatar { width: 48px; height: 48px; border-radius: 50%;
                  background: linear-gradient(135deg,#10b981,#34d399);
                  display: flex; align-items: center; justify-content: center;
                  font-size: 1.3rem; font-weight: 800; color: #fff; flex-shrink: 0; }
        .card-name { font-size: 1.1rem; font-weight: 700; color: #fff; }
        .card-id   { font-size: .78rem; color: #64748b; margin-top: .15rem; }
        .field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .6rem; }
        .field { background: rgba(255,255,255,.04); border-radius: 10px; padding: .7rem 1rem; }
        .field-label { font-size: .72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .3rem; }
        .field-val   { font-size: .9rem; color: #e2e8f0; font-weight: 500; word-break: break-all; }
        .field-val.mono { font-family: monospace; }
        .badge { display: inline-flex; align-items: center; gap: .35rem;
                 padding: .25rem .75rem; border-radius: 20px; font-size: .75rem; font-weight: 700;
                 background: rgba(16,185,129,.15); color: #10b981; border: 1px solid rgba(16,185,129,.3); }
        .pw-box { background: rgba(16,185,129,.08); border: 1px solid rgba(16,185,129,.2);
                  border-radius: 12px; padding: 1rem 1.2rem; margin-top: .8rem; }
        .pw-label { font-size: .78rem; font-weight: 700; color: #10b981; margin-bottom: .4rem; }
        .pw-row { display: flex; align-items: center; justify-content: space-between; }
        .pw-val { font-family: monospace; font-size: 1rem; color: #fff; letter-spacing: .05em; }
        .pw-note { font-size: .75rem; color: #64748b; margin-top: .4rem; }
        .empty { text-align: center; padding: 3rem; background: #1e293b; border-radius: 16px;
                 border: 1px dashed rgba(255,255,255,.1); color: #64748b; }
        .empty .emoji { font-size: 3rem; margin-bottom: .75rem; }
        .total { text-align: center; margin-top: 1.5rem; color: #64748b; font-size: .88rem; }
        .total strong { color: #10b981; }
        .delete-note { text-align: center; margin-top: 2rem; padding: 1rem;
                       background: rgba(251,191,36,.08); border: 1px solid rgba(251,191,36,.2);
                       border-radius: 12px; font-size: .82rem; color: #fbbf24; }
        .last-login { font-size: .8rem; color: #475569; margin-top: .5rem; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>🗺️ Daftar Akun Tour Guide</h1>
    <p class="sub">Semua akun dengan role <code>tour_guide</code> di tabel <code>db_login</code></p>

    <div class="warn">⚠️ Halaman ini bersifat sementara untuk keperluan development. Hapus file ini setelah selesai!</div>

    <?php if (!$pdo): ?>
        <div class="empty">
            <div class="emoji">❌</div>
            <p>Gagal terhubung ke database. Pastikan Laragon &amp; MySQL aktif.</p>
        </div>
    <?php else:
        $stmt = $pdo->query("SELECT id, nama, email, telepon, role, last_login, created_at FROM db_login WHERE role = 'tour_guide' ORDER BY id ASC");
        $guides = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php if (empty($guides)): ?>
        <div class="empty">
            <div class="emoji">😶</div>
            <p>Belum ada akun tour guide di database.</p>
            <p style="margin-top:.5rem;font-size:.82rem">Coba buka halaman utama website sekali untuk trigger auto-seeding.</p>
        </div>
    <?php else: ?>

        <?php foreach ($guides as $g): ?>
        <div class="card">
            <div class="card-header">
                <div class="avatar"><?= strtoupper(mb_substr($g['nama'] ?: $g['email'], 0, 1)) ?></div>
                <div>
                    <div class="card-name"><?= htmlspecialchars($g['nama'] ?: '(nama kosong)') ?></div>
                    <div class="card-id">ID #<?= $g['id'] ?> &bull; <span class="badge">🗺️ tour_guide</span></div>
                </div>
            </div>

            <div class="field-grid">
                <div class="field">
                    <div class="field-label">Email (untuk login)</div>
                    <div class="field-val mono"><?= htmlspecialchars($g['email']) ?></div>
                </div>
                <div class="field">
                    <div class="field-label">Telepon</div>
                    <div class="field-val"><?= htmlspecialchars($g['telepon'] ?: '-') ?></div>
                </div>
                <div class="field">
                    <div class="field-label">Dibuat</div>
                    <div class="field-val"><?= $g['created_at'] ? date('d/m/Y H:i', strtotime($g['created_at'])) : '-' ?></div>
                </div>
                <div class="field">
                    <div class="field-label">Login Terakhir</div>
                    <div class="field-val"><?= $g['last_login'] ? date('d/m/Y H:i', strtotime($g['last_login'])) : 'Belum pernah login' ?></div>
                </div>
            </div>

            <div class="pw-box">
                <div class="pw-label">🔑 Password untuk login</div>
                <div class="pw-row">
                    <div class="pw-val">
                        <?php
                        // Password default untuk akun yang di-seed otomatis
                        if ($g['email'] === 'guide@travelindo.id') {
                            echo '<span style="color:#10b981;font-size:1.1rem">password</span>';
                        } else {
                            echo '<span style="color:#64748b;font-style:italic">Ditentukan saat akun dibuat (tanya Admin)</span>';
                        }
                        ?>
                    </div>
                </div>
                <div class="pw-note">
                    * Password disimpan dalam bentuk hash di database (tidak bisa dilihat langsung).<br>
                    Untuk reset password, Admin bisa mengubah via halaman admin_dashboard.php.
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="total">Total akun tour guide: <strong><?= count($guides) ?></strong></div>

    <?php endif; ?>
    <?php endif; ?>

    <div class="delete-note">
        🗑️ Setelah selesai, hapus file <code>cek_guide_accounts.php</code> ini dari folder <code>public/</code> agar tidak bisa diakses orang lain.
    </div>
</div>
</body>
</html>
