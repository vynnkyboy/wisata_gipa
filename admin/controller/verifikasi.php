<?php
include '../../config/koneksi.php';

$kode = $_GET['kode_booking'] ?? '';
if (!$kode) {
    die("Kode booking tidak ditemukan.");
}

$stmt = $koneksi->prepare("UPDATE pemesanan SET status = 'terverifikasi' WHERE kode_booking = ?");
$stmt->bind_param("s", $kode);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "<script>alert('Pemesanan berhasil diverifikasi.'); window.location.href='../datatable/data_pemesanan.php';</script>";
} else {
    echo "<script>alert('Gagal memperbarui status.'); window.history.back();</script>";
}
?>
