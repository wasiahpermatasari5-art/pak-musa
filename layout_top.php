<?php
$sesi_lokal = __DIR__ . '/tmp_session';
if (!is_dir($sesi_lokal)) {
    @mkdir($sesi_lokal, 0777, true);
}
if (session_status() === PHP_SESSION_NONE) {
    if (is_dir($sesi_lokal) && is_writable($sesi_lokal)) {
        session_save_path($sesi_lokal);
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

if (empty($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
$nama_user = 'Wasiah';
$sub_user  = $_SESSION['role'] ?? 'SMK Pembangunan';

$ada_lokal_lte = is_dir(__DIR__ . '/adminlte/dist/css');
$css_lte = $ada_lokal_lte
    ? 'adminlte/dist/css/adminlte.min.css'
    : 'https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css';

$ada_lokal_fa = is_dir(__DIR__ . '/adminlte/plugins/fontawesome-free/css');
$css_fa = $ada_lokal_fa
    ? 'adminlte/plugins/fontawesome-free/css/all.min.css'
    : 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title ?? 'CRUD Admin | SMK Pembangunan') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars($css_lte) ?>">
  <link rel="stylesheet" href="<?= htmlspecialchars($css_fa) ?>">
  <style>
    body {
      font-size: 14px;
      background-color: #f4f5f6;
      color: #111111;
    }

    .main-sidebar {
      background-color: #111111;
    }

    .content-wrapper {
      background-color: #f4f5f6;
    }

    .main-header.navbar {
      background-color: #ffffff;
      border-bottom: 1px solid #d4d4d4;
    }

    .brand-link {
      background-color: #111111 !important;
      border-bottom: 1px solid #2b2b2b !important;
      color: #ffffff !important;
    }

    .nav-sidebar .nav-link {
      color: #e5e5e5;
    }

    .nav-sidebar .nav-link:hover {
      background-color: #222222;
      color: #ffffff;
    }

    .nav-sidebar .nav-link.active {
      background-color: #ffffff !important;
      color: #111111 !important;
      font-weight: 600;
    }

    .card {
      background-color: #ffffff;
      border: 1px solid #d4d4d4;
    }

    .btn-bw {
      background-color: #111111;
      border-color: #111111;
      color: #ffffff;
    }

    .btn-bw:hover {
      background-color: #2b2b2b;
      border-color: #2b2b2b;
      color: #ffffff;
    }

    .table th,
    .table td {
      padding: 8px 12px;
      font-size: 13.5px;
      vertical-align: middle;
      border-color: #d4d4d4;
    }

    .table thead th {
      background-color: #111111;
      color: #ffffff;
      border-bottom: 2px solid #111111;
    }

    .aksi-group {
      display: flex;
      gap: 6px;
      flex-wrap: nowrap;
    }

    .aksi-group .btn {
      padding: 4px 10px;
      font-size: 12.5px;
      white-space: nowrap;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link text-dark" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="dashboard.php" class="nav-link font-weight-bold text-dark">Beranda</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a href="logout.php" class="nav-link text-dark font-weight-bold" onclick="return confirm('Yakin ingin keluar?')">
          <i class="fas fa-sign-out-alt mr-1"></i> Keluar
        </a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard.php" class="brand-link">
      <i class="fas fa-database brand-image ml-2 mr-2 text-white"></i>
      <span class="brand-text font-weight-bold text-white">SMK Pembangunan</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center" style="border-bottom: 1px solid #2b2b2b;">
        <div class="image">
          <div class="rounded-circle bg-white text-dark d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-weight: bold;">
            <?= strtoupper(substr($nama_user, 0, 1)) ?>
          </div>
        </div>
        <div class="info">
          <a href="dashboard.php" class="d-block font-weight-bold text-white"><?= htmlspecialchars($nama_user) ?></a>
          <small class="text-light" style="opacity: 0.75;"><?= htmlspecialchars($sub_user) ?></small>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dasbor</p>
            </a>
          </li>

          <li class="nav-header text-light" style="opacity: 0.6;">DATA UTAMA</li>
          <li class="nav-item">
            <a href="dataguru.php" class="nav-link <?= $current_page === 'dataguru.php' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-chalkboard-teacher"></i>
              <p>Data Guru</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="datasiswa.php" class="nav-link <?= $current_page === 'datasiswa.php' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user-graduate"></i>
              <p>Data Siswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="databarang.php" class="nav-link <?= $current_page === 'databarang.php' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-boxes"></i>
              <p>Data Barang</p>
            </a>
          </li>

          <li class="nav-header text-light" style="opacity: 0.6;">SISTEM</li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link text-light" onclick="return confirm('Yakin ingin keluar?')">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Keluar</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <section class="content pt-3">
      <div class="container-fluid">