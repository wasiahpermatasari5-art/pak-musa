<?php
include 'koneksi.php';

if(isset($_POST['simpan'])) {
    $nis        = $_POST['nis'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas      = $_POST['kelas'];
    $jurusan    = $_POST['jurusan'];

    $query = mysqli_query($koneksi, "INSERT INTO siswa (nis, nama_siswa, kelas, jurusan) VALUES ('$nis', '$nama_siswa', '$kelas', '$jurusan')");

    if($query) {
        header("location: datasiswa.php");
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>