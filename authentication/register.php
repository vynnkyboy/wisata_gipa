<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registrasi Pengunjung - JogjaNature</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    .nature-bg {
      background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
        url('https://images.unsplash.com/photo-1558002038-1057f9270e5e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
      background-size: cover;
      background-position: center;
    }

    .form-container {
      max-width: 500px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .input-group {
      position: relative;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #6b7280;
      font-size: 16px;
    }

    .btn-register {
      background-color: #1e6f5c;
      transition: all 0.3s ease;
    }

    .btn-register:hover {
      background-color: #29bb89;
      transform: translateY(-2px);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 nature-bg">
  <div class="bg-white form-container p-8 md:p-10 w-full">
    <div class="text-center mb-8">
      <div class="flex justify-center mb-4">
        <i class="fas fa-mountain text-4xl text-green-600"></i>
      </div>
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Daftar Akun Baru</h1>
      <p class="text-gray-600">Mulai petualangan Anda di JogjaNature</p>
    </div>

    <form method="POST" action="../controller/proses_register.php">
      <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-center" id="error-alert">
          <?php
            if ($_GET['error'] === 'email_terdaftar') echo "Email sudah digunakan. Silakan pakai email lain.";
            elseif ($_GET['error'] === 'telepon_terdaftar') echo "Nomor telepon sudah terdaftar.";
            elseif ($_GET['error'] === 'form_kosong') echo "Mohon lengkapi semua data terlebih dahulu.";
          ?>
        </div>
        <script>
          setTimeout(() => {
            window.location.href = "register.php";
          }, 5000); // redirect ke register.php setelah 5 detik
        </script>
      <?php endif; ?>


      <div class="mb-6">
        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="nama" id="nama" required class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
        </div>
      </div>

      <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" id="email" required class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
        </div>
      </div>

      <div class="mb-4">
        <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
        <div class="input-group">
          <i class="fas fa-phone"></i>
          <input type="text" name="telepon" id="telepon" required class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="08xxxxxxxxxx" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <div class="input-group">
            <i class="fas fa-key"></i>
            <input type="password" name="password" id="password" required class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
          </div>
        </div>
        <div>
          <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
          <div class="input-group">
            <i class="fas fa-key"></i>
            <input type="password" name="confirmPassword" id="confirmPassword" required class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
          </div>
        </div>
      </div>

      <div class="flex items-start mb-6">
        <div class="flex items-center h-5">
          <input id="terms" name="terms" type="checkbox" required class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded" />
        </div>
        <div class="ml-3 text-sm">
          <label for="terms" class="font-medium text-gray-700">Saya menyetujui</label>
          <a href="#" class="text-green-600 hover:text-green-500">Syarat dan Ketentuan</a> serta
          <a href="#" class="text-green-600 hover:text-green-500">Kebijakan Privasi</a>
        </div>
      </div>

      <div class="flex flex-col space-y-4">
        <button type="submit" class="btn-register text-white px-6 py-3 rounded-lg font-bold text-lg">
          Daftar Sekarang
        </button>

        <div class="text-center text-sm text-gray-600">
          Sudah punya akun?
          <a href="login.php" class="text-green-600 font-medium hover:text-green-500">Masuk disini</a>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
