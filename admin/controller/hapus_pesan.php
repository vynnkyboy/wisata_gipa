<?php
include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // amankan input

    $query = mysqli_query($koneksi, "DELETE FROM kontak WHERE id = $id");

    if ($query) {
        header("Location: ../datatable/data_pesanMasuk.php?notif=deleted");
    } else {
        header("Location: ../datatable/data_pesanMasuk.php?notif=error");
    }
} else {
    header("Location: ../datatable/data_pesanMasuk.php?notif=invalid");
}
?>
