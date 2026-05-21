-- Buat Database
CREATE DATABASE IF NOT EXISTS clinic_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Gunakan Database
USE clinic_db;

-- ============================================================================
-- DROP TABLES (Jika sudah ada - untuk fresh install)
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS detail_resep;
DROP TABLE IF EXISTS resep;
DROP TABLE IF EXISTS rekam_medis;
DROP TABLE IF EXISTS antrian;
DROP TABLE IF EXISTS pasien;
DROP TABLE IF EXISTS obat;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- TABEL: users
-- Deskripsi: Menyimpan data semua user sistem (Admin + 4 Role User)
-- ============================================================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL COMMENT 'Username untuk login',
    password VARCHAR(255) NOT NULL COMMENT 'Password (hashed dengan bcrypt)',
    full_name VARCHAR(100) NOT NULL COMMENT 'Nama lengkap user',
    email VARCHAR(100) COMMENT 'Email user',
    phone VARCHAR(20) COMMENT 'Nomor telepon',
    role ENUM('admin', 'dokter', 'perawat', 'apoteker', 'resepsionis') NOT NULL COMMENT 'Role/Hak akses user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pembuatan user',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu update terakhir',
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel users untuk semua role sistem';

-- ============================================================================
-- TABEL: pasien
-- Deskripsi: Menyimpan data pasien klinik
-- ============================================================================

CREATE TABLE pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_rm VARCHAR(20) UNIQUE NOT NULL COMMENT 'Nomor Rekam Medis (auto-generate)',
    nama_lengkap VARCHAR(100) NOT NULL COMMENT 'Nama lengkap pasien',
    tanggal_lahir DATE NOT NULL COMMENT 'Tanggal lahir pasien',
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL COMMENT 'Jenis kelamin',
    alamat TEXT COMMENT 'Alamat lengkap pasien',
    no_telepon VARCHAR(20) COMMENT 'Nomor telepon/HP',
    email VARCHAR(100) COMMENT 'Email pasien',
    created_by INT COMMENT 'User ID yang membuat data',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu registrasi',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu update terakhir',
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_no_rm (no_rm),
    INDEX idx_nama (nama_lengkap),
    INDEX idx_created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel master data pasien';

-- ============================================================================
-- TABEL: antrian
-- Deskripsi: Menyimpan data antrian pasien per hari
-- ============================================================================

