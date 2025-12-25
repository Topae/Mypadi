-- Membuat Database
CREATE DATABASE IF NOT EXISTS sistem_pakar_penyakit;
USE sistem_pakar_penyakit;

-- Tabel 1: Admin
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'operator') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel 2: Penyakit
CREATE TABLE penyakit (
    id_penyakit INT AUTO_INCREMENT PRIMARY KEY,
    kode_penyakit VARCHAR(10) NOT NULL UNIQUE,
    nama_penyakit VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    penyebab TEXT,
    solusi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel 3: Gejala
CREATE TABLE gejala (
    id_gejala INT AUTO_INCREMENT PRIMARY KEY,
    kode_gejala VARCHAR(10) NOT NULL UNIQUE,
    nama_gejala VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel 4: Aturan/Rule
CREATE TABLE aturan (
    id_rule INT AUTO_INCREMENT PRIMARY KEY,
    id_penyakit INT NOT NULL,
    id_gejala INT NOT NULL,
    bobot DECIMAL(5,2) NOT NULL CHECK (bobot >= 0 AND bobot <= 1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_penyakit) REFERENCES penyakit(id_penyakit) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_gejala) REFERENCES gejala(id_gejala) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_rule (id_penyakit, id_gejala)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Main diagnosa table
CREATE TABLE IF NOT EXISTS `diagnosa` (
  `id_diagnosa` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_petani` VARCHAR(100) NOT NULL,
  `tanggal_diagnosa` DATE NOT NULL,
  `hasil_penyakit` VARCHAR(150) DEFAULT NULL,
  `nilai_keyakinan` DECIMAL(5,2) DEFAULT NULL,
  PRIMARY KEY (`id_diagnosa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Detail diagnosa table to store per-gejala user inputs
CREATE TABLE IF NOT EXISTS `detail_diagnosa` (
  `id_detail` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_diagnosa` INT UNSIGNED NOT NULL,
  `id_gejala` INT UNSIGNED NOT NULL,
  `nilai_user` DECIMAL(5,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_diagnosa_diagnosa` (`id_diagnosa`),
  CONSTRAINT `fk_detail_diagnosa_diagnosa` FOREIGN KEY (`id_diagnosa`) REFERENCES `diagnosa` (`id_diagnosa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;