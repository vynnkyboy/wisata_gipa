<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - JogjaNature</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  />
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
      max-width: 450px;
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

    .btn-login {
      background-color: #1e6f5c;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background-color: #29bb89;
      transform: translateY(-2px);
    }

    .alert-success {
      background-color: #d1fae5;
      border-left: 4px solid #10b981;
      padding: 10px 15px;
      border-radius: 5px;
      color: #065f46;
      margin-bottom: 1rem;
      font-size: 0.875rem;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 nature-bg">
  <div class="bg-white form-container p-8 md:p-10 w-full">
    <div class="text-center mb-8">
      <div class="flex justify-center mb-4">
        <i class="fas fa-mountain text-4xl text-green-600"></i>
      </div>
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Masuk ke Akun Anda</h1>
      <p class="text-gray-600">Selamat datang kembali di JogjaNature</p>
    </div>

    <?php if (isset($_GET['sukses']) && $_GET['sukses'] === 'daftar') : ?>
      <div class="alert-success">
        <strong>Berhasil!</strong> Akun Anda berhasil dibuat. Silakan login.
      </div>
    <?php endif; ?>

    <form class="mb-6" method="POST" action="../controller/proses_login.php">
      <?php $saved_email = $_COOKIE['remember_email'] ?? ''; ?>
      <div class="mb-4">
        <label for="login-email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input
            type="email"
            id="email"
            name="email"
            required
            class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="email@contoh.com"
            value="<?= htmlspecialchars($saved_email) ?>"
          />
        </div>
      </div>

      <div class="mb-4">
        <label for="login-password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input
            type="password"
            id="login-password"
            name="password"
            required
            class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="••••••••"
          />
        </div>
      </div>

      <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
          <input
            id="remember-me"
            name="remember-me"
            type="checkbox"
            class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
          />
          <label for="remember-me" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
        </div>
        <div class="text-sm">
          <a href="#" class="font-medium text-green-600 hover:text-green-500">Lupa password?</a>
        </div>
      </div>

      <button type="submit" class="btn-login w-full text-white px-6 py-3 rounded-lg font-bold text-lg mb-4">
        <i class="fas fa-sign-in-alt mr-2"></i> Masuk
      </button>
      <a
  href="../admin/authentication/login.php"
  class="block text-center w-full border-2 border-green-600 text-green-700 font-bold py-3 rounded-lg hover:bg-green-600 hover:text-white transition duration-300"
>
  <i class="fas fa-user-shield mr-2"></i>
  Login sebagai Admin
</a>
    </form>

    <div class="text-center text-sm text-gray-600">
      Belum punya akun?
      <a href="register.php" class="text-green-600 font-medium hover:text-green-500">Daftar disini</a>
    </div>
  </div>
</body>
</html>
