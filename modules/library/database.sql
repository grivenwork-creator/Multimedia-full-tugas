-- Jalankan hanya jika tabel multimedia belum tersedia.
CREATE TABLE IF NOT EXISTS multimedia (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(150) NOT NULL,
  description TEXT NULL,
  file_path VARCHAR(500) NOT NULL,
  file_type VARCHAR(30) NOT NULL,
  uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_multimedia_uploaded_at (uploaded_at),
  INDEX idx_multimedia_file_type (file_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
