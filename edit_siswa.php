<?php
ob_start();
$page_title = "Edit Siswa | SMK Pembangunan";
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

$id = trim($_GET['id'] ?? '');
if ($id === '') {
    header("Location: datasiswa.php");
    exit;
}

$tabel_siswa = "siswa";
$kolom = [];
if (isset($koneksi) && $koneksi) {
    $cek1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'siswa'");
    $cek2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_siswa'");
    if ($cek1 && mysqli_num_rows($cek1) > 0) {
        $tabel_siswa = "siswa";
    } elseif ($cek2 && mysqli_num_rows($cek2) > 0) {
        $tabel_siswa = "data_siswa";
    }
    $res_kol = @mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_siswa`");
    if ($res_kol) {
        while ($c = mysqli_fetch_assoc($res_kol)) {
            $kolom[] = $c['Field'];
        }
    }
}

$col_id = '';
foreach (['id', 'id_siswa', 'nis'] as $k) {
    if (in_array($k, $kolom, true)) {
        $col_id = $k;
        break;
    }
}
if ($col_id === '' && count($kolom) > 0) {
    $col_id = $kolom[0];
}

$col_nis   = in_array('nis', $kolom, true) ? 'nis' : '';
$col_nama  = in_array('nama', $kolom, true) ? 'nama' : (in_array('nama_siswa', $kolom, true) ? 'nama_siswa' : '');
$col_kelas = in_array('kelas', $kolom, true) ? 'kelas' : '';

$id_aman = mysqli_real_escape_string($koneksi, $id);
$q_ambil = ($col_id !== '') ? @mysqli_query($koneksi, "SELECT * FROM `$tabel_siswa` WHERE `$col_id` = '$id_aman' LIMIT 1") : false;
$data = $q_ambil ? mysqli_fetch_assoc($q_ambil) : null;

if (!$data) {
    header("Location: datasiswa.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nis   = trim($_POST['nis'] ?? '');
    $nama  = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');

    if ($nama === "") {
        $error = "Nama siswa wajib diisi!";
    } else {
        $nis_sql   = mysqli_real_escape_string($koneksi, $nis);
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama);
        $kelas_sql = mysqli_real_escape_string($koneksi, $kelas);

        $sets = [];
        if ($col_nis !== '') {
            $sets[] = "`$col_nis` = '$nis_sql'";
        }
        if ($col_nama !== '') {
            $sets[] = "`$col_nama` = '$nama_sql'";
        }
        if ($col_kelas !== '') {
            $sets[] = "`$col_kelas` = '$kelas_sql'";
        }

        if (count($sets) > 0 && $col_id !== '') {
            $sql_up = "UPDATE `$tabel_siswa` SET " . implode(", ", $sets) . " WHERE `$col_id` = '$id_aman'";
            if (@mysqli_query($koneksi, $sql_up)) {
                header("Location: datasiswa.php");
                exit;
            } else {
                $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
            }
        }
    }
}

require_once "layout_top.php";

$val_nis   = $col_nis !== '' ? ($data[$col_nis] ?? '') : ($data['nis'] ?? '');
$val_nama  = $col_nama !== '' ? ($data[$col_nama] ?? '') : ($data['nama'] ?? $data['nama_siswa'] ?? '');
$val_kelas = $col_kelas !== '' ? ($data[$col_kelas] ?? '') : ($data['kelas'] ?? '');
?>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Edit Siswa</h4>
  </div>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
  <div class="card-body">
    <?php if ($error !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="edit_siswa.php?id=<?= urlencode((string)$id) ?>">
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">NIS</label>
        <input type="text" name="nis" class="form-control" value="<?= htmlspecialchars((string)$val_nis) ?>">
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Nama Siswa <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars((string)$val_nama) ?>" required>
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Kelas</label>
        <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars((string)$val_kelas) ?>">
      </div>

      <div class="d-flex align-items-center mt-2">
        <button type="submit" class="btn btn-success btn-sm mr-2">
          <i class="fas fa-save mr-1"></i> Update
        </button>
        <a href="datasiswa.php" class="btn btn-secondary btn-sm">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php
require_once "layout_bottom.php";
ob_end_flush();
?>