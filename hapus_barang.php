<?php
$sesi_lokal = __DIR__ . '/tmp_session';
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

require_once "koneksi.php";

$id = $_GET['id'] ?? '';
if ($id !== '' && isset($koneksi) && $koneksi) {
    $tabel_barang = "data_barang";
    $cek1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_barang'");
    $cek2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'barang'");
    if ($cek1 && mysqli_num_rows($cek1) > 0) {
        $tabel_barang = "data_barang";
    } elseif ($cek2 && mysqli_num_rows($cek2) > 0) {
        $tabel_barang = "barang";
    }

    $kolom = [];
    $res_kol = @mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_barang`");
    if ($res_kol) {
        while ($c = mysqli_fetch_assoc($res_kol)) {
            $kolom[] = $c['Field'];
        }
    }
    $col_id  = in_array('id', $kolom) ? 'id' : (in_array('id_barang', $kolom) ? 'id_barang' : 'id');
    $id_aman = mysqli_real_escape_string($koneksi, $id);

    @mysqli_query($koneksi, "DELETE FROM `$tabel_barang` WHERE `$col_id` = '$id_aman'");
}

header("Location: databarang.php");
exit;