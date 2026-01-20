<?php
require '../config/koneksi.php'; // Pastikan path benar

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = htmlspecialchars($_POST['nama']);
    $email      = trim($_POST['email']);
    $telepon    = trim($_POST['telepon']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tanggal    = date('Y-m-d');
    $status     = 'aktif';

    // Cek email
    $cek_email = $koneksi->prepare("SELECT id FROM pengunjung WHERE email = ?");
    $cek_email->bind_param("s", $email);
    $cek_email->execute();
    $cek_email->store_result();

    if ($cek_email->num_rows > 0) {
        $cek_email->close();
        header("Location: ../authentication/register.php?error=email_terdaftar");
        exit;
    }
    $cek_email->close();

    // Cek telepon
    $cek_telp = $koneksi->prepare("SELECT id FROM pengunjung WHERE telepon = ?");
    $cek_telp->bind_param("s", $telepon);
    $cek_telp->execute();
    $cek_telp->store_result();

    if ($cek_telp->num_rows > 0) {
        $cek_telp->close();
        header("Location: ../authentication/register.php?error=telepon_terdaftar");
        exit;
    }
    $cek_telp->close();

    // Insert ke DB
    $stmt = $koneksi->prepare("INSERT INTO pengunjung (nama, email, password, telepon, tanggal_daftar, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nama, $email, $password, $telepon, $tanggal, $status);

    if ($stmt->execute()) {
        header("Location: ../authentication/login.php?sukses=daftar");
        exit;
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }

    $stmt->close();
} else {
    header("Location: ../authentication/register.php");
    exit;
}
