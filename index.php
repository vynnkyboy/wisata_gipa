<?php
session_start();
$nama = $_SESSION['nama_pengunjung'] ?? '';
$email = $_SESSION['email_pengunjung'] ?? '';
$telepon = $_SESSION['telepon_pengunjung'] ?? '';
include 'config/koneksi.php'; // sesuaikan path jika perlu

$destinasi = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JogjaNature - Pemesanan Tiket Wisata Yogyakarta</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary: #1e6f5c;
            --secondary: #29bb89;
            --accent: #e6f3e8;
            --text: #0d4a35;
            --light: #f8f9fa;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: var(--text);
        }
        #hamburgerIcon {
            transition: transform 0.3s ease;
        }

        
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('https://images.unsplash.com/photo-1652953445918-103d987014b8?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }
        
        .nature-card {
            transition: all 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .nature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .nature-card img {
            height: 200px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .nature-card:hover img {
            transform: scale(1.05);
        }
        
        .btn-nature {
            background-color: var(--primary);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-nature:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
        }
        
        .booking-form {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .testimonial-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .footer {
            background-color: var(--primary);
            color: white;
        }
        
        .floating-leaves {
            position: absolute;
            opacity: 0.1;
            z-index: -1;
        }
        
        #bookingModal {
            transition: all 0.3s ease;
        }
        
        .jogja-badge {
            background-color: #d92525;
            color: white;
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 4px;
            position: absolute;
            top: 10px;
            left: 10px;
        }
        .animate-bounce-slow {
            animation: bounce-slow 2s infinite;
        }
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        #date{
            appearance: none !important; 
            -webkit-appearance: none !important;
            background-color: white !important;
            padding: 0.5rem !important;
            border-radius: 0.5rem !important;
            border: 1px solid #ccc !important;
            width: 185px;
        }
    </style>
</head>
<body>
    <!-- Floating leaves decoration -->
    <div class="floating-leaves top-10 left-10 animate-spin" style="animation-duration: 20s;">
        <svg width="100" height="100" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 3C16.9706 3 21 7.02944 21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3ZM12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5ZM12 7C14.7614 7 17 9.23858 17 12C17 14.7614 14.7614 17 12 17C9.23858 17 7 14.7614 7 12C7 9.23858 9.23858 7 12 7ZM12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9Z" fill="var(--primary)"/>
        </svg>
    </div>
    
    <div class="floating-leaves top-1/4 right-20 animate-bounce-slow">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 3C16.9706 3 21 7.02944 21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3ZM12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5ZM12 7C14.7614 7 17 9.23858 17 12C17 14.7614 14.7614 17 12 17C9.23858 17 7 14.7614 7 12C7 9.23858 9.23858 7 12 7ZM12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9Z" fill="var(--secondary)"/>
        </svg>
    </div>

    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-10">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fas fa-mountain text-2xl text-green-700 mr-2"></i>
                <span class="text-xl font-bold text-green-800">JogjaNature</span>
            </div>
            <div class="hidden md:flex  space-x-8">
                <a href="#home" class="text-green-800 hover:text-green-600 font-medium">Beranda</a>
                <a href="#destinasi" class="text-green-800 hover:text-green-600 font-medium">Destinasi</a>
                <a href="#tentang" class="text-green-800 hover:text-green-600 font-medium">Tentang Kami</a>
                <a href="#testimoni" class="text-green-800 hover:text-green-600 font-medium">Testimoni</a>
                <a href="#kontak" class="text-green-800 hover:text-green-600 font-medium">Kontak</a>
                <!-- Bungkus dengan relative group -->
                <div class="relative inline-block text-left" id="dropdownContainer">
                    <button id="dropdownToggle" class="inline-flex items-center text-green-800 hover:text-green-600 font-medium focus:outline-none">
                        <span>Pembayaran</span>
                        <svg class="w-4 h-4 ml-1 fill-current" viewBox="0 0 20 20">
                        <path d="M5.516 7.548l4.484 4.482 4.484-4.482 1.416 1.416-5.9 5.9-5.9-5.9z" />
                        </svg>
                    </button>

                    <div id="dropdownMenu" class="absolute hidden bg-white border rounded-lg shadow-lg mt-2 w-44 z-20">
                        <a href="controller/riwayat_pemesanan.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600">Riwayat Pemesanan</a>
                    </div>
                </div>
                <?php if (isset($_SESSION['email_pengunjung'])): ?>
                    <!-- Jika sudah login -->
                    <a href="authentication/logout.php" class="text-green-800 hover:text-red-600 font-medium">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                    <h6 class="text-green-800 hover:text-green-600 font-medium" style="border-left: 2px solid #0d4a35; padding-left:10px;">Hai, <?= $nama ?></h6>

                <?php else: ?>
                    <!-- Jika belum login -->
                    <a href="authentication/login.php" class="text-green-800 hover:text-green-600 font-medium">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login
                    </a>
                <?php endif; ?>

            </div>
            <div class="md:hidden flex items-center">
                <button id="mobileMenuToggle" class="text-green-800 focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            <!-- Mobile Menu -->
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden hidden fixed inset-0 bg-white z-40 p-6">
                <div class="flex justify-end mb-4">
                    <button onclick="closeMobileMenu()" class="text-green-800 text-2xl">
                    <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="space-y-4">
                    <a href="#home" class="block text-green-800 font-medium">Beranda</a>
                    <a href="#destinasi" class="block text-green-800 font-medium">Destinasi</a>
                    <a href="#tentang" class="block text-green-800 font-medium">Tentang Kami</a>
                    <a href="#testimoni" class="block text-green-800 font-medium">Testimoni</a>
                    <a href="#kontak" class="block text-green-800 font-medium">Kontak</a>
                    <a href="controller/riwayat_pemesanan.php" class="block text-green-800 font-medium">Riwayat Pemesanan</a>

                    <?php if (isset($_SESSION['email_pengunjung'])): ?>
                    <a href="authentication/logout.php" class="block text-green-800 hover:text-red-600 font-medium">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                    <span class="block text-green-800 font-medium">Hai, <?= $nama ?></span>
                    <?php else: ?>
                    <a href="authentication/login.php" class="block text-green-800 hover:text-green-600 font-medium">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login
                    </a>
                    <?php endif; ?>
                </div>
            </div>


    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero flex items-center justify-center text-center text-white pt-20">
        <div class="container mx-auto px-4 py-20">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 ">Keindahan Wisata Yogyakarta</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">Temukan pesona wisata alam Jogja dengan pemesanan tiket yang mudah dan cepat</p>
            <button class="btn-nature px-8 py-3 rounded-full font-bold text-lg hover:shadow-lg animate-bounce-slow">
                Pesan Tiket Sekarang <i class="fas fa-arrow-down ml-2"></i>
            </button>
        </div>
    </section>

    <!-- Destinasi Populer -->
    <section id="destinasi" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-green-800 mb-4">Pesan Tiket Untuk Destinasi Wisata Jogja Di Bawah Ini</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Jelajahi berbagai destinasi wisata alam terbaik di Yogyakarta</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <?php while ($row = mysqli_fetch_assoc($destinasi)) : ?>
                    <div class="nature-card bg-white relative">
                        <div class="jogja-badge">JOGJA</div>
                        <div class="relative overflow-hidden">
                            <img src="admin/uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['nama']); ?>" class="w-full h-52 object-cover">
                            <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 text-green-800"><?= htmlspecialchars($row['nama']); ?></h3>
                            <p class="text-gray-600 mb-4"><?= htmlspecialchars($row['deskripsi']); ?></p>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                                    <span class="text-sm text-gray-600"><?= htmlspecialchars($row['lokasi']); ?></span>
                                </div>
                                <?php if(!$nama) : ?>
                                    <a href="authentication/login.php" class="btn-nature px-4 py-2 rounded-full text-sm font-medium">Login Dulu</a>
                                <?php else : ?>
                                    <button 
                                        onclick="openBookingModal(
                                            '<?= addslashes($row['nama']); ?>',
                                            '<?= $row['harga']; ?>',
                                            '<?= addslashes($row['lokasi']); ?>',
                                            '/tiket_online_ananda/admin/uploads/<?= $row['gambar']; ?>'
                                        )" 
                                        class="btn-nature px-4 py-2 rounded-full text-sm font-medium">
                                        Pesan Tiket
                                    </button>
                                <?php endif; ?>    
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            </div>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">
                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Tentang Kami" class="rounded-lg shadow-xl w-full">
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold text-green-800 mb-6">Tentang JogjaNature</h2>
                    <p class="text-gray-600 mb-4">JogjaNature adalah platform pemesanan tiket wisata alam khusus Yogyakarta yang telah membantu ribuan wisatawan menikmati keindahan alam Jogja sejak 2025.</p>
                    <p class="text-gray-600 mb-6">Kami berkomitmen untuk memberikan pengalaman wisata yang autentik dengan harga terjangkau dan pelayanan terbaik.</p>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="flex items-center">
                            <div class="bg-green-100 p-3 rounded-full mr-3">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <span class="font-medium">Lokal Jogja</span>
                        </div>
                        <div class="flex items-center">
                            <div class="bg-green-100 p-3 rounded-full mr-3">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <span class="font-medium">Harga Terbaik</span>
                        </div>
                        <div class="flex items-center">
                            <div class="bg-green-100 p-3 rounded-full mr-3">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <span class="font-medium">Panduan Lokal</span>
                        </div>
                        <div class="flex items-center">
                            <div class="bg-green-100 p-3 rounded-full mr-3">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <span class="font-medium">24/7 Support</span>
                        </div>
                    </div>
                    
                    <button class="btn-nature px-6 py-3 rounded-full font-medium">
                        Pelajari Lebih Lanjut
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni -->
    <section id="testimoni" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-green-800 mb-4">Testimoni Wisatawan</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Apa kata mereka tentang pengalaman berwisata dengan JogjaNature</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimoni 1 -->
                <div class="testimonial-card p-6">
                    <div class="flex items-center mb-4">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Testimoni 1" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-bold">Dewi Lestari</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">"Pengalaman ke Merapi dengan JogjaNature sangat menyenangkan. Pemandu wisatanya asli lokal yang sangat memahami daerahnya."</p>
                </div>
                
                <!-- Testimoni 2 -->
                <div class="testimonial-card p-6">
                    <div class="flex items-center mb-4">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Testimoni 2" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-bold">Budi Santoso</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">"Harga sangat terjangkau untuk paket ke Goa Pindul. Proses pembelian mudah dan tiket langsung dikirim via WhatsApp."</p>
                </div>
                
                <!-- Testimoni 3 -->
                <div class="testimonial-card p-6">
                    <div class="flex items-center mb-4">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Testimoni 3" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-bold">Anita Wijaya</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">"Liburan ke Pantai Indrayanti menjadi lebih hemat dengan JogjaNature. Mereka juga memberikan rekomendasi tempat makan enak di sekitar pantai."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-green-700 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Siap Berpetualang di Jogja?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Dapatkan penawaran spesial untuk pemesanan pertama Anda dengan diskon 15%</p>
            <button onclick="" class="bg-white text-green-700 px-8 py-3 rounded-full font-bold text-lg hover:bg-gray-100 hover:shadow-lg">
                Dapatkan Diskon Sekarang
            </button>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-green-800 mb-4">Hubungi Kami</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Kami siap membantu Anda untuk pertanyaan atau informasi lebih lanjut</p>
            </div>
            
            <div class="flex flex-col md:flex-row">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">
                    <div class="bg-gray-50 p-8 rounded-lg shadow-sm">
                        <h3 class="text-xl font-bold text-green-800 mb-6">Informasi Kontak</h3>
                        
                        <div class="flex items-start mb-6">
                            <div class="bg-green-100 p-3 rounded-full mr-4">
                                <i class="fas fa-map-marker-alt text-green-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Alamat</h4>
                                <p class="text-gray-600">Jl. Gejayan No. 45, Sleman, Yogyakarta</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start mb-6">
                            <div class="bg-green-100 p-3 rounded-full mr-4">
                                <i class="fas fa-phone-alt text-green-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Telepon</h4>
                                <p class="text-gray-600">+62 274 1234 567</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start mb-6">
                            <div class="bg-green-100 p-3 rounded-full mr-4">
                                <i class="fas fa-envelope text-green-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Email</h4>
                                <p class="text-gray-600">info@jogjanature.com</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-green-100 p-3 rounded-full mr-4">
                                <i class="fas fa-clock text-green-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Jam Operasional</h4>
                                <p class="text-gray-600">Setiap hari, 07:00 - 21:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="md:w-1/2">
                    <div class="bg-gray-50 p-8 rounded-lg shadow-sm">
                        <h3 class="text-xl font-bold text-green-800 mb-6">Kirim Pesan</h3>
                        <form method="POST" action="controller/proses_kontak.php">
                            <div class="mb-4">
                                <label for="name" class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                                <input type="text" id="name" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div class="mb-4">
                                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                                <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div class="mb-4">
                                <label for="subject" class="block text-gray-700 font-medium mb-2">Subjek</label>
                                <input type="text" id="subject" name="subject" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div class="mb-6">
                                <label for="message" class="block text-gray-700 font-medium mb-2">Pesan</label>
                                <textarea id="message" rows="4" name="message" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                            </div>
                            <button type="submit" class="btn-nature w-full py-3 rounded-lg font-bold">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-mountain text-2xl text-white mr-2"></i>
                        <span class="text-xl font-bold text-white">JogjaNature</span>
                    </div>
                    <p class="text-gray-200 mb-4">Platform pemesanan tiket wisata alam Yogyakarta terbaik.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white hover:text-gray-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-white hover:text-gray-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-white hover:text-gray-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-white hover:text-gray-300">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-200 hover:text-white">Beranda</a></li>
                        <li><a href="#destinasi" class="text-gray-200 hover:text-white">Destinasi</a></li>
                        <li><a href="#tentang" class="text-gray-200 hover:text-white">Tentang Kami</a></li>
                        <li><a href="#testimoni" class="text-gray-200 hover:text-white">Testimoni</a></li>
                        <li><a href="#kontak" class="text-gray-200 hover:text-white">Kontak</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-4">Destinasi Populer</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-200 hover:text-white">Gunung Merapi</a></li>
                        <li><a href="#" class="text-gray-200 hover:text-white">Pantai Parangtritis</a></li>
                        <li><a href="#" class="text-gray-200 hover:text-white">Goa Pindul</a></li>
                        <li><a href="#" class="text-gray-200 hover:text-white">Kaliurang</a></li>
                        <li><a href="#" class="text-gray-200 hover:text-white">Hutan Pinus</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold text-white mb-4">Newsletter</h4>
                    <p class="text-gray-200 mb-4">Dapatkan promo terbaru langsung ke email Anda</p>
                    <form class="flex">
                        <input type="email" placeholder="Email Anda" class="px-4 py-2 rounded-l-lg w-full focus:outline-none text-gray-800">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-r-lg hover:bg-green-700">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-600 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; <?= Date('Y'); ?> JogjaNature. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Booking Modal -->
    <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md" style="max-height: 90vh; overflow-y: auto;">
            <div class="sticky top-0 bg-white z-10 flex justify-between items-center border-b px-6 py-4">
                <h3 class="text-xl font-bold text-green-700">Pesan Tiket Wisata</h3>
                <button onclick="closeBookingModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="p-6">
                <form id="bookingForm" method="POST" action="controller/proses_pemesanan.php" >
                    <!-- Destination Display (Fixed Single Destination) -->
                    <!-- Destination Preview (Dynamic) -->
                    <div id="selectedDestination" class="mb-6 bg-gray-50 p-4 rounded-lg hidden">
                        <div class="flex items-center">
                            <img id="destImage" src="" alt="" class="w-16 h-16 rounded-lg object-cover mr-4">
                            <div>
                                <h4 id="destName" class="font-bold text-lg text-green-700">Nama Destinasi</h4>
                                <p id="destLocation" class="text-gray-600">Lokasi</p>
                                <p id="destPrice" class="text-green-600 font-bold">Rp0/orang</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Customer Information -->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-medium mb-2">Nama Lengkap*</label>
                        <input type="text" id="inputName" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="<?= htmlspecialchars($nama) ?>"  required>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="email" class="block text-gray-700 font-medium mb-2">Email*</label>
                            <input type="email" id="inputEmail" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="<?= htmlspecialchars($email) ?>" required>
                        </div>
                        <div>
                            <label for="phone" class="block text-gray-700 font-medium mb-2">Telepon*</label>
                            <input type="tel" id="phone" name="telepon" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="<?= htmlspecialchars($telepon) ?>" required>
                        </div>
                    </div>
                    
                    <!-- Visit Details -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="date" class="block text-gray-700 font-medium mb-2">Tgl Kunjungan*</label>
                            <input type="text" id="date" name="tanggal_kunjungan" required>
                        </div>
                        <div>
                            <label for="tickets" class="block text-gray-700 font-medium mb-2">Jumlah Tiket*</label>
                            <input type="number" id="tickets" name="jumlah_tiket" min="1" value="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Metode Pembayaran*</label>
                        <div class="grid grid-cols-2 gap-3">
                            <!-- Transfer Bank -->
                            <div class="payment-option">
                                <input type="radio" id="transfer" name="payment" value="transfer" class="hidden peer" required>
                                <label for="transfer" onclick="showAccountDetails('bank')" class="block border-2 border-gray-200 rounded-lg p-3 cursor-pointer text-center">
                                    <i class="fas fa-university text-2xl text-blue-500 mb-1"></i>
                                    <p class="font-medium">Transfer Bank</p>
                                    <p class="text-xs text-gray-500">BCA, BRI, Mandiri</p>
                                </label>
                            </div>
                            
                            <!-- E-Wallet -->
                            <div class="payment-option">
                                <input type="radio" id="ewallet" name="payment" value="ewallet" class="hidden peer" required>
                                <label for="ewallet" onclick="showAccountDetails('ewallet')" class="block border-2 border-gray-200 rounded-lg p-3 cursor-pointer text-center">
                                    <i class="fas fa-wallet text-2xl text-purple-500 mb-1"></i>
                                    <p class="font-medium">E-Wallet</p>
                                    <p class="text-xs text-gray-500">Gopay, OVO, Dana</p>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Bank Account Details (Hidden by default) -->
                        <div id="bankDetails" class="account-detail mt-3 rounded-lg hidden">
                            <div class="mb-3">
                                <label class="block text-gray-700 text-sm font-medium mb-1">Pilih Bank Tujuan</label>
                                <select id="bankSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="bca">BCA - Bank Central Asia</option>
                                    <option value="bri">BRI - Bank Rakyat Indonesia</option>
                                    <option value="mandiri">Bank Mandiri</option>
                                </select>
                            </div>
                            
                            <!-- BCA Account -->
                            <div id="bcaAccount" class="bank-account bg-gray-50 p-3 rounded-lg">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-medium">Bank BCA</span>
                                    <img src="https://shl.co.id/wp-content/uploads/2022/11/lg-BCA-1.png" alt="BCA" class="h-5">
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Nomor Rekening:</span>
                                    <span class="font-mono">8123 4567 8910</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Atas Nama:</span>
                                    <span>PT Jogja Nature Wisata</span>
                                </div>
                            </div>
                            
                            <!-- BRI Account (Hidden) -->
                            <div id="briAccount" class="bank-account hidden bg-gray-50 p-3 rounded-lg">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-medium">Bank BRI</span>
                                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRUA2kqUQIf_RTz3evvjkgAjnKC_piTxR0RUg&s" alt="BRI" class="h-5">
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Nomor Rekening:</span>
                                    <span class="font-mono">7890 1234 5678</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Atas Nama:</span>
                                    <span>PT Jogja Nature Wisata</span>
                                </div>
                            </div>
                            
                            <!-- Mandiri Account (Hidden) -->
                            <div id="mandiriAccount" class="bank-account hidden bg-gray-50 p-3 rounded-lg">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-medium">Bank Mandiri</span>
                                    <img src="https://yt3.googleusercontent.com/Q8eQPjBgeQyBnOjb6Ve49uOVdFDqWgFiuN2hcrJmMJekSvB-5jNkKL3lC0zq60DPN9-whAR14g=s900-c-k-c0x00ffffff-no-rj" alt="Mandiri" class="h-5">
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Nomor Rekening:</span>
                                    <span class="font-mono">5678 9012 3456</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Atas Nama:</span>
                                    <span>PT Jogja Nature Wisata</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- E-Wallet Details (Hidden by default) -->
                        <div id="ewalletDetails" class="account-detail mt-3 rounded-lg hidden">
                            <div class="mb-3">
                                <label class="block text-gray-700 text-sm font-medium mb-1">Pilih E-Wallet</label>
                                <select id="ewalletSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="gopay">GoPay</option>
                                    <option value="ovo">OVO</option>
                                    <option value="dana">DANA</option>
                                </select>
                            </div>
                            
                            <!-- Gopay Account -->
                            <div id="gopayAccount" class="ewallet-account bg-gray-50 p-3 rounded-lg">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-medium">GoPay</span>
                                    <img src="https://is1-ssl.mzstatic.com/image/thumb/Purple221/v4/1d/b6/15/1db6153b-67fd-0afd-1b19-b34451935e94/AppIcon-1x_U007ephone-0-1-0-85-220-0.png/1200x600wa.png" alt="GoPay" class="h-5">
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Nomor Telepon:</span>
                                    <span class="font-mono">0812 3456 7890</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Atas Nama:</span>
                                    <span>Jogja Nature</span>
                                </div>

                            </div>
                            
                            <!-- OVO Account (Hidden) -->
                            <div id="ovoAccount" class="ewallet-account hidden bg-gray-50 p-3 rounded-lg">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-medium">OVO</span>
                                    <img src="https://play-lh.googleusercontent.com/FGOx7lauU-s3GyEV-R9rsDLd1v1aS9T788QAQ9wsVYCDZa89OqV55L7aE0vqgEt3mg" alt="OVO" class="h-5">
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Nomor Telepon:</span>
                                    <span class="font-mono">0813 4567 8901</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Atas Nama:</span>
                                    <span>Jogja Nature</span>
                                </div>
                            </div>
                            
                            <!-- DANA Account (Hidden) -->
                            <div id="danaAccount" class="ewallet-account hidden bg-gray-50 p-3 rounded-lg">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-medium">DANA</span>
                                    <img src="https://eswpcd25uod.exactdn.com/blog/wp-content/uploads/2023/08/DANA-Apa-pun-transaksinya-selalu-ada-DANA-1.png" alt="DANA" class="h-5">
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Nomor Telepon:</span>
                                    <span class="font-mono">0815 6789 0123</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Atas Nama:</span>
                                    <span>Jogja Nature</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="metode_pembayaran" id="metode_pembayaran">
                    <input type="hidden" name="nomor_rekening" id="nomor_rekening" required>
                    <input type="hidden" name="total_bayar" id="total_bayar" required>
                    <input type="hidden" name="nama_destinasi" id="nama_destinasi" required>
                    <input type="hidden" name="foto_destinasi" id="foto_destinasi" required>
                    <input type="hidden" name="waktu_pemesanan"
                    value="<?php 
                        date_default_timezone_set('Asia/Makassar');
                        echo Date('d F Y, H:i')
                    ?>
                    "                     required>
                    <!-- Price Summary -->
                    <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">Total Pembayaran:</span>
                            <span id="totalPrice" class="text-xl font-bold text-green-700">Rp75.000</span>
                        </div>
                    </div>
                    <!-- Submit Button -->
                    <button type="button" onclick="submitBooking()"     class="w-full py-3 rounded-lg font-bold bg-green-600 hover:bg-green-400 text-white transition duration-200">
                        Lanjutkan Pembayaran
                    </button>
                    
                </form>
            </div>
        </div>
    </div>

    <script>
        const mobileMenu = document.getElementById("mobileMenu");
        const menuToggleBtn = document.getElementById("mobileMenuToggle");

        menuToggleBtn.addEventListener("click", () => {
            mobileMenu.classList.remove("hidden");
        });

        function closeMobileMenu() {
            mobileMenu.classList.add("hidden");
        }
        const toggle = document.getElementById("dropdownToggle");
        const menu = document.getElementById("dropdownMenu");

        toggle.addEventListener("click", function (e) {
            e.stopPropagation();
            menu.classList.toggle("hidden");
        });

        // Tutup dropdown kalau klik di luar
        window.addEventListener("click", function () {
            menu.classList.add("hidden");
        });
        let selectedPrice = 75000;

        function openBookingModal(nama = '', harga = '', lokasi = '', gambar = '') {
            const modal = document.getElementById('bookingModal');
            const preview = document.getElementById('selectedDestination');
            
            if (nama && harga && lokasi && gambar) {
                document.getElementById('destName').textContent = nama;
                document.getElementById('nama_destinasi').value = nama;
                document.getElementById('destLocation').textContent = lokasi;
                document.getElementById('destPrice').textContent = `Rp${Number(harga).toLocaleString('id-ID')}/orang`;
                document.getElementById('destImage').src = gambar;
                document.getElementById('foto_destinasi').value = gambar;
                preview.classList.remove('hidden');
                selectedPrice = parseInt(harga);
                calculateTotal();
            } else {
                preview.classList.add('hidden');
                selectedPrice = 75000; // default
                calculateTotal();
            }

            


            modal.classList.remove('hidden');
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').classList.add('hidden');
        }

        function calculateTotal() {
            const tickets = parseInt(document.getElementById('tickets').value) || 1;
            const total = tickets * selectedPrice;
            document.getElementById('totalPrice').textContent = `Rp${total.toLocaleString('id-ID')}`;
        }

        function showAccountDetails(type) {
            const bankDetails = document.getElementById('bankDetails');
            const ewalletDetails = document.getElementById('ewalletDetails');

            if (type === 'bank') {
                bankDetails.classList.remove('hidden');
                ewalletDetails.classList.add('hidden');
                updateBankAccountDisplay();
            } else {
                ewalletDetails.classList.remove('hidden');
                bankDetails.classList.add('hidden');
                updateEwalletAccountDisplay();
            }
        }

        function updateBankAccountDisplay() {
            const bankSelect = document.getElementById('bankSelect').value;
            document.querySelectorAll('.bank-account').forEach(acc => acc.classList.add('hidden'));
            document.getElementById(`${bankSelect}Account`).classList.remove('hidden');
        }

        function updateEwalletAccountDisplay() {
            const ewalletSelect = document.getElementById('ewalletSelect').value;
            document.querySelectorAll('.ewallet-account').forEach(acc => acc.classList.add('hidden'));
            document.getElementById(`${ewalletSelect}Account`).classList.remove('hidden');
        }

        function submitBooking() {
            const selectedPayment = document.querySelector('input[name="payment"]:checked');
            if (!selectedPayment) {
                alert('Silakan pilih metode pembayaran terlebih dahulu.');
                return;
            }

            const paymentMethod = selectedPayment.value;
            let paymentDetail = '';
            let rekeningValue = '';

            const total = document.getElementById('totalPrice').textContent;
            const totalNumber = parseInt(total.replace(/\D/g, '')) || 0;
            document.getElementById('total_bayar').value = totalNumber;

            if (paymentMethod === 'transfer') {
                const bank = document.getElementById('bankSelect').value;
                paymentDetail = bank.toUpperCase() + ' (Transfer Bank)';

                if (bank === 'bca') rekeningValue = '8123 4567 8910';
                if (bank === 'bri') rekeningValue = '7890 1234 5678';
                if (bank === 'mandiri') rekeningValue = '5678 9012 3456';
            } else {
                const ewallet = document.getElementById('ewalletSelect').value;
                paymentDetail = ewallet.toUpperCase() + ' (E-Wallet)';

                if (ewallet === 'gopay') rekeningValue = '0812 3456 7890';
                if (ewallet === 'ovo') rekeningValue = '0813 4567 8901';
                if (ewallet === 'dana') rekeningValue = '0815 6789 0123';
            }

            document.getElementById('metode_pembayaran').value = paymentDetail;
            document.getElementById('nomor_rekening').value = rekeningValue;

            const name = document.getElementById('inputName').value;
            const email = document.getElementById('inputEmail').value;
            const phone = document.getElementById('phone').value;
            const date = document.getElementById('date').value;
            const tickets = document.getElementById('tickets').value;
            const destinasi = document.getElementById('nama_destinasi').value;
            const destinasi_image = document.getElementById('foto_destinasi').value;

            if (!name || !email || !phone || !date || !tickets || !destinasi) {
                alert('Mohon lengkapi semua data yang dibutuhkan.');
                return;
            }

            document.getElementById('bookingForm').submit();
        }

        // Event Listener aktif
        document.getElementById('tickets').addEventListener('input', calculateTotal);
        document.getElementById('bankSelect').addEventListener('change', updateBankAccountDisplay);
        document.getElementById('ewalletSelect').addEventListener('change', updateEwalletAccountDisplay);

        flatpickr("#date", {
        dateFormat: "Y-m-d",
        minDate: "today"
        });
        console.log("Flatpickr loaded:", typeof flatpickr);
    </script>


</body>
</html>

