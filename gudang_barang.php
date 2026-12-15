<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

$sudah_login = isset($_SESSION['user_id']) || isset($_SESSION['username']) || isset($_SESSION['login']);
if (!$sudah_login) {
    header("Location: login.php");
    exit;
}

$nama_user = $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'Siti Anisa';
$pesan = '';
$tipe_pesan = 'ok';

@mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(120) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    lokasi VARCHAR(80) DEFAULT ''
)");

$kolom_barang = [];
$res_col = @mysqli_query($koneksi, "SHOW COLUMNS FROM barang");
if ($res_col) {
    while ($c = mysqli_fetch_assoc($res_col)) {
        $kolom_barang[] = $c['Field'];
    }
}
$col_nama   = in_array('nama_barang', $kolom_barang) ? 'nama_barang' : (in_array('nama', $kolom_barang) ? 'nama' : 'nama_barang');
$has_stok   = in_array('stok', $kolom_barang);
$has_harga  = in_array('harga', $kolom_barang);
$has_lokasi = in_array('lokasi', $kolom_barang);

if (isset($_POST['simpan_barang'])) {
    $nama   = mysqli_real_escape_string($koneksi, trim($_POST['nama_barang'] ?? ''));
    $stok   = (int)($_POST['stok'] ?? 0);
    $harga  = (float)($_POST['harga'] ?? 0);
    $lokasi = mysqli_real_escape_string($koneksi, trim($_POST['lokasi'] ?? ''));

    if ($nama !== '') {
        $fields = [$col_nama];
        $vals   = ["'$nama'"];
        if ($has_stok)   { $fields[] = 'stok';   $vals[] = $stok; }
        if ($has_harga)  { $fields[] = 'harga';  $vals[] = $harga; }
        if ($has_lokasi) { $fields[] = 'lokasi'; $vals[] = "'$lokasi'"; }

        $sql = "INSERT INTO barang (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $vals) . ")";
        if (mysqli_query($koneksi, $sql)) {
            header("Location: gudang_barang.php?status=sukses");
            exit;
        } else {
            $pesan = "Gagal menambah barang: " . mysqli_error($koneksi);
            $tipe_pesan = 'err';
        }
    }
}

if (isset($_POST['update_barang'])) {
    $id     = (int)($_POST['id'] ?? 0);
    $nama   = mysqli_real_escape_string($koneksi, trim($_POST['nama_barang'] ?? ''));
    $stok   = (int)($_POST['stok'] ?? 0);
    $harga  = (float)($_POST['harga'] ?? 0);
    $lokasi = mysqli_real_escape_string($koneksi, trim($_POST['lokasi'] ?? ''));

    if ($id > 0 && $nama !== '') {
        $sets = ["$col_nama='$nama'"];
        if ($has_stok)   $sets[] = "stok=$stok";
        if ($has_harga)  $sets[] = "harga=$harga";
        if ($has_lokasi) $sets[] = "lokasi='$lokasi'";

        $sql = "UPDATE barang SET " . implode(', ', $sets) . " WHERE id=$id";
        if (mysqli_query($koneksi, $sql)) {
            header("Location: gudang_barang.php?status=update");
            exit;
        } else {
            $pesan = "Gagal mengubah barang: " . mysqli_error($koneksi);
            $tipe_pesan = 'err';
        }
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id = $id_hapus");
    header("Location: gudang_barang.php?status=hapus");
    exit;
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'sukses') $pesan = "Data barang berhasil ditambahkan.";
    if ($_GET['status'] === 'update') $pesan = "Data barang berhasil diperbarui.";
    if ($_GET['status'] === 'hapus')  $pesan = "Data barang berhasil dihapus.";
}

$cari = trim($_GET['cari'] ?? '');
$cari_safe = mysqli_real_escape_string($koneksi, $cari);

