<?php
include "../auth_check.php";
include '../../config/koneksi.php';
$totalBelum = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM kontak WHERE status = 'belum_dibaca'"))['jumlah'];
$totalSudah = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM kontak WHERE status = 'sudah_dibaca'"))['jumlah'];
$totalSemua = $totalBelum + $totalSudah;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan Masuk - Admin JogjaNature</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    :root {
      --primary: #1e6f5c;
      --secondary: #29bb89;
      --text: #0d4a35;
    }
    body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
    .sidebar { width: 250px; height: 100vh; }
    .active-nav {
      background-color: #e6f3e8; color: var(--primary);
      border-left: 4px solid var(--primary);
    }
    .table-responsive { overflow-x: auto; }
    .message-preview {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
  </style>
</head>
<body>
    <?php if (isset($_GET['notif'])): ?>
    <script>
        const notif = "<?= $_GET['notif']; ?>";
        if (notif === 'updated') {
            alert("✅ Status pesan berhasil diperbarui.");
        } else if (notif === 'deleted') {
            alert("🗑️ Pesan berhasil dihapus.");
        } else if (notif === 'error') {
            alert("❌ Terjadi kesalahan saat memproses pesan.");
        } else if (notif === 'invalid') {
            alert("⚠️ Permintaan tidak valid.");
        }

        // Setelah alert tampil, redirect tanpa query string
        window.location.href = "data_pesanMasuk.php";
    </script>
    <?php endif; ?>


    <div class="flex">
        <?php include "../includes/sidebar.php"; ?>

        <div class="main-content flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <button class="md:hidden text-gray-700 text-2xl" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Data Destinasi</h1>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="m-4">
                    <p class="text-sm text-gray-700">
                        📬 Total Pesan: <span class="font-semibold"><?= $totalSemua; ?></span>,
                        Belum Dibaca: <span class="text-blue-600 font-semibold"><?= $totalBelum; ?></span>,
                        Sudah Dibaca: <span class="text-green-600 font-semibold"><?= $totalSudah; ?></span>
                    </p>
                </div>

                <div class="table-responsive">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengirim</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subjek</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Isi Pesan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                                $query = mysqli_query($koneksi, "SELECT * FROM kontak ORDER BY tanggal_kirim DESC");
                                while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-user text-gray-500"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['nama']); ?></div>
                                                <div class="text-sm text-gray-500"><?= htmlspecialchars($row['email']); ?></div>
                                            </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($row['subject']); ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            <?= htmlspecialchars($row['pesan']); ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            <?= date('d M Y', strtotime($row['tanggal_kirim'])); ?><br>
                                            <span class="text-xs"><?= date('H:i', strtotime($row['tanggal_kirim'])); ?> WIB</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if ($row['status'] === 'belum_dibaca'): ?>
                                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Belum Dibaca</span>
                                            <?php else: ?>
                                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-gray-200 text-gray-700">Sudah Dibaca</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                            <?php if ($row['status'] === 'belum_dibaca'): ?>
                                                <a href="../controller/update_status_pesan.php?id=<?= $row['id']; ?>&status=sudah_dibaca" class="text-yellow-600 hover:text-green-900 mr-3" title="Tandai sudah dibaca">
                                                    <i class="fas fa-envelope"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="../controller/update_status_pesan.php?id=<?= $row['id']; ?>&status=belum_dibaca" class="text-green-600 hover:text-yellow-800 mr-3" title="Tandai belum dibaca">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="../controller/hapus_pesan.php?id=<?= $row['id']; ?>" 
                                            class="text-red-600 hover:text-red-900" 
                                            title="Hapus pesan" 
                                            onclick="return confirm('Yakin ingin menghapus pesan ini?')">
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
    <script src="../assets/js/toogleMenu.js"></script>
    <script>
    document.querySelectorAll('a').forEach(link => {
        if (link.href === window.location.href) {
        link.classList.add('active-nav');
        const icon = link.querySelector('i');
        if (icon) icon.classList.add('text-green-600');
        }
    });
    </script>
</body>
</html>
