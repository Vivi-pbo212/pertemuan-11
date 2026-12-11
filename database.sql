CREATE DATABASE IF NOT EXISTS pbo_pertemuan11
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pbo_pertemuan11;

CREATE TABLE IF NOT EXISTS buku (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(30) NOT NULL UNIQUE,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(120) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO buku (kode_buku, judul, penulis, tahun_terbit) VALUES
    ('BK-001', 'Pemrograman Berorientasi Objek PHP 8', 'Budi Raharjo', 2024),
    ('BK-002', 'Basis Data & Keamanan Aplikasi Web', 'Rina Kartika', 2023);
