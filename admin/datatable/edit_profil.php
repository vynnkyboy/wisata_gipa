<?php
    include "../auth_check.php";
    include '../../config/koneksi.php';

    $id = $_SESSION['id'] ?? null;

    if (!$id) {
        die("Anda harus login terlebih dahulu.");
    }

    $stmt = $koneksi->prepare("SELECT * FROM petugas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $profil = $result->fetch_assoc();

    if (!$profil) {
        die("Data pengguna tidak ditemukan.");
    }

    // Format tanggal
    $tanggal_daftar = $profil['tanggal_daftar'];
    $formatted_date = date('d F Y', strtotime($tanggal_daftar));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Admin JogjaNature</title>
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
        
        .profile-card {
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        }
        
        .avatar-upload {
            position: relative;
            display: inline-block;
        }
        
        .avatar-edit {
            position: absolute;
            right: 10px;
            bottom: 10px;
            z-index: 1;
        }
        
        .avatar-edit input {
            display: none;
        }
        
        .avatar-preview {
            width: 120px;
            height: 120px;
            border: 4px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="flex">
        <!-- Sidebar -->
        <?php include "../includes/sidebar.php" ?>

        <!-- Main Content -->
        <div class="main-content flex-1 p-8">
            <!-- Header with back button -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center">
                    <a href="../index.php" class="mr-4 text-gray-600 hover:text-green-700">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Profil Admin</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </div>

            <!-- Profile Edit Form -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Left Column - Profile Picture -->
                <div class="lg:col-span-1">
                    <div class="profile-card bg-white p-6">
                        <div class="flex flex-col items-center">
                            <div class="avatar-upload">
                            </div>
                            <h3 class="mt-4 text-lg font-semibold"><?= $_SESSION['nama']?></h3>
                            <p class="text-sm text-gray-500"><?= $_SESSION['role']?></p>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Form -->
                <div class="lg:col-span-3">
                    <div class="profile-card bg-white p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="fas fa-user-edit mr-2 text-green-600"></i>
                            Informasi Pribadi
                        </h3>
                        
                        <form action="../controller/proses_edit_profil.php" method="POST">
                            <input type="hidden" name="id" value="<?= $profil['id'] ?>">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="nama" class="block text-sm font-medium">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($profil['nama']) ?>" class="w-full mt-1 p-2 border rounded-lg">
                                </div>
                                <div>
                                    <label for="username" class="block text-sm font-medium">Username</label>
                                    <input type="text" name="username" id="username" value="<?= htmlspecialchars($profil['username']) ?>" class="w-full mt-1 p-2 border rounded-lg">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="email" class="block text-sm font-medium">Email</label>
                                    <input type="email" name="email" id="email" value="<?= htmlspecialchars($profil['email']) ?>" class="w-full mt-1 p-2 border rounded-lg">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label for="role" class="block text-sm font-medium">Role</label>
                                    <input type="text" id="role" value="<?= htmlspecialchars($profil['role']) ?>" disabled class="w-full mt-1 p-2 border bg-gray-100 rounded-lg">
                                </div>
                                <div>
                                    <label for="status" class="block text-sm font-medium">Status</label>
                                    <input type="text" id="status" value="<?= htmlspecialchars($profil['status']) ?>" disabled class="w-full mt-1 p-2 border bg-gray-100 rounded-lg">
                                </div>
                                <div>
                                    <label for="tanggal_daftar" class="block text-sm font-medium">Tanggal Bergabung</label>
                                    <input type="text" value="<?= $formatted_date ?>" disabled class="w-full mt-1 p-2 border bg-gray-100 rounded-lg">
                                </div>
                            </div>

                            <div class="flex justify-between items-center border-t pt-4 mt-4">
                                <a href="../index.php" class="text-gray-600 hover:underline">Kembali ke Dashboard</a>
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/toogleMenu.js"></script>
    <script>
        const currentPage = window.location.pathname.split("/").pop(); // ambil nama file
        document.querySelectorAll("a").forEach(link => {
            const linkPage = link.pathname.split("/").pop();
            if (linkPage === currentPage) {
                link.classList.add("active-nav");
                const icon = link.querySelector("i");
                if (icon) {
                    icon.classList.add("text-green-600");
                }
            }
        });
        // Image upload preview functionality
        document.getElementById('imageUpload').addEventListener('change', function(e) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.querySelector('.avatar-preview').style.backgroundImage = 'url(' + event.target.result + ')';
            };
            reader.readAsDataURL(e.target.files[0]);
        });

        // Simple navigation active state
        document.querySelectorAll('a').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active-nav');
                if (link.querySelector('i')) {
                    link.querySelector('i').classList.add('text-green-600');
                }
            }
        });
    </script>
</body>
</html>
