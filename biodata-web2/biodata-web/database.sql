-- Buat database
CREATE DATABASE IF NOT EXISTS biodata_web CHARACTER SET utf8 COLLATE utf8_general_ci;
USE biodata_web;

-- Tabel users (untuk autentikasi)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(150) NOT NULL,
    role VARCHAR(50) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel level (TK, SD, SMP, dst)
CREATE TABLE IF NOT EXISTS level (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

-- Tabel studies
CREATE TABLE IF NOT EXISTS studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    idlevel INT NOT NULL,
    tahun_lulus YEAR,
    foto_sekolah VARCHAR(255),
    FOREIGN KEY (idlevel) REFERENCES level(id) ON DELETE CASCADE
);

-- Insert user default (password: admin123)
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '123', 'Administrator', 'Admin')
ON DUPLICATE KEY UPDATE username=username;

-- Insert data level
INSERT INTO level (nama) VALUES
('TK'), ('SD'), ('SMP'), ('SMA'), ('S1'),
ON DUPLICATE KEY UPDATE nama=nama;

-- Insert contoh studies
INSERT INTO studies (nama, idlevel, tahun_lulus, foto_sekolah) VALUES
('TK Cempaka', 1,  2013, ''),
('SDN Hegarmanah', 2, 2019, ''),
('SMP PGRI Kracak', 3, 2022, ''),
('SMK Alhafidz', 4, 2025, ''),
('STT Terpadu Nurul Fikri', 6, 2029, '');
