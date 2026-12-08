CREATE DATABASE IF NOT EXISTS db_kasir CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_kasir;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 nama VARCHAR(100) NOT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('Admin','Kasir') NOT NULL DEFAULT 'Kasir',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS barang (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(120) NOT NULL,
 kategori VARCHAR(80) NOT NULL,
 harga DECIMAL(12,2) NOT NULL DEFAULT 0,
 stok INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transaksi (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kode_transaksi VARCHAR(40) NOT NULL UNIQUE,
 user_id INT NOT NULL,
 tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 total DECIMAL(12,2) NOT NULL DEFAULT 0,
 bayar DECIMAL(12,2) NOT NULL DEFAULT 0,
 kembalian DECIMAL(12,2) NOT NULL DEFAULT 0,
 FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS detail_transaksi (
 id INT AUTO_INCREMENT PRIMARY KEY,
 transaksi_id INT NOT NULL,
 barang_id INT NOT NULL,
 qty INT NOT NULL,
 harga DECIMAL(12,2) NOT NULL,
 subtotal DECIMAL(12,2) NOT NULL,
 FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
 FOREIGN KEY (barang_id) REFERENCES barang(id)
);

INSERT INTO users (username,nama,password,role) VALUES
('admin','Administrator','$2y$12$xfjyUy3S1Vb1qsO0JasF9OV3lClvj./c6Y.cra.y6fS0sTuCGm52q','Admin')
ON DUPLICATE KEY UPDATE username=username;

INSERT INTO barang (nama,kategori,harga,stok) VALUES
('Indomie Goreng','Mie Instan',3000,20),
('Aqua 600ml','Minuman',2500,30),
('Chitato','Makanan Ringan',10000,15),
('Sunlight','Deterjen',12000,10),
('Roma Biskuit','Makanan Ringan',4000,25)
ON DUPLICATE KEY UPDATE nama=VALUES(nama);
