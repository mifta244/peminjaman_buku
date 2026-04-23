<?php
include '../koneksi.php';

$id = $_GET['id'];

// ambil data transaksi
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT * FROM transaksi WHERE id='$id'
"));

$tgl_kembali = date('Y-m-d');

$deadline = strtotime($data['tanggal_kembali']);
$today = strtotime($tgl_kembali);

// hitung telat
$telat = ($today - $deadline) / (60*60*24);
$telat = $telat > 0 ? floor($telat) : 0;

// 🔥 DENDA 10.000 / HARI
$denda_per_hari = 10000;

$denda = $telat * $denda_per_hari;

// UPDATE TRANSAKSI
mysqli_query($koneksi,"
UPDATE transaksi SET
status='kembali',
tanggal_kembali='$tgl_kembali',
denda='$denda'
WHERE id='$id'
");

// TAMBAH STOK
mysqli_query($koneksi,"
UPDATE buku SET stok = stok + 1
WHERE id = '".$data['buku_id']."'
");

header("Location: riwayat.php");
?>