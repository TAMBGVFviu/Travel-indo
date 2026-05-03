-- ============================================================
-- TravelIndo Database Schema for Laragon / phpMyAdmin
-- Jalankan file ini jika ingin membuat database dan tabel secara manual
-- ============================================================

CREATE DATABASE IF NOT EXISTS travelindo
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE travelindo;

-- Tabel db_login (Login & Register)
CREATE TABLE IF NOT EXISTS db_login (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama            VARCHAR(100) DEFAULT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    telepon         VARCHAR(30) DEFAULT NULL,
    password        VARCHAR(255) NOT NULL,
    role            ENUM('user','admin') NOT NULL DEFAULT 'user',
    last_login      DATETIME DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password default admin contoh: password
INSERT IGNORE INTO db_login (nama, email, telepon, password, role) VALUES
('Admin TravelIndo', 'admin@travelindo.id', '+62 812-0000-0000',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Tabel Bookings
CREATE TABLE IF NOT EXISTS bookings (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    booking_code    VARCHAR(20) NOT NULL UNIQUE,
    nama            VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    telepon         VARCHAR(30) NOT NULL,
    asal            VARCHAR(100) DEFAULT NULL,
    paket           VARCHAR(50) NOT NULL,
    destinasi       VARCHAR(100) NOT NULL,
    tanggal         DATE NOT NULL,
    jumlah_orang    VARCHAR(20) NOT NULL,
    durasi          VARCHAR(20) DEFAULT NULL,
    budget          VARCHAR(30) DEFAULT NULL,
    catatan         TEXT DEFAULT NULL,
    status          ENUM('pending','confirmed','paid','completed','cancelled') DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Transactions (Pembayaran)
CREATE TABLE IF NOT EXISTS transactions (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    booking_id        INT UNSIGNED NOT NULL,
    transaction_code  VARCHAR(25) NOT NULL UNIQUE,
    amount            DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    dp_amount         DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    payment_method    ENUM('transfer_bank','ewallet','credit_card','cash','qris') NOT NULL DEFAULT 'transfer_bank',
    payment_status    ENUM('unpaid','dp_paid','fully_paid','refunded') NOT NULL DEFAULT 'unpaid',
    bank_name         VARCHAR(50) DEFAULT NULL,
    rekening_no       VARCHAR(50) DEFAULT NULL,
    nama_pengirim     VARCHAR(100) DEFAULT NULL,
    paid_at           DATETIME DEFAULT NULL,
    notes             TEXT DEFAULT NULL,
    bukti_bayar       VARCHAR(255) DEFAULT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO bookings (booking_code, nama, email, telepon, asal, paket, destinasi, tanggal, jumlah_orang, durasi, budget, catatan, status) VALUES
('TI-DEMO0001', 'Rani Kusuma', 'rani@email.com', '+62 812-1111-2222', 'Jakarta', 'Paket Premium', 'Bromo', '2026-04-15', '2', '3D2N', '5-10jt', 'Mau sunrise tour', 'confirmed'),
('TI-DEMO0002', 'Hendra Wijaya', 'hendra@email.com', '+62 813-3333-4444', 'Surabaya', 'Paket Grup', 'Bali', '2026-05-01', '10+', '5D4N', '>20jt', 'Grup keluarga 15 orang', 'paid'),
('TI-DEMO0003', 'Maya Sari', 'maya@email.com', '+62 857-5555-6666', 'Bandung', 'Paket Luxury', 'Raja Ampat', '2026-06-10', '2', '7D6N', '10-20jt', 'Honeymoon trip', 'pending');

INSERT IGNORE INTO transactions (booking_id, transaction_code, amount, dp_amount, payment_method, payment_status, notes) VALUES
(1, 'TRX-DEMO00001', 7500000, 2250000, 'transfer_bank', 'dp_paid', 'DP sudah dibayar via BCA'),
(2, 'TRX-DEMO00002', 3500000, 3500000, 'ewallet', 'fully_paid', 'Lunas via GoPay'),
(3, 'TRX-DEMO00003', 12000000, 0, 'credit_card', 'unpaid', 'Menunggu pembayaran');