if ($cari_safe !== '') {
    $where = ["$col_nama LIKE '%$cari_safe%'"];
    if ($has_lokasi) $where[] = "lokasi LIKE '%$cari_safe%'";
    $sql_barang = "SELECT * FROM barang WHERE " . implode(' OR ', $where) . " ORDER BY id ASC";
} else {
    $sql_barang = "SELECT * FROM barang ORDER BY id ASC";
}
$query_barang = mysqli_query($koneksi, $sql_barang);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gudang Barang</title>
  <style>
    * { box-sizing: border-box; font-family: Arial, sans-serif; }
    body { margin: 0; background: #fff5f8; color: #3b0a1e; }
    .topbar {
      background: #c2185b; color: #fff; padding: 12px 20px;
      display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
    }
    .topbar-links { display: flex; align-items: center; gap: 10px; }
    .topbar a { color: #fff; text-decoration: none; font-size: 13px; font-weight: bold; }
    .btn-logout {
      background: #880e4f; border: 1px solid rgba(255,255,255,0.45);
      padding: 6px 11px; border-radius: 5px;
    }
    .btn-logout:hover { background: #560027; }
    .container { max-width: 1050px; margin: 22px auto; padding: 0 16px; }
    .panel {
      background: #fff; border: 1px solid #f8bbd0; border-top: 4px solid #c2185b;
      border-radius: 8px; padding: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; margin-bottom: 14px; }
    .btn {
      border: none; border-radius: 5px; padding: 8px 13px; cursor: pointer;
      font-size: 13px; font-weight: bold; text-decoration: none; display: inline-block;
    }
    .btn-pink { background: #c2185b; color: #fff; }
    .btn-pink:hover { background: #880e4f; }
    .btn-edit { background: #2e7d32; color: #fff; padding: 5px 9px; font-size: 12px; }
    .btn-del { background: #c62828; color: #fff; padding: 5px 9px; font-size: 12px; }
    .btn-sec { background: #e0e0e0; color: #222; }
    .search-form { display: flex; gap: 6px; }
    .search-form input { padding: 7px 10px; border: 1px solid #f48fb1; border-radius: 5px; font-size: 13px; }
    table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    th, td { border: 1px solid #f8bbd0; padding: 9px 10px; text-align: left; }
    th { background: #fce4ec; color: #4a0e24; }
    tr:hover td { background: #fff9fb; }
    .notif { padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13.5px; }
    .notif-ok { background: #e8f5e9; color: #1b5e20; border: 1px solid #a5d6a7; }
    .notif-err { background: #ffebee; color: #b71c1c; border: 1px solid #ef9a9a; }
    .modal-bg {
      display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45);
      align-items: center; justify-content: center; z-index: 99;
    }
    .modal-bg.show { display: flex; }
    .modal-box {
      background: #fff; width: 100%; max-width: 420px; border-radius: 8px;
      overflow: hidden; box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }
    .modal-head {
      background: #f8bbd0; color: #4a0e24; padding: 12px 16px;
      display: flex; justify-content: space-between; align-items: center; font-weight: bold;
    }
    .modal-body { padding: 16px; }
    .form-group { margin-bottom: 12px; }
    .form-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; }
    .form-group input { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 13.5px; }
    .modal-foot { padding: 10px 16px; background: #fafafa; display: flex; justify-content: flex-end; gap: 8px; }
    .close-btn { background: none; border: none; font-size: 20px; cursor: pointer; color: #4a0e24; }
  </style>
</head>
<body>
  <div class="topbar">
    <div><strong>MANAJEMEN GUDANG BARANG</strong> &mdash; <?= htmlspecialchars((string)$nama_user); ?></div>
    <div class="topbar-links">
      <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </div>
  </div>

  <div class="container">
    <h2 style="margin:0 0 14px; color:#880e4f;">Data Gudang Barang</h2>

    <?php if ($pesan !== ''): ?>
      <div class="notif <?= $tipe_pesan === 'err' ? 'notif-err' : 'notif-ok'; ?>"><?= htmlspecialchars($pesan); ?></div>
    <?php endif; ?>

    <div class="panel">
      <div class="toolbar">
        <button type="button" class="btn btn-pink" onclick="bukaTambah()">+ Tambah Barang</button>
        <form method="GET" action="gudang_barang.php" class="search-form">
          <input type="text" name="cari" placeholder="Cari nama / lokasi barang..." value="<?= htmlspecialchars($cari); ?>">
          <button type="submit" class="btn btn-pink">Cari</button>
          <?php if ($cari !== ''): ?>
            <a href="gudang_barang.php" class="btn btn-sec">Reset</a>
          <?php endif; ?>
        </form>
      </div>

      <table>
        <thead>
          <tr>
            <th width="50">No</th>
            <th>Nama Barang</th>
            <th width="90">Stok</th>
            <th width="140">Harga</th>
            <th>Lokasi</th>
            <th width="140" style="text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if ($query_barang && mysqli_num_rows($query_barang) > 0):
            while ($row = mysqli_fetch_assoc($query_barang)):
              $nama_tampil   = $row[$col_nama] ?? $row['nama_barang'] ?? $row['nama'] ?? '-';
              $stok_tampil   = (int)($row['stok'] ?? 0);
              $harga_tampil  = (float)($row['harga'] ?? 0);
              $lokasi_tampil = $row['lokasi'] ?? '-';
          ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= htmlspecialchars((string)$nama_tampil); ?></td>
              <td><?= $stok_tampil; ?></td>
              <td>Rp <?= number_format($harga_tampil, 0, ',', '.'); ?></td>
              <td><?= htmlspecialchars((string)$lokasi_tampil); ?></td>
              <td style="text-align:center;">
                <?php if (isset($row['id'])): ?>
                  <button type="button" class="btn btn-edit"
                    data-id="<?= (int)$row['id']; ?>"
                    data-nama="<?= htmlspecialchars((string)$nama_tampil, ENT_QUOTES); ?>"
                    data-stok="<?= $stok_tampil; ?>"
                    data-harga="<?= $harga_tampil; ?>"
                    data-lokasi="<?= htmlspecialchars((string)($row['lokasi'] ?? ''), ENT_QUOTES); ?>"
                    onclick="bukaEdit(this)">Edit</button>
                  <a href="gudang_barang.php?hapus=<?= (int)$row['id']; ?>" class="btn btn-del" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; else: ?>
            <tr><td colspan="6" style="text-align:center; color:#777; padding:18px;">Belum ada data barang.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal-bg" id="modalTambah">
    <div class="modal-box">
      <div class="modal-head">
        <span>+ Tambah Barang</span>
        <button type="button" class="close-btn" onclick="tutupModal('modalTambah')">&times;</button>
      </div>
      <form method="POST" action="gudang_barang.php">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" required>
          </div>
          <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="0" min="0">
          </div>
          <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" value="0" min="0">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label>Lokasi Rak / Gudang</label>
            <input type="text" name="lokasi">
          </div>
        </div>
        <div class="modal-foot">
          <button type="button" class="btn btn-sec" onclick="tutupModal('modalTambah')">Batal</button>
          <button type="submit" name="simpan_barang" class="btn btn-pink">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal-bg" id="modalEdit">
    <div class="modal-box">
      <div class="modal-head">
        <span>Edit Barang</span>
        <button type="button" class="close-btn" onclick="tutupModal('modalEdit')">&times;</button>
      </div>
      <form method="POST" action="gudang_barang.php">
        <input type="hidden" name="id" id="edit-id">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" id="edit-nama" required>
          </div>
          <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" id="edit-stok" min="0">
          </div>
          <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" id="edit-harga" min="0">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label>Lokasi Rak / Gudang</label>
            <input type="text" name="lokasi" id="edit-lokasi">
          </div>
        </div>
        <div class="modal-foot">
          <button type="button" class="btn btn-sec" onclick="tutupModal('modalEdit')">Batal</button>
          <button type="submit" name="update_barang" class="btn btn-pink">Update</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function bukaTambah() {
      document.getElementById('modalTambah').classList.add('show');
    }
    function bukaEdit(btn) {
      document.getElementById('edit-id').value = btn.getAttribute('data-id');
      document.getElementById('edit-nama').value = btn.getAttribute('data-nama');
      document.getElementById('edit-stok').value = btn.getAttribute('data-stok');
      document.getElementById('edit-harga').value = btn.getAttribute('data-harga');
      document.getElementById('edit-lokasi').value = btn.getAttribute('data-lokasi');
      document.getElementById('modalEdit').classList.add('show');
    }
    function tutupModal(id) {
      document.getElementById(id).classList.remove('show');
    }
  </script>
</body>
</html>