<?php
include '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = $_POST['kode_booking'] ?? '';
    $alasan = $_POST['alasan'] ?? '';

    if (!$kode || !$alasan) {
        die("Data tidak lengkap.");
    }

    $stmt = $koneksi->prepare("UPDATE pemesanan SET status = 'dibatalkan', alasan_pembatalan = ? WHERE kode_booking = ?");
    $stmt->bind_param("ss", $alasan, $kode);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Pemesanan berhasil dibatalkan.'); window.location.href='../datatable/data_pemesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal membatalkan pemesanan.'); window.history.back();</script>";
    }
    exit;
} else {
    echo "Akses tidak valid.";
}
