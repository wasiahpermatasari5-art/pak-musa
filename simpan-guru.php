<?php
include 'koneksi.php';

if(isset($_POST['simpan'])) {
    $nip       = $_POST['nip'];
    $nama_guru = $_POST['nama_guru'];
    $mapel     = $_POST['mapel'];

    $query = mysqli_query($koneksi, "INSERT INTO guru (nip, nama_guru, mapel) VALUES ('$nip', '$nama_guru', '$mapel')");

    if($query) {
        header("location: dataguru.php");
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>