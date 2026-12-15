<?php
ob_start();
$page_title = "Tambah Siswa | SMK Pembangunan";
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

$tabel_siswa = "siswa";
$kolom = [];
$info_kolom = [];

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
            $info_kolom[$c['Field']] = $c;
        }
    }
}

$col_nis   = in_array('nis', $kolom, true) ? 'nis' : '';
$col_nama  = in_array('nama', $kolom, true) ? 'nama' : (in_array('nama_siswa', $kolom, true) ? 'nama_siswa' : '');
$col_kelas = in_array('kelas', $kolom, true) ? 'kelas' : '';

$error = "";
$nis_input = "";
$nama_input = "";
$kelas_input = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nis_input   = trim($_POST['nis'] ?? '');
    $nama_input  = trim($_POST['nama'] ?? '');
    $kelas_input = trim($_POST['kelas'] ?? '');

    if ($nama_input === "") {
        $error = "Nama siswa wajib diisi!";
    } elseif (!isset($koneksi) || !$koneksi) {
        $error = "Koneksi database gagal!";
    } else {
        $nis_sql   = mysqli_real_escape_string($koneksi, $nis_input);
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama_input);
        $kelas_sql = mysqli_real_escape_string($koneksi, $kelas_input);

        $fields = [];
        $vals   = [];

        foreach ($info_kolom as $fname => $finfo) {
            if (stripos($finfo['Extra'] ?? '', 'auto_increment') === false
                && ($finfo['Null'] ?? 'YES') === 'NO'
                && ($finfo['Default'] ?? null) === null
                && !in_array($fname, [$col_nis, $col_nama, $col_kelas], true)
            ) {
                $q_max = @mysqli_query($koneksi, "SELECT COALESCE(MAX(`$fname`), 0) + 1 AS next_id FROM `$tabel_siswa`");
                $r_max = $q_max ? mysqli_fetch_assoc($q_max) : null;
                $next_id = (int)($r_max['next_id'] ?? 1);
                $fields[] = "`$fname`";
                $vals[]   = (stripos($finfo['Type'] ?? '', 'int') !== false) ? "$next_id" : "'$next_id'";
            }
        }

        if ($col_nis !== '') {
            $fields[] = "`$col_nis`";
            $vals[]   = "'$nis_sql'";
        }
        if ($col_nama !== '') {
            $fields[] = "`$col_nama`";
            $vals[]   = "'$nama_sql'";
        }
        if ($col_kelas !== '') {
            $fields[] = "`$col_kelas`";
            $vals[]   = "'$kelas_sql'";
        }

        if (count($fields) > 0) {
            $sql = "INSERT INTO `$tabel_siswa` (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $vals) . ")";
            if (@mysqli_query($koneksi, $sql)) {
                header("Location: datasiswa.php");
                exit;
            } else {
                $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
            }
        } else {
            $error = "Kolom pada tabel `$tabel_siswa` tidak ditemukan.";
        }
    }
}

require_once "layout_top.php";
?>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Tambah Siswa</h4>
  </div>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
  <div class="card-body">
    <?php if ($error !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="tambah_siswa.php">
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">NIS</label>
        <input type="text" name="nis" class="form-control" placeholder="Contoh: 2526001" value="<?= htmlspecialchars($nis_input) ?>">
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Nama Siswa <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama siswa" value="<?= htmlspecialchars($nama_input) ?>" required>
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Kelas</label>
        <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI PPLG 1" value="<?= htmlspecialchars($kelas_input) ?>">
      </div>

      <div class="d-flex align-items-center mt-2">
        <button type="submit" class="btn btn-pink btn-sm mr-2">
          <i class="fas fa-save mr-1"></i> Simpan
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