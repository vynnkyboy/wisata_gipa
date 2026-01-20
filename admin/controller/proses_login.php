<?php
session_start();
include '../../config/koneksi.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember-me']);

if (!$email || !$password) {
    $_SESSION['notif'] = "Email dan password wajib diisi.";
    $_SESSION['notif_type'] = "error";
    header("Location: ../authentication/login.php");
    exit;
}

$stmt = $koneksi->prepare("SELECT * FROM petugas WHERE email = ? AND status = 'aktif'");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

    // === LOGIN BERHASIL ===
    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['tanggal_daftar'] = $user['tanggal_daftar'];

    $_SESSION['notif'] = "Login berhasil. Selamat datang, {$user['nama']} 🎉";
    $_SESSION['notif_type'] = "success";

    if ($remember) {
        setcookie("remember_email", $email, time() + (86400 * 30), "/");
    } else {
        setcookie("remember_email", "", time() - 3600, "/");
    }

    header("Location: ../index.php");
    exit;

} else {

    // === LOGIN GAGAL ===
    $_SESSION['notif'] = "Email atau password salah, atau akun tidak aktif.";
    $_SESSION['notif_type'] = "error";
    header("Location: ../authentication/login.php");
    exit;
}
