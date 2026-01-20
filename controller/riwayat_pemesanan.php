<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['email_pengunjung'])) {
    header("Location: ../authentication/login.php");
    exit;
}

$email = $_SESSION['email_pengunjung'];
$query = $koneksi->prepare("SELECT * FROM pemesanan WHERE email = ? ORDER BY created_at DESC");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan - JogjaNature</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">
    <a href="../index.php" class="fixed top-4 right-4 z-50 bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 transition">
        ← Beranda
    </a>
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-6 text-green-700">Riwayat Pemesanan Anda</h1>

        <?php if ($result->num_rows > 0): ?>
            <div class="grid grid-cols-1 gap-4">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="bg-white p-4 rounded-lg shadow-md">
                        <p><strong>Destinasi:</strong> <?= htmlspecialchars($row['destinasi']) ?></p>
                        <p><strong>Tanggal Kunjungan:</strong> <?= $row['tanggal_kunjungan'] ?></p>
                        <p><strong>Jumlah Tiket:</strong> <?= $row['jumlah_tiket'] ?></p>
                        <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($row['metode_pembayaran']) ?></p>
                        <p><strong>Kode Booking:</strong> <span class="font-mono text-sm"><?= $row['kode_booking'] ?></span></p>
                        <p><strong>Status:</strong>
                            <?php
                                if ($row['status'] === 'terverifikasi') {
                                    echo '<span class="text-green-600 font-semibold">Sudah Diverifikasi</span>';
                                } elseif (!$row['bukti_pembayaran']) {
                                    echo '<span class="text-red-600 font-semibold">Belum Bayar</span>';
                                } elseif ($row['status'] === 'dibatalkan') {
                                    echo '<span class="text-red-600 font-semibold">Dibatalkan/Tertolak</span>';
                                }else {
                                    echo '<span class="text-yellow-500 font-semibold">Menunggu Verifikasi</span>';
                                }
                            ?>
                        </p>
                        <?php if($row['status'] === 'dibatalkan'): ?>
                            <p><strong>Alasan Pembatalan:</strong> <?= htmlspecialchars($row['alasan_pembatalan']) ?> </p>
                        <?php endif;?>
                        <div class="mt-3 space-x-2">
                            <?php
                                $waktu_pesan = strtotime($row['created_at']);
                                $batas_waktu = $waktu_pesan + (24 * 60 * 60); // 24 jam dalam detik
                                $sekarang = time();

                                $kadaluarsa = $sekarang > $batas_waktu;
                            ?>

                            <?php if (!$row['bukti_pembayaran']): ?>
                                <?php if ($kadaluarsa): ?>
                                    <span class="bg-red-200 text-red-700 px-3 py-1 rounded inline-block font-semibold">
                                        Pembayaran Kadaluarsa
                                    </span>
                                <?php else: ?>
                                    <a href="proses_pemesanan.php?kode_booking=<?= $row['kode_booking'] ?>" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                        Lanjutkan Upload Bukti Pembayaran
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>


                            <?php if ($row['status'] === 'terverifikasi'): ?>
                                <a href="terima_kasih.php?kode_booking=<?= $row['kode_booking'] ?>" target="_blank" class="px-3 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    Cetak Invoice
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-600">Belum ada pemesanan yang Anda lakukan.</p>
        <?php endif; ?>
    </div>
</body>
</html>
