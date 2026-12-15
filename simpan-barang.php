<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nomor       = $_POST['nomor'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah      = $_POST['jumlah'];
    $harga       = $_POST['harga'];
    $tanggal     = $_POST['tanggal'];

    $query = mysqli_query($koneksi, "INSERT INTO barang (nomor, nama_barang, jumlah, harga, tanggal) VALUES ('$nomor', '$nama_barang', '$jumlah', '$harga', '$tanggal')");

    if ($query) {
        header("location: index2.php");
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>