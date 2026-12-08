<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_kasir';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_errno) {
    die('Koneksi database gagal. Pastikan MySQL aktif dan database db_kasir sudah dibuat. Detail: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
