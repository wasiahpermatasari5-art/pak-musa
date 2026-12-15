<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
    $id          = $_POST['id'];
    $nomor       = $_POST['nomor'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah      = $_POST['jumlah'];
    $harga       = $_POST['harga'];
    $tanggal     = $_POST['tanggal'];

    $query = mysqli_query($koneksi, "UPDATE barang SET nomor='$nomor', nama_barang='$nama_barang', jumlah='$jumlah', harga='$harga', tanggal='$tanggal' WHERE id='$id'");

    $query = mysqli_query($koneksi, "UPDATE barang SET nomor='$nomor', nama_barang='$nama_barang', jumlah='$jumlah', harga='$harga', tanggal='$tanggal' WHERE id='$id'");

    if ($query) {
        header("location: index2.php");
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>