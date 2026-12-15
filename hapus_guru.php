<?php
ob_start();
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

require_once "koneksi.php";

$id = trim($_GET['id'] ?? '');
if ($id !== '' && isset($koneksi) && $koneksi) {
    $tabel_guru = "guru";
    $cek1 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'guru'");
    $cek2 = @mysqli_query($koneksi, "SHOW TABLES LIKE 'data_guru'");
    if ($cek1 && mysqli_num_rows($cek1) > 0) {
        $tabel_guru = "guru";
    } elseif ($cek2 && mysqli_num_rows($cek2) > 0) {
        $tabel_guru = "data_guru";
    }

    $kolom = [];
    $res_kol = @mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_guru`");
    if ($res_kol) {
        while ($c = mysqli_fetch_assoc($res_kol)) {
            $kolom[] = $c['Field'];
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

    if ($col_id !== '') {
        $id_aman = mysqli_real_escape_string($koneksi, $id);
        $ok = @mysqli_query($koneksi, "DELETE FROM `$tabel_guru` WHERE `$col_id` = '$id_aman'");
        if (!$ok) {
            echo "Gagal menghapus data guru: " . htmlspecialchars(mysqli_error($koneksi));
            echo '<br><a href="dataguru.php">Kembali ke Data Guru</a>';
            ob_end_flush();
            exit;
        }
    }
}

header("Location: dataguru.php");
ob_end_flush();
exit;