<?php
include '../../config/koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$lokasi = $_POST['lokasi'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];
$status = $_POST['status'];

// Gunakan prepared statement untuk mencegah SQL injection
$stmt = $koneksi->prepare("UPDATE destinasi SET nama = ?, lokasi = ?, harga = ?, deskripsi = ?, status = ? WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("ssdssi", $nama, $lokasi, $harga, $deskripsi, $status, $id);
    $success = $stmt->execute();
    $stmt->close();

    if ($success) {
        header("Location: ../datatable/data_destinasi.php?alert=updated");
    } else {
        header("Location: ../datatable/data_destinasi.php?alert=error");
    }
} else {
    header("Location: ../datatable/data_destinasi.php?alert=error");
}
?>
