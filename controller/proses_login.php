<?php
session_start();
require '../config/koneksi.php'; // pastikan path sesuai

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Ambil data user dari database
    $stmt = $koneksi->prepare("SELECT id, nama, email, password, telepon FROM pengunjung WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Cek jika data ada
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $nama, $emailDB, $hash, $telepon);
        $stmt->fetch();

        // Verifikasi password
       if (password_verify($password, $hash)) {
            // Set session
            $_SESSION['id_pengunjung'] = $id;
            $_SESSION['nama_pengunjung'] = $nama;
            $_SESSION['email_pengunjung'] = $emailDB;
            $_SESSION['telepon_pengunjung'] = $telepon;

            // Simpan cookie jika centang "ingat saya"
            if (isset($_POST['remember-me'])) {
                setcookie("remember_email", $emailDB, time() + (86400 * 30), "/"); // 30 hari
            } else {
                setcookie("remember_email", "", time() - 3600, "/"); // Hapus cookie
            }

            header("Location: ../index.php");
            exit;
        }

    } else {
        // Email tidak ditemukan
        header("Location: ../authentication/login.php?error=email");
        exit;
    }

    $stmt->close();
}
?>
