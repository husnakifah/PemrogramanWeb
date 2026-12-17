CREATE DATABASE IF NOT EXISTS pweb14;
USE pweb14;
CREATE TABLE siswa (id INT AUTO_INCREMENT PRIMARY KEY, nis VARCHAR(10) UNIQUE NOT NULL, nama VARCHAR(80) NOT NULL, jk ENUM('L','P') NOT NULL, kelas VARCHAR(4) NOT NULL, jurusan VARCHAR(10) NOT NULL, alamat VARCHAR(120) NOT NULL);
INSERT INTO siswa (nis,nama,jk,kelas,jurusan,alamat) VALUES
('24001','Andi Saputra','L','IX','RPL','Surabaya'),
('24002','Bela Maharani','P','IX','RPL','Surabaya'),
('24003','Chandra Wijaya','L','IX','RPL','Surabaya'),
('24004','Dinda Puspita','P','IX','RPL','Surabaya'),
('24005','Erlangga Putra','L','IX','RPL','Surabaya'),
('24006','Farah Amelia','P','IX','RPL','Surabaya'),
('24007','Gilang Ramadhan','L','IX','RPL','Surabaya'),
('24008','Hesti Wulandari','P','IX','RPL','Surabaya'),
('24009','Irfan Maulana','L','IX','RPL','Surabaya'),
('24010','Jihan Aulia','P','IX','RPL','Surabaya'),
('24011','Contoh Jurusan Lain','L','IX','TKJ','Surabaya');
