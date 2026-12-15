<?php
$page_title = "Data Barang | SMK Pembangunan";
require_once "koneksi.php";
require_once "layout_top.php";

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

$col_id = '';
foreach (['id', 'id_barang'] as $k) {
    if (in_array($k, $kolom, true)) {
        $col_id = $k;
        break;
    }
}
if ($col_id === '' && count($kolom) > 0) {
    $col_id = $kolom[0];
}

$col_nama  = in_array('nama_barang', $kolom, true) ? 'nama_barang' : (in_array('nama', $kolom, true) ? 'nama' : '');
$col_stok  = in_array('stok', $kolom, true) ? 'stok' : (in_array('jumlah', $kolom, true) ? 'jumlah' : '');
$col_harga = in_array('harga', $kolom, true) ? 'harga' : '';

$cari = trim($_GET['cari'] ?? '');
$rows = [];
$error_cari = "";

if (isset($koneksi) && $koneksi) {
    $sql = "SELECT * FROM `$tabel_barang`";
    if ($cari !== '') {
        $cari_aman = mysqli_real_escape_string($koneksi, $cari);
        $kondisi = [];
        if ($col_nama !== '') {
            $kondisi[] = "`$col_nama` LIKE '%$cari_aman%'";
        }
        if ($col_stok !== '') {
            $kondisi[] = "CAST(`$col_stok` AS CHAR) LIKE '%$cari_aman%'";
        }
        if ($col_harga !== '') {
            $kondisi[] = "CAST(`$col_harga` AS CHAR) LIKE '%$cari_aman%'";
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
    <h4 class="m-0 font-weight-bold text-dark">Data Barang</h4>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php if ($error_cari !== ""): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error_cari) ?></div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <a href="tambah_barang.php" class="btn btn-bw btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Barang
      </a>

      <form method="GET" action="databarang.php" class="form-inline">
        <div class="input-group input-group-sm">
          <input type="text" name="cari" class="form-control" placeholder="Cari barang..." value="<?= htmlspecialchars($cari) ?>">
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
            <th>Nama Barang</th>
            <th style="width: 90px;">Stok</th>
            <th style="width: 140px;">Harga</th>
            <th style="width: 140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($rows) > 0): ?>
            <?php $no = 1; foreach ($rows as $row): ?>
              <?php
                $id_val    = ($col_id !== '' && isset($row[$col_id])) ? $row[$col_id] : ($row['id'] ?? $row['id_barang'] ?? 0);
                $nama_val  = $col_nama !== '' ? ($row[$col_nama] ?? '-') : ($row['nama_barang'] ?? $row['nama'] ?? '-');
                $stok_val  = $col_stok !== '' ? ($row[$col_stok] ?? 0) : ($row['stok'] ?? $row['jumlah'] ?? 0);
                $harga_val = $col_harga !== '' ? ($row[$col_harga] ?? 0) : ($row['harga'] ?? 0);
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars((string)$nama_val) ?></td>
                <td><?= (int)$stok_val ?></td>
                <td>Rp <?= number_format((float)$harga_val, 0, ',', '.') ?></td>
                <td>
                  <div class="aksi-group">
                    <a href="edit_barang.php?id=<?= urlencode((string)$id_val) ?>" class="btn btn-dark btn-sm">
                      <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="hapus_barang.php?id=<?= urlencode((string)$id_val) ?>" class="btn btn-outline-dark btn-sm" onclick="return confirm('Hapus data barang ini?')">
                      <i class="fas fa-trash"></i> Hapus
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada data barang.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once "layout_bottom.php"; ?>