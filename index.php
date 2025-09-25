<?php
// index.php
include 'config.php';
session_start();

// cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$rows = [];

// ambil data barang
if($keyword !== ''){
    $like = "%$keyword%";
    $stmt = $conn->prepare("SELECT id, nama_barang, stok, harga FROM barang WHERE nama_barang LIKE ? ORDER BY id DESC");
    $stmt->bind_param("s", $like);
} else {
    $stmt = $conn->prepare("SELECT id, nama_barang, stok, harga FROM barang ORDER BY id DESC");
}
$stmt->execute();
$res = $stmt->get_result();
while($r = $res->fetch_assoc()) $rows[] = $r;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang - Manajemen Inventori</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    /* CSS Custom untuk Memperbagus Tampilan */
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
    .search-card {
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border: none;
      background: rgba(255, 255, 255, 0.95); /* Semi-transparan untuk efek glassmorphism */
      backdrop-filter: blur(10px);
    }
    .table-container {
      background: rgba(255, 255, 255, 0.95); /* Semi-transparan untuk efek glassmorphism */
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      overflow: hidden;
      backdrop-filter: blur(10px);
    }
    .table th {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      font-weight: 600;
    }
    .table-hover tbody tr:hover {
      background-color: #f8f9fa;
      transform: scale(1.01);
      transition: all 0.2s ease;
    }
    .btn-add {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 10px;
      padding: 12px 25px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
      transition: all 0.3s ease;
    }
    .btn-add:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
    }
    .empty-state {
      text-align: center;
      padding: 50px 20px;
      color: #6c757d;
    }
    .empty-state i {
      font-size: 4rem;
      margin-bottom: 20px;
      opacity: 0.5;
    }
    .btn-action {
      border-radius: 8px;
      padding: 6px 12px;
      font-size: 0.875rem;
      transition: all 0.2s ease;
    }
    .btn-warning { 
      background-color: #ffc107; 
      border-color: #ffc107; 
      color: #212529; 
    }
    .btn-warning:hover { 
      background-color: #e0a800; 
      border-color: #e0a800; 
      transform: translateY(-1px); 
    }
    .btn-danger { 
      background-color: #dc3545; 
      border-color: #dc3545; 
    }
    .btn-danger:hover { 
      background-color: #c82333; 
      border-color: #c82333; 
      transform: translateY(-1px); 
    }
    /* Responsif untuk Mobile */
    @media (max-width: 768px) {
      .header-card h2 { font-size: 1.5rem; }
      .btn-add { width: 100%; text-align: center; }
      .empty-state { padding: 30px 15px; }
      .empty-state i { font-size: 3rem; }
    }
  </style>
</head>
<body>
  <div class="container mt-4">
    <!-- Header -->
    <div class="header-card p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h2 class="mb-1"><i class="bi bi-box-seam me-2"></i>Selamat Datang di Manajemen Inventori</h2>
          <p class="mb-0">Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Kelola data barang Anda dengan mudah.</p>
        </div>
        <a href="logout.php" class="btn btn-light btn-sm">
          <i class="bi bi-box-arrow-right me-1"></i>Logout
        </a>
      </div>
    </div>

    <!-- Form Search + Reset -->
    <div class="search-card p-3 mb-4">
      <form class="d-flex align-items-center" method="get">
        <i class="bi bi-search text-muted me-2" style="font-size: 1.2rem;"></i>
        <input name="search" class="form-control me-2 border-0 shadow-none" placeholder="Cari barang berdasarkan nama..." value="<?= htmlspecialchars($keyword) ?>" style="font-size: 1.1rem;">
        <button type="submit" class="btn btn-primary me-2">
          <i class="bi bi-search me-1"></i>Search
        </button>
        <a href="index.php" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-clockwise me-1"></i>Reset
        </a>
      </form>
    </div>

    <!-- Tombol Tambah -->
    <a href="add.php" class="btn btn-add text-white mb-3">
      <i class="bi bi-plus-circle me-2"></i>+ Tambah Barang
    </a>

    <!-- Tabel -->
    <div class="table-container">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th scope="col"><i class="bi bi-hash me-1"></i>No</th>
              <th scope="col"><i class="bi bi-tag me-1"></i>Nama</th>
              <th scope="col"><i class="bi bi-box me-1"></i>Stok</th>
              <th scope="col"><i class="bi bi-currency-rupee me-1"></i>Harga</th>
              <th scope="col"><i class="bi bi-gear me-1"></i>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr>
                <td colspan="5" class="empty-state">
                  <i class="bi bi-inbox"></i>
                  <h5><?= $keyword !== '' 
                      ? "Barang dengan kata kunci '".htmlspecialchars($keyword)."' tidak ditemukan." 
                      : "Belum ada data barang." ?>
                  </h5>
                  <p class="mb-0">Mulai tambahkan barang pertama Anda atau coba cari dengan kata kunci lain.</p>
                  <?php if ($keyword === ''): ?>
                    <a href="add.php" class="btn btn-primary mt-3">+ Tambah Barang Sekarang</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach($rows as $r): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><strong><?= htmlspecialchars($r['nama_barang']) ?></strong></td>
                <td>
                  <span class="badge <?= (int)$r['stok'] > 0 ? 'bg-success' : 'bg-warning' ?>">
                    <?= (int)$r['stok'] ?> unit
                  </span>
                </td>
                <td><strong>Rp <?= number_format($r['harga'], 0, ',', '.') ?></strong></td>
                <td>
                  <a class="btn btn-warning btn-action me-1" href="edit.php?id=<?= $r['id'] ?>">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <a class="btn btn-danger btn-action" href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Yakin hapus?')">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
