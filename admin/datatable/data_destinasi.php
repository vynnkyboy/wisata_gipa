<?php
 include "../auth_check.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Destinasi - Admin JogjaNature</title>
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
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary);
        }
    </style>
</head>
<body>
    <?php if (isset($_GET['status'])): ?>
        <script>
            const status = "<?php echo $_GET['status']; ?>";
            if (status === "sukses") {
                alert("✅ Data destinasi berhasil ditambahkan!");
                window.location.href = "data_destinasi.php";
            } else if (status === "gagal") {
                alert("❌ Gagal menambahkan data destinasi. Silakan cek kembali.");
                window.location.href = "data_destinasi.php";
            } else if (status === "error") {
                alert("❌ Gagal mengedit data destinasi. Silakan cek kembali.");
                window.location.href = "data_destinasi.php";
            } else if (status === "hapus_sukses") {
                alert("🗑️ Data destinasi berhasil dihapus!");
                window.location.href = "data_destinasi.php";
            } else if (status === "hapus_gagal") {
                alert("❌ Gagal menghapus data destinasi.");
                window.location.href = "data_destinasi.php";
            } else if (status === "tidak_ditemukan") {
                alert("⚠️ Data tidak ditemukan.");
                window.location.href = "data_destinasi.php";
            }
        </script>
    <?php endif; ?>


    <?php if (isset($_GET['alert']) && $_GET['alert'] === 'updated'): ?>
        <script>
            alert("✅ Data destinasi berhasil diedit!");
            window.location.href = "data_destinasi.php";
        </script>
    <?php endif; ?>

    <div class="flex">
        <!-- Sidebar -->
        <?php include "../includes/sidebar.php" ?>

        <!-- Main Content -->
        <div class="main-content flex-1 p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <button class="md:hidden text-gray-700 text-2xl" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Data Destinasi</h1>
            </div>
            <div class="flex items-center space-x-4" style="margin-bottom: 20px;">
                <div class="flex items-center">
                    <!-- <span class="font-medium"><?= htmlspecialchars($nama) ?></span> -->
                </div>
            </div>
            <!-- Content -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <!-- Toolbar -->
                <div class="px-6 py-4 border-b border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <button onclick="openModal('modalTambah')" class="btn-primary px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i>Tambah Destinasi
                    </button>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        include '../../config/koneksi.php';
                        $result = mysqli_query($koneksi, "SELECT * FROM destinasi");
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <img src="../uploads/<?php echo $row['gambar']; ?>" class="w-12 h-12 rounded-lg object-cover">
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800"><?php echo $row['nama']; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo substr($row['deskripsi'], 0, 40); ?>...</td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo $row['lokasi']; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500">Rp<?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4">
                                    <?php if ($row['status'] === 'aktif'): ?>
                                        <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <button 
                                        class="text-blue-600 hover:text-blue-900 mr-3"
                                        onclick="openEditModal(
                                            '<?php echo $row['id']; ?>',
                                            '<?php echo htmlspecialchars($row['nama'], ENT_QUOTES); ?>',
                                            '<?php echo htmlspecialchars($row['lokasi'], ENT_QUOTES); ?>',
                                            '<?php echo $row['harga']; ?>',
                                            '<?php echo htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>',
                                            '<?php echo $row['status']; ?>'
                                        )"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="../controller/hapus_destinasi.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Destinasi -->
    <div id="modalTambah" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg w-full max-w-xl p-6 relative">
            <h2 class="text-xl font-bold text-green-700 mb-4">Tambah Destinasi</h2>
            <form action="../controller/tambah_destinasi.php" method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-4">
                    <input type="text" name="nama" placeholder="Nama Destinasi" class="border px-4 py-2 rounded w-full" required>
                    <input type="text" name="lokasi" placeholder="Lokasi" class="border px-4 py-2 rounded w-full">
                    <input type="number" name="harga" placeholder="Harga Tiket" class="border px-4 py-2 rounded w-full" required>
                    <textarea name="deskripsi" placeholder="Deskripsi" class="border px-4 py-2 rounded w-full"></textarea>
                    <input type="file" name="gambar" accept="image/*" class="w-full">
                    <select name="status" class="border px-4 py-2 rounded w-full">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" onclick="closeModal('modalTambah')" class="text-gray-600 hover:underline">Batal</button>
                    <button type="submit" class="btn-primary px-4 py-2 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Destinasi -->
    <div id="modalEdit" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg w-full max-w-xl p-6 relative">
            <h2 class="text-xl font-bold text-green-700 mb-4">Edit Destinasi</h2>
            <form id="formEdit" action="../controller/update_destinasi.php" method="POST">
                <input type="hidden" name="id" id="editId">
                <div class="grid grid-cols-1 gap-4">
                    <input type="text" name="nama" id="editNama" placeholder="Nama Destinasi" class="border px-4 py-2 rounded w-full" required>
                    <input type="text" name="lokasi" id="editLokasi" placeholder="Lokasi" class="border px-4 py-2 rounded w-full">
                    <input type="number" name="harga" id="editHarga" placeholder="Harga Tiket" class="border px-4 py-2 rounded w-full" required>
                    <textarea name="deskripsi" id="editDeskripsi" placeholder="Deskripsi" class="border px-4 py-2 rounded w-full"></textarea>
                    <select name="status" id="editStatus" class="border px-4 py-2 rounded w-full">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" onclick="closeModal('modalEdit')" class="text-gray-600 hover:underline">Batal</button>
                    <button type="submit" class="btn-primary px-4 py-2 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/toogleMenu.js"></script>
    <script>
        document.querySelectorAll('a').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active-nav');
                const icon = link.querySelector('i');
                if (icon) icon.classList.add('text-green-600');
            }
        });
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
        function openEditModal(id, nama, lokasi, harga, deskripsi, status) {
            document.getElementById('editId').value = id;
            document.getElementById('editNama').value = nama;
            document.getElementById('editLokasi').value = lokasi;
            document.getElementById('editHarga').value = harga;
            document.getElementById('editDeskripsi').value = deskripsi;
            document.getElementById('editStatus').value = status;
            openModal('modalEdit');
        }
    </script>
</body>
</html>
