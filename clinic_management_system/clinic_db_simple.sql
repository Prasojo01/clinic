-- ============================================================================
-- CLINIC DATABASE - SIMPLE VERSION (phpMyAdmin Import)
-- ============================================================================
-- Cara Import:
-- 1. Buka phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Klik tab "SQL" 
-- 3. Copy-paste semua isi file ini
-- 4. Klik "Go" / "Kirim"
-- 5. SELESAI!
-- ============================================================================

CREATE DATABASE IF NOT EXISTS clinic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinic_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detail_resep;
DROP TABLE IF EXISTS resep;
DROP TABLE IF EXISTS rekam_medis;
DROP TABLE IF EXISTS antrian;
DROP TABLE IF EXISTS pasien;
DROP TABLE IF EXISTS obat;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    role ENUM('admin', 'dokter', 'perawat', 'apoteker', 'resepsionis') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Pasien
CREATE TABLE pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_rm VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    alamat TEXT,
    no_telepon VARCHAR(20),
    email VARCHAR(100),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Antrian
CREATE TABLE antrian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_antrian VARCHAR(20) UNIQUE NOT NULL,
    pasien_id INT NOT NULL,
    tanggal DATE NOT NULL,
    waktu_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Menunggu', 'Dipanggil', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu',
    poli VARCHAR(50),
    keluhan TEXT,
    created_by INT,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Rekam Medis
CREATE TABLE rekam_medis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasien_id INT NOT NULL,
    antrian_id INT,
    dokter_id INT,
    tanggal_periksa TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    keluhan TEXT,
    diagnosa TEXT,
    tindakan TEXT,
    catatan TEXT,
    tekanan_darah VARCHAR(20),
    suhu_tubuh VARCHAR(10),
    berat_badan VARCHAR(10),
    tinggi_badan VARCHAR(10),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (antrian_id) REFERENCES antrian(id) ON DELETE SET NULL,
    FOREIGN KEY (dokter_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Obat
CREATE TABLE obat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_obat VARCHAR(20) UNIQUE NOT NULL,
    nama_obat VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    satuan VARCHAR(20),
    stok INT DEFAULT 0,
    harga DECIMAL(10,2),
    keterangan TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Resep
CREATE TABLE resep (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rekam_medis_id INT NOT NULL,
    pasien_id INT NOT NULL,
    dokter_id INT,
    tanggal_resep TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Belum Diambil', 'Sudah Diambil') DEFAULT 'Belum Diambil',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rekam_medis_id) REFERENCES rekam_medis(id) ON DELETE CASCADE,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (dokter_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Detail Resep
CREATE TABLE detail_resep (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resep_id INT NOT NULL,
    obat_id INT NOT NULL,
    jumlah INT NOT NULL,
    aturan_pakai TEXT,
    FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE,
    FOREIGN KEY (obat_id) REFERENCES obat(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Users (Password semua: admin123)
INSERT INTO users (username, password, full_name, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@clinic.com', 'admin'),
('dr.john', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. John Doe', 'dr.john@clinic.com', 'dokter'),
('perawat1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nurse Maria', 'maria@clinic.com', 'perawat'),
('apoteker1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pharmacist Sarah', 'sarah@clinic.com', 'apoteker'),
('resepsionis1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Receptionist Lisa', 'lisa@clinic.com', 'resepsionis');

-- Insert Sample Pasien
INSERT INTO pasien (no_rm, nama_lengkap, tanggal_lahir, jenis_kelamin, alamat, no_telepon, created_by) VALUES 
('RM0001', 'Ahmad Wijaya', '1990-05-15', 'Laki-laki', 'Jl. Merdeka No. 123, Jakarta', '081234567890', 5),
('RM0002', 'Siti Nurhaliza', '1985-08-20', 'Perempuan', 'Jl. Sudirman No. 45, Bandung', '081234567891', 5),
('RM0003', 'Budi Santoso', '2000-12-10', 'Laki-laki', 'Jl. Gatot Subroto No. 78, Surabaya', '081234567892', 5);

-- Insert Sample Obat
INSERT INTO obat (kode_obat, nama_obat, kategori, satuan, stok, harga, created_by) VALUES
('OBT001', 'Paracetamol 500mg', 'Analgesik', 'Tablet', 500, 500.00, 1),
('OBT002', 'Amoxicillin 500mg', 'Antibiotik', 'Kapsul', 300, 1500.00, 1),
('OBT003', 'Vitamin C 500mg', 'Suplemen', 'Tablet', 400, 800.00, 1),
('OBT004', 'OBH Komix', 'Obat Batuk', 'Sachet', 200, 2000.00, 1),
('OBT005', 'Antasida', 'Maag', 'Tablet', 250, 1000.00, 1);

-- SELESAI! Database berhasil dibuat.
-- Login dengan: admin / admin123
