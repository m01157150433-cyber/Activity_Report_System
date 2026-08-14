-- =========================================================
-- Activity Report System — Full Database Import Script
-- Database : laporan_db
-- Compatible with: MySQL 5.7+ / MariaDB 10.3+ (XAMPP)
-- =========================================================
-- How to import (phpMyAdmin):
--   1. Open http://localhost/phpmyadmin
--   2. Click "Import" → choose this file → Go
-- Or via command line:
--   mysql -u root < database.sql
-- =========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `laporan_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `laporan_db`;

-- ---------------------------------------------------------
-- Table: admin_user  (admin login accounts)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `admin_user`;
CREATE TABLE `admin_user` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL COMMENT 'password_hash() bcrypt',
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account
-- Username : admin
-- Password : admin123
INSERT INTO `admin_user` (`username`, `password`) VALUES
('admin', '$2y$10$J7kzYsSbdsK0WFK1.LFEs.oi3gZp0M/eWZUE9cEpqAHgZITpOwedi');

-- ---------------------------------------------------------
-- Table: laporan_sekolah  (activity / competition reports)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `laporan_sekolah`;
CREATE TABLE `laporan_sekolah` (
  `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `tarikh_aktiviti` DATE          NOT NULL COMMENT 'Activity date',
  `tahun`           VARCHAR(20)   NOT NULL COMMENT 'School year',
  `kategori`        VARCHAR(100)  NOT NULL COMMENT 'e.g. Sukan / Akademik / Unit Beruniform',
  `peserta`         VARCHAR(255)  NOT NULL COMMENT 'Participants summary',
  `objektif`        TEXT          NOT NULL COMMENT 'Objective',
  `kandungan`       TEXT          NOT NULL COMMENT 'Activity content',
  `tindakan`        TEXT          NULL     COMMENT 'Improvement / follow-up',
  `senarai_pelajar` TEXT          NOT NULL COMMENT 'Student name list',
  `evidens_path`    VARCHAR(255)  NULL     COMMENT 'Uploaded evidence filename',
  `gambar_paths`    TEXT          NULL     COMMENT 'JSON array of photo filenames',
  `tarikh_hantar`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Submitted at',
  PRIMARY KEY (`id`),
  KEY `idx_tarikh_aktiviti` (`tarikh_aktiviti`),
  KEY `idx_tahun` (`tahun`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_tarikh_hantar` (`tarikh_hantar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample report (optional — remove if you want an empty table)
INSERT INTO `laporan_sekolah`
(`tarikh_aktiviti`, `tahun`, `kategori`, `peserta`, `objektif`, `kandungan`, `tindakan`, `senarai_pelajar`, `evidens_path`, `gambar_paths`)
VALUES
(
  CURDATE(),
  YEAR(CURDATE()),
  'Sukan',
  'Pelajar Tingkatan 5, Guru Sukan',
  'Meningkatkan semangat kerjasama dan kecergasan pelajar.',
  'Pertandingan bola jaring antara rumah sukan telah dijalankan di padang sekolah.',
  'Sediakan lebih banyak air minuman dan tempat berteduh pada acara akan datang.',
  '1. Ahmad bin Ali\n2. Siti binti Abu\n3. Lim Wei Jie',
  NULL,
  '[]'
);

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- Done. Login with: admin / admin123
-- DB connect file: includes/db.php
-- =========================================================