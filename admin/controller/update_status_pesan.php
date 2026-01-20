<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

if ($id && ($status == 'sudah_dibaca' || $status == 'belum_dibaca')) {
    $query = "UPDATE kontak SET status = '$status' WHERE id = '$id'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../datatable/data_pesanMasuk.php?notif=updated");
    } else {
        header("Location: ../datatable/data_pesanMasuk.php?notif=error");
    }
} else {
    header("Location: ../datatable/data_pesanMasuk.php?notif=invalid");
}
?>
