PANDUAN MENJALANKAN APLIKASI KASIR
===================================

Teknologi:
- PHP 8.x
- MySQL/MariaDB
- XAMPP
- HTML/CSS/JavaScript

A. INSTALASI XAMPP
1. Install XAMPP.
2. Buka XAMPP Control Panel.
3. Klik Start pada Apache dan MySQL.

B. MENEMPATKAN PROGRAM
1. Ekstrak folder aplikasi-kasir.
2. Salin folder aplikasi-kasir ke:
   C:\xampp\htdocs\

Hasilnya:
C:\xampp\htdocs\aplikasi-kasir\

C. MEMBUAT DATABASE
1. Buka browser.
2. Masuk ke http://localhost/phpmyadmin
3. Pilih menu Import.
4. Pilih file db_kasir.sql dari folder aplikasi-kasir.
5. Klik Import/Jalankan.

File SQL akan membuat database db_kasir, tabel users, barang, transaksi, detail_transaksi, dan data contoh.

D. MENJALANKAN PROGRAM
Buka:
http://localhost/aplikasi-kasir/

Login awal:
Username: admin
Password: admin123

E. ALUR PENGGUNAAN
1. Login.
2. Buka Data Barang dan tambah/edit barang.
3. Buka Transaksi Kasir.
4. Pilih barang dan jumlah, lalu masukkan ke keranjang.
5. Masukkan jumlah uang pembayaran.
6. Klik Proses Pembayaran.
7. Sistem menyimpan transaksi dan mengurangi stok.
8. Struk dapat dicetak.
9. Riwayat dan laporan dapat dilihat melalui menu masing-masing.

F. JIKA ERROR KONEKSI DATABASE
Pastikan MySQL XAMPP aktif. Konfigurasi standar di:
config/database.php

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_kasir';

Jika MySQL kamu memakai password root, ubah nilai $pass.

G. CATATAN
- Program ini adalah versi capstone sederhana dan dapat dikembangkan lagi.
- Sebelum dipakai sungguhan, ganti password admin dan data contoh.
- Untuk presentasi, gunakan data toko/barang yang sesuai objek proyek.
