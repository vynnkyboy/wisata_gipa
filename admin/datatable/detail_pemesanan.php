<?php
include "../auth_check.php";
include '../../config/koneksi.php';

$kode = $_GET['kode_booking'] ?? '';
if (!$kode) {
    die("Kode booking tidak ditemukan.");
}

$stmt = $koneksi->prepare("SELECT * FROM pemesanan WHERE kode_booking = ?");
$stmt->bind_param("s", $kode);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data pemesanan tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pemesanan - Admin JogjaNature</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
        .sidebar {
            width: 250px;
            height: 100vh;
            z-index: 999;
        }
        .badge-paid { 
            background-color: #dcfce7; color: #166534; 
        }
        .badge-pending { 
            background-color: #fef9c3; color: #854d0e;
        }
        .badge-canceled { 
            background-color: #fee2e2; color: #991b1b; 
        }
        .badge-completed {
            background-color: #dbeafe; color: #1e40af; 
        }
        .detail-card { 
            border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.12); 
        }
        #imageModal{
            z-index: 10000000;
        }
    </style>
</head>
<body>
    <div class="flex">
        <?php include "../includes/sidebar.php" ?>
        <div class="main-content flex-1 p-8">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center">
                    <a href="data_pemesanan.php" class="mr-4 text-gray-600 hover:text-green-700"><i class="fas fa-arrow-left"></i></a>
                    <h1 class="text-2xl font-bold text-gray-800">Detail Pemesanan</h1>
                </div>
            </div>

            <!-- Header Info -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($data['kode_booking']) ?></h2>
                    <p class="text-sm text-gray-500"><?= date('d M Y, H:i', strtotime($data['created_at'])) ?> WIB</p>
                </div>
                <div>
                    <?php
                    $status = $data['status'];
                    $badge = match ($status) {
                        'lunas' => 'badge-paid',
                        'selesai' => 'badge-completed',
                        'dibatalkan' => 'badge-canceled',
                        default => 'badge-pending'
                    };
                    ?>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full <?= $badge ?>">
                        <?= ucfirst(str_replace('_', ' ', $status)) ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Informasi Pemesan -->
                <div class="lg:col-span-1">
                    <div class="detail-card bg-white p-6">
                        <h3 class="text-lg font-semibold mb-4"><i class="fas fa-user-circle mr-2 text-green-600"></i> Informasi Pemesan</h3>
                        <p class="text-sm text-gray-500">Nama</p><p class="font-medium"><?= htmlspecialchars($data['name']) ?></p>
                        <p class="text-sm text-gray-500 mt-3">Email</p><p class="font-medium"><?= htmlspecialchars($data['email']) ?></p>
                        <p class="text-sm text-gray-500 mt-3">Telepon</p><p class="font-medium"><?= htmlspecialchars($data['telepon']) ?></p>
                    </div>
                </div>

                <!-- Detail Pemesanan -->
                <div class="lg:col-span-2">
                    <div class="detail-card bg-white p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4"><i class="fas fa-ticket-alt mr-2 text-green-600"></i> Detail Pemesanan</h3>
                        <table class="min-w-full">
                            <tbody>
                                <tr class="border-b"><td class="py-2 font-medium text-gray-500">Destinasi</td><td class="py-2"><?= htmlspecialchars($data['destinasi']) ?></td></tr>
                                <tr class="border-b"><td class="py-2 font-medium text-gray-500">Tanggal Kunjungan</td><td class="py-2"><?= htmlspecialchars($data['tanggal_kunjungan']) ?></td></tr>
                                <tr class="border-b"><td class="py-2 font-medium text-gray-500">Jumlah Tiket</td><td class="py-2"><?= $data['jumlah_tiket'] ?> Tiket</td></tr>
                                <tr class="border-b"><td class="py-2 font-medium text-gray-500">Total Harga</td><td class="py-2">Rp<?= number_format($data['total_harga'], 0, ',', '.') ?></td></tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pembayaran -->
                    <div class="detail-card bg-white p-6">
                        <h3 class="text-lg font-semibold mb-4"><i class="fas fa-credit-card mr-2 text-green-600"></i> Informasi Pembayaran</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><p class="text-sm text-gray-500">Metode</p><p class="font-medium"><?= htmlspecialchars($data['metode_pembayaran']) ?></p></div>
                            <div><p class="text-sm text-gray-500">Status</p><p class="font-medium"><?= ucfirst($data['status']) ?></p></div>
                            <div><p class="text-sm text-gray-500">Waktu Pemesanan</p><p class="font-medium"><?= $data['created_at'] ?></p></div>
                        </div>
                        <div class="mt-4">
                            <p class="text-sm text-gray-500">Bukti Pembayaran</p>
                            <?php if ($data['bukti_pembayaran']): ?>
                                <img src="/tiket_online_ananda/bukti/<?= htmlspecialchars($data['bukti_pembayaran']) ?>" 
                                    alt="Bukti Transfer"
                                    class="w-48 border rounded-lg mt-2 hover:border-green-500 cursor-pointer"
                                    onclick="showImageModal(this.src)">
                                <p class="text-xs text-gray-500 mt-1">Klik untuk memperbesar</p>
                            <?php else: ?>
                                <p class="text-sm text-red-500 mt-2 italic">Belum mengunggah bukti pembayaran</p>
                            <?php endif; ?>
                        </div>
                        <!-- Modal Preview Bukti Pembayaran -->
                        <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-70 hidden items-center justify-center z-50">
                            <div class="relative">
                                <button onclick="closeModal()" class="absolute top-0 right-0 m-2 text-green-800  text-3xl font-bold hover:text-green-600  z-50">
                                    &times;
                                </button>
                                <img id="modalImage" src="" class="max-w-full max-h-[90vh] rounded-lg shadow-lg">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <?php if (in_array($data['status'], ['menunggu_pembayaran', 'menunggu_verifikasi'])): ?>
                <div class="mt-6 flex justify-end space-x-3">
                    <a href="../controller/verifikasi.php?kode_booking=<?= $data['kode_booking'] ?>" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-check mr-2"></i> Konfirmasi
                    </a>
                    <a href="../controller/form_batalkan.php?kode_booking=<?= $data['kode_booking'] ?>" onclick="return confirm('Yakin ingin membatalkan pemesanan ini?')" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="fas fa-times mr-2"></i> Batalkan
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="../assets/js/toogleMenu.js"></script>

    <script>
        function showImageModal(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
            document.getElementById('imageModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.getElementById('imageModal').classList.remove('flex');
            document.getElementById('modalImage').src = '';
        }

        // ESC to close
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                closeModal();
            }
        });
    </script>

</body>
</html>
