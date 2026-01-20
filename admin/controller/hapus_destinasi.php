<?php
include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cek apakah data ada
    $cek = mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id = '$id'");
    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);

        // Hapus file gambar jika ada
        if (!empty($data['gambar']) && file_exists("../uploads/" . $data['gambar'])) {
            unlink("../uploads/" . $data['gambar']);
        }

        // Hapus data dari database
        $hapus = mysqli_query($koneksi, "DELETE FROM destinasi WHERE id = '$id'");

        if ($hapus) {
            header("Location: ../datatable/data_destinasi.php?status=hapus_sukses");
        } else {
            header("Location: ../datatable/data_destinasi.php?status=hapus_gagal");
        }
    } else {
        header("Location: ../datatable/data_destinasi.php?status=tidak_ditemukan");
    }
} else {
    header("Location: ../datatable/data_destinasi.php?status=invalid");
}
?>
