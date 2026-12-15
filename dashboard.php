<?php
ob_start();
$page_title = "Dasbor | SMK Pembangunan";
require_once "koneksi.php";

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

$total_guru   = 0;
$total_siswa  = 0;
$total_barang = 0;

if (isset($koneksi) && $koneksi) {
    $tabel_guru = "guru";
    $cg1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'guru'");
    $cg2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_guru'");
    if ($cg1 && mysqli_num_rows($cg1) > 0) {
        $tabel_guru = "guru";
    } elseif ($cg2 && mysqli_num_rows($cg2) > 0) {
        $tabel_guru = "data_guru";
    }
    $qg = @mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM `$tabel_guru`");
    if ($qg && $rg = mysqli_fetch_assoc($qg)) {
        $total_guru = (int)($rg['jml'] ?? 0);
    }

    $tabel_siswa = "siswa";
    $cs1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'siswa'");
    $cs2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_siswa'");
    if ($cs1 && mysqli_num_rows($cs1) > 0) {
        $tabel_siswa = "siswa";
    } elseif ($cs2 && mysqli_num_rows($cs2) > 0) {
        $tabel_siswa = "data_siswa";
    }
    $qs = @mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM `$tabel_siswa`");
    if ($qs && $rs = mysqli_fetch_assoc($qs)) {
        $total_siswa = (int)($rs['jml'] ?? 0);
    }

    $tabel_barang = "data_barang";
    $cb1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_barang'");
    $cb2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'barang'");
    if ($cb1 && mysqli_num_rows($cb1) > 0) {
        $tabel_barang = "data_barang";
    } elseif ($cb2 && mysqli_num_rows($cb2) > 0) {
        $tabel_barang = "barang";
    }
    $qb = @mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM `$tabel_barang`");
    if ($qb && $rb = mysqli_fetch_assoc($qb)) {
        $total_barang = (int)($rb['jml'] ?? 0);
    }
}

$nama_admin = $_SESSION['username'] ?? 'Wasiah';
require_once "layout_top.php";
?>

<style>
  .box-bw {
    background-color: #111111;
    color: #ffffff;
    border: 1px solid #111111;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
  }
  .box-bw .inner {
    padding: 16px 18px 20px;
  }
  .box-bw .icon {
    position: absolute;
    top: 14px;
    right: 16px;
    font-size: 54px;
    color: rgba(255, 255, 255, 0.14);
  }
  .box-bw .box-footer-link {
    display: block;
    background-color: #ffffff;
    color: #111111 !important;
    border-top: 1px solid #d4d4d4;
    text-align: center;
    padding: 6px 10px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
  }
  .box-bw .box-footer-link:hover {
    background-color: #e9e9e9;
    text-decoration: none;
  }
</style>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Dasbor</h4>
  </div>
  <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
    <a href="FlexStart/index.php" class="btn btn-bw btn-sm">
      <i class="fas fa-globe mr-1"></i> Lihat Halaman Web
    </a>
  </div>
</div>

<div class="row">
  <div class="col-lg-4 col-md-6 mb-3">
    <div class="box-bw shadow-sm">
      <div class="inner">
        <h3 class="font-weight-bold mb-1 text-white"><?= $total_guru ?></h3>
        <p class="mb-0 text-light">Total Data Guru</p>
      </div>
      <div class="icon">
        <i class="fas fa-chalkboard-teacher"></i>
      </div>
      <a href="dataguru.php" class="box-footer-link">
        Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-4 col-md-6 mb-3">
    <div class="box-bw shadow-sm">
      <div class="inner">
        <h3 class="font-weight-bold mb-1 text-white"><?= $total_siswa ?></h3>
        <p class="mb-0 text-light">Total Data Siswa</p>
      </div>
      <div class="icon">
        <i class="fas fa-user-graduate"></i>
      </div>
      <a href="datasiswa.php" class="box-footer-link">
        Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-4 col-md-6 mb-3">
    <div class="box-bw shadow-sm">
      <div class="inner">
        <h3 class="font-weight-bold mb-1 text-white"><?= $total_barang ?></h3>
        <p class="mb-0 text-light">Total Data Barang</p>
      </div>
      <div class="icon">
        <i class="fas fa-boxes"></i>
      </div>
      <a href="databarang.php" class="box-footer-link">
        Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
      </a>
    </div>
  </div>
</div>

<div class="card shadow-sm mt-2">
  <div class="card-body">
    <h6 class="font-weight-bold text-dark mb-1">Selamat datang, <?= htmlspecialchars($nama_admin) ?>!</h6>
    <p class="text-muted mb-0">Silakan pilih menu di sebelah kiri untuk mengelola Data Guru, Data Siswa, Data Barang, atau buka halaman utama web SMK Pembangunan.</p>
  </div>
</div>

<?php
require_once "layout_bottom.php";
ob_end_flush();
?>