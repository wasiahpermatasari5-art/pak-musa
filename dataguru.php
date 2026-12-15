<?php
$page_title = "Data Guru | SMK Pembangunan";
require_once "koneksi.php";
require_once "layout_top.php";

$tabel_guru = "guru";
$kolom = [];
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
        }
    }
}

$col_id = '';
foreach (['id', 'id_guru', 'nip'] as $k) {
    if (in_array($k, $kolom, true)) {
        $col_id = $k;
        break;
    }
}
if ($col_id === '' && count($kolom) > 0) {
    $col_id = $kolom[0];
}

$col_nip   = in_array('nip', $kolom, true) ? 'nip' : '';
$col_nama  = in_array('nama', $kolom, true) ? 'nama' : (in_array('nama_guru', $kolom, true) ? 'nama_guru' : '');
$col_mapel = in_array('mapel', $kolom, true) ? 'mapel' : (in_array('mata_pelajaran', $kolom, true) ? 'mata_pelajaran' : '');

$cari = trim($_GET['cari'] ?? '');
$rows = [];
$error_cari = "";

if (isset($koneksi) && $koneksi) {
    $sql = "SELECT * FROM `$tabel_guru`";
    if ($cari !== '') {
        $cari_aman = mysqli_real_escape_string($koneksi, $cari);
        $kondisi = [];
        foreach ([$col_nip, $col_nama, $col_mapel] as $col) {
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
    <h4 class="m-0 font-weight-bold text-dark">Data Guru</h4>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php if ($error_cari !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error_cari) ?></div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <a href="tambah_guru.php" class="btn btn-bw btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Guru
      </a>

      <form method="GET" action="dataguru.php" class="form-inline">
        <div class="input-group input-group-sm">
          <input type="text" name="cari" class="form-control" placeholder="Cari guru..." value="<?= htmlspecialchars($cari) ?>">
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
            <th style="width: 140px;">NIP</th>
            <th>Nama Guru</th>
            <th>Mata Pelajaran</th>
            <th style="width: 140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($rows) > 0): ?>
            <?php $no = 1; foreach ($rows as $row): ?>
              <?php
                $id_val    = ($col_id !== '' && isset($row[$col_id])) ? $row[$col_id] : ($row['id'] ?? $row['id_guru'] ?? 0);
                $nip_val   = $col_nip !== '' ? ($row[$col_nip] ?? '-') : ($row['nip'] ?? '-');
                $nama_val  = $col_nama !== '' ? ($row[$col_nama] ?? '-') : ($row['nama'] ?? $row['nama_guru'] ?? '-');
                $mapel_val = $col_mapel !== '' ? ($row[$col_mapel] ?? '-') : ($row['mapel'] ?? $row['mata_pelajaran'] ?? '-');
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars((string)$nip_val) ?></td>
                <td><?= htmlspecialchars((string)$nama_val) ?></td>
                <td><?= htmlspecialchars((string)$mapel_val) ?></td>
                <td>
                  <div class="aksi-group">
                    <a href="edit_guru.php?id=<?= urlencode((string)$id_val) ?>" class="btn btn-dark btn-sm">
                      <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="hapus_guru.php?id=<?= urlencode((string)$id_val) ?>" class="btn btn-outline-dark btn-sm" onclick="return confirm('Hapus data guru ini?')">
                      <i class="fas fa-trash"></i> Hapus
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada data guru.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once "layout_bottom.php"; ?>