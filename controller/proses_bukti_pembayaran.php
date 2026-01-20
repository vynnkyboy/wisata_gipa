<?php
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_booking = $_POST['kode_booking'] ?? '';
    $upload_dir = '../bukti/';

    if (empty($kode_booking)) {
        die('Kode booking tidak ditemukan.');
    }

    if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
        die('Gagal mengunggah file.');
    }

    $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
    $file_name = $_FILES['bukti']['name'];
    $tmp_name = $_FILES['bukti']['tmp_name'];
    $file_size = $_FILES['bukti']['size'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        die('Format file tidak diizinkan.');
    }

    $new_name = 'bukti_' . $kode_booking . '_' . time() . '.' . $ext;
    $destination = $upload_dir . $new_name;

    if (!move_uploaded_file($tmp_name, $destination)) {
        die('Gagal menyimpan file bukti.');
    }

    // Simpan ke database: simpan nama file dan ubah status
    $stmt = $koneksi->prepare("UPDATE pemesanan SET status = 'menunggu_verifikasi', bukti_pembayaran = ? WHERE kode_booking = ?");
    $stmt->bind_param("ss", $new_name, $kode_booking);

    if (!$stmt->execute()) {
        die("Gagal update status pembayaran: " . $stmt->error);
    }

    $stmt->close();

    // Redirect ke halaman sukses atau dashboard user
    header("Location: terima_kasih.php?kode_booking=$kode_booking");
    exit;
} else {
    die('Akses tidak diizinkan.');
}
