<?php
/**
 * TravelIndo - Database Connection Helper
 * Membaca konfigurasi dari .env (Laravel) dan membuat koneksi PDO ke MySQL
 */

function loadEnv(string $path): array {
    $env = [];
    if (!file_exists($path)) return $env;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || $line[0] === '#') continue;
        if (strpos($line, '=') === false) continue;
        [$key, $val] = explode('=', $line, 2);
        $env[trim($key)] = trim($val);
    }
    return $env;
}

function getDB(): ?PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    // Prioritas: .env di root project (Laravel)
    $env = loadEnv(dirname(__DIR__) . '/.env');
    // Fallback opsional jika suatu saat ingin pisah konfigurasi
    if (!$env) {
        $env = loadEnv(__DIR__ . '/travel.env');
    }

    $host = $env['DB_HOST']     ?? '127.0.0.1';
    $port = $env['DB_PORT']     ?? '3306';
    $db   = $env['DB_DATABASE'] ?? 'travelindo';
    $user = $env['DB_USERNAME'] ?? 'root';
    $pass = $env['DB_PASSWORD'] ?? '';

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        // Auto-migration & seeding for Tour Guide
        try {
            // Update db_login role enum
            $pdo->exec("ALTER TABLE db_login MODIFY COLUMN role ENUM('user', 'admin', 'tour_guide') NOT NULL DEFAULT 'user'");

            // Update bookings columns
            $cols = $pdo->query("SHOW COLUMNS FROM bookings")->fetchAll(PDO::FETCH_COLUMN, 0);
            if (!in_array('guide_id', $cols, true)) {
                $pdo->exec("ALTER TABLE bookings ADD COLUMN guide_id INT UNSIGNED DEFAULT NULL AFTER status");
            }
            if (!in_array('catatan_guide', $cols, true)) {
                $pdo->exec("ALTER TABLE bookings ADD COLUMN catatan_guide TEXT DEFAULT NULL AFTER guide_id");
            }

            // Seed demo guide if not exists
            $checkGuide = $pdo->prepare("SELECT id FROM db_login WHERE email = ?");
            $checkGuide->execute(['guide@travelindo.id']);
            if (!$checkGuide->fetch()) {
                $hash = password_hash('password', PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO db_login (nama, email, telepon, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute(['Indra Pemandu', 'guide@travelindo.id', '+62 812-0000-0003', $hash, 'tour_guide']);
            }
        } catch (Exception $e) {
            error_log('Tour Guide Migration/Seeding Error: ' . $e->getMessage());
        }

        return $pdo;
    } catch (PDOException $e) {
        error_log('DB Connection Error: ' . $e->getMessage());
        return null;
    }
}

/**
 * Harga paket berdasarkan nama paket
 */
function getPackagePrice(string $paket): int {
    $prices = [
        'Paket Hemat'   => 2500000,
        'Paket Standar'  => 4500000,
        'Paket Premium'  => 7500000,
        'Paket Luxury'   => 12000000,
        'Paket Grup'     => 3500000,
        'Paket Custom'   => 0,
    ];
    return $prices[$paket] ?? 0;
}

/**
 * Format Rupiah
 */
function formatRupiah(int $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
