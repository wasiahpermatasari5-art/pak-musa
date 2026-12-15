<?php
ob_start();
$page_title = "Edit Guru | SMK Pembangunan";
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
    header("Location: dataguru.php");
    exit;
}

$tabel_guru = "guru";
$kolom = [];
if (isset($koneksi) &&$koneksi) {
    $cek1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'guru'");
    $cek2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_guru'");
    if ($cek1 && mysqli_num_rows($cek1) > 0) {$tabel_guru = "guru";
    } elseif ($cek2 && mysqli_num_rows($cek2) > 0) {$tabel_guru = "data_guru";
    }
    $res_kol = @mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_guru`");
    if ($res_kol) {
        while ($c = mysqli_fetch_assoc($res_kol)) {
            $kolom[] =$c['Field'];
        }
    }
}

$col_id = '';
foreach (['id', 'id_guru', 'nip'] as $k) {
    if (in_array($k,$kolom, true)) {
        $col_id =$k;
        break;
    }
}
if ($col_id === '' && count($kolom) > 0) {
    $col_id =$kolom[0];
}

$col_nip   = in_array('nip',$kolom, true) ? 'nip' : '';
$col_nama  = in_array('nama',$kolom, true) ? 'nama' : (in_array('nama_guru', $kolom, true) ? 'nama_guru' : '');$col_mapel = in_array('mapel', $kolom, true) ? 'mapel' : (in_array('mata_pelajaran',$kolom, true) ? 'mata_pelajaran' : '');

$id_aman = mysqli_real_escape_string($koneksi,$id);
$q_ambil = ($col_id !== '') ? @mysqli_query($koneksi, "SELECT * FROM `$tabel_guru` WHERE `$col_id` = '$id_aman' LIMIT 1") : false;
$data = $q_ambil ? mysqli_fetch_assoc($q_ambil) : null;

if (!$data) {
    header("Location: dataguru.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nip   = trim($_POST['nip'] ?? '');
    $nama  = trim($_POST['nama'] ?? '');
    $mapel = trim($_POST['mapel'] ?? '');

    if ($nama === "") {
        $error = "Nama guru wajib diisi!";
    } else {
        $nip_sql   = mysqli_real_escape_string($koneksi,$nip);
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama);$mapel_sql = mysqli_real_escape_string($koneksi,$mapel);

        $sets = [];
        if ($col_nip !== '') {
            $sets[] = "`$col_nip` = '$nip_sql'";
        }
        if ($col_nama !== '') {
            $sets[] = "`$col_nama` = '$nama_sql'";
        }
        if ($col_mapel !== '') {
            $sets[] = "`$col_mapel` = '$mapel_sql'";
        }

        if (count($sets) > 0 && $col_id !== '') {$sql_up = "UPDATE `$tabel_guru` SET " . implode(", ", $sets) . " WHERE `$col_id` = '$id_aman'";
            if (@mysqli_query($koneksi,$sql_up)) {
                header("Location: dataguru.php");
                exit;
            } else {
                $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
            }
        }
    }
}

require_once "layout_top.php";

$val_nip   = $col_nip !== '' ? ($data[$col_nip] ?? '') : ($data['nip'] ?? '');
$val_nama  =$col_nama !== '' ? ($data[$col_nama] ?? '') : ($data['nama'] ?? $data['nama_guru'] ?? '');
$val_mapel =$col_mapel !== '' ? ($data[$col_mapel] ?? '') : ($data['mapel'] ?? $data['mata_pelajaran'] ?? '');
?>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Edit Guru</h4>
  </div>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
  <div class="card-body">
    <?php if ($error !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="edit_guru.php?id=<?= urlencode((string)$id) ?>">
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">NIP</label>
        <input type="text" name="nip" class="form-control" value="<?= htmlspecialchars((string)$val_nip) ?>">
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Nama Guru <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars((string)$val_nama) ?>" required>
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Mata Pelajaran</label>
        <input type="text" name="mapel" class="form-control" value="<?= htmlspecialchars((string)$val_mapel) ?>">
      </div>

      <div class="d-flex align-items-center mt-2">
        <button type="submit" class="btn btn-success btn-sm mr-2">
          <i class="fas fa-save mr-1"></i> Update
        </button>
        <a href="dataguru.php" class="btn btn-secondary btn-sm">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php
require_once "layout_bottom.php";
ob_end_flush();
?>