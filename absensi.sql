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

-- Contoh query insert data absensi
INSERT INTO absensi (nama_guru, status_absen, tanggal_absensi) VALUES
('Ahmad', 'Hadir', '2025-11-11'),
('Budi', 'Tidak Hadir', '2025-11-11'),
('Citra', 'Hadir', '2025-11-12');

-- Query untuk menampilkan semua data absensi
SELECT * FROM absensi ORDER BY tanggal_absensi DESC, created_at DESC;

-- Query untuk menampilkan absensi berdasarkan tanggal tertentu
SELECT * FROM absensi WHERE tanggal_absensi = '2025-11-11';

-- Query untuk menghitung jumlah hadir dan tidak hadir per tanggal
SELECT
    tanggal_absensi,
    SUM(CASE WHEN status_absen = 'Hadir' THEN 1 ELSE 0 END) AS jumlah_hadir,
    SUM(CASE WHEN status_absen = 'Tidak Hadir' THEN 1 ELSE 0 END) AS jumlah_tidak_hadir
FROM absensi
GROUP BY tanggal_absensi
ORDER BY tanggal_absensi DESC;
