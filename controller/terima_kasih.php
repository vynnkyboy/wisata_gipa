<?php
require '../config/koneksi.php';

$kode = $_GET['kode_booking'] ?? '';
$status = 'Tidak ditemukan';
$total = '-';
$destinasi = '-';

// Ambil data pesanan berdasarkan kode_booking
if (!empty($kode)) {
    $stmt = $koneksi->prepare("SELECT status, total_harga, destinasi FROM pemesanan WHERE kode_booking = ?");
    $stmt->bind_param("s", $kode);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $status = $row['status'];
        $total = 'Rp' . number_format($row['total_harga'], 0, ',', '.');
        $destinasi = $row['destinasi'];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Terima Kasih - JogjaNature</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-md text-center max-w-md w-full">
        <h1 class="text-2xl font-bold text-green-700 mb-4">Terima Kasih!</h1>
        <p class="text-gray-700 mb-2">Bukti pembayaran berhasil dikirim.</p>

        <p class="text-sm text-gray-600 mb-1">Kode Booking:</p>
        <div class="bg-green-100 text-green-800 font-mono font-bold py-2 px-4 rounded-lg mb-4">
            <?= htmlspecialchars($kode) ?>
        </div>

        <p class="text-sm text-gray-600">Status Pemesanan:</p>
        <p class="text-green-700 font-bold mb-2"><?= strtoupper($status) ?></p>

        <?php if ($status === 'terverifikasi'): ?>
            <p class="text-sm text-green-600 mb-4">✅ Pembayaran Anda telah diverifikasi oleh admin.</p>
        <?php else: ?>
            <p class="text-sm text-yellow-600 mb-4">⏳ Pembayaran Anda masih menunggu verifikasi dari admin.</p>
        <?php endif; ?>


        <p class="text-sm text-gray-600">Tujuan Wisata:</p>
        <p class="font-semibold text-gray-800 mb-2"><?= htmlspecialchars($destinasi) ?></p>

        <p class="text-sm text-gray-600">Total Pembayaran:</p>
        <p class="font-semibold text-gray-800 mb-6"><?= $total ?></p>

        <div class="flex flex-col gap-3">
            <?php if ($status === 'terverifikasi'): ?>
                <a href="cetak_invoice.php?kode=<?= urlencode($kode) ?>" target="_blank"
                class="bg-white border border-green-600 text-green-700 px-4 py-2 rounded-lg font-bold hover:bg-green-100">
                    Cetak Invoice
                </a>
            <?php else: ?>
                <button onclick="alert('Invoice hanya bisa dicetak setelah pembayaran Anda diverifikasi oleh admin.');"
                        class="bg-gray-200 text-gray-500 px-4 py-2 rounded-lg font-bold cursor-not-allowed">
                    Cetak Invoice
                </button>
            <?php endif; ?>
            <a href="../index.php" class="text-sm text-green-600 hover:underline mt-3">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