CREATE TABLE antrian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_antrian VARCHAR(20) UNIQUE NOT NULL COMMENT 'Nomor antrian (format: A20250205001)',
    pasien_id INT NOT NULL COMMENT 'ID Pasien dari tabel pasien',
    tanggal DATE NOT NULL COMMENT 'Tanggal antrian',
    waktu_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pendaftaran antrian',
    status ENUM('Menunggu', 'Dipanggil', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu' COMMENT 'Status antrian',
    poli VARCHAR(50) COMMENT 'Poli tujuan (Umum, Gigi, KIA, dll)',
    keluhan TEXT COMMENT 'Keluhan awal pasien',
    created_by INT COMMENT 'User ID yang membuat antrian',
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_no_antrian (no_antrian),
    INDEX idx_tanggal (tanggal),
    INDEX idx_status (status),
    INDEX idx_pasien (pasien_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel antrian pasien';

-- ============================================================================
-- TABEL: rekam_medis
-- Deskripsi: Menyimpan rekam medis elektronik pasien
-- ============================================================================

CREATE TABLE rekam_medis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasien_id INT NOT NULL COMMENT 'ID Pasien',
    antrian_id INT COMMENT 'ID Antrian (jika dari antrian)',
    dokter_id INT COMMENT 'ID Dokter yang memeriksa',
    tanggal_periksa TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pemeriksaan',
    keluhan TEXT COMMENT 'Keluhan pasien',
    diagnosa TEXT COMMENT 'Diagnosa dokter',
    tindakan TEXT COMMENT 'Tindakan medis yang dilakukan',
    catatan TEXT COMMENT 'Catatan tambahan',
    
    -- Data Vital Signs
    tekanan_darah VARCHAR(20) COMMENT 'Tekanan darah (contoh: 120/80)',
    suhu_tubuh VARCHAR(10) COMMENT 'Suhu tubuh dalam Celsius',
    berat_badan VARCHAR(10) COMMENT 'Berat badan dalam Kg',
    tinggi_badan VARCHAR(10) COMMENT 'Tinggi badan dalam cm',
    
    created_by INT COMMENT 'User ID yang membuat rekam medis',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pembuatan',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu update terakhir',
    
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (antrian_id) REFERENCES antrian(id) ON DELETE SET NULL,
    FOREIGN KEY (dokter_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_pasien (pasien_id),
    INDEX idx_dokter (dokter_id),
    INDEX idx_tanggal (tanggal_periksa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel rekam medis elektronik';

-- ============================================================================
-- TABEL: obat
-- Deskripsi: Menyimpan data master obat
-- ============================================================================

CREATE TABLE obat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_obat VARCHAR(20) UNIQUE NOT NULL COMMENT 'Kode obat unik',
    nama_obat VARCHAR(100) NOT NULL COMMENT 'Nama obat',
    kategori VARCHAR(50) COMMENT 'Kategori obat (Antibiotik, Analgesik, dll)',
    satuan VARCHAR(20) COMMENT 'Satuan (Tablet, Kapsul, Botol, dll)',
    stok INT DEFAULT 0 COMMENT 'Jumlah stok tersedia',
    harga DECIMAL(10,2) COMMENT 'Harga per satuan',
    keterangan TEXT COMMENT 'Keterangan tambahan',
    created_by INT COMMENT 'User ID yang menambahkan obat',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu penambahan',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu update terakhir',
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_kode_obat (kode_obat),
    INDEX idx_nama_obat (nama_obat),
    INDEX idx_kategori (kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel master data obat';

-- ============================================================================
-- TABEL: resep
-- Deskripsi: Menyimpan header resep obat
-- ============================================================================

CREATE TABLE resep (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rekam_medis_id INT NOT NULL COMMENT 'ID Rekam medis terkait',
    pasien_id INT NOT NULL COMMENT 'ID Pasien',
    dokter_id INT COMMENT 'ID Dokter yang memberikan resep',
    tanggal_resep TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pembuatan resep',
    status ENUM('Belum Diambil', 'Sudah Diambil') DEFAULT 'Belum Diambil' COMMENT 'Status pengambilan resep',
    created_by INT COMMENT 'User ID yang membuat resep',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pembuatan',
    
    FOREIGN KEY (rekam_medis_id) REFERENCES rekam_medis(id) ON DELETE CASCADE,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (dokter_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_pasien (pasien_id),
    INDEX idx_dokter (dokter_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel header resep obat';

-- ============================================================================
-- TABEL: detail_resep
-- Deskripsi: Menyimpan detail obat dalam resep
-- ============================================================================

CREATE TABLE detail_resep (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resep_id INT NOT NULL COMMENT 'ID Resep dari tabel resep',
    obat_id INT NOT NULL COMMENT 'ID Obat dari tabel obat',
    jumlah INT NOT NULL COMMENT 'Jumlah obat yang diresepkan',
    aturan_pakai TEXT COMMENT 'Aturan pakai obat (3x sehari sesudah makan)',
    
    FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE,
    FOREIGN KEY (obat_id) REFERENCES obat(id) ON DELETE CASCADE,
    
    INDEX idx_resep (resep_id),
    INDEX idx_obat (obat_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel detail resep obat';

-- ============================================================================
-- INSERT DATA DEFAULT
-- ============================================================================

-- ----------------------------------------------------------------------------
-- INSERT DEFAULT ADMIN
-- Password: admin123 (hashed dengan bcrypt)
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- ----------------------------------------------------------------------------

INSERT INTO users (username, password, full_name, email, phone, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@clinic.com', '081234567890', 'admin');

-- ----------------------------------------------------------------------------
-- INSERT SAMPLE USERS (4 Role: Dokter, Perawat, Apoteker, Resepsionis)
-- Password semua: admin123
-- ----------------------------------------------------------------------------

INSERT INTO users (username, password, full_name, email, phone, role) VALUES 
('dr.john', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. John Doe', 'dr.john@clinic.com', '081234567891', 'dokter'),
('dr.sarah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Sarah Williams', 'dr.sarah@clinic.com', '081234567892', 'dokter'),
('perawat1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nurse Maria Anderson', 'maria@clinic.com', '081234567893', 'perawat'),
('perawat2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nurse Jessica Lee', 'jessica@clinic.com', '081234567894', 'perawat'),
('apoteker1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pharmacist Sarah Brown', 'sarah.brown@clinic.com', '081234567895', 'apoteker'),
('resepsionis1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Receptionist Lisa Taylor', 'lisa@clinic.com', '081234567896', 'resepsionis'),
('resepsionis2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Receptionist Emma Davis', 'emma@clinic.com', '081234567897', 'resepsionis');

-- ----------------------------------------------------------------------------
-- INSERT SAMPLE DATA PASIEN
-- ----------------------------------------------------------------------------

INSERT INTO pasien (no_rm, nama_lengkap, tanggal_lahir, jenis_kelamin, alamat, no_telepon, email, created_by) VALUES 
('RM0001', 'Ahmad Wijaya', '1990-05-15', 'Laki-laki', 'Jl. Merdeka No. 123, Jakarta Pusat', '081234567890', 'ahmad.wijaya@email.com', 6),
('RM0002', 'Siti Nurhaliza', '1985-08-20', 'Perempuan', 'Jl. Sudirman No. 45, Bandung', '081234567891', 'siti.nurhaliza@email.com', 6),
('RM0003', 'Budi Santoso', '2000-12-10', 'Laki-laki', 'Jl. Gatot Subroto No. 78, Surabaya', '081234567892', 'budi.santoso@email.com', 6),
('RM0004', 'Rina Kusuma', '1995-03-25', 'Perempuan', 'Jl. Diponegoro No. 56, Yogyakarta', '081234567893', 'rina.kusuma@email.com', 7),
('RM0005', 'Dedi Setiawan', '1988-11-30', 'Laki-laki', 'Jl. Ahmad Yani No. 234, Medan', '081234567894', 'dedi.setiawan@email.com', 7),
('RM0006', 'Maya Anggraini', '1992-07-18', 'Perempuan', 'Jl. Pahlawan No. 89, Semarang', '081234567895', 'maya.anggraini@email.com', 6),
('RM0007', 'Rudi Hartono', '1998-02-14', 'Laki-laki', 'Jl. Veteran No. 167, Malang', '081234567896', 'rudi.hartono@email.com', 7),
('RM0008', 'Dewi Lestari', '1993-09-08', 'Perempuan', 'Jl. Imam Bonjol No. 45, Denpasar', '081234567897', 'dewi.lestari@email.com', 6),
('RM0009', 'Eko Prasetyo', '1987-04-22', 'Laki-laki', 'Jl. Cut Nyak Dien No. 123, Palembang', '081234567898', 'eko.prasetyo@email.com', 7),
('RM0010', 'Lina Marlina', '1996-06-05', 'Perempuan', 'Jl. RA Kartini No. 78, Makassar', '081234567899', 'lina.marlina@email.com', 6);

-- ----------------------------------------------------------------------------
-- INSERT SAMPLE DATA OBAT
-- ----------------------------------------------------------------------------

INSERT INTO obat (kode_obat, nama_obat, kategori, satuan, stok, harga, keterangan, created_by) VALUES 
('OBT001', 'Paracetamol 500mg', 'Analgesik', 'Tablet', 500, 500.00, 'Obat penurun panas dan pereda nyeri', 5),
('OBT002', 'Amoxicillin 500mg', 'Antibiotik', 'Kapsul', 300, 1500.00, 'Antibiotik untuk infeksi bakteri', 5),
('OBT003', 'Vitamin C 500mg', 'Suplemen', 'Tablet', 400, 800.00, 'Suplemen vitamin C', 5),
('OBT004', 'OBH Komix', 'Obat Batuk', 'Sachet', 200, 2000.00, 'Obat batuk sirup sachet', 5),
('OBT005', 'Antasida DOEN', 'Maag', 'Tablet', 250, 1000.00, 'Obat maag dan perut kembung', 5),
('OBT006', 'Ibuprofen 400mg', 'Analgesik', 'Tablet', 350, 1200.00, 'Anti inflamasi dan pereda nyeri', 5),
('OBT007', 'Cetirizine 10mg', 'Antihistamin', 'Tablet', 180, 2500.00, 'Obat alergi', 5),
('OBT008', 'Salbutamol Inhaler', 'Asma', 'Inhaler', 75, 45000.00, 'Inhaler untuk asma', 5),
('OBT009', 'Ambroxol 30mg', 'Ekspektoran', 'Tablet', 220, 1800.00, 'Pengencer dahak', 5),
('OBT010', 'Metformin 500mg', 'Antidiabetes', 'Tablet', 300, 3000.00, 'Obat diabetes tipe 2', 5),
('OBT011', 'Captopril 25mg', 'Antihipertensi', 'Tablet', 280, 2200.00, 'Obat tekanan darah tinggi', 5),
('OBT012', 'Ranitidine 150mg', 'Antiulkus', 'Tablet', 200, 1500.00, 'Obat tukak lambung', 5),
('OBT013', 'Dexamethasone 0.5mg', 'Kortikosteroid', 'Tablet', 150, 3500.00, 'Anti inflamasi steroid', 5),
('OBT014', 'Bisolvon Sirup', 'Ekspektoran', 'Botol', 100, 25000.00, 'Sirup pengencer dahak', 5),
('OBT015', 'Promag Tablet', 'Antasida', 'Tablet', 320, 800.00, 'Obat sakit maag', 5);

-- ----------------------------------------------------------------------------
-- INSERT SAMPLE DATA ANTRIAN (Hari ini)
-- ----------------------------------------------------------------------------

INSERT INTO antrian (no_antrian, pasien_id, tanggal, status, poli, keluhan, created_by) VALUES 
(CONCAT('A', DATE_FORMAT(CURDATE(), '%Y%m%d'), '001'), 1, CURDATE(), 'Selesai', 'Poli Umum', 'Demam dan batuk sudah 3 hari', 6),
(CONCAT('A', DATE_FORMAT(CURDATE(), '%Y%m%d'), '002'), 2, CURDATE(), 'Selesai', 'Poli Gigi', 'Sakit gigi geraham kiri', 7),
(CONCAT('A', DATE_FORMAT(CURDATE(), '%Y%m%d'), '003'), 3, CURDATE(), 'Dipanggil', 'Poli Umum', 'Pusing dan mual', 6),
(CONCAT('A', DATE_FORMAT(CURDATE(), '%Y%m%d'), '004'), 4, CURDATE(), 'Menunggu', 'Poli KIA', 'Kontrol kehamilan rutin', 7),
(CONCAT('A', DATE_FORMAT(CURDATE(), '%Y%m%d'), '005'), 5, CURDATE(), 'Menunggu', 'Poli Umum', 'Batuk berdahak', 6);

-- ----------------------------------------------------------------------------
-- INSERT SAMPLE DATA REKAM MEDIS
-- ----------------------------------------------------------------------------

INSERT INTO rekam_medis (pasien_id, antrian_id, dokter_id, keluhan, diagnosa, tindakan, catatan, tekanan_darah, suhu_tubuh, berat_badan, tinggi_badan, created_by) VALUES 
(1, 1, 2, 'Demam dan batuk sudah 3 hari', 'ISPA (Infeksi Saluran Pernapasan Atas)', 'Pemberian obat antipiretik dan antibiotik', 'Pasien dianjurkan istirahat cukup dan banyak minum air putih', '120/80', '38.5', '65', '170', 2),
(2, 2, 3, 'Sakit gigi geraham kiri', 'Karies dentis profunda', 'Penambalan gigi geraham', 'Pasien dianjurkan kontrol 1 minggu lagi', '110/70', '36.5', '55', '160', 3),
(3, 3, 2, 'Pusing dan mual', 'Gastritis akut', 'Pemberian obat antasida dan antiemetik', 'Hindari makanan pedas dan asam', '125/85', '36.8', '70', '175', 2);

-- ----------------------------------------------------------------------------
-- INSERT SAMPLE DATA RESEP
-- ----------------------------------------------------------------------------

INSERT INTO resep (rekam_medis_id, pasien_id, dokter_id, status, created_by) VALUES 
(1, 1, 2, 'Sudah Diambil', 5),
(2, 2, 3, 'Sudah Diambil', 5),
(3, 3, 2, 'Belum Diambil', 5);

-- ----------------------------------------------------------------------------
-- INSERT SAMPLE DATA DETAIL RESEP
-- ----------------------------------------------------------------------------

INSERT INTO detail_resep (resep_id, obat_id, jumlah, aturan_pakai) VALUES 
-- Resep 1 (ISPA)
(1, 1, 10, '3 x sehari 1 tablet setelah makan'),
(1, 2, 12, '3 x sehari 1 kapsul setelah makan (habiskan)'),
(1, 3, 10, '1 x sehari 1 tablet'),

-- Resep 2 (Gigi)
(2, 6, 10, '3 x sehari 1 tablet bila nyeri'),
(2, 7, 7, '1 x sehari 1 tablet sebelum tidur'),

-- Resep 3 (Gastritis)
(3, 5, 15, '3 x sehari 1 tablet sebelum makan'),
(3, 12, 14, '2 x sehari 1 tablet setelah makan');

-- ============================================================================
-- UPDATE STOK OBAT (setelah resep diambil)
-- ============================================================================

UPDATE obat SET stok = stok - 10 WHERE id = 1;  -- Paracetamol
UPDATE obat SET stok = stok - 12 WHERE id = 2;  -- Amoxicillin
UPDATE obat SET stok = stok - 10 WHERE id = 3;  -- Vitamin C
UPDATE obat SET stok = stok - 10 WHERE id = 6;  -- Ibuprofen
UPDATE obat SET stok = stok - 7 WHERE id = 7;   -- Cetirizine
UPDATE obat SET stok = stok - 15 WHERE id = 5;  -- Antasida
UPDATE obat SET stok = stok - 14 WHERE id = 12; -- Ranitidine

-- ============================================================================
-- VIEWS (Optional - untuk reporting)
-- ============================================================================

-- View: Rekam Medis dengan Info Lengkap
CREATE OR REPLACE VIEW v_rekam_medis_lengkap AS
SELECT 
    rm.id,
    rm.tanggal_periksa,
    p.no_rm,
    p.nama_lengkap AS nama_pasien,
    p.tanggal_lahir,
    p.jenis_kelamin,
    u.full_name AS nama_dokter,
    rm.keluhan,
    rm.diagnosa,
    rm.tindakan,
    rm.tekanan_darah,
    rm.suhu_tubuh,
    rm.berat_badan,
    rm.tinggi_badan
FROM rekam_medis rm
LEFT JOIN pasien p ON rm.pasien_id = p.id
LEFT JOIN users u ON rm.dokter_id = u.id
ORDER BY rm.tanggal_periksa DESC;

-- View: Antrian Hari Ini
CREATE OR REPLACE VIEW v_antrian_hari_ini AS
SELECT 
    a.id,
    a.no_antrian,
    a.tanggal,
    a.waktu_daftar,
    a.status,
    a.poli,
    a.keluhan,
    p.no_rm,
    p.nama_lengkap AS nama_pasien,
    p.no_telepon
FROM antrian a
LEFT JOIN pasien p ON a.pasien_id = p.id
WHERE a.tanggal = CURDATE()
ORDER BY a.waktu_daftar ASC;

-- View: Stok Obat Menipis (stok < 100)
CREATE OR REPLACE VIEW v_stok_obat_menipis AS
SELECT 
    id,
    kode_obat,
    nama_obat,
    kategori,
    stok,
    satuan,
    harga
FROM obat
WHERE stok < 100
ORDER BY stok ASC;

-- ============================================================================
-- STORED PROCEDURES (Optional - untuk operasi kompleks)
-- ============================================================================

DELIMITER $$

-- Procedure: Generate Nomor Rekam Medis Otomatis
CREATE PROCEDURE sp_generate_no_rm()
BEGIN
    DECLARE last_no INT;
    DECLARE new_no VARCHAR(20);
    
    SELECT COALESCE(MAX(CAST(SUBSTRING(no_rm, 3) AS UNSIGNED)), 0) INTO last_no FROM pasien;
    SET new_no = CONCAT('RM', LPAD(last_no + 1, 4, '0'));
    
    SELECT new_no AS no_rm_baru;
END$$

-- Procedure: Generate Nomor Antrian Otomatis
CREATE PROCEDURE sp_generate_no_antrian(IN p_tanggal DATE)
BEGIN
    DECLARE last_no INT;
    DECLARE new_no VARCHAR(20);
    
    SELECT COALESCE(MAX(CAST(SUBSTRING(no_antrian, 10) AS UNSIGNED)), 0) INTO last_no 
    FROM antrian 
    WHERE tanggal = p_tanggal;
    
    SET new_no = CONCAT('A', DATE_FORMAT(p_tanggal, '%Y%m%d'), LPAD(last_no + 1, 3, '0'));
    
    SELECT new_no AS no_antrian_baru;
END$$

-- Procedure: Update Stok Obat
CREATE PROCEDURE sp_update_stok_obat(IN p_obat_id INT, IN p_jumlah INT)
BEGIN
    UPDATE obat SET stok = stok - p_jumlah WHERE id = p_obat_id;
END$$

DELIMITER ;

-- ============================================================================
-- TRIGGERS (untuk logging dan validasi)
-- ============================================================================

DELIMITER $$

-- Trigger: Validasi stok obat sebelum resep dibuat
CREATE TRIGGER tr_validasi_stok_obat
BEFORE INSERT ON detail_resep
FOR EACH ROW
BEGIN
    DECLARE current_stok INT;
    
    SELECT stok INTO current_stok FROM obat WHERE id = NEW.obat_id;
    
    IF current_stok < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stok obat tidak mencukupi!';
    END IF;
END$$

DELIMITER ;

-- ============================================================================
-- INDEXES untuk Optimasi Query
-- ============================================================================

-- Sudah dibuat di CREATE TABLE, tapi ini untuk referensi:
-- INDEX pada users: username, role
-- INDEX pada pasien: no_rm, nama_lengkap, created_by
-- INDEX pada antrian: no_antrian, tanggal, status, pasien_id
-- INDEX pada rekam_medis: pasien_id, dokter_id, tanggal_periksa
-- INDEX pada obat: kode_obat, nama_obat, kategori

-- ============================================================================
-- GRANT PRIVILEGES (Optional - untuk keamanan production)
-- ============================================================================

-- Contoh: Buat user khusus untuk aplikasi
-- CREATE USER 'clinic_app'@'localhost' IDENTIFIED BY 'password_yang_kuat';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON clinic_db.* TO 'clinic_app'@'localhost';
-- FLUSH PRIVILEGES;

-- ============================================================================
-- DATABASE INFO & STATISTICS
-- ============================================================================

SELECT 
    'Database Created Successfully!' AS status,
    DATABASE() AS database_name,
    (SELECT COUNT(*) FROM users) AS total_users,
    (SELECT COUNT(*) FROM pasien) AS total_pasien,
    (SELECT COUNT(*) FROM antrian) AS total_antrian,
    (SELECT COUNT(*) FROM rekam_medis) AS total_rekam_medis,
    (SELECT COUNT(*) FROM obat) AS total_obat,
    (SELECT COUNT(*) FROM resep) AS total_resep,
    NOW() AS created_at;

-- ============================================================================
-- DONE! Database siap digunakan!
-- ============================================================================

-- LOGIN INFO:
-- Username: admin | Password: admin123 (Admin Full Access)
-- Username: dr.john | Password: admin123 (Dokter)
-- Username: perawat1 | Password: admin123 (Perawat)
-- Username: apoteker1 | Password: admin123 (Apoteker)
-- Username: resepsionis1 | Password: admin123 (Resepsionis)

-- ============================================================================
-- END OF SQL FILE
-- ============================================================================
