<?php
// Konfigurasi Database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'mkl_desain_interior';

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset ke utf8mb4
$conn->set_charset("utf8mb4");
?>
