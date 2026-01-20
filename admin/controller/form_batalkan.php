<?php
$kode = $_GET['kode_booking'] ?? '';
if (!$kode) {
    die("Kode booking tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Alasan Pembatalan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Alasan Pembatalan</h2>
            <form action="batalkan.php" method="post">
                <input type="hidden" name="kode_booking" value="<?= htmlspecialchars($kode) ?>">
                <label class="block text-sm text-gray-600 mb-2" for="alasan">Tuliskan alasan pembatalan:</label>
                <textarea name="alasan" id="alasan" required rows="4" class="w-full border border-gray-300 rounded p-2 mb-4"></textarea>
                <div class="flex justify-end space-x-2">
                    <a href="data_pemesanan.php" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-800">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
