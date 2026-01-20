<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div id="sidebar" class="hidden md:block bg-white w-64 h-screen fixed md:static top-0 left-0 z-50 shadow-lg md:shadow-none overflow-y-auto">
    <!-- Tombol tutup di HP -->
    <div class="flex justify-end md:hidden p-4">
        <button onclick="toggleSidebar()" class="text-gray-600 text-xl">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="p-4 border-b border-gray-200">
        <div class="flex items-center">
            <i class="fas fa-mountain text-2xl text-green-700 mr-2"></i>
            <span class="text-xl font-bold text-green-800">JogjaNature</span>
        </div>
    </div>

    <div class="p-4">
        <ul class="space-y-1">
            <li>
                <a href="/jogjaNature/admin/index.php"
                   class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600 <?= ($currentPage == 'index.php') ? 'bg-green-100 text-green-800 font-semibold' : '' ?>">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/jogjaNature/admin/datatable/data_destinasi.php"
                   class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600 <?= ($currentPage == 'data_destinasi.php') ? 'bg-green-100 text-green-800 font-semibold' : '' ?>">
                    <i class="fas fa-map-marked-alt mr-3"></i>
                    <span class="font-medium">Data Destinasi</span>
                </a>
            </li>
            <li>
                <a href="/jogjaNature/admin/datatable/data_pengunjung.php"
                   class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600 <?= ($currentPage == 'data_pengunjung.php') ? 'bg-green-100 text-green-800 font-semibold' : '' ?>">
                    <i class="fas fa-users mr-3"></i>
                    <span class="font-medium">Data Pengunjung</span>
                </a>
            </li>
            <li>
                <a href="/jogjaNature/admin/datatable/data_pemesanan.php"
                   class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600 <?= ($currentPage == 'data_pemesanan.php') ? 'bg-green-100 text-green-800 font-semibold' : '' ?>">
                    <i class="fas fa-ticket-alt mr-3"></i>
                    <span class="font-medium">Pemesanan</span>
                </a>
            </li>
            <li>
                <a href="/jogjaNature/admin/datatable/data_pesanMasuk.php"
                   class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600 <?= ($currentPage == 'data_pesanMasuk.php') ? 'bg-green-100 text-green-800 font-semibold' : '' ?>">
                    <i class="fas fa-envelope mr-3"></i>
                    <span class="font-medium">Pesan Masuk</span>
                </a>
            </li>
            <li>
                <a href="/jogjaNature/admin/datatable/data_petugas.php"
                   class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600 <?= ($currentPage == 'data_petugas.php') ? 'bg-green-100 text-green-800 font-semibold' : '' ?>">
                    <i class="fas fa-user-shield mr-3"></i>
                    <span class="font-medium">Petugas & Admin</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="p-4 border-t border-gray-200 mt-auto">
        <a href="/jogjaNature/admin/datatable/edit_profil.php"
           class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600 <?= ($currentPage == 'edit_profil.php') ? 'bg-green-100 text-green-800 font-semibold' : '' ?>">
            <i class="fas fa-user-edit mr-3"></i>
            <span class="font-medium">Edit Profil</span>
        </a>
        <a href="/jogjaNature/admin/authentication/logout.php" 
           class="flex items-center p-3 rounded-lg hover:bg-green-50 text-gray-600">
            <i class="fas fa-sign-out-alt mr-3"></i>
            <span class="font-medium">Keluar</span>
        </a>
    </div>

</div>
