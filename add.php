<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';
session_start();

// cek sudah login atau belum
if (!isset($_SESSION['user_id'])) {
    die("❌ Anda belum login! <a href='login.php'>Login dulu</a>");
}

$error = ''; // Variabel untuk pesan error

// jika form dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_barang']);
    $stok = (int)$_POST['stok'];
    $harga = (int)$_POST['harga'];

    if ($nama === '' || $stok <= 0 || $harga <= 0) {
        $error = "Isi semua field dengan benar (nama tidak boleh kosong, stok & harga harus lebih dari 0).";
    } else {
        $stmt = $conn->prepare("INSERT INTO barang (nama_barang, stok, harga) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $nama, $stok, $harga);

        if ($stmt->execute()) {
            header("Location: index.php"); // setelah berhasil balik ke daftar barang
            exit;
        } else {
            $error = "Gagal menambahkan barang: " . $conn->error;
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Barang - Manajemen Inventori</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    /* CSS Custom untuk Memperbagus Tampilan (Konsisten dengan index.php) */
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
    .btn-save {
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
    .btn-save:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
    }
    .btn-back {
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      width: 100%;
      transition: all 0.3s ease;
    }
    .btn-back:hover {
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
      .form-card { margin: 0 15px; }
      .btn-save, .btn-back { font-size: 1rem; }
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
          <p class="mb-0">Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Tambahkan barang baru dengan mudah.</p>
        </div>
        <a href="index.php" class="btn btn-light btn-sm">
          <i class="bi bi-list-ul me-1"></i>Daftar Barang
        </a>
      </div>
    </div>

    <!-- Form Tambah Barang -->
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="form-card">
          <div class="form-card-header">
            <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Barang Baru</h4>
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
                <i class="bi bi-tag"></i>
                <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama barang" required value="<?= htmlspecialchars($_POST['nama_barang'] ?? '') ?>">
             </div>
              
              <div class="form-input-group">
                <i class="bi bi-box"></i>
                <input type="number" name="stok" class="form-control" placeholder="Masukkan jumlah stok" min="1" required value="<?= htmlspecialchars($_POST['stok'] ?? '') ?>">
              </div>
              
              <div class="form-input-group">
                <i class="bi bi-currency-rupee"></i>
                <input type="number" name="harga" class="form-control" placeholder="Masukkan harga (Rp)" min="1" required value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>">
              </div>
              
              <button type="submit" class="btn btn-save text-white">
                <i class="bi bi-check-circle me-2"></i>Simpan Barang
              </button>
              <a href="index.php" class="btn btn-outline-secondary btn-back">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
              </a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
