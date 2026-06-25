-- ============================================================
--  TravelIndo — Setup Role Admin & User
--  Jalankan file ini di phpMyAdmin → tab SQL
--  atau via: mysql -u root travelindo < setup_roles.sql
-- ============================================================

-- 1. Pastikan kolom 'role' ada di tabel db_login
ALTER TABLE `db_login` 
    MODIFY COLUMN `role` ENUM('user','admin','tour_guide') NOT NULL DEFAULT 'user';

-- 2. Pastikan kolom 'last_login' ada
ALTER TABLE `db_login`
    ADD COLUMN IF NOT EXISTS `last_login` DATETIME DEFAULT NULL;

-- ============================================================
--  BUAT AKUN ADMIN DEMO
--  Password: Admin123  (sudah di-hash dengan bcrypt)
-- ============================================================
INSERT INTO `db_login` (`nama`, `email`, `telepon`, `password`, `role`)
VALUES (
    'Administrator',
    'admin@travelindo.id',
    '+62 812-0000-0001',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'admin'
)
ON DUPLICATE KEY UPDATE
    `role` = 'admin',
    `nama` = IF(`nama` = '' OR `nama` IS NULL, 'Administrator', `nama`);

-- ============================================================
--  BUAT AKUN USER DEMO
--  Password: User123
-- ============================================================
INSERT INTO `db_login` (`nama`, `email`, `telepon`, `password`, `role`)
VALUES (
    'Budi Santoso',
    'user@travelindo.id',
    '+62 812-0000-0002',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'user'
)
ON DUPLICATE KEY UPDATE
    `role` = 'user';

-- ============================================================
--  UBAH USER MENJADI ADMIN (ganti email sesuai kebutuhan)
-- ============================================================
-- UPDATE `db_login` SET `role` = 'admin' WHERE `email` = 'email-anda@gmail.com';

-- ============================================================
--  BUAT AKUN TOUR GUIDE DEMO
--  Password: password
-- ============================================================
INSERT INTO `db_login` (`nama`, `email`, `telepon`, `password`, `role`)
VALUES (
    'Indra Pemandu',
    'guide@travelindo.id',
    '+62 812-0000-0003',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'tour_guide'
)
ON DUPLICATE KEY UPDATE
    `role` = 'tour_guide';

-- ============================================================
--  CEK DATA
-- ============================================================
SELECT `id`, `nama`, `email`, `role`, `last_login`, `created_at`
FROM `db_login`
ORDER BY `created_at` DESC;
