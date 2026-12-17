CREATE DATABASE IF NOT EXISTS pweb11;
USE pweb11;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, level ENUM('admin','kasir') NOT NULL);
CREATE TABLE pelanggan (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(80) NOT NULL, telepon VARCHAR(20) NOT NULL, alamat VARCHAR(200) NOT NULL);
CREATE TABLE layanan (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(60) NOT NULL, harga INT NOT NULL);
CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL, layanan_id INT NOT NULL,
  berat DECIMAL(6,2) NOT NULL, total INT NOT NULL,
  status ENUM('Proses','Selesai','Diambil') NOT NULL DEFAULT 'Proses',
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id),
  FOREIGN KEY (layanan_id) REFERENCES layanan(id)
);
INSERT INTO users (username,password,level) VALUES ('admin','$2y$12$9A1B7QoTH1brbu/NY.epgOlZ4UHYAUBcYHdbY3Fkgow3woNMjh55e','admin'), ('kasir','$2y$12$HZgG2.86QlGY0QIV8pFbbe8pVzrBOq.H48gIhguBIls283vWS0xV2','kasir');
INSERT INTO layanan (nama,harga) VALUES ('Cuci Kering',5000), ('Cuci Setrika',7000), ('Express',12000);
