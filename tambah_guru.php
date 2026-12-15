<?php
ob_start();
$page_title = "Tambah Guru | SMK Pembangunan";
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

$tabel_guru = "guru";
$kolom = [];
$info_kolom = [];

if (isset($koneksi) && $koneksi) {
    $cek1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'guru'");
    $cek2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_guru'");
    if ($cek1 && mysqli_num_rows($cek1) > 0) {
        $tabel_guru = "guru";
    } elseif ($cek2 && mysqli_num_rows($cek2) > 0) {
        $tabel_guru = "data_guru";
    }
    $res_kol = @mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_guru`");
    if ($res_kol) {
        while ($c = mysqli_fetch_assoc($res_kol)) {
            $kolom[] = $c['Field'];
            $info_kolom[$c['Field']] = $c;
        }
    }
}

$col_nip   = in_array('nip', $kolom, true) ? 'nip' : '';
$col_nama  = in_array('nama', $kolom, true) ? 'nama' : (in_array('nama_guru', $kolom, true) ? 'nama_guru' : '');
$col_mapel = in_array('mapel', $kolom, true) ? 'mapel' : (in_array('mata_pelajaran', $kolom, true) ? 'mata_pelajaran' : '');

$error = "";
$nip_input = "";
$nama_input = "";
$mapel_input = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nip_input   = trim($_POST['nip'] ?? '');
    $nama_input  = trim($_POST['nama'] ?? '');
    $mapel_input = trim($_POST['mapel'] ?? '');

    if ($nama_input === "") {
        $error = "Nama guru wajib diisi!";
    } elseif (!isset($koneksi) || !$koneksi) {
        $error = "Koneksi database gagal!";
    } else {
        $nip_sql   = mysqli_real_escape_string($koneksi, $nip_input);
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama_input);
        $mapel_sql = mysqli_real_escape_string($koneksi, $mapel_input);

        $fields = [];
        $vals   = [];

        // Jika kolom ID tidak AUTO_INCREMENT dan wajib diisi, buatkan ID otomatis
        foreach ($info_kolom as $fname => $finfo) {
            if (stripos($finfo['Extra'] ?? '', 'auto_increment') === false
                && ($finfo['Null'] ?? 'YES') === 'NO'
                && ($finfo['Default'] ?? null) === null
                && !in_array($fname, [$col_nip, $col_nama, $col_mapel], true)
            ) {
                $q_max = @mysqli_query($koneksi, "SELECT COALESCE(MAX(`$fname`), 0) + 1 AS next_id FROM `$tabel_guru`");
                $r_max = $q_max ? mysqli_fetch_assoc($q_max) : null;
                $next_id = (int)($r_max['next_id'] ?? 1);
                $fields[] = "`$fname`";
                $vals[]   = (stripos($finfo['Type'] ?? '', 'int') !== false) ? "$next_id" : "'$next_id'";
            }
        }

        if ($col_nip !== '') {
            $fields[] = "`$col_nip`";
            $vals[]   = "'$nip_sql'";
        }
        if ($col_nama !== '') {
            $fields[] = "`$col_nama`";
            $vals[]   = "'$nama_sql'";
        }
        if ($col_mapel !== '') {
            $fields[] = "`$col_mapel`";
            $vals[]   = "'$mapel_sql'";
        }

        if (count($fields) > 0) {
            $sql = "INSERT INTO `$tabel_guru` (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $vals) . ")";
            if (@mysqli_query($koneksi, $sql)) {
                header("Location: dataguru.php");
                exit;
            } else {
                $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
            }
        } else {
            $error = "Kolom pada tabel `$tabel_guru` tidak ditemukan.";
        }
    }
}

require_once "layout_top.php";
?>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Tambah Guru</h4>
  </div>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
  <div class="card-body">
    <?php if ($error !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="tambah_guru.php">
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">NIP</label>
        <input type="text" name="nip" class="form-control" placeholder="Contoh: 198501012010011001" value="<?= htmlspecialchars($nip_input) ?>">
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Nama Guru <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama guru" value="<?= htmlspecialchars($nama_input) ?>" required>
      </div>
      <div class="form-group mb-3">
        <label class="d-block font-weight-bold">Mata Pelajaran</label>
        <input type="text" name="mapel" class="form-control" placeholder="Contoh: Pemrograman Web" value="<?= htmlspecialchars($mapel_input) ?>">
      </div>

      <div class="d-flex align-items-center mt-2">
        <button type="submit" class="btn btn-pink btn-sm mr-2">
          <i class="fas fa-save mr-1"></i> Simpan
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