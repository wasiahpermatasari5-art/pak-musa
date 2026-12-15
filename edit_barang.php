<?php
ob_start();
$page_title = "Edit Barang | SMK Pembangunan";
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

$id = $_GET['id'] ?? '';
if ($id === '') {
    header("Location: databarang.php");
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

$col_id    = in_array('id', $kolom, true) ? 'id' : (in_array('id_barang', $kolom, true) ? 'id_barang' : 'id');
$col_nama  = in_array('nama_barang', $kolom, true) ? 'nama_barang' : 'nama';
$col_stok  = in_array('stok', $kolom, true) ? 'stok' : (in_array('jumlah', $kolom, true) ? 'jumlah' : 'stok');
$col_harga = 'harga';

$id_aman = mysqli_real_escape_string($koneksi, $id);
$q_ambil = @mysqli_query($koneksi, "SELECT * FROM `$tabel_barang` WHERE `$col_id` = '$id_aman' LIMIT 1");
$data = $q_ambil ? mysqli_fetch_assoc($q_ambil) : null;

if (!$data) {
    header("Location: databarang.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST['nama'] ?? '');
    $stok  = (int)($_POST['stok'] ?? 0);
    $harga = (float)($_POST['harga'] ?? 0);

    if ($nama === "") {
        $error = "Nama barang wajib diisi!";
    } else {
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama);
        $stok_sql  = (int)$stok;
        $harga_sql = (float)$harga;

        $sets = [];
        if (in_array($col_nama, $kolom, true)) {
            $sets[] = "`$col_nama` = '$nama_sql'";
        }
        if (in_array($col_stok, $kolom, true)) {
            $sets[] = "`$col_stok` = $stok_sql";
        }
        if (in_array($col_harga, $kolom, true)) {
            $sets[] = "`$col_harga` = $harga_sql";
        }

        if (count($sets) > 0) {
            $sql_up = "UPDATE `$tabel_barang` SET " . implode(", ", $sets) . " WHERE `$col_id` = '$id_aman'";
            if (@mysqli_query($koneksi, $sql_up)) {
                header("Location: databarang.php");
                exit;
            } else {
                $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
            }
        }
    }
}

require_once "layout_top.php";

$val_nama  = $data[$col_nama] ?? $data['nama_barang'] ?? $data['nama'] ?? '';
$val_stok  = $data[$col_stok] ?? $data['stok'] ?? $data['jumlah'] ?? 0;
$val_harga = $data[$col_harga] ?? $data['harga'] ?? 0;
?>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Edit Barang</h4>
  </div>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
  <div class="card-body">
    <?php if ($error !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="edit_barang.php?id=<?= urlencode((string)$id) ?>">
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars((string)$val_nama) ?>" required>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="d-block font-weight-bold">Stok</label>
          <input type="number" name="stok" class="form-control" value="<?= (int)$val_stok ?>" min="0" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="d-block font-weight-bold">Harga (Rp)</label>
          <input type="number" name="harga" class="form-control" value="<?= (float)$val_harga ?>" min="0" required>
        </div>
      </div>

      <div class="d-flex align-items-center mt-2">
        <button type="submit" class="btn btn-success btn-sm mr-2">
          <i class="fas fa-save mr-1"></i> Update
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