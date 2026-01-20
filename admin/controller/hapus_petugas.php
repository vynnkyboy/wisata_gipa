<?php
include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cek apakah user dengan ID tersebut ada
    $cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE id = '$id'");
    if (mysqli_num_rows($cek) > 0) {
        $hapus = mysqli_query($koneksi, "DELETE FROM petugas WHERE id = '$id'");

        if ($hapus) {
            header("Location: ../datatable/data_petugas.php?alert=deleted");
            exit;
        } else {
            header("Location: ../datatable/data_petugas.php?alert=gagalhapus");
            exit;
        }
    } else {
        header("Location: ../datatable/data_petugas.php?alert=notfound");
        exit;
    }
} else {
    header("Location: ../datatable/data_petugas.php?alert=invalid");
    exit;
}
?>
