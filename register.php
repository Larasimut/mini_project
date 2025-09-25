<?php
// register.php
include 'config.php';
session_start();

// Jika sudah login, redirect ke index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

// jika form dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username === '' || $password === '') {
        $error = "Isi semua field dengan benar.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        // cek username exist
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username sudah digunakan. Pilih username lain.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hash);
            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Gagal mendaftar. Coba lagi nanti.";
            }
        }
    }
}

// Fungsi untuk value input (retain username jika error)
function getValue($post_key, $default = '') {
    return htmlspecialchars($_POST[$post_key] ?? $default);
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Manajemen Inventori</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    /* CSS Custom untuk Memperbagus Tampilan (Konsisten dengan file lain) */
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
      background-attachment: fixed;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }
    .header-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
    }
    .form-card {
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border: none;
      overflow: hidden;
      background: rgba(255, 255, 255, 0.95); /* Semi-transparan untuk efek glassmorphism */
      backdrop-filter: blur(10px);
    }
    .form-card-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 20px;
      font-weight: 600;
      text-align: center;
    }
    .form-input-group {
      position: relative;
      margin-bottom: 1.5rem;
    }
    .form-input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #6c757d;
      z-index: 10;
      font-size: 1.1rem;
    }
    .form-input-group input {
      padding-left: 45px;
      border-radius: 10px;
      border: 2px solid #e9ecef;
      transition: all 0.3s ease;
      font-size: 1rem;
    }
    .form-input-group input:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
      transform: translateY(-1px);
    }
    .btn-register {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
      transition: all 0.3s ease;
      width: 100%;
    }
    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
    }
    .btn-login {
      border-radius: 10px;
      padding: 10px 20px;
      font-weight: 600;
      transition: all 0.3s ease;
      width: 100%;
      margin-top: 10px;
    }
    .btn-login:hover {
      transform: translateY(-1px);
    }
    .alert-custom {
      border-radius: 10px;
      border: none;
      font-weight: 500;
    }
    .register-footer {
      text-align: center;
      margin-top: 1rem;
      color: #6c757d;
    }
    .register-footer a {
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
    }
    .register-footer a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    /* Responsif untuk Mobile */
    @media (max-width: 768px) {
      .header-card h2 { font-size: 1.5rem; }
      .form-card { margin: 0 15px; }
      .btn-register, .btn-login { font-size: 1rem; }
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <!-- Header App -->
    <div class="header-card p-4 text-center">
      <h2 class="mb-1"><i class="bi bi-box-seam me-2"></i>Manajemen Inventori</h2>
      <p class="mb-0 opacity-75">Kelola stok barang Anda dengan mudah dan aman.</p>
    </div>

    <!-- Form Register -->
    <div class="row justify-content-center">
      <div class="col-md-4 col-lg-3">
        <div class="form-card">
          <div class="form-card-header">
            <h4 class="mb-0"><i class="bi bi-person-plus me-2"></i>Daftar Akun Baru</h4>
          </div>
          <div class="p-4">
            <!-- Alert Error jika ada -->
            <?php if ($error !== ''): ?>
              <div class="alert alert-danger alert-custom d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
              </div>
            <?php endif; ?>

            <form method="POST">
              <div class="form-input-group">
                <i class="bi bi-person"></i>
                <input type="text" name="username" class="form-control" 
                       placeholder="Masukkan username" required maxlength="50" value="<?= getValue('username') ?>">
              </div>
              
              <div class="form-input-group">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" class="form-control" 
                       placeholder="Masukkan password (minimal 6 karakter)" required minlength="6">
              </div>
              
              <button type="submit" class="btn btn-register text-white">
                <i class="bi bi-person-plus me-2"></i>Register
              </button>
            </form>

            <div class="register-footer">
              <p class="mb-0">Sudah punya akun? <a href="login.php">Masuk sekarang</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
