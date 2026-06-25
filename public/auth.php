<?php
/**
 * TravelIndo Authentication API
 * Menangani login dan register via AJAX (JSON response)
 * Menggunakan tabel db_login di MySQL Laragon
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db_connect.php';

const LOGIN_TABLE = 'db_login';

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'config':
        handleConfig();
        break;
    case 'register':
        handleRegister();
        break;
    case 'login':
        handleLogin();
        break;
    case 'google_login':
        handleGoogleLogin();
        break;
    case 'logout':
        handleLogout();
        break;
    case 'check':
        handleCheck();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak valid.']);
        break;
}

function handleConfig(): void
{
    $clientId = readEnvValue('GOOGLE_CLIENT_ID') ?? '';
    echo json_encode([
        'success' => true,
        'google' => [
            'client_id' => $clientId,
            'configured' => $clientId !== '',
        ],
    ]);
}

function readEnvValue(string $key): ?string
{
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return $val;
    }

    $envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
    if (!is_file($envPath) || !is_readable($envPath)) {
        return null;
    }

    $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!is_array($lines)) {
        return null;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }

        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        if ($k !== $key) {
            continue;
        }

        $v = trim($v);
        if ($v === '') {
            return '';
        }

        // strip quotes
        if (
            (str_starts_with($v, '"') && str_ends_with($v, '"')) ||
            (str_starts_with($v, "'") && str_ends_with($v, "'"))
        ) {
            $v = substr($v, 1, -1);
        }

        return $v;
    }

    return null;
}

function fetchJson(string $url, int $timeoutSeconds = 8): ?array
{
    $ctx = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => $timeoutSeconds,
            'header' => "Accept: application/json\r\n",
        ],
    ]);

    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) {
        return null;
    }

    $json = json_decode($raw, true);
    return is_array($json) ? $json : null;
}

function verifyGoogleIdToken(string $idToken): array
{
    $clientId = readEnvValue('GOOGLE_CLIENT_ID') ?? '';
    if ($clientId === '') {
        return ['ok' => false, 'message' => 'Server belum dikonfigurasi untuk Google Login (GOOGLE_CLIENT_ID kosong).'];
    }

    $tokenInfoUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($idToken);
    $payload = fetchJson($tokenInfoUrl);
    if (!$payload) {
        return ['ok' => false, 'message' => 'Gagal verifikasi Google token (tokeninfo tidak bisa diakses).'];
    }

    if (!empty($payload['error_description']) || !empty($payload['error'])) {
        return ['ok' => false, 'message' => $payload['error_description'] ?? ($payload['error'] ?? 'Token Google tidak valid.')];
    }

    $aud = (string)($payload['aud'] ?? '');
    if ($aud !== $clientId) {
        return ['ok' => false, 'message' => 'Google token tidak cocok dengan Client ID aplikasi.'];
    }

    $email = strtolower(trim((string)($payload['email'] ?? '')));
    if ($email === '') {
        return ['ok' => false, 'message' => 'Google token tidak memiliki email. Pastikan scope email aktif.'];
    }

    return ['ok' => true, 'payload' => $payload];
}

function getAuthDB(): ?PDO
{
    $pdo = getDB();
    if (!$pdo) {
        return null;
    }

    return ensureLoginTable($pdo) ? $pdo : null;
}

function getLoginColumns(PDO $pdo): array
{
    return $pdo->query('SHOW COLUMNS FROM ' . LOGIN_TABLE)->fetchAll(PDO::FETCH_COLUMN, 0);
}

function hasLoginIndex(PDO $pdo, string $indexName): bool
{
    $indexes = $pdo->query('SHOW INDEX FROM ' . LOGIN_TABLE)->fetchAll(PDO::FETCH_ASSOC);
    foreach ($indexes as $index) {
        if (($index['Key_name'] ?? '') === $indexName) {
            return true;
        }
    }

    return false;
}

function syncLoginTable(PDO $pdo): void
{
    $columns = getLoginColumns($pdo);

    if (!in_array('id', $columns, true)) {
        $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' ADD COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');
        $columns = getLoginColumns($pdo);
    }

    if (!in_array('nama', $columns, true)) {
        $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' ADD COLUMN nama VARCHAR(100) DEFAULT NULL AFTER id');
        $columns = getLoginColumns($pdo);
    }

    $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' MODIFY COLUMN email VARCHAR(150) NOT NULL');

    if (!in_array('telepon', $columns, true)) {
        $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' ADD COLUMN telepon VARCHAR(30) DEFAULT NULL AFTER email');
        $columns = getLoginColumns($pdo);
    }

    $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' MODIFY COLUMN password VARCHAR(255) NOT NULL');

    if (!in_array('role', $columns, true)) {
        $pdo->exec("ALTER TABLE " . LOGIN_TABLE . " ADD COLUMN role ENUM('user', 'admin', 'tour_guide') NOT NULL DEFAULT 'user' AFTER password");
        $columns = getLoginColumns($pdo);
    } else {
        $pdo->exec("ALTER TABLE " . LOGIN_TABLE . " MODIFY COLUMN role ENUM('user', 'admin', 'tour_guide') NOT NULL DEFAULT 'user'");
    }

    if (!in_array('last_login', $columns, true)) {
        $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' ADD COLUMN last_login DATETIME DEFAULT NULL AFTER role');
        $columns = getLoginColumns($pdo);
    }

    if (!in_array('created_at', $columns, true)) {
        $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER last_login');
        $columns = getLoginColumns($pdo);
    }

    if (!in_array('updated_at', $columns, true)) {
        $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at');
    }

    if (!hasLoginIndex($pdo, 'db_login_email_unique')) {
        try {
            $pdo->exec('ALTER TABLE ' . LOGIN_TABLE . ' ADD UNIQUE KEY db_login_email_unique (email)');
        } catch (PDOException $e) {
            error_log('Auth index warning: ' . $e->getMessage());
        }
    }
}

function ensureLoginTable(PDO $pdo): bool
{
    $sql = <<<SQL
CREATE TABLE IF NOT EXISTS db_login (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) DEFAULT NULL,
    email VARCHAR(150) NOT NULL,
    telepon VARCHAR(30) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY db_login_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;

    try {
        $pdo->exec($sql);
        syncLoginTable($pdo);
        return true;
    } catch (PDOException $e) {
        error_log('Auth table error: ' . $e->getMessage());
        return false;
    }
}

function buildDisplayName(array $user): string
{
    if (!empty($user['nama'])) {
        return $user['nama'];
    }

    return strstr($user['email'], '@', true) ?: $user['email'];
}

function handleRegister(): void
{
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $telepon = trim($_POST['telepon'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'Nama, email, dan password wajib diisi.']);
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Format email tidak valid.']);
        return;
    }

    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter.']);
        return;
    }

    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => 'Password dan konfirmasi tidak cocok.']);
        return;
    }

    $pdo = getAuthDB();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Gagal terhubung ke database. Pastikan MySQL/Laragon sedang berjalan.']);
        return;
    }

    $stmt = $pdo->prepare('SELECT id FROM ' . LOGIN_TABLE . ' WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar. Silakan gunakan email lain atau login.']);
        return;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO ' . LOGIN_TABLE . ' (nama, email, telepon, password, role) VALUES (?, ?, ?, ?, ?)'
    );

    $result = $stmt->execute([
        $nama,
        $email,
        $telepon !== '' ? $telepon : null,
        $hashedPassword,
        'user',
    ]);

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Registrasi berhasil. Data akun sudah tersimpan di tabel db_login.',
        ]);
        return;
    }

    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data. Coba lagi.']);
}

function handleLogin(): void
{
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $requestedRole = trim($_POST['role'] ?? '');

    if ($email === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'Email dan password wajib diisi.']);
        return;
    }

    $pdo = getAuthDB();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Gagal terhubung ke database. Pastikan MySQL/Laragon sedang berjalan.']);
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM ' . LOGIN_TABLE . ' WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        // Jika requestedRole adalah tour_guide, otomatis daftarkan akun baru agar mempermudah login
        if ($requestedRole === 'tour_guide') {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO ' . LOGIN_TABLE . ' (nama, email, password, role, last_login) VALUES (?, ?, ?, ?, NOW())'
            );
            $displayName = strstr($email, '@', true) ?: $email;
            $result = $stmt->execute([$displayName, $email, $hashedPassword, 'tour_guide']);
            if ($result) {
                $stmt = $pdo->prepare('SELECT * FROM ' . LOGIN_TABLE . ' WHERE email = ? LIMIT 1');
                $stmt->execute([$email]);
                $user = $stmt->fetch();
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal membuat akun Tour Guide baru.']);
                return;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Email tidak ditemukan. Silakan daftar terlebih dahulu.']);
            return;
        }
    }

    if (!password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password salah. Silakan coba lagi.']);
        return;
    }

    // Jika masuk lewat form tour guide dan role saat ini masih 'user', upgrade ke 'tour_guide'
    if ($requestedRole === 'tour_guide' && $user['role'] === 'user') {
        $upd = $pdo->prepare('UPDATE ' . LOGIN_TABLE . ' SET role = ? WHERE id = ?');
        $upd->execute(['tour_guide', $user['id']]);
        $user['role'] = 'tour_guide';
    }

    $displayName = buildDisplayName($user);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nama'] = $displayName;
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['logged_in'] = true;

    $stmt = $pdo->prepare('UPDATE ' . LOGIN_TABLE . ' SET last_login = NOW() WHERE id = ?');
    $stmt->execute([$user['id']]);

    // Tentukan redirect berdasarkan role
    if ($user['role'] === 'admin') {
        $redirectUrl = 'admin_gate.php';
    } elseif ($user['role'] === 'tour_guide') {
        $redirectUrl = 'tour_guide_dashboard.php';
    } else {
        $redirectUrl = 'user_dashboard.php';
    }

    echo json_encode([
        'success' => true,
        'message' => 'Login berhasil. Selamat datang, ' . $displayName . '!',
        'redirect' => $redirectUrl,
        'user' => [
            'id' => $user['id'],
            'nama' => $displayName,
            'email' => $user['email'],
            'role' => $user['role'],
        ],
    ]);
}

function handleGoogleLogin(): void
{
    $credential = trim($_POST['credential'] ?? '');
    $requestedRole = trim($_POST['role'] ?? '');
    if ($credential === '') {
        echo json_encode(['success' => false, 'message' => 'Credential Google kosong.']);
        return;
    }

    $verify = verifyGoogleIdToken($credential);
    if (empty($verify['ok'])) {
        echo json_encode(['success' => false, 'message' => $verify['message'] ?? 'Token Google tidak valid.']);
        return;
    }

    $payload = $verify['payload'] ?? [];
    $email = strtolower(trim((string)($payload['email'] ?? '')));
    $nama = trim((string)($payload['name'] ?? ''));
    if ($nama === '') {
        $nama = strstr($email, '@', true) ?: $email;
    }

    // -- Email Admin yang diizinkan mendapat role admin secara otomatis --
    $ADMIN_EMAILS = ['akbarnice0991@gmail.com'];
    
    $assignedRole = 'user';
    if (in_array($email, $ADMIN_EMAILS, true)) {
        $assignedRole = 'admin';
    } elseif ($requestedRole === 'tour_guide') {
        $assignedRole = 'tour_guide';
    }

    $pdo = getAuthDB();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Gagal terhubung ke database. Pastikan MySQL/Laragon sedang berjalan.']);
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM ' . LOGIN_TABLE . ' WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        // User baru: buat akun dengan role yang sesuai
        try {
            $randomSecret = bin2hex(random_bytes(16));
        } catch (Throwable $e) {
            $randomSecret = uniqid('g_', true);
        }
        $hashedPassword = password_hash($randomSecret, PASSWORD_DEFAULT);

        $ins = $pdo->prepare(
            'INSERT INTO ' . LOGIN_TABLE . ' (nama, email, telepon, password, role, last_login) VALUES (?, ?, ?, ?, ?, NOW())'
        );
        $ok = $ins->execute([$nama, $email, null, $hashedPassword, $assignedRole]);
        if (!$ok) {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan akun Google ke database.']);
            return;
        }

        $stmt = $pdo->prepare('SELECT * FROM ' . LOGIN_TABLE . ' WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
    } else {
        // User sudah ada: sync role jika email termasuk daftar admin ATAU jika requestedRole adalah tour_guide dan rolenya masih 'user'
        if (in_array($email, $ADMIN_EMAILS, true) && $user['role'] !== 'admin') {
            $pdo->prepare('UPDATE ' . LOGIN_TABLE . ' SET role = ? WHERE id = ?')
                ->execute(['admin', $user['id']]);
        } elseif ($requestedRole === 'tour_guide' && $user['role'] === 'user') {
            $pdo->prepare('UPDATE ' . LOGIN_TABLE . ' SET role = ? WHERE id = ?')
                ->execute(['tour_guide', $user['id']]);
        }

        // update name if empty, and touch last_login
        $upd = $pdo->prepare(
            'UPDATE ' . LOGIN_TABLE . ' SET last_login = NOW(), nama = COALESCE(NULLIF(nama, \'\'), ?) WHERE id = ?'
        );
        $upd->execute([$nama, $user['id']]);

        $stmt = $pdo->prepare('SELECT * FROM ' . LOGIN_TABLE . ' WHERE id = ? LIMIT 1');
        $stmt->execute([$user['id']]);
        $user = $stmt->fetch();
    }

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Akun Google tersimpan, tapi gagal memuat data user.']);
        return;
    }

    $displayName = buildDisplayName($user);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nama'] = $displayName;
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['logged_in'] = true;

    // Tentukan redirect berdasarkan role
    if ($user['role'] === 'admin') {
        $redirectUrl = 'admin_gate.php';
    } elseif ($user['role'] === 'tour_guide') {
        $redirectUrl = 'tour_guide_dashboard.php';
    } else {
        $redirectUrl = 'user_dashboard.php';
    }

    echo json_encode([
        'success' => true,
        'message' => 'Login Google berhasil. Selamat datang, ' . $displayName . '!',
        'redirect' => $redirectUrl,
        'user' => [
            'id' => $user['id'],
            'nama' => $displayName,
            'email' => $user['email'],
            'role' => $user['role'],
            'provider' => 'google',
        ],
    ]);
}

function handleLogout(): void
{
    $_SESSION = [];
    session_destroy();

    // Hapus cookie session agar benar-benar bersih (mendukung ganti akun)
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'] ?? '/',
            $params['domain'] ?? '',
            (bool)($params['secure'] ?? false),
            (bool)($params['httponly'] ?? true)
        );
    }

    echo json_encode(['success' => true, 'message' => 'Anda telah logout.']);
}

function handleCheck(): void
{
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        echo json_encode([
            'success' => true,
            'logged_in' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'nama' => $_SESSION['user_nama'],
                'email' => $_SESSION['user_email'],
                'role' => $_SESSION['user_role'],
            ],
        ]);
        return;
    }

    echo json_encode(['success' => true, 'logged_in' => false]);
}
