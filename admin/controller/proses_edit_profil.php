<?php
session_start();
include '../../config/koneksi.php';

// Cek apakah user login
if (!isset($_SESSION['id'])) {
    die("Akses ditolak. Silakan login terlebih dahulu.");
}

// Ambil data dari POST
$id = $_POST['id'];
$nama = $_POST['nama'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';

// Validasi sederhana
if (empty($nama) || empty($username) || empty($email)) {
    die("Semua field wajib diisi.");
}

// Update data di database
$stmt = $koneksi->prepare("UPDATE petugas SET nama = ?, username = ?, email = ? WHERE id = ?");
$stmt->bind_param("sssi", $nama, $username, $email, $id);

if ($stmt->execute()) {
    // Update juga data session jika perlu
    $_SESSION['nama'] = $nama;
    $_SESSION['email'] = $email;

    echo "<script>
        alert('Profil berhasil diperbarui.');
        window.location.href = '../datatable/edit_profil.php';
    </script>";
} else {
    echo "<script>
        alert('Terjadi kesalahan saat menyimpan data.');
        window.location.href = '../datatable/edit_profil.php';
    </script>";
}
?>
