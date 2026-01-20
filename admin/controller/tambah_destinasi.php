<?php
include '../../config/koneksi.php';

$nama = $_POST['nama'];
$lokasi = $_POST['lokasi'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];
$status = $_POST['status'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];
$upload_dir = '../uploads/';
$path = $upload_dir . $gambar;

// Pastikan folder uploads ada
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Proses upload
if (move_uploaded_file($tmp, $path)) {
    // Gunakan prepared statement
    $stmt = $koneksi->prepare("INSERT INTO destinasi (nama, lokasi, harga, deskripsi, gambar, status) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssdsss", $nama, $lokasi, $harga, $deskripsi, $gambar, $status);

        if ($stmt->execute()) {
            header("Location: ../datatable/data_destinasi.php?status=sukses");
        } else {
            header("Location: ../datatable/data_destinasi.php?status=gagal");
        }
        $stmt->close();
    } else {
        header("Location: ../datatable/data_destinasi.php?status=gagal");
    }
} else {
    header("Location: ../datatable/data_destinasi.php?status=gagal");
}
exit;
?>
