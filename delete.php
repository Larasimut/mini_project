<?php
include 'config.php';
session_start();

// cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$barang = null; // Data barang untuk konfirmasi
$error = '';
$success = '';

// Ambil data barang untuk konfirmasi (jika GET)
if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $conn->prepare("SELECT nama_barang, stok, harga FROM barang WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $barang = $result->fetch_assoc();
    
    if (!$barang) {
        $error = "Barang dengan ID $id tidak ditemukan.";
    }
}

// Jika konfirmasi dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $stmt = $conn->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success = "Barang berhasil dihapus!";
        // Redirect setelah 2 detik
        echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 2000);</script>";
    } else {
        $error = "Gagal menghapus barang: " . $conn->error;
    }
}

// Jika ID tidak valid, redirect
if ($id <= 0) {
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hapus Barang - Manajemen Inventori</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    /* CSS Custom untuk Memperbagus Tampilan (Konsisten dengan index.php & add.php) */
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
      background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
      color: white;
      padding: 20px;
      font-weight: 600;
    }
    .confirm-icon {
      font-size: 4rem;
      color: #dc3545;
      opacity: 0.8;
      margin-bottom: 20px;
    }
    .btn-delete {
      background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
      border: none;
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
      transition: all 0.3s ease;
      width: 100%;
      margin-bottom: 10px;
    }
    .btn-delete:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(220, 53, 69, 0.4);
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
    .barang-detail {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 15px;
      margin: 20px 0;
    }
    .barang-detail strong {
      color: #495057;
    }
    /* Responsif untuk Mobile */
    @media (max-width: 768px) {
      .header-card h2 { font-size: 1.5rem; }
      .confirm-card { margin: 0 15px; }
      .btn-delete, .btn-cancel { font-size: 1rem; }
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
          <p class="mb-0">Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Konfirmasi penghapusan barang.</p>
        </div>
        <a href="index.php" class="btn btn-light btn-sm">
          <i class="bi bi-list-ul me-1"></i>Daftar Barang
        </a>
      </div>
    </div>

    <!-- Konten Utama -->
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="confirm-card">
          <div class="confirm-card-header text-center">
            <h4 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus Barang</h4>
          </div>
          <div class="p-4">
            <!-- Alert Error jika ada -->
            <?php if ($error !== ''): ?>
              <div class="alert alert-danger alert-custom d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
              </div>
              <a href="index.php" class="btn btn-outline-secondary w-100">Kembali ke Daftar</a>
            <?php 
            // Alert Success jika delete sukses
            elseif ($success !== ''): 
            ?>
              <div class="alert alert-success alert-custom d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
              </div>
              <a href="index.php" class="btn btn-primary w-100">Kembali ke Daftar</a>
            <?php 
            // Konfirmasi Delete jika barang ada
            elseif ($barang): 
            ?>
              <div class="text-center mb-4">
                <i class="bi bi-trash confirm-icon"></i>
                <h5 class="text-danger mb-3">Apakah Anda yakin ingin menghapus barang ini?</h5>
                <p class="text-muted">Penghapusan ini tidak bisa dibatalkan. Data akan hilang permanen.</p>
              </div>

              <!-- Detail Barang -->
              <div class="barang-detail">
                <h6 class="mb-2"><i class="bi bi-tag me-2"></i>Nama Barang</h6>
                <p class="mb-0"><strong><?= htmlspecialchars($barang['nama_barang']) ?></strong></p>
                
                <h6 class="mb-2 mt-3"><i class="bi bi-box me-2"></i>Stok</h6>
                <p class="mb-0"><strong><?= (int)$barang['stok'] ?> unit</strong></p>
                
                <h6 class="mb-2 mt-3"><i class="bi bi-currency-rupee me-2"></i>Harga</h6>
                <p class="mb-0"><strong>Rp <?= number_format($barang['harga'], 0, ',', '.') ?></strong></p>
              </div>

              <form method="POST" class="mt-4">
                <input type="hidden" name="confirm" value="1">
                <button type="submit" class="btn btn-delete text-white" onclick="return confirm('Yakin hapus barang ini secara permanen?')">
                  <i class="bi bi-trash me-2"></i>Ya, Hapus Barang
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
