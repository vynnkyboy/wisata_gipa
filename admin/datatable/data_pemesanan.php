<?php
include '../../config/koneksi.php'; 
$query = "SELECT * FROM pemesanan ORDER BY created_at DESC";
$result = $koneksi->query($query);
include "../auth_check.php";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesanan - Admin JogjaNature</title>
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
            z-index: 999;
        }
        .active-nav {
            background-color: #e6f3e8;
            color: var(--primary);
            border-left: 4px solid var(--primary);
        }
        .table-responsive {
            overflow-x: auto;
        }
        .badge-paid {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-pending {
            background-color: #fef9c3;
            color: #854d0e;
        }
        .badge-canceled {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-completed {
            background-color: #dbeafe;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="flex">
        <!-- Sidebar -->
        <?php include "../includes/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="main-content flex-1 p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <button class="md:hidden text-gray-700 text-2xl" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Data Pemesanan</h1>
            </div>

            <!-- Content -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <!-- Toolbar -->

                <!-- Table -->
                <div class="table-responsive">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Booking</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & Kontak</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Destinasi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kunjungan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Tiket</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= htmlspecialchars($row['kode_booking']) ?></td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['name']) ?></div>
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($row['email']) ?></div>
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($row['telepon']) ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($row['destinasi']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($row['tanggal_kunjungan']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?= (int)$row['jumlah_tiket'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900">Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                
                                <td class="px-6 py-4 text-sm">
                                    <?php
                                        $status = $row['status'];
                                        $badgeClass = match ($status) {
                                            'menunggu_pembayaran' => 'badge-completed',
                                            'terverifikasi' => 'badge-paid',
                                            'dibatalkan' => 'badge-canceled',
                                            default => 'badge-pending',
                                        };
                                    ?>
                                    <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full <?= $badgeClass ?>">
                                        <?= ucfirst(str_replace('_', ' ', $status)) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium">
                                    <a href="detail_pemesanan.php?kode_booking=<?= $row['kode_booking'] ?>" 
                                    class="flex flex-col items-center text-blue-600 hover:text-blue-900 mr-2" 
                                    title="Detail">
                                        <i class="fas fa-eye text-lg"></i>
                                        <span class="text-xs mt-1">Detail</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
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
                if (link.querySelector('i')) {
                    link.querySelector('i').classList.add('text-green-600');
                }
            }
        });
    </script>
</body>
</html>
