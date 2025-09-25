<?php
session_start();

// Jika belum login, redirect ke login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$success = ''; // Variabel untuk pesan success

// Jika konfirmasi dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_unset();
    session_destroy();
    $success = "Anda berhasil logout. Redirecting...";
    // Auto-redirect ke login setelah 2 detik
    echo "<script>setTimeout(function(){ window.location.href = 'login.php'; }, 2000);</script>";
    // Set cookie session expired jika perlu
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    exit; // Hentikan eksekusi setelah destroy
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout - Manajemen Inventori</title>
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
    }
    .confirm-card {
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border: none;
      overflow: hidden;
      background: rgba(255, 255, 255, 0.95); /* Semi-transparan untuk efek glassmorphism */
      backdrop-filter: blur(10px);
    }
    .confirm-card-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 20px;
      font-weight: 600;
    }
    .confirm-icon {
      font-size: 4rem;
      color: #667eea;
      opacity: 0.8;
      margin-bottom: 20px;
    }
    .btn-logout {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
      transition: all 0.3s ease;
      width: 100%;
      margin-bottom: 10px;
    }
    .btn-logout:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
    }
    .btn-cancel {
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      width: 100%;
      transition: all 0.3s ease;
    }
    .btn-cancel:hover {
      transform: translateY(-1px);
    }
    .alert-custom {
      border-radius: 10px;
      border: none;
      font-weight: 500;
    }
    /* Responsif untuk Mobile */
    @media (max-width: 768px) {
      .header-card h2 { font-size: 1.5rem; }
      .confirm-card { margin: 0 15px; }
      .btn-logout, .btn-cancel { font-size: 1rem; }
      .confirm-icon { font-size: 3rem; }
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <!-- Header -->
    <div class="header-card p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h2 class="mb-1"><i class="bi bi-box-seam me-2"></i>Selamat Datang di Manajemen Inventori</h2>
          <p class="mb-0">Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Konfirmasi logout.</p>
        </div>
        <a href="index.php" class="btn btn-light btn-sm">
          <i class="bi bi-house me-1"></i>Dashboard
        </a>
      </div>
    </div>

    <!-- Konten Utama -->
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="confirm-card">
          <div class="confirm-card-header text-center">
            <h4 class="mb-0"><i class="bi bi-box-arrow-right me-2"></i>Konfirmasi Logout</h4>
          </div>
          <div class="p-4">
            <!-- Alert Success jika logout sukses -->
            <?php if ($success !== ''): ?>
              <div class="alert alert-success alert-custom d-flex align-items-center text-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($success) ?>
                <div class="ms-auto">
                  <a href="login.php" class="btn btn-primary btn-sm">Login Lagi</a>
                </div>
              </div>
            <?php else: ?>
              <div class="text-center mb-4">
                <i class="bi bi-box-arrow-right confirm-icon"></i>
                <h5 class="text-primary mb-3">Apakah Anda yakin ingin logout?</h5>
                <p class="text-muted">Anda akan keluar dari akun <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>. Session akan diakhiri.</p>
              </div>

              <form method="POST" class="mt-4">
                <input type="hidden" name="confirm" value="1">
                <button type="submit" class="btn btn-logout text-white" onclick="return confirm('Yakin logout dari akun ini?')">
                  <i class="bi bi-box-arrow-right me-2"></i>Ya, Logout
                </button>
                <a href="index.php" class="btn btn-outline-secondary btn-cancel">
                  <i class="bi bi-x-circle me-2"></i>Batal
                </a>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
