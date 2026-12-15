<?php
ob_start();
$page_title = "Tambah Barang | SMK Pembangunan";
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

$tabel_barang = "data_barang";
$kolom = [];
if (isset($koneksi) && $koneksi) {
    $cek1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_barang'");
    $cek2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'barang'");
    if ($cek1 && mysqli_num_rows($cek1) > 0) {
        $tabel_barang = "data_barang";
    } elseif ($cek2 && mysqli_num_rows($cek2) > 0) {
        $tabel_barang = "barang";
    }
    $res_kol = @mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_barang`");
    if ($res_kol) {
        while ($c = mysqli_fetch_assoc($res_kol)) {
            $kolom[] = $c['Field'];
        }
    }
}

$col_nama  = in_array('nama_barang', $kolom, true) ? 'nama_barang' : 'nama';
$col_stok  = in_array('stok', $kolom, true) ? 'stok' : (in_array('jumlah', $kolom, true) ? 'jumlah' : 'stok');
$col_harga = 'harga';

$error = "";
$nama_input = "";
$stok_input = 0;
$harga_input = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_input  = trim($_POST['nama'] ?? '');
    $stok_input  = (int)($_POST['stok'] ?? 0);
    $harga_input = (float)($_POST['harga'] ?? 0);

    if ($nama_input === "") {
        $error = "Nama barang wajib diisi!";
    } elseif (!isset($koneksi) || !$koneksi) {
        $error = "Koneksi database gagal!";
    } else {
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama_input);
        $stok_sql  = (int)$stok_input;
        $harga_sql = (float)$harga_input;

        $fields = [];
        $vals   = [];

        if (in_array($col_nama, $kolom, true)) {
            $fields[] = "`$col_nama`";
            $vals[]   = "'$nama_sql'";
        }
        if (in_array($col_stok, $kolom, true)) {
            $fields[] = "`$col_stok`";
            $vals[]   = "$stok_sql";
        }
        if (in_array($col_harga, $kolom, true)) {
            $fields[] = "`$col_harga`";
            $vals[]   = "$harga_sql";
        }

        if (count($fields) > 0) {
            $sql = "INSERT INTO `$tabel_barang` (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $vals) . ")";
            if (@mysqli_query($koneksi, $sql)) {
                header("Location: databarang.php");
                exit;
            } else {
                $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
            }
        } else {
            $error = "Kolom di tabel `$tabel_barang` tidak ditemukan.";
        }
    }
}

require_once "layout_top.php";
?>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Tambah Barang</h4>
  </div>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
  <div class="card-body">
    <?php if ($error !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="tambah_barang.php">
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama barang" value="<?= htmlspecialchars($nama_input) ?>" required>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="d-block font-weight-bold">Stok</label>
          <input type="number" name="stok" class="form-control" value="<?= (int)$stok_input ?>" min="0" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="d-block font-weight-bold">Harga (Rp)</label>
          <input type="number" name="harga" class="form-control" value="<?= (float)$harga_input ?>" min="0" required>
        </div>
      </div>

      <div class="d-flex align-items-center mt-2">
        <button type="submit" class="btn btn-pink btn-sm mr-2">
          <i class="fas fa-save mr-1"></i> Simpan
        </button>
        <a href="databarang.php" class="btn btn-secondary btn-sm">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php
require_once "layout_bottom.php";
ob_end_flush();
?>