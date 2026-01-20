<?php
include "../auth_check.php";
include '../../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas & Admin - JogjaNature</title>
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
        .badge-admin {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        .badge-staff {
            background-color: #ecfccb;
            color: #4d7c0f;
        }
    </style>
</head>
<body>
    <?php if (isset($_GET['alert'])): ?>
        <script>
            const alertParam = "<?= $_GET['alert']; ?>";
            if (alertParam === "updated") {
                alert("✅ Data petugas berhasil diperbarui.");
            } else if (alertParam === "deleted") {
                alert("🗑️ Data petugas berhasil dihapus.");
            } else if (alertParam === "gagalhapus") {
                alert("❌ Gagal menghapus data petugas.");
            } else if (alertParam === "notfound") {
                alert("⚠️ Data petugas tidak ditemukan.");
            } else if (alertParam === "invalid") {
                alert("⚠️ Permintaan tidak valid.");
            }

            // Bersihkan URL setelah menampilkan notifikasi
            window.location.href = "data_petugas.php";
        </script>
    <?php endif; ?>


    <div class="flex">
        <?php include "../includes/sidebar.php" ?>
        <div class="main-content flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <button class="md:hidden text-gray-700 text-2xl" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Data Petugas & Admin</h1>
            </div>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="table-responsive">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $query = mysqli_query($koneksi, "SELECT * FROM petugas ORDER BY id ASC");
                            while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($row['username']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td class="px-6 py-4">
                                    <?php if ($row['role'] === 'admin'): ?>
                                        <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full badge-admin">Admin</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full badge-staff">Petugas</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full <?php echo $row['status'] === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium">
                                     <?php if ($_SESSION['role'] !== 'petugas'): ?>
                                        <button class="text-blue-600 hover:text-blue-900 mr-3"
                                            onclick="openEditPetugas(
                                                '<?= $row['id']; ?>',
                                                '<?= htmlspecialchars($row['nama'], ENT_QUOTES); ?>',
                                                '<?= htmlspecialchars($row['email'], ENT_QUOTES); ?>',
                                                '<?= htmlspecialchars($row['username'], ENT_QUOTES); ?>',
                                                '<?= $row['role']; ?>',
                                                '<?= $row['status']; ?>'
                                            )"
                                            >
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="../controller/hapus_petugas.php?id=<?= $row['id']; ?>" 
                                        class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Yakin ingin menghapus akun ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <div class="flex justify-center items-center h-full text-gray-400 italic">Tidak tersedia</div>
                                    <?php endif; ?>
                                </td>

                                
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Petugas -->
    <div id="modalEditPetugas" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg w-full max-w-xl p-6 relative">
            <h2 class="text-xl font-bold text-green-700 mb-4">Edit Data Petugas</h2>
            <form action="../controller/update_petugas.php" method="POST">
            <input type="hidden" name="id" id="editId">
            <div class="grid grid-cols-1 gap-4">
                <input type="text" name="nama" id="editNama" placeholder="Nama Lengkap" class="border px-4 py-2 rounded w-full" required>
                <input type="email" name="email" id="editEmail" placeholder="Email" class="border px-4 py-2 rounded w-full" required>
                <input type="text" name="username" id="editUsername" placeholder="Username" class="border px-4 py-2 rounded w-full" required>
                <input type="password" name="password" placeholder="Password (kosongkan jika tidak diubah)" class="border px-4 py-2 rounded w-full">
                <select name="role" id="editRole" class="border px-4 py-2 rounded w-full" required>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
                </select>
                <select name="status" id="editStatus" class="border px-4 py-2 rounded w-full" required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <button type="button" onclick="closeModal('modalEditPetugas')" class="text-gray-600 hover:underline">Batal</button>
                <button type="submit" class="btn-primary px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">Simpan Perubahan</button>
            </div>
            </form>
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
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function openEditPetugas(id, nama, email, username, role, status) {
            document.getElementById('editId').value = id;
            document.getElementById('editNama').value = nama;
            document.getElementById('editEmail').value = email;
            document.getElementById('editUsername').value = username;
            document.getElementById('editRole').value = role;
            document.getElementById('editStatus').value = status;
            openModal('modalEditPetugas');
        }

    </script>
</body>
</html>
