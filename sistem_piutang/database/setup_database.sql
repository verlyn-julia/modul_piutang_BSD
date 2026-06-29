-- ============================================================
--  Grosir Sembako - Modul Piutang
--  Database Setup SQL
--  Jalankan file ini di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS `grosir_sembako`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `grosir_sembako`;

-- -------------------------------------------------------
-- Table: users
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100)    NOT NULL,
  `username`   VARCHAR(50)     NOT NULL UNIQUE,
  `password`   VARCHAR(255)    NOT NULL,
  `role`       ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- Table: konsumen
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `konsumen` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100)    NOT NULL,
  `no_telp`    VARCHAR(20)     NOT NULL,
  `alamat`     TEXT            NOT NULL,
  `email`      VARCHAR(100)    NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- Table: piutang
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `piutang` (
  `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_konsumen`   BIGINT UNSIGNED NOT NULL,
  `no_faktur`     VARCHAR(50)     NOT NULL UNIQUE,
  `total_piutang` DECIMAL(15,2)   NOT NULL,
  `sisa_piutang`  DECIMAL(15,2)   NOT NULL,
  `jatuh_tempo`   DATE            NOT NULL,
  `status`        ENUM('belum_bayar','sebagian','lunas') NOT NULL DEFAULT 'belum_bayar',
  `keterangan`    VARCHAR(255)    NULL,
  `created_at`    TIMESTAMP NULL DEFAULT NULL,
  `updated_at`    TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_konsumen`) REFERENCES `konsumen`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- Table: pembayaran_piutang
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pembayaran_piutang` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_piutang`   BIGINT UNSIGNED NOT NULL,
  `jumlah_bayar` DECIMAL(15,2)   NOT NULL,
  `tanggal_bayar` DATE           NOT NULL,
  `metode_bayar` ENUM('tunai','transfer','cek') NOT NULL DEFAULT 'tunai',
  `catatan`      VARCHAR(255)    NULL,
  `created_at`   TIMESTAMP NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_piutang`) REFERENCES `piutang`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- Table: migrations (required by Laravel)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch`     INT          NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- Data: users
-- Password: admin123 dan kasir123 (bcrypt)
-- -------------------------------------------------------
INSERT INTO `users` (`name`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
('Administrator', 'admin', '$2y$12$hcvEA0Y1/bFDqm3XcMBEW.ZB7Ui7VtdHJeEBNHkRzg.8nz1f.kRWG', 'admin', NOW(), NOW()),
('Kasir Utama',   'kasir', '$2y$12$3X.TKD3eVq0j5pzB3PeqLuamXhGDNfzLxVSJdhlH57T5BSXF7Nh4O', 'kasir', NOW(), NOW());

-- -------------------------------------------------------
-- Data: konsumen
-- -------------------------------------------------------
INSERT INTO `konsumen` (`nama`, `no_telp`, `alamat`, `email`, `created_at`, `updated_at`) VALUES
('PT Maju Jaya',    '021-5551234',   'Jl. Raya Bogor No. 45, Jakarta Timur', 'majujaya@email.com', NOW(), NOW()),
('CV Sentosa',      '022-3334455',   'Jl. Sudirman No. 12, Bandung',          'sentosa@email.com',  NOW(), NOW()),
('UD Berkah',       '031-7778899',   'Jl. Pemuda No. 88, Surabaya',           NULL,                 NOW(), NOW()),
('Toko Mulia',      '0812-3456789',  'Jl. Pasar Baru No. 3, Depok',           'tokomulia@gmail.com',NOW(), NOW()),
('Warung Pak Budi', '0856-7890123',  'Jl. Ciawi Rt 02/03, Bogor',             NULL,                 NOW(), NOW());

-- -------------------------------------------------------
-- Data: piutang (referencing konsumen id 1-5)
-- -------------------------------------------------------
INSERT INTO `piutang` (`id_konsumen`, `no_faktur`, `total_piutang`, `sisa_piutang`, `jatuh_tempo`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'PIU-2026-001', 12500000, 12500000, DATE_SUB(CURDATE(), INTERVAL 18 DAY), 'belum_bayar', NULL, NOW(), NOW()),
(2, 'PIU-2026-002',  8200000,  8200000, CURDATE(),                             'belum_bayar', NULL, NOW(), NOW()),
(3, 'PIU-2026-003',  5700000,  5700000, DATE_ADD(CURDATE(), INTERVAL 3 DAY),   'belum_bayar', NULL, NOW(), NOW()),
(4, 'PIU-2026-004', 15000000,  7500000, DATE_ADD(CURDATE(), INTERVAL 10 DAY),  'sebagian',    NULL, NOW(), NOW()),
(5, 'PIU-2026-005',  3200000,        0, DATE_ADD(CURDATE(), INTERVAL 5 DAY),   'lunas',       NULL, NOW(), NOW()),
(1, 'PIU-2026-006',  9800000,  9800000, DATE_ADD(CURDATE(), INTERVAL 15 DAY),  'belum_bayar', NULL, NOW(), NOW());

-- -------------------------------------------------------
-- Data: pembayaran_piutang
-- -------------------------------------------------------
INSERT INTO `pembayaran_piutang` (`id_piutang`, `jumlah_bayar`, `tanggal_bayar`, `metode_bayar`, `catatan`, `created_at`, `updated_at`) VALUES
(4, 7500000, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'transfer', 'Pembayaran cicilan pertama', NOW(), NOW()),
(5, 3200000, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'tunai',    'Pelunasan',                  NOW(), NOW());

-- ============================================================
-- SELESAI. Login dengan:
--   Username: admin   Password: admin123
--   Username: kasir   Password: kasir123
-- ============================================================
