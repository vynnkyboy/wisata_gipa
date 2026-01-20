<?php
$host     = "localhost";     
$user     = "root";          // ganti jika username MySQL kamu berbeda
$password = "";              // sesuaikan jika ada password
$database = "project_alvin";   // ganti dengan nama database kamu

$koneksi = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>
