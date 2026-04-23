<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT * FROM transaksi WHERE id='$id'
"));

$today = date('Y-m-d');
$deadline = $data['tanggal_kembali'];

$denda = 0;
if($today > $deadline){
    $telat = (strtotime($today) - strtotime($deadline)) / (60*60*24);
    $denda = $telat * 1000;
}

mysqli_query($koneksi,"
UPDATE transaksi SET
status='kembali',
tanggal_kembali='$today',
denda='$denda'
WHERE id='$id'
");

// tambah stok
$detail = mysqli_query($koneksi,"
SELECT * FROM detail_transaksi WHERE transaksi_id='$id'
");

while($d=mysqli_fetch_assoc($detail)){
    mysqli_query($koneksi,"
    UPDATE buku SET stok = stok + ".$d['qty']." 
    WHERE id='".$d['buku_id']."'
    ");
}

header("Location: transaksi.php");