<?php
include '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subjek = trim($_POST['subject']);
    $pesan = trim($_POST['message']);

    if ($nama && $email && $subjek && $pesan) {
        $stmt = $koneksi->prepare("INSERT INTO kontak (nama, email, subject, pesan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $subjek, $pesan);
        if ($stmt->execute()) {
            echo "<script>alert('Pesan berhasil dikirim!'); window.location.href='../index.php#kontak';</script>";
        } else {
            echo "<script>alert('Gagal mengirim pesan.'); window.history.back();</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Harap isi semua field.'); window.history.back();</script>";
    }
} else {
    header("Location: ../index.php");
    exit;
}
?>
