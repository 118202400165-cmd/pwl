<?php
// koneksi.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'inovatif_db'; // Pastikan database ini sudah Anda buat

// Membuat koneksi
$koneksi = new mysqli($host, $user, $pass, $db);

// Memeriksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8");
?>