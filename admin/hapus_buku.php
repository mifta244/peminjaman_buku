<?php
include '../koneksi.php';

$id=$_GET['id'];

mysqli_query($koneksi,"DELETE FROM buku WHERE id='$id'");

echo "<script>alert('Berhasil hapus');location='buku.php';</script>";
?>