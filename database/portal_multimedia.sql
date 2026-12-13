-- =========================================================
-- portal_multimedia.sql
-- Import lewat phpMyAdmin (tab "Import").
-- =========================================================

CREATE DATABASE IF NOT EXISTS `portal_multimedia`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portal_multimedia`;

-- Tabel assets (Tugas 01)
DROP TABLE IF EXISTS `assets`;
CREATE TABLE `assets` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul`       VARCHAR(150) NOT NULL,
  `tipe`        ENUM('gambar','audio') NOT NULL,
  `nama_asli`   VARCHAR(255) NOT NULL,
  `nama_file`   VARCHAR(100) NOT NULL,
  `mime`        VARCHAR(100) NOT NULL,
  `ukuran`      INT UNSIGNED NOT NULL DEFAULT 0,
  `dibuat_pada` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tipe` (`tipe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh (file fisik belum ada; modul menampilkan "File tidak ditemukan").
INSERT INTO `assets` (`judul`, `tipe`, `nama_asli`, `nama_file`, `mime`, `ukuran`) VALUES
('Contoh Sprite Karakter', 'gambar', 'sprite-karakter.png', 'contoh-sprite.png', 'image/png', 20480),
('Contoh Latar Hutan',     'gambar', 'latar-hutan.jpg',      'contoh-latar.jpg',  'image/jpeg', 153600),
('Contoh Musik Latar',     'audio',  'musik-latar.mp3',      'contoh-musik.mp3',  'audio/mpeg', 2097152);

-- Tabel scan_history (Tugas 02) - juga dipakai untuk rate limit 10 scan/menit per IP
DROP TABLE IF EXISTS `scan_history`;
CREATE TABLE `scan_history` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `target`          VARCHAR(255) NOT NULL,
  `ip_target`       VARCHAR(45)  DEFAULT NULL,
  `reverse_dns`     VARCHAR(255) DEFAULT NULL,
  `status_http`     SMALLINT UNSIGNED DEFAULT NULL,
  `software_server` VARCHAR(255) DEFAULT NULL,
  `latensi_ms`      INT UNSIGNED DEFAULT NULL,
  `info_ssl`        VARCHAR(255) DEFAULT NULL,
  `skor_kualitas`   TINYINT UNSIGNED DEFAULT NULL,
  `label_kualitas`  VARCHAR(30) DEFAULT NULL,
  `ip_klien`        VARCHAR(45) NOT NULL,
  `dibuat_pada`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ip_waktu` (`ip_klien`, `dibuat_pada`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `scan_history`
(`target`, `ip_target`, `reverse_dns`, `status_http`, `software_server`, `latensi_ms`, `info_ssl`, `skor_kualitas`, `label_kualitas`, `ip_klien`) VALUES
('github.com',  '140.82.112.3',  'lb-140-82-112-3-iad.github.com', 200, 'GitHub.com',     142, 'TLS aktif, sertifikat valid', 92, 'Sangat Baik', '127.0.0.1'),
('example.com', '93.184.216.34', NULL,                             200, 'ECS (dcb/7F84)', 310, 'TLS aktif, sertifikat valid', 78, 'Baik',        '127.0.0.1');

-- Tabel media_library (Tugas 11)
DROP TABLE IF EXISTS `media_library`;
CREATE TABLE `media_library` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul`       VARCHAR(150) NOT NULL,
  `deskripsi`   TEXT DEFAULT NULL,
  `kategori`    ENUM('gambar','video','audio','lainnya') NOT NULL DEFAULT 'lainnya',
  `nama_asli`   VARCHAR(255) NOT NULL,
  `nama_file`   VARCHAR(100) NOT NULL,
  `mime`        VARCHAR(100) NOT NULL,
  `ukuran`      INT UNSIGNED NOT NULL DEFAULT 0,
  `dibuat_pada` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kategori` (`kategori`),
  FULLTEXT KEY `ft_cari` (`judul`, `deskripsi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `media_library` (`judul`, `deskripsi`, `kategori`, `nama_asli`, `nama_file`, `mime`, `ukuran`) VALUES
('Foto Pemandangan Gunung', 'Contoh gambar pemandangan untuk pengujian pratinjau.',        'gambar', 'gunung.jpg',        'contoh-gunung.jpg',        'image/jpeg', 245760),
('Video Profil Singkat',    'Contoh video pendek berdurasi 10 detik.',                      'video',  'profil.mp4',        'contoh-profil.mp4',        'video/mp4',  1048576),
('Musik Instrumental',      'Contoh audio instrumental untuk pengujian audio player.',      'audio',  'instrumental.mp3',  'contoh-instrumental.mp3',  'audio/mpeg', 3145728);
