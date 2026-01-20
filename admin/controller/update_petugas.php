<?php
include '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = $_POST['id'];
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);
    $status   = mysqli_real_escape_string($koneksi, $_POST['status']);
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Jika password dikosongkan, tidak perlu diupdate
    if (!empty($password)) {
        $hashed = md5($password);
        $query = "UPDATE petugas SET 
                    nama = '$nama',
                    email = '$email',
                    username = '$username',
                    password = '$hashed',
                    role = '$role',
                    status = '$status'
                  WHERE id = '$id'";
    } else {
        $query = "UPDATE petugas SET 
                    nama = '$nama',
                    email = '$email',
                    username = '$username',
                    role = '$role',
                    status = '$status'
                  WHERE id = '$id'";
    }

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../datatable/data_petugas.php?alert=updated");
        exit;
    } else {
        header("Location: ../datatable/data_petugas.php?alert=error");
        exit;
    }
} else {
    header("Location: ../datatable/data_petugas.php?alert=invalid");
    exit;
}
