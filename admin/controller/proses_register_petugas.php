<?php
include '../../config/koneksi.php';

$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$role = 'petugas';
$status = 'aktif';


// Validasi sederhana
if (!$nama || !$email || !$username || !$password || !$role) {
    die("Data tidak lengkap.");
}

if ($password !== $confirm_password) {
    die("Password dan konfirmasi tidak cocok.");
}

// Cek apakah username sudah terdaftar
$cek = $koneksi->prepare("SELECT id FROM petugas WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) {
    die("Username sudah digunakan.");
}

// Simpan
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $koneksi->prepare("INSERT INTO petugas (nama, email, username, password, role, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $nama, $email, $username, $passwordHash, $role, $status);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil.'); window.location.href='../authentication/login.php';</script>";
} else {
    echo "<script>alert('Registrasi gagal.'); window.history.back();</script>";
}
?>
