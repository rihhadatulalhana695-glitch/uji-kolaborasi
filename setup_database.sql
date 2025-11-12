-- Membuat database absensi_guru
CREATE DATABASE IF NOT EXISTS absensi_guru;

-- Menggunakan database absensi_guru
USE absensi_guru;

-- Membuat tabel absensi
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_guru VARCHAR(100) NOT NULL,
    status_absen ENUM('Hadir', 'Tidak Hadir') NOT NULL,
    tanggal_absensi DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
