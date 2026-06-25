<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

$conn = mysqli_connect('127.0.0.1', 'root', '', 'travelindo');

if (!$conn) {
    die("<div style='color:red; text-align:center;'><h3>Koneksi MySQL Gagal!</h3><p>Pesan Error: " . mysqli_connect_error() . '</p></div>');
}

function getLoginColumns(mysqli $conn): array
{
    $columns = [];
    $result = mysqli_query($conn, 'SHOW COLUMNS FROM db_login');
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $columns[] = $row['Field'];
        }
    }
    return $columns;
}

function hasLoginIndex(mysqli $conn, string $indexName): bool
{
    $result = mysqli_query($conn, 'SHOW INDEX FROM db_login');
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (($row['Key_name'] ?? '') === $indexName) {
                return true;
            }
        }
    }
    return false;
}

function syncLoginTable(mysqli $conn): bool
{
    $createTableSql = "CREATE TABLE IF NOT EXISTS db_login (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) DEFAULT NULL,
        email VARCHAR(150) NOT NULL,
        telepon VARCHAR(30) DEFAULT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin', 'tour_guide') NOT NULL DEFAULT 'user',
        last_login DATETIME DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY db_login_email_unique (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if (!mysqli_query($conn, $createTableSql)) {
        return false;
    }

    $columns = getLoginColumns($conn);

    if (!in_array('id', $columns, true) && !mysqli_query($conn, 'ALTER TABLE db_login ADD COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST')) {
        return false;
    }

    $columns = getLoginColumns($conn);

    if (!in_array('nama', $columns, true) && !mysqli_query($conn, 'ALTER TABLE db_login ADD COLUMN nama VARCHAR(100) DEFAULT NULL AFTER id')) {
        return false;
    }

    if (!mysqli_query($conn, 'ALTER TABLE db_login MODIFY COLUMN email VARCHAR(150) NOT NULL')) {
        return false;
    }

    $columns = getLoginColumns($conn);

    if (!in_array('telepon', $columns, true) && !mysqli_query($conn, 'ALTER TABLE db_login ADD COLUMN telepon VARCHAR(30) DEFAULT NULL AFTER email')) {
        return false;
    }

    if (!mysqli_query($conn, 'ALTER TABLE db_login MODIFY COLUMN password VARCHAR(255) NOT NULL')) {
        return false;
    }

    $columns = getLoginColumns($conn);

    if (!in_array('role', $columns, true) && !mysqli_query($conn, "ALTER TABLE db_login ADD COLUMN role ENUM('user', 'admin', 'tour_guide') NOT NULL DEFAULT 'user' AFTER password")) {
        return false;
    } else {
        mysqli_query($conn, "ALTER TABLE db_login MODIFY COLUMN role ENUM('user', 'admin', 'tour_guide') NOT NULL DEFAULT 'user'");
    }

    $columns = getLoginColumns($conn);

    if (!in_array('last_login', $columns, true) && !mysqli_query($conn, 'ALTER TABLE db_login ADD COLUMN last_login DATETIME DEFAULT NULL AFTER role')) {
        return false;
    }

    $columns = getLoginColumns($conn);

    if (!in_array('created_at', $columns, true) && !mysqli_query($conn, 'ALTER TABLE db_login ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER last_login')) {
        return false;
    }

    $columns = getLoginColumns($conn);

    if (!in_array('updated_at', $columns, true) && !mysqli_query($conn, 'ALTER TABLE db_login ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at')) {
        return false;
    }

    if (!hasLoginIndex($conn, 'db_login_email_unique')) {
        @mysqli_query($conn, 'ALTER TABLE db_login ADD UNIQUE KEY db_login_email_unique (email)');
    }

    return true;
}

if (!syncLoginTable($conn)) {
    die("<div style='color:red; text-align:center;'><h3>Gagal menyiapkan tabel db_login!</h3><p>Pesan Error: " . mysqli_error($conn) . '</p></div>');
}

$pesan = '';

if (isset($_POST['register'])) {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $pesan = "<div style='color: red; padding: 5px;'>Email dan password wajib diisi!</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "<div style='color: red; padding: 5px;'>Format email tidak valid!</div>";
    } else {
        $checkStmt = mysqli_prepare($conn, 'SELECT id FROM db_login WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($checkStmt, 's', $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $pesan = "<div style='color: red; background:#ffebee; padding:10px; border:1px solid red; border-radius:5px;'><b>GAGAL DAFTAR:</b> Email sudah terdaftar di tabel db_login.</div>";
        } else {
            $nama = strstr($email, '@', true) ?: 'User';
            $passwordHashed = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            $insertStmt = mysqli_prepare($conn, 'INSERT INTO db_login (nama, email, password, role) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($insertStmt, 'ssss', $nama, $email, $passwordHashed, $role);

            if (mysqli_stmt_execute($insertStmt)) {
                $pesan = "<div style='color: green; background:#e8f5e9; padding:10px; border:1px solid green; border-radius:5px;'><b>REGISTRASI BERHASIL!</b> Email <b>" . htmlspecialchars($email) . "</b> sekarang sudah masuk ke tabel <b>db_login</b> di phpMyAdmin.</div>";
            } else {
                $pesan = "<div style='color: red; background:#ffebee; padding:10px; border:1px solid red; border-radius:5px;'><b>GAGAL DAFTAR:</b> " . mysqli_error($conn) . '</div>';
            }
        }

        mysqli_stmt_close($checkStmt);
    }
}

if (isset($_POST['login'])) {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $passwordInput = $_POST['password'] ?? '';

    if ($email === '' || $passwordInput === '') {
        $pesan = "<div style='color: red; padding: 5px;'>Email dan password wajib diisi!</div>";
    } else {
        $selectStmt = mysqli_prepare($conn, 'SELECT id, nama, email, password, role FROM db_login WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($selectStmt, 's', $email);
        mysqli_stmt_execute($selectStmt);
        $result = mysqli_stmt_get_result($selectStmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;

        if ($row && password_verify($passwordInput, $row['password'])) {
            $_SESSION['user_id']    = $row['id'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_nama']  = $row['nama'] ?: (strstr($row['email'], '@', true) ?: $row['email']);
            $_SESSION['user_role']  = $row['role'];
            $_SESSION['logged_in']  = true;

            // Update last_login
            mysqli_query($conn, "UPDATE db_login SET last_login = NOW() WHERE id = " . (int)$row['id']);

            // Redirect berdasarkan role
            if ($row['role'] === 'admin') {
                header('Location: admin_gate.php');
            } elseif ($row['role'] === 'tour_guide') {
                header('Location: tour_guide_dashboard.php');
            } else {
                header('Location: user_dashboard.php');
            }
            exit;
        }

        $pesan = $row
            ? "<div style='color: red; padding: 5px;'>Password salah!</div>"
            : "<div style='color: red; padding: 5px;'>Email tidak ditemukan di database!</div>";

        mysqli_stmt_close($selectStmt);
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: db_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Login TravelIndo</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; margin: 0; padding: 40px 20px; display: flex; flex-direction: column; align-items: center; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; max-width: 420px; text-align: center; margin-bottom: 25px; }
        .card h2 { margin-top: 0; color: #333; }
        input { width: 100%; padding: 12px; margin: 8px 0 15px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; margin-bottom: 10px; transition: 0.2s; }
        button:hover { opacity: 0.9; }
        .btn-blue { background: #1877f2; color: white; }
        .btn-green { background: #42b72a; color: white; }
        .btn-red { background: #d93025; color: white; }
        .pesan-box { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; word-break: break-all; }
        th { background-color: #f8f9fa; color: #333; }
    </style>
</head>
<style>
    .db-nav { display:flex; gap:10px; margin-bottom:24px; justify-content:center; flex-wrap:wrap; }
    .db-nav a { padding:8px 18px; border-radius:25px; text-decoration:none; font-size:.85rem; font-weight:600; transition:.2s; background:#fff; color:#555; border:1.5px solid #ddd; }
    .db-nav a:hover, .db-nav a.active { background:#1877f2; color:#fff; border-color:#1877f2; }
</style>
<body>

<!-- Navigasi Antar Database -->
<div class="db-nav">
    <a href="db_login.php" class="active"> Database Login</a>
    <a href="db_booking.php"> Database Booking</a>
    <a href="db_payment.php"> Database Pembayaran</a>
</div>

<div class="card">
    <?php if (isset($_SESSION['user_email'])) : ?>
        <h2>Selamat Datang!</h2>
        <p style="color:#555;">Status: <span style="color:green; font-weight:bold;">Telah Login</span></p>
        <div style="background:#eef; padding:15px; border-radius:8px; margin-bottom:16px; text-align:left;">
            <b style="font-size:1.05rem"><?= htmlspecialchars($_SESSION['user_nama'] ?? $_SESSION['user_email']) ?></b><br>
            <span style="color:#666;font-size:.9rem"><?= htmlspecialchars($_SESSION['user_email']) ?></span><br>
            <?php $role = $_SESSION['user_role'] ?? 'user'; ?>
            <span style="display:inline-block;margin-top:8px;padding:3px 12px;border-radius:20px;font-size:.75rem;font-weight:700;
                <?= $role === 'admin' ? 'background:#fff3eb;color:#ff6b35;border:1px solid #ffd0b5' : 'background:#ebf4ff;color:#1877f2;border:1px solid #bee3f8' ?>">
                <?= $role === 'admin' ? '⚙️ Administrator' : ' Pelanggan (User)' ?>
            </span>
        </div>
        <?php
        if ($role === 'admin') {
            $dashUrl = 'admin_gate.php';
        } elseif ($role === 'tour_guide') {
            $dashUrl = 'tour_guide_dashboard.php';
        } else {
            $dashUrl = 'user_dashboard.php';
        }
        ?>
        <a href="<?= $dashUrl ?>">
            <button class="btn-blue" style="margin-bottom:10px">
                <?= $role === 'admin' ? '⚙️ Buka Admin Dashboard' : ($role === 'tour_guide' ? '🗺️ Buka Tour Guide Dashboard' : ' Buka User Dashboard') ?>
            </button>
        </a>
        <a href="index.php"><button style="background:#10b981;color:white;width:100%;padding:12px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;margin-bottom:10px"> Home</button></a>
        <a href="?logout=1"><button class="btn-red"> KELUAR (LOGOUT)</button></a>
    <?php else : ?>
        <h2>Portal TravelIndo</h2>
        <p style="font-size:.85rem;color:#888;margin-bottom:12px">
            Masuk atau daftar untuk mengelola booking wisata Anda.<br>
            <a href="login.html" style="color:#ff6b35;font-weight:700">→ Gunakan halaman login modern</a>
        </p>
        <div class="pesan-box"><?= $pesan ?></div>
        <form method="POST">
            <h4 style="text-align:left; margin:0 0 5px 0; color:#444;">Email</h4>
            <input type="email" name="email" placeholder="Masukkan email kamu..." required>
            <h4 style="text-align:left; margin:0 0 5px 0; color:#444;">Password</h4>
            <input type="password" name="password" placeholder="Masukkan password..." required>
            <button type="submit" name="login" class="btn-blue">MASUK</button>
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            <button type="submit" name="register" class="btn-green">DAFTAR BARU</button>
        </form>
    <?php endif; ?>
</div>
<div class="card" style="max-width: 800px;">
    <h2>️ Data Semua Pengguna</h2>
    <p style="font-size:13px; color:#666; margin-top:-5px;">Isi langsung dari tabel <b>db_login</b> - menampilkan role setiap akun</p>
    <table>
        <tr>
            <th style="width:6%">ID</th>
            <th style="width:18%">Nama</th>
            <th style="width:25%">Email</th>
            <th style="width:10%">Role</th>
            <th style="width:41%">Password Hash</th>
        </tr>
        <?php
        $dbData = mysqli_query($conn, 'SELECT id, nama, email, role, password FROM db_login ORDER BY role ASC, created_at DESC');
        if ($dbData && mysqli_num_rows($dbData) > 0) {
            while ($row = mysqli_fetch_assoc($dbData)) {
                $isTourGuide = ($row['role'] === 'tour_guide');
                $isAdmin     = ($row['role'] === 'admin');
                if ($isAdmin) {
                    $roleStyle = "background:#fff3eb;color:#ff6b35;border:1px solid #ffd0b5";
                    $roleLabel = '⚙️ admin';
                } elseif ($isTourGuide) {
                    $roleStyle = "background:#ecfdf5;color:#10b981;border:1px solid #a7f3d0";
                    $roleLabel = '🗺️ guide';
                } else {
                    $roleStyle = "background:#ebf4ff;color:#1877f2;border:1px solid #bee3f8";
                    $roleLabel = '👤 user';
                }
                echo "<tr" . ($isAdmin ? " style='background:#fffaf7'" : ($isTourGuide ? " style='background:#f6fdfa'" : '')) . ">";
                echo '<td>' . htmlspecialchars((string)$row['id']) . '</td>';
                echo '<td><b>' . htmlspecialchars($row['nama'] ?: '-') . '</b></td>';
                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                echo "<td><span style='display:inline-block;padding:2px 9px;border-radius:20px;font-size:.75rem;font-weight:700;$roleStyle'>$roleLabel</span></td>";
                echo "<td style='font-family:monospace;font-size:11px;color:#888;max-width:200px;overflow:hidden;text-overflow:ellipsis'>" . htmlspecialchars($row['password']) . '</td>';
                echo '</tr>';
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;color:red;padding:20px'>Tabel masih kosong!</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
