-- SQL SCRIPT: Tambah Kolom Suspend ke Tabel Users
-- Copy & Paste semua command ini ke phpMyAdmin atau MySQL client

-- ============================================================================
-- TAMBAH KOLOM SUSPEND KE TABEL USERS
-- ============================================================================

-- 1. Tambah kolom is_suspended (boolean - status suspend)
ALTER TABLE `users` ADD COLUMN `is_suspended` TINYINT(1) NOT NULL DEFAULT 0 AFTER `email_verified_at`;

-- 2. Tambah kolom suspended_until (timestamp - kapan suspend berakhir)
ALTER TABLE `users` ADD COLUMN `suspended_until` TIMESTAMP NULL AFTER `is_suspended`;

-- 3. Tambah kolom suspended_at (timestamp - kapan suspend dimulai)
ALTER TABLE `users` ADD COLUMN `suspended_at` TIMESTAMP NULL AFTER `suspended_until`;

-- 4. Tambah kolom suspended_by (int - ID admin yang suspend)
ALTER TABLE `users` ADD COLUMN `suspended_by` BIGINT UNSIGNED NULL AFTER `suspended_at`;

-- 5. Tambah kolom suspension_reason (text - alasan suspend)
ALTER TABLE `users` ADD COLUMN `suspension_reason` LONGTEXT NULL AFTER `suspended_by`;

-- 6. Tambah index untuk performa query
ALTER TABLE `users` ADD INDEX `idx_suspended_until` (`suspended_until`);

-- ============================================================================
-- VERIFIKASI (jalankan setelah tambah kolom)
-- ============================================================================

-- Cek struktur tabel users (harus ada kolom baru)
DESCRIBE `users`;

-- Atau lebih detail:
SHOW COLUMNS FROM `users` WHERE `Field` IN ('is_suspended', 'suspended_until', 'suspended_at', 'suspended_by', 'suspension_reason');

-- ============================================================================
-- JIKA INGIN ROLLBACK (DELETE KOLOM)
-- ============================================================================

-- ALTER TABLE `users` DROP COLUMN `is_suspended`;
-- ALTER TABLE `users` DROP COLUMN `suspended_until`;
-- ALTER TABLE `users` DROP COLUMN `suspended_at`;
-- ALTER TABLE `users` DROP COLUMN `suspended_by`;
-- ALTER TABLE `users` DROP COLUMN `suspension_reason`;
-- ALTER TABLE `users` DROP INDEX `idx_suspended_until`;

-- ============================================================================
