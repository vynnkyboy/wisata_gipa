<?php
// koneksi ke database
include '../config/koneksi.php';

// ambil data dari form
$destination = $_POST['destination'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$date = $_POST['date'];
$tickets = (int) $_POST['tickets'];

// tentukan harga per destinasi
$harga_map = [
    "Gunung Merapi" => 75000,
    "Pantai Parangtritis" => 50000,
    "Kaliurang" => 60000,
    "Goa Pindul" => 85000,
    "Pantai Indrayanti" => 55000,
    "Hutan Pinus Mangunan" => 40000
];

$harga_per_tiket = $harga_map[$destination] ?? 0;
$total_harga = $harga_per_tiket * $tickets;

// simpan ke database
$stmt = $koneksi->prepare("INSERT INTO pemesanan (destination, name, email, phone, date, tickets, total_price) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssid", $destination, $name, $email, $phone, $date, $tickets, $total_harga);

if ($stmt->execute()) {
    echo "<script>
        alert('Pemesanan berhasil!');
        window.location.href = '../index.php';
    </script>";
} else {
    echo "Gagal menyimpan: " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>
