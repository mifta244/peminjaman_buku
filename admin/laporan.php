<?php 
session_start();
include '../koneksi.php';

// 🔐 PROTEKSI
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$filter = $_GET['filter'] ?? 'harian';
$bulanFilter = $_GET['bulan'] ?? '';

// BULAN INDONESIA
$bulanIndo = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
    '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
    '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan</title>
<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
:root {
    --navy:#1e2a38;
    --navy2:#2c3e50;
    --gold:#f1c40f;
}

body { background:#f4f6f9; }

.navbar-custom {
    background: linear-gradient(135deg, var(--navy), var(--navy2));
}
.navbar-brand {
    color:var(--gold) !important;
    font-weight:bold;
}

.card {
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.btn-custom {
    background: var(--gold);
    color:var(--navy);
    font-weight:bold;
}
</style>
</head>

<body>

<nav class="navbar navbar-custom px-3">
    <span class="navbar-brand">Laporan</span>
</nav>

<div class="container mt-4">

<!-- TOMBOL -->
<div class="mb-3">
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>

    <a href="cetak_laporan.php?filter=<?= $filter ?>&bulan=<?= $bulanFilter ?>" 
       class="btn btn-success">
        Cetak Laporan
    </a>
</div>

<!-- FILTER -->
<form method="GET" class="mb-4">

<select name="filter" class="form-control w-25 d-inline">
    <option value="harian" <?= $filter=='harian'?'selected':'' ?>>Harian</option>
    <option value="bulanan" <?= $filter=='bulanan'?'selected':'' ?>>Bulanan</option>
</select>

<input type="month" name="bulan" 
value="<?= $bulanFilter ?>" 
class="form-control w-25 d-inline">

<button class="btn btn-custom">Tampilkan</button>

</form>

<?php
$total = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as total FROM transaksi"));
$buku = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT SUM(qty) as total FROM detail_transaksi"));
$denda = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT SUM(denda) as total FROM transaksi"));
?>

<!-- STATISTIK -->
<div class="row mb-4">

<div class="col-md-4">
<div class="card p-3 text-center">
<h5>Total Transaksi</h5>
<h3><?= $total['total'] ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h5>Total Buku</h5>
<h3><?= $buku['total'] ?? 0 ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h5>Total Denda</h5>
<h3>Rp <?= number_format($denda['total']) ?></h3>
</div>
</div>

</div>

<?php
// 🔥 QUERY DINAMIS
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
        ORDER BY periode DESC
        ");
    }

}else{

    if($bulanFilter){
        $query = mysqli_query($koneksi,"
        SELECT tanggal_pinjam as periode,
        COUNT(*) as jumlah,
        SUM(denda) as total_denda
        FROM transaksi
        WHERE DATE_FORMAT(tanggal_pinjam, '%Y-%m') = '$bulanFilter'
        GROUP BY tanggal_pinjam
        ORDER BY tanggal_pinjam DESC
        ");
    } else {
        $query = mysqli_query($koneksi,"
        SELECT tanggal_pinjam as periode,
        COUNT(*) as jumlah,
        SUM(denda) as total_denda
        FROM transaksi
        GROUP BY tanggal_pinjam
        ORDER BY tanggal_pinjam DESC
        ");
    }
}
?>

<!-- TABEL -->
<div class="card p-3">
<h5>Rekap <?= $filter=='bulanan'?'Per Bulan':'Per Hari' ?></h5>

<table class="table table-bordered mt-3">
<tr>
<th><?= $filter=='bulanan'?'Bulan':'Tanggal' ?></th>
<th>Jumlah</th>
<th>Total Denda</th>
</tr>

<?php while($d=mysqli_fetch_assoc($query)){ ?>
<tr>

<td>
<?php 
if($filter == 'bulanan'){
    $exp = explode('-', $d['periode']);
    echo $bulanIndo[$exp[0]] . " " . $exp[1];
}else{
    echo date('d-m-Y', strtotime($d['periode']));
}
?>
</td>

<td><?= $d['jumlah']?></td>
<td>Rp <?= number_format($d['total_denda']) ?></td>

</tr>
<?php } ?>

</table>

</div>

</div>
</body>
</html>