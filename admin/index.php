<?php
include "auth_check.php";
include "../config/koneksi.php"; // pastikan file ini berisi koneksi mysqli $conn

$nama = $_SESSION["nama"];
$role = $_SESSION["role"];

// Ambil total destinasi
$query_destinasi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM destinasi");
$data_destinasi = mysqli_fetch_assoc($query_destinasi);
$total_destinasi = $data_destinasi['total'] ?? 0;

// Ambil total pengunjung
$query_pengunjung = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengunjung");
$data_pengunjung = mysqli_fetch_assoc($query_pengunjung);
$total_pengunjung = $data_pengunjung['total'] ?? 0;

// Ambil total pesan baru (status = 'belum_dibaca')
$query_pesan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kontak WHERE status = 'belum_dibaca'");
$data_pesan = mysqli_fetch_assoc($query_pesan);
$total_pesan = $data_pesan['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - JogjaNature</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary: #1e6f5c;
            --secondary: #29bb89;
            --text: #0d4a35;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f3f4f6;
        }
        
        .sidebar {
            width: 250px;
            height: 100vh;
        }
        
        .active-nav {
            background-color: #e6f3e8;
            color: var(--primary);
            border-left: 4px solid var(--primary);
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .profile-card {
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        }
    </style>
</head>
<body>
    <div class="flex">
        <!-- Sidebar -->
        <?php include "includes/sidebar.php" ?>
        
        <!-- Main Content -->
        <div class="main-content flex-1 p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <button class="md:hidden text-gray-700 text-2xl" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            </div>
            <div class="flex items-center space-x-4" style="margin-bottom: 20px;">
                <div class="flex items-center">
                    <span class="font-medium">Selamat Datang, <?= htmlspecialchars($nama) ?></span>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="card bg-white p-6 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500">Total Destinasi</p>
                            <h2 class="text-3xl font-bold mt-2 text-green-700"><?= $total_destinasi ?></h2>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-map-marked-alt text-green-600"></i>
                        </div>
                    </div>
                </div>
                <div class="card bg-white p-6 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500">Pengunjung Terdaftar</p>
                            <h2 class="text-3xl font-bold mt-2 text-blue-700"><?= $total_pengunjung ?></h2>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                    </div>
                </div>
                <div class="card bg-white p-6 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500">Pesan Baru</p>
                            <h2 class="text-3xl font-bold mt-2 text-purple-700"><?= $total_pesan ?></h2>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-envelope text-purple-600"></i>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Charts Row -->
            
            <!-- Quick Profile -->
            <div class="card bg-white p-6">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
                    <div class="flex items-center mb-4 md:mb-0">
                        <div>
                            <h3 class="text-lg font-bold"><?= htmlspecialchars($nama)?></h3>
                            <p class="text-gray-500"><?= htmlspecialchars($role)?></p>
                            <?php
                            $tanggal = $_SESSION['tanggal_daftar'] ?? null;
                            $formatTanggal = $tanggal ? date('d F Y', strtotime($tanggal)) : 'Tidak diketahui';
                            ?>
                            <p class="text-sm text-gray-400">Bergabung sejak <?= $formatTanggal ?></p>

                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="edit-profil.html" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-user-edit mr-2"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/toogleMenu.js"></script>
    <script>
        // Simple navigation active state
        document.querySelectorAll('a').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active-nav');
                const icon = link.querySelector('i');
                if (icon) {
                    icon.classList.add('text-green-600');
                }
            }
        });
    </script>
</body>
</html>
