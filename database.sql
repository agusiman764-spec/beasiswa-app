-- =====================================================================
-- DATABASE: SISTEM PENDAFTARAN BEASISWA ONLINE
-- Skema Sertifikasi: Junior Web Developer (FR.SKEMA-02-07)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS beasiswa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE beasiswa_db;

-- ---------------------------------------------------------------------
-- Tabel: jenis_beasiswa
-- Minimal 2 pilihan beasiswa sesuai ketentuan (akademik, non akademik)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS jenis_beasiswa;
CREATE TABLE jenis_beasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_beasiswa VARCHAR(100) NOT NULL,
    keterangan_syarat VARCHAR(255) NOT NULL,
    ipk_minimal DECIMAL(3,2) NOT NULL DEFAULT 3.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO jenis_beasiswa (nama_beasiswa, keterangan_syarat, ipk_minimal) VALUES
('Beasiswa Akademik', 'Diperuntukkan bagi mahasiswa dengan prestasi akademik unggul. Syarat: IPK minimal 3.00, tidak pernah mengulang mata kuliah, dan aktif sebagai mahasiswa.', 3.00),
('Beasiswa Non Akademik', 'Diperuntukkan bagi mahasiswa berprestasi di bidang organisasi, olahraga, seni, atau kegiatan non akademik lainnya. Syarat: IPK minimal 3.00 dan memiliki sertifikat/bukti prestasi.', 3.00),
('Beasiswa Kurang Mampu', 'Diperuntukkan bagi mahasiswa dari keluarga dengan keterbatasan ekonomi. Syarat: IPK minimal 3.00 dan melampirkan Surat Keterangan Tidak Mampu (SKTM).', 3.00);

-- ---------------------------------------------------------------------
-- Tabel: pendaftaran_beasiswa
-- Menyimpan data pendaftaran mahasiswa, termasuk elemen status_ajuan
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS pendaftaran_beasiswa;
CREATE TABLE pendaftaran_beasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    semester TINYINT NOT NULL,
    ipk DECIMAL(3,2) NOT NULL,
    jenis_beasiswa_id INT NOT NULL,
    berkas_syarat VARCHAR(255) NOT NULL,
    status_ajuan VARCHAR(50) NOT NULL DEFAULT 'belum di verifikasi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_jenis_beasiswa FOREIGN KEY (jenis_beasiswa_id)
        REFERENCES jenis_beasiswa(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Selesai. Import file ini melalui phpMyAdmin atau:
-- mysql -u root -p < database.sql
