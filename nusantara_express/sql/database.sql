CREATE DATABASE IF NOT EXISTS nusantara_express CHARACTER SET utf8mb4;
USE nusantara_express;
CREATE TABLE pakets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  no_resi VARCHAR(30) NOT NULL UNIQUE,
  nama_pengirim VARCHAR(100) NOT NULL,
  nama_penerima VARCHAR(100) NOT NULL,
  kota_asal VARCHAR(100) NOT NULL,
  kodepos_asal CHAR(5) NOT NULL,
  kota_tujuan VARCHAR(100) NOT NULL,
  kodepos_tujuan CHAR(5) NOT NULL,
  berat INT UNSIGNED NOT NULL COMMENT 'gram',
  kurir VARCHAR(50) NOT NULL,
  layanan VARCHAR(50) NOT NULL,
  tarif INT UNSIGNED NOT NULL DEFAULT 0,
  estimasi VARCHAR(50) NULL,
  status ENUM('Pending','Diproses','Selesai') NOT NULL DEFAULT 'Pending',
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;
