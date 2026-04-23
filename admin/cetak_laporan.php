<?php
include '../koneksi.php';

$filter = $_GET['filter'] ?? 'harian';
$bulanFilter = $_GET['bulan'] ?? '';

$bulanIndo = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
    '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
    '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Cetak Laporan</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>

/* 🔥 BACKGROUND */
body {
    background:#f4f6f9;
    font-family: Arial;
}

/* 🔥 KERTAS */
.print-area {
    width: 800px;
    margin: 30px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}

/* JUDUL */
h3 {
    text-align:center;
    margin-bottom:20px;
}

/* TABEL */
table {
    width:100%;
    border-collapse:collapse;
}

table, th, td {
    border:1px solid black;
}

th {
    background:#1e2a38;
    color:white;
}

th, td {
    padding:8px;
    text-align:center;
}

/* PRINT MODE */
@media print {
    body {
        background: white;
    }

    .no-print {
        display:none;
    }

    .print-area {
        width: 100%;
        margin: 0;
        border-radius: 0;
        padding: 0;
    }
}
</style>
</head>

<body>

<div class="no-print text-center mt-3">
    <button onclick="window.print()" class="btn btn-success">
        Cetak Sekarang
    </button>
</div>

<div class="print-area">

<h3>
LAPORAN TRANSAKSI 
<?= $filter=='bulanan'?'PER BULAN':'PER HARI' ?>
</h3>

<table>
<tr>
<th><?= $filter=='bulanan'?'Bulan':'Tanggal' ?></th>
<th>Jumlah</th>
<th>Total Denda</th>
</tr>

<?php

if($filter == 'bulanan'){

    if($bulanFilter){
        $query = mysqli_query($koneksi,"
        SELECT DATE_FORMAT(tanggal_pinjam, '%m-%Y') as periode,
        COUNT(*) as jumlah,
        SUM(denda) as total_denda
        FROM transaksi
        WHERE DATE_FORMAT(tanggal_pinjam, '%Y-%m') = '$bulanFilter'
        GROUP BY periode
        ");
    } else {
        $query = mysqli_query($koneksi,"
        SELECT DATE_FORMAT(tanggal_pinjam, '%m-%Y') as periode,
        COUNT(*) as jumlah,
        SUM(denda) as total_denda
        FROM transaksi
        GROUP BY periode
        ");
    }

    while($d=mysqli_fetch_assoc($query)){
        $exp = explode('-', $d['periode']);
        $nama = $bulanIndo[$exp[0]]." ".$exp[1];
?>

<tr>
<td><?= $nama ?></td>
<td><?= $d['jumlah'] ?></td>
<td>Rp <?= number_format($d['total_denda']) ?></td>
</tr>

<?php } } else {

    if($bulanFilter){
        $query = mysqli_query($koneksi,"
        SELECT tanggal_pinjam as periode,
        COUNT(*) as jumlah,
        SUM(denda) as total_denda
        FROM transaksi
        WHERE DATE_FORMAT(tanggal_pinjam, '%Y-%m') = '$bulanFilter'
        GROUP BY tanggal_pinjam
        ");
    } else {
        $query = mysqli_query($koneksi,"
        SELECT tanggal_pinjam as periode,
        COUNT(*) as jumlah,
        SUM(denda) as total_denda
        FROM transaksi
        GROUP BY tanggal_pinjam
        ");
    }

    while($d=mysqli_fetch_assoc($query)){
?>

<tr>
<td><?= date('d-m-Y', strtotime($d['periode'])) ?></td>
<td><?= $d['jumlah'] ?></td>
<td>Rp <?= number_format($d['total_denda']) ?></td>
</tr>

<?php } } ?>

</table>

<br><br>


</div>

</body>
</html>