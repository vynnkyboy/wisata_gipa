<?php
require '../config/koneksi.php';

$kode = $_GET['kode'] ?? '';
if (empty($kode)) die("Kode booking tidak valid.");

$stmt = $koneksi->prepare("SELECT * FROM pemesanan WHERE kode_booking = ?");
$stmt->bind_param("s", $kode);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) die("Data tidak ditemukan.");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= htmlspecialchars($kode) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-white p-6 text-gray-800 font-sans">
    <div class="max-w-2xl mx-auto border rounded-xl shadow-lg p-6">
        <!-- Header -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-green-700">Invoice Pemesanan</h1>
            <p class="text-sm text-gray-500">JogjaNature • <?= date("d M Y") ?></p>
        </div>

        <!-- Booking Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-sm text-gray-600">Kode Booking:</p>
                <p class="font-semibold font-mono"><?= $data['kode_booking'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Tanggal Kunjungan:</p>
                <p class="font-semibold"><?= $data['tanggal_kunjungan'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Nama:</p>
                <p class="font-semibold"><?= $data['name'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Telepon:</p>
                <p class="font-semibold"><?= $data['telepon'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Email:</p>
                <p class="font-semibold"><?= $data['email'] ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Destinasi:</p>
                <p class="font-semibold"><?= $data['destinasi'] ?></p>
            </div>
        </div>

        <!-- Tiket dan Pembayaran -->
        <div class="border-t border-gray-300 pt-4 mb-4">
            <div class="flex justify-between text-sm">
                <span>Jumlah Tiket</span>
                <span><?= $data['jumlah_tiket'] ?> x Rp<?= number_format($data['total_harga'] / $data['jumlah_tiket'], 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between font-bold text-lg mt-2">
                <span>Total Bayar</span>
                <span class="text-green-700">Rp<?= number_format($data['total_harga'], 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- Metode dan Status -->
        <div class="grid grid-cols-2 gap-4 text-sm border-t border-gray-200 pt-4">
            <div>
                <p class="text-gray-600">Metode Pembayaran:</p>
                <p class="font-semibold"><?= $data['metode_pembayaran'] ?></p>
            </div>
            <div>
                <p class="text-gray-600">Status:</p>
                <p class="font-semibold uppercase"><?= $data['status'] ?></p>
            </div>
        </div>

        <!-- Print Button -->
        <div class="mt-6 text-center no-print">
            <button onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Cetak Invoice
            </button>
        </div>
    </div>
</body>
</html>
