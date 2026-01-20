<?php
require '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $required = ['name', 'email', 'telepon', 'tanggal_kunjungan', 'jumlah_tiket', 'nama_destinasi', 'foto_destinasi', 'total_bayar', 'metode_pembayaran', 'waktu_pemesanan'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            die("Data tidak lengkap: $field");
        }
    }

    // Ambil data dari POST
    $nama     = htmlspecialchars($_POST['name']);
    $email    = htmlspecialchars($_POST['email']);
    $telepon  = htmlspecialchars($_POST['telepon']);
    $tanggal  = $_POST['tanggal_kunjungan'];
    $jumlah   = (int) $_POST['jumlah_tiket'];
    $destinasi = htmlspecialchars($_POST['nama_destinasi']);
    $gambar = htmlspecialchars($_POST['foto_destinasi']);
    $waktu_pemesanan = htmlspecialchars($_POST['waktu_pemesanan']);
    $total    = (int) $_POST['total_bayar'];
    $metode   = htmlspecialchars($_POST['metode_pembayaran']);
    $nomor_rekening = $_POST['nomor_rekening'] ?? '';
    $status   = 'menunggu_pembayaran';

    // =====================
    // Generate kode booking unik (JNG-YYYYMMDD-XXX)
    // =====================
    $tanggalNow = date("Ymd");
    $prefix = "JNG-" . $tanggalNow;

    $cekKode = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pemesanan WHERE kode_booking LIKE '$prefix%'");
    $result = mysqli_fetch_assoc($cekKode);
    $nextNumber = str_pad($result['total'] + 1, 3, "0", STR_PAD_LEFT);
    $kode_booking = $prefix . "-" . $nextNumber;

    // Simpan ke database
    $stmt = $koneksi->prepare("INSERT INTO pemesanan (kode_booking, name, email, telepon, tanggal_kunjungan, jumlah_tiket, destinasi, total_harga, metode_pembayaran, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssisiss", $kode_booking, $nama, $email, $telepon, $tanggal, $jumlah, $destinasi, $total, $metode, $status);
    
    if (!$stmt->execute()) {
        die("Gagal menyimpan data pemesanan: " . $stmt->error);
    }
    $stmt->close();

    // Redirect ke GET dengan kode_booking (hindari pengulangan input POST)
    header("Location: proses_pemesanan.php?kode_booking=" . urlencode($kode_booking));
    exit;
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['kode_booking'])) {
    $kode_booking = $_GET['kode_booking'];

    $stmt = $koneksi->prepare("SELECT * FROM pemesanan WHERE kode_booking = ?");
    $stmt->bind_param("s", $kode_booking);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Data pemesanan tidak ditemukan.");
    }

    $data = $result->fetch_assoc();

    // Inisialisasi variabel dari data yang ada di database
    $nama = $data['name'];
    $email = $data['email'];
    $telepon = $data['telepon'];
    $tanggal = $data['tanggal_kunjungan'];
    $jumlah = $data['jumlah_tiket'];
    $destinasi = $data['destinasi'];
    $gambar = ''; // kalau ingin menyimpan gambar destinasi, simpan juga di tabel
    $waktu_pemesanan = $data['created_at'] ?? date('Y-m-d H:i:s'); // sesuaikan kolom waktu_pemesanan
    $total = $data['total_harga'];
    $metode = $data['metode_pembayaran'];
    $nomor_rekening = '1234567890'; // atau sesuai metode
    $status = $data['status'];

    $stmt->close();
}
else {
    die("Akses tidak sah.");
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - JogjaNature</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        
        .btn-primary {
            background-color: #1e6f5c;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #29bb89;
            transform: translateY(-2px);
        }
        
        .confirmation-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .timer {
            font-family: monospace;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl overflow-hidden">
        <!-- Header -->
        <div class="bg-green-600 text-white p-6 text-center">
            <div class="flex justify-center mb-3">
                <i class="fas fa-check-circle text-4xl"></i>
            </div>
            <h1 class="text-2xl font-bold">Pesanan Diterima!</h1>
            <p class="opacity-90">Silakan selesaikan pembayaran sebelum:</p>
            <div class="bg-green-700 inline-block px-4 py-2 rounded-full mt-2">
                <span id="countdown" class="font-bold timer" data-kode="<?= $kode_booking ?>">23:59:59</span>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Order Summary -->
            <div class="confirmation-card bg-white border border-gray-200 p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-ticket-alt text-green-600 mr-2"></i>
                    Detail Pesanan
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-gray-600">Kode Booking</p>
                        <p class="font-bold"><?= $kode_booking ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Tanggal Pesan</p>
                        <p class="font-bold"><?= htmlspecialchars($waktu_pemesanan) ?></p>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4 mb-4">
                    <div class="flex items-center mb-4">
                        <?php if ($gambar) :?>
                            <img src="<?= htmlspecialchars($gambar) ?>" alt="<?= $destinasi ?>" class="w-16 h-16 rounded-lg object-cover mr-4">
                        <?php endif;?>
                        <div>
                            <h3 class="font-bold"><?= htmlspecialchars($destinasi) ?></h3>
                            <p class="text-gray-600"><?= $jumlah ?> Tiket (Rp<?= number_format($total / $jumlah, 0, ',', '.') ?>/orang)</p>
                            <span class="text-xl font-bold text-green-600">Rp<?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between">
                        <span class="font-bold">Total Pembayaran</span>
                        <span class="text-xl font-bold text-green-600">Rp<?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            
            <!-- Payment Instructions -->
            <div class="confirmation-card bg-white border border-gray-200 p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-credit-card text-green-600 mr-2"></i>
                    Instruksi Pembayaran
                </h2>

                <?php
                // Deteksi jenis pembayaran
                $logo = "";
                $isEwallet = false;
                $metodeLower = strtolower($metode);

                if (strpos($metodeLower, 'bca') !== false) {
                    $logo = "https://shl.co.id/wp-content/uploads/2022/11/lg-BCA-1.png";
                } elseif (strpos($metodeLower, 'bri') !== false) {
                    $logo = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRUA2kqUQIf_RTz3evvjkgAjnKC_piTxR0RUg&s";
                } elseif (strpos($metodeLower, 'mandiri') !== false) {
                    $logo = "https://yt3.googleusercontent.com/Q8eQPjBgeQyBnOjb6Ve49uOVdFDqWgFiuN2hcrJmMJekSvB-5jNkKL3lC0zq60DPN9-whAR14g=s900-c-k-c0x00ffffff-no-rj";
                } elseif (strpos($metodeLower, 'gopay') !== false) {
                    $logo = "https://is1-ssl.mzstatic.com/image/thumb/Purple221/v4/1d/b6/15/1db6153b-67fd-0afd-1b19-b34451935e94/AppIcon-1x_U007ephone-0-1-0-85-220-0.png/1200x600wa.png";
                    $isEwallet = true;
                } elseif (strpos($metodeLower, 'ovo') !== false) {
                    $logo = "https://play-lh.googleusercontent.com/FGOx7lauU-s3GyEV-R9rsDLd1v1aS9T788QAQ9wsVYCDZa89OqV55L7aE0vqgEt3mg";
                    $isEwallet = true;
                } elseif (strpos($metodeLower, 'dana') !== false) {
                    $logo = "https://eswpcd25uod.exactdn.com/blog/wp-content/uploads/2023/08/DANA-Apa-pun-transaksinya-selalu-ada-DANA-1.png";
                    $isEwallet = true;
                }
                ?>

                <div class="<?= $isEwallet ? 'bg-purple-50' : 'bg-blue-50' ?> p-4 rounded-lg mb-4">
                    <div class="flex items-center mb-3">
                        <?php if ($logo): ?>
                            <img src="<?= $logo ?>" alt="Logo" class="h-6 mr-3">
                        <?php endif; ?>
                        <span class="font-bold"><?= htmlspecialchars($metode) ?></span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                        <div>
                            <p class="text-gray-600 text-sm"><?= $isEwallet ? 'Nomor Tujuan' : 'Nomor Rekening' ?></p>
                            <p class="font-mono font-bold"><?= htmlspecialchars($nomor_rekening) ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Atas Nama</p>
                            <p class="font-bold">PT Jogja Nature Wisata</p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mb-2">Jumlah Transfer:</p>
                    <p class="text-lg font-bold bg-white p-2 rounded inline-block">Rp<?= number_format($total, 0, ',', '.') ?></p>
                </div>

                <ol class="list-decimal pl-5 space-y-2 text-sm text-gray-800">
                    <?php
                    if (!$isEwallet) {
                        $bankName = ucwords(explode(' ', $metode)[0]);
                        echo "
                            <li>Buka aplikasi mobile banking atau ATM $bankName</li>
                            <li>Pilih menu <strong>Transfer</strong> ke rekening $bankName</li>
                            <li>Masukkan nomor rekening di atas</li>
                            <li>Masukkan jumlah transfer <strong>Rp" . number_format($total, 0, ',', '.') . "</strong></li>
                            <li>Ikuti instruksi untuk menyelesaikan pembayaran</li>
                        ";
                    } else {
                        $wallet = ucwords(explode(' ', $metode)[0]);
                        echo "
                            <li>Buka aplikasi $wallet di smartphone Anda</li>
                            <li>Pilih menu <strong>Bayar</strong> atau <strong>Transfer</strong></li>
                            <li>Masukkan nomor tujuan di atas</li>
                            <li>Masukkan jumlah pembayaran <strong>Rp" . number_format($total, 0, ',', '.') . "</strong></li>
                            <li>Ikuti instruksi untuk menyelesaikan pembayaran</li>
                        ";
                    }
                    ?>
                </ol>
            </div>

            <!-- Upload Bukti Transfer -->
            <div class="confirmation-card bg-white border border-gray-200 p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-upload text-green-600 mr-2"></i>
                    Upload Bukti Transfer
                </h2>

                <form action="proses_bukti_pembayaran.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="kode_booking" value="<?= $kode_booking ?>">
                    <div class="mb-4">
                        <label for="bukti" class="block text-gray-700 text-sm font-medium mb-2">Unggah Bukti Transfer (jpg, png, pdf)</label>
                        <input type="file" name="bukti" id="bukti" accept=".jpg,.jpeg,.png,.pdf" required
                            class="w-full border border-gray-300 p-2 rounded-md">
                    </div>
                    <button type="submit" class="btn-primary text-white px-4 py-2 rounded-md font-bold hover:shadow-md">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>

            <!-- Action Buttons -->
            <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <button class="bg-white border border-green-600 text-green-600 font-bold py-3 px-4 rounded-lg hover:bg-green-50 flex items-center justify-center">
                    <i class="fas fa-download mr-2"></i> Download Invoice
                </button>
                <button class="btn-primary text-white font-bold py-3 px-4 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle mr-2"></i> Saya Sudah Bayar
                </button>
            </div> -->
        </div>
    </div>

    <script>
        function startCountdown() {
            const kode = document.getElementById('countdown').dataset.kode;
            const key = `countdown_expiry_${kode}`;
            const display = document.getElementById('countdown');

            let endTime = localStorage.getItem(key);

            // Jika belum ada waktu akhir, set 24 jam dari sekarang
            if (!endTime) {
                const now = new Date();
                now.setHours(now.getHours() + 23);
                now.setMinutes(now.getMinutes() + 59);
                now.setSeconds(now.getSeconds() + 59);
                endTime = now.getTime();
                localStorage.setItem(key, endTime);
            } else {
                endTime = parseInt(endTime);
            }

            const timer = setInterval(() => {
                const now = new Date().getTime();
                const distance = endTime - now;

                if (distance < 0) {
                    clearInterval(timer);
                    display.textContent = "Waktu Habis";
                    display.classList.add('text-red-500');
                    return;
                }

                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                display.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }, 1000);
        }

        window.onload = startCountdown;
    </script>

</body>
</html>
