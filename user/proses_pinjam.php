<?php
session_start();
include '../koneksi.php';

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");


if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}


if (!isset($_GET['id']) || !isset($_GET['durasi'])) {
    header("Location: pinjam.php");
    exit;
}

$user_id = $_SESSION['id'];
$buku_id = $_GET['id'];
$durasi = (int) $_GET['durasi']; // amankan jadi integer

$tanggal_pinjam = date('Y-m-d');


$tanggal_kembali = date('Y-m-d', strtotime("+$durasi days"));

//cek stok
$cek = mysqli_query($koneksi, "SELECT * FROM buku WHERE id='$buku_id'");
$buku = mysqli_fetch_assoc($cek);

if (!$buku || $buku['stok'] <= 0) {
    echo "<script>alert('Stok habis!'); window.location='pinjam.php';</script>";
    exit;
}

//  simpan transaksi
mysqli_query($koneksi, "
INSERT INTO transaksi (user_id, tanggal_pinjam, tanggal_kembali, status) 
VALUES ('$user_id','$tanggal_pinjam','$tanggal_kembali','dipinjam')
");

//  ambil id transaksi
$transaksi_id = mysqli_insert_id($koneksi);

//  simpan detail
mysqli_query($koneksi, "
INSERT INTO detail_transaksi (transaksi_id, buku_id, qty) 
VALUES ('$transaksi_id','$buku_id',1)
");

//  kurangi stok
mysqli_query($koneksi, "
UPDATE buku SET stok = stok - 1 WHERE id='$buku_id'
");

//  simpan laporan (opsional, kalau tabel ada)
mysqli_query($koneksi, "
INSERT INTO laporan (user_id, buku_id, tanggal_pinjam, tanggal_kembali, status) 
VALUES ('$user_id','$buku_id','$tanggal_pinjam','$tanggal_kembali','dipinjam')
");

//  redirect + kirim notifikasi
header("Location: riwayat.php?success=1&durasi=$durasi");
exit;
?>