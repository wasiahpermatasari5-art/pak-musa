<?php
$page_title = "Data Siswa | SMK Pembangunan";
require_once "koneksi.php";
require_once "layout_top.php";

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

$cari = trim($_GET['cari'] ?? '');
$rows = [];
$error_cari = "";

if (isset($koneksi) && $koneksi) {
    $sql = "SELECT * FROM `$tabel_siswa`";
    if ($cari !== '') {
        $cari_aman = mysqli_real_escape_string($koneksi, $cari);
        $kondisi = [];
        foreach ([$col_nis, $col_nama, $col_kelas] as $col) {
            if ($col !== '') {
                $kondisi[] = "`$col` LIKE '%$cari_aman%'";
            }
        }
        if (count($kondisi) > 0) {
            $sql .= " WHERE " . implode(" OR ", $kondisi);
        }
    }
    $query = @mysqli_query($koneksi, $sql);
    if ($query) {
        while ($r = mysqli_fetch_assoc($query)) {
            $rows[] = $r;
        }
    } else {
        $error_cari = mysqli_error($koneksi);
    }
}
?>

<div class="row mb-3 align-items-center">
  <div class="col-sm-6">
    <h4 class="m-0 font-weight-bold text-dark">Data Siswa</h4>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php if ($error_cari !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error_cari) ?></div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <a href="tambah_siswa.php" class="btn btn-bw btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Siswa
      </a>

      <form method="GET" action="datasiswa.php" class="form-inline">
        <div class="input-group input-group-sm">
          <input type="text" name="cari" class="form-control" placeholder="Cari siswa..." value="<?= htmlspecialchars($cari) ?>">
          <div class="input-group-append">
            <button type="submit" class="btn btn-outline-dark">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover mb-0">
        <thead>
          <tr>
            <th style="width: 55px;">No</th>
            <th style="width: 130px;">NIS</th>
            <th>Nama Siswa</th>
            <th style="width: 140px;">Kelas</th>
            <th style="width: 140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($rows) > 0): ?>
            <?php $no = 1; foreach ($rows as $row): ?>
              <?php
                $id_val    = ($col_id !== '' && isset($row[$col_id])) ? $row[$col_id] : ($row['id'] ?? $row['id_siswa'] ?? 0);
                $nis_val   = $col_nis !== '' ? ($row[$col_nis] ?? '-') : ($row['nis'] ?? '-');
                $nama_val  = $col_nama !== '' ? ($row[$col_nama] ?? '-') : ($row['nama'] ?? $row['nama_siswa'] ?? '-');
                $kelas_val = $col_kelas !== '' ? ($row[$col_kelas] ?? '-') : ($row['kelas'] ?? '-');
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars((string)$nis_val) ?></td>
                <td><?= htmlspecialchars((string)$nama_val) ?></td>
                <td><?= htmlspecialchars((string)$kelas_val) ?></td>
                <td>
                  <div class="aksi-group">
                    <a href="edit_siswa.php?id=<?= urlencode((string)$id_val) ?>" class="btn btn-dark btn-sm">
                      <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="hapus_siswa.php?id=<?= urlencode((string)$id_val) ?>" class="btn btn-outline-dark btn-sm" onclick="return confirm('Hapus data siswa ini?')">
                      <i class="fas fa-trash"></i> Hapus
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada data siswa.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once "layout_bottom.php"; ?>