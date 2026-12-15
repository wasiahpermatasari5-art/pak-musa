<?php
$sesi_lokal = dirname(__DIR__) . '/tmp_session';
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
    header("Location: ../login.php");
    exit;
}

$pesan_terkirim = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['kirim_pesan'])) {
    $pesan_terkirim = true;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SMK PEMBANGUNAN</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    :root {
      --merah: #090909;
      --merah-gelap: #0d0c0c;
      --merah-muda: #fdecee;
    }

    body {
      font-family: 'Poppins', sans-serif;
      color: #1f2937;
      background: #fff;
      padding-top: 76px;
    }

    .navbar-atas {
      background: #fff;
      border-bottom: 2px solid var(--merah-muda);
      box-shadow: 0 2px 10px rgba(200, 30, 43, 0.06);
    }

    .brand-merah {
      color: var(--merah);
      font-weight: 800;
      font-size: 20px;
      text-decoration: none;
    }

    .btn-merah {
      background: var(--merah);
      color: #fff;
      border: none;
      font-weight: 600;
    }

    .btn-merah:hover {
      background: var(--merah-gelap);
      color: #fff;
    }

    .hero-box {
      background: linear-gradient(180deg, var(--merah-muda) 0%, #fff 100%);
      padding: 56px 0;
    }

    .hero-box h1 {
      color: var(--merah-gelap);
      font-weight: 800;
      font-size: 38px;
    }

    .foto-hero {
      width: 100%;
      height: 330px;
      object-fit: cover;
      border-radius: 12px;
      border: 2px solid #f2eded;
    }

    .kartu-box {
      background: #fff;
      border: 1px solid #0b0a0a;
      border-radius: 10px;
      padding: 16px;
      height: 100%;
    }

    .foto-jurusan {
      width: 100%;
      height: 170px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 12px;
      background: var(--merah-muda);
    }

    .judul-bagian {
      color: var(--merah);
      font-weight: 800;
      margin-bottom: 24px;
    }

    .peta-box {
      width: 100%;
      height: 260px;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid #f4f0f0;
    }

    .peta-box iframe {
      width: 100%;
      height: 100%;
      border: 0;
      display: block;
    }

    footer {
      background: var(--merah-muda);
      color: var(--merah-gelap);
      padding: 20px 0;
      margin-top: 40px;
    }
  </style>
</head>

<body>

  <header class="navbar-atas fixed-top py-3">
    <div class="container d-flex align-items-center justify-content-between">
      <a href="index.php" class="brand-merah">SMK PEMBANGUNAN</a>

      <div class="d-none d-md-flex align-items-center gap-4 small fw-semibold">
        <a href="#awal" class="text-dark text-decoration-none">Awal</a>
        <a href="#jurusan" class="text-dark text-decoration-none">Jurusan</a>
        <a href="#crud" class="text-dark text-decoration-none">Data</a>
        <a href="#kontak" class="text-dark text-decoration-none">Kontak</a>
        <a href="../dashboard.php" class="text-decoration-none" style="color: var(--merah);">Dashboard</a>
        <a href="../logout.php" class="text-secondary text-decoration-none">Keluar</a>
      </div>

      <a href="../dashboard.php" class="btn btn-merah btn-sm px-3 py-2">Masuk Data</a>
    </div>
  </header>

  <main>

    <!-- Bagian Awal -->
    <section id="awal" class="hero-box">
      <div class="container">
        <div class="row align-items-center gy-4">
          <div class="col-lg-6">
            <h1>Keterampilan Unggul untuk Masa Depan Siswa</h1>
            <p class="text-secondary my-3">
              Belajar praktik langsung di SMK Pembangunan dengan jurusan Kecantikan, Kuliner, DKV, dan Akuntansi.
            </p>
            <div class="d-flex gap-2 flex-wrap">
              <a href="#jurusan" class="btn btn-merah px-4 py-2">Lihat Jurusan</a>
              <a href="../dashboard.php" class="btn btn-outline-danger px-4 py-2 fw-semibold">Buka CRUD</a>
            </div>
          </div>
          <div class="col-lg-6">
            <img
              src="assets/img/hero-sekolah.jpg"
              alt="SMK Pembangunan"
              class="foto-hero"
              onerror="this.src='assets/img/hero-img.png'; this.onerror=null;">
          </div>
        </div>
      </div>
    </section>

    <!-- Jurusan -->
    <section id="jurusan" class="py-5">
      <div class="container">
        <h2 class="judul-bagian text-center">Jurusan</h2>
        <div class="row gy-4">

          <div class="col-lg-3 col-md-6">
            <div class="kartu-box text-center">
              <img
                src="assets/img/kecantikan.jpg"
                alt="Kecantikan"
                class="foto-jurusan"
                onerror="this.style.display='none'">
              <h5 class="fw-bold">Kecantikan</h5>
              <p class="small text-muted mb-0">Tata rias, perawatan kulit, dan rambut.</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="kartu-box text-center">
              <img
                src="assets/img/kuliner.jpg"
                alt="Kuliner"
                class="foto-jurusan"
                onerror="this.style.display='none'">
              <h5 class="fw-bold">Kuliner</h5>
              <p class="small text-muted mb-0">Masakan nusantara, kue, dan tata boga.</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="kartu-box text-center">
              <img
                src="assets/img/dkv.jpg"
                alt="DKV"
                class="foto-jurusan"
                onerror="this.style.display='none'">
              <h5 class="fw-bold">DKV</h5>
              <p class="small text-muted mb-0">Desain grafis, ilustrasi, dan multimedia.</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="kartu-box text-center">
              <img
                src="assets/img/akuntansi.jpg"
                alt="Akuntansi"
                class="foto-jurusan"
                onerror="this.style.display='none'">
              <h5 class="fw-bold">Akuntansi</h5>
              <p class="small text-muted mb-0">Pencatatan keuangan, kas, dan pembukuan.</p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Link CRUD -->
    <section id="crud" class="py-5" style="background: var(--merah-muda);">
      <div class="container">
        <h2 class="judul-bagian text-center">Kelola Data</h2>
        <div class="row gy-4">
          <div class="col-md-4">
            <div class="kartu-box text-center py-4">
              <i class="bi bi-person-badge fs-2 d-block mb-2" style="color: var(--merah);"></i>
              <h5 class="fw-bold">Data Guru</h5>
              <a href="../dataguru.php" class="btn btn-merah btn-sm px-3 mt-2">Buka</a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="kartu-box text-center py-4">
              <i class="bi bi-people fs-2 d-block mb-2" style="color: var(--merah);"></i>
              <h5 class="fw-bold">Data Siswa</h5>
              <a href="../datasiswa.php" class="btn btn-merah btn-sm px-3 mt-2">Buka</a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="kartu-box text-center py-4">
              <i class="bi bi-box-seam fs-2 d-block mb-2" style="color: var(--merah);"></i>
              <h5 class="fw-bold">Data Barang</h5>
              <a href="../databarang.php" class="btn btn-merah btn-sm px-3 mt-2">Buka</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Kontak & Maps -->
    <section id="kontak" class="py-5">
      <div class="container">
        <h2 class="judul-bagian text-center">Kontak &amp; Lokasi</h2>
        <div class="row gy-4">

          <div class="col-lg-6">
            <div class="kartu-box">
              <p class="fw-bold mb-1" style="color: var(--merah);">Alamat</p>
              <p class="small mb-3">Jl. Pembangunan No. 123, Bogor, Jawa Barat</p>

              <p class="fw-bold mb-1" style="color: var(--merah);">Telepon</p>
              <p class="small mb-3">+62 21 5589 5548 / +62 812 3456 7890</p>

              <div class="peta-box">
                <iframe
                  src="https://maps.google.com/maps?q=Bogor%2C%20Jawa%20Barat&t=&z=14&ie=UTF8&iwloc=&output=embed"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade">
                </iframe>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <form action="index.php#kontak" method="post" class="kartu-box">
              <?php if ($pesan_terkirim): ?>
                <div class="alert alert-danger py-2 small">Pesan sudah terkirim.</div>
              <?php endif; ?>

              <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Nama" required>
              </div>
              <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
              </div>
              <div class="mb-3">
                <input type="text" name="subject" class="form-control" placeholder="Subjek" required>
              </div>
              <div class="mb-3">
                <textarea name="message" rows="5" class="form-control" placeholder="Pesan" required></textarea>
              </div>
              <button type="submit" name="kirim_pesan" class="btn btn-merah px-4 py-2">Kirim Pesan</button>
            </form>
          </div>

        </div>
      </div>
    </section>

  </main>

  <footer class="text-center small fw-semibold">
    <div class="container">SMK PEMBANGUNAN &copy; 2026</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>