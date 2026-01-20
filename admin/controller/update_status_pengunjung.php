<?php
include '../../config/koneksi.php';

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'] === 'aktif' ? 'aktif' : 'nonaktif';

    $query = "UPDATE pengunjung SET status = '$status' WHERE id = $id";
    if (mysqli_query($koneksi, $query)) {
        echo "sukses";
    } else {
        echo "gagal";
    }
}
?>
