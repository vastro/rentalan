-- =====================================================================
-- STRUKTUR DATABASE SINDU TRANS (MySQL — untuk Hostinger)
-- Catatan: biasanya Anda TIDAK perlu mengimpor file ini, karena
-- install.php sudah membuat semua tabel + mengisi data awal otomatis.
-- File ini hanya untuk import manual lewat phpMyAdmin bila diinginkan.
-- Setelah import manual, tetap buka install.php sekali untuk membuat
-- akun admin & mengisi data awal (instalasi aman untuk diulang).
-- =====================================================================

CREATE TABLE IF NOT EXISTS settings (
  skey VARCHAR(64) NOT NULL PRIMARY KEY,
  svalue TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  title VARCHAR(180) NOT NULL,
  price_label VARCHAR(120) DEFAULT '',
  excerpt TEXT NULL,
  image VARCHAR(255) DEFAULT '',
  article LONGTEXT NULL,
  sort_order INT DEFAULT 0,
  published TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vehicles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  name VARCHAR(180) NOT NULL,
  category VARCHAR(80) DEFAULT '',
  price_lepas INT UNSIGNED DEFAULT 0,
  price_driver INT UNSIGNED DEFAULT 0,
  seats VARCHAR(60) DEFAULT '',
  transmission VARCHAR(60) DEFAULT '',
  excerpt TEXT NULL,
  image VARCHAR(255) DEFAULT '',
  article LONGTEXT NULL,
  sort_order INT DEFAULT 0,
  published TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  title VARCHAR(180) NOT NULL,
  excerpt TEXT NULL,
  body LONGTEXT NULL,
  published TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
