<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role_user = $_SESSION['role'] ?? 'petugas';
$nama_user = $_SESSION['nama_lengkap'] ?? 'Siti Anisa';
$halaman_aktif = basename($_SERVER['PHP_SELF']);

function renderHeader($judul_halaman) {
    global $nama_user, $role_user, $halaman_aktif;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judul_halaman); ?> | SMK Pembangunan</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    body { font-size: 0.88rem; }
    .content-wrapper h1.m-0 { font-size: 1.35rem; }
    .main-sidebar { background-color: #f8bbd0 !important; width: 225px; }
    body:not(.sidebar-collapse) .content-wrapper,
    body:not(.sidebar-collapse) .main-header,
    body:not(.sidebar-collapse) .main-footer { margin-left: 225px; }
    .brand-link {
      background-color: #f48fb1 !important;
      color: #580c25 !important;
      border-bottom: 1px solid #ec407a !important;
      font-size: 0.95rem;
    }
    .nav-sidebar .nav-link { color: #4a0e24 !important; padding: 0.45rem 0.75rem; }
    .nav-sidebar .nav-link.active { background-color: #ad1457 !important; color: #ffffff !important; }
    .content-wrapper { background-color: #fff5f8 !important; }
    .btn-pink { background-color: #c2185b; border-color: #c2185b; color: #fff; }
    .btn-pink:hover { background-color: #880e4f; border-color: #880e4f; color: #fff; }
    .card-pink { border-top: 3px solid #c2185b; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light py-1">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link font-weight-bold" style="color:#880e4f;">Sistem Informasi — SMK Pembangunan</span>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a href="logout.php" class="btn btn-sm btn-outline-danger py-1 px-2">
          <i class="fas fa-sign-out-alt mr-1"></i> Logout
        </a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar elevation-3">
    <a href="data_barang.php" class="brand-link text-center">
      <span class="brand-text font-weight-bold"><i class="fas fa-school mr-1"></i> SMK PEMBANGUNAN</span>
    </a>
    <div class="sidebar">
      <div class="user-panel mt-2 pb-2 mb-2 d-flex align-items-center" style="border-bottom:1px solid #ec407a;">
        <div class="info">
          <div class="font-weight-bold" style="color:#580c25;"><?= htmlspecialchars($nama_user); ?></div>
          <span class="badge badge-dark text-uppercase"><?= htmlspecialchars($role_user); ?></span>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
          <li class="nav-item">
            <a href="data_barang.php" class="nav-link <?= ($halaman_aktif === 'data_barang.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-boxes"></i>
              <p>Data Barang</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="dataguru.php" class="nav-link <?= ($halaman_aktif === 'dataguru.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-chalkboard-teacher"></i>
              <p>Data Guru</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="datasiswa.php" class="nav-link <?= ($halaman_aktif === 'datasiswa.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-user-graduate"></i>
              <p>Data Siswa</p>
            </a>
          </li>
          <li class="nav-item mt-2">
            <a href="logout.php" class="nav-link text-danger font-weight-bold">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="content-header py-2">
      <div class="container-fluid">
        <h1 class="m-0 font-weight-bold" style="color:#880e4f;"><?= htmlspecialchars($judul_halaman); ?></h1>
      </div>
    </div>
    <section class="content">
      <div class="container-fluid">
<?php
}

function renderFooter() {
?>
      </div>
    </section>
  </div>
  <footer class="main-footer py-2 text-xs">
    <strong>SMK Pembangunan</strong> — Sistem Informasi Sekolah (AdminLTE 3)
  </footer>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
<?php
}
?>