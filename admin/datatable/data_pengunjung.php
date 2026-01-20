<?php
include "../auth_check.php";
include '../../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengunjung - Admin JogjaNature</title>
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
        }
        
        .active-nav {
            background-color: #e6f3e8;
            color: var(--primary);
            border-left: 4px solid var(--primary);
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        /* Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: var(--primary);
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
    </style>
</head>
<body>
    <div class="flex">
        <?php include "../includes/sidebar.php" ?>

        <div class="main-content flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <button class="md:hidden text-gray-700 text-2xl" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Data Pengunjung</h1>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="table-responsive">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Pengunjung</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Daftar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aktivasi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $query = mysqli_query($koneksi, "SELECT * FROM pengunjung");
                            while ($row = mysqli_fetch_assoc($query)) {
                                // Simulasi status aktif default untuk demonstrasi
                                $statusAktif = true;
                                ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-user text-gray-500"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?= $row['nama']; ?></div>
                                                <div class="text-sm text-gray-500">ID: <?= 'USR' . str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500"><?= $row['email']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-500"><?= $row['telepon']; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-500"><?= date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($row['status'] === 'aktif'): ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                        <?php elseif ($row['status'] === 'nonaktif'): ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                        <?php else: ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Tidak Diketahui</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <label class="switch">
                                           <input type="checkbox" <?= $row['status'] === 'aktif' ? 'checked' : '' ?> onchange="ubahStatus(this, <?= $row['id']; ?>)">
                                            <span class="slider"></span>
                                        </label>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/toogleMenu.js"></script>                                   
    <script>
        // Simple navigation active state
        document.querySelectorAll('a').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active-nav');
                link.querySelector('i').classList.add('text-green-600');
            }
        });

        // Toggle switch functionality
        document.querySelectorAll('.switch input').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const statusCell = this.closest('tr').querySelector('td:nth-child(5) span');
                if (this.checked) {
                    statusCell.classList.remove('bg-red-100', 'text-red-800');
                    statusCell.classList.add('bg-green-100', 'text-green-800');
                    statusCell.textContent = 'Aktif';
                } else {
                    statusCell.classList.remove('bg-green-100', 'text-green-800');
                    statusCell.classList.add('bg-red-100', 'text-red-800');
                    statusCell.textContent = 'Nonaktif';
                }
            });
        });

        function ubahStatus(checkbox, id) {
        const statusBaru = checkbox.checked ? 'aktif' : 'nonaktif';

        fetch('../controller/update_status_pengunjung.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id=${id}&status=${statusBaru}`
        })
        .then(response => response.text())
        .then(response => {
            const statusCell = checkbox.closest('tr').querySelector('td:nth-child(5) span');
            if (statusBaru === 'aktif') {
                statusCell.className = "px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800";
                statusCell.textContent = 'Aktif';
            } else {
                statusCell.className = "px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800";
                statusCell.textContent = 'Nonaktif';
            }
        });
    }

    </script>
</body>
</html>
