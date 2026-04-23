<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
:root {
    --navy:#1e2a38;
    --navy2:#2c3e50;
    --gold:#f1c40f;
    --gold-dark:#d4ac0d;
}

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

.telat {
    background:#ffe5e5;
}
</style>
</head>

<body>

<nav class="navbar navbar-custom px-3">
    <span class="navbar-brand">Transaksi</span>
</nav>

<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</div>

<form method="GET" class="mb-3">
<div class="row">
    <div class="col-md-4">
        <input type="text" name="keyword" class="form-control"
        placeholder="Cari user / tanggal / status..."
        value="<?= $_GET['keyword'] ?? '' ?>">
    </div>

    <div class="col-md-3">
        <button class="btn btn-custom">Cari</button>
        <a href="transaksi.php" class="btn btn-secondary">Reset</a>
    </div>
</div>
</form>

<div class="card p-3">

<table class="table table-hover align-middle">
<thead class="table-dark">
<tr>
<th>User</th>
<th>Tanggal</th>
<th>Deadline</th>
<th>Lama</th>
<th>Status</th>
<th>Denda</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php

$where = "";
if(isset($_GET['keyword'])){
    $keyword = $_GET['keyword'];
    $where = "WHERE users.username LIKE '%$keyword%' 
              OR transaksi.tanggal_pinjam LIKE '%$keyword%' 
              OR transaksi.status LIKE '%$keyword%'";
}

$q = mysqli_query($koneksi,"
SELECT users.username, transaksi.*
FROM transaksi
JOIN users ON users.id=transaksi.user_id
$where
ORDER BY transaksi.id DESC
");

while($d=mysqli_fetch_assoc($q)){

$tgl_pinjam = strtotime($d['tanggal_pinjam']);
$today = strtotime(date('Y-m-d'));
$deadline = strtotime($d['tanggal_kembali']);

// 🔥 LAMA PINJAM (beda kalau sudah kembali)
if($d['status']=='kembali'){
    $tgl_kembali = strtotime($d['tanggal_kembali']);
    $lama = floor(($tgl_kembali - $tgl_pinjam) / (60*60*24));
} else {
    $lama = floor(($today - $tgl_pinjam) / (60*60*24));
}

// 🔥 TELAT (tidak boleh minus)
$telat = floor(($today - $deadline) / (60*60*24));
$telat = $telat > 0 ? $telat : 0;

// 🔥 DENDA 10K/HARI
$denda_hitung = $telat * 10000;

// 🔥 highlight kalau telat
$rowClass = ($telat > 0 && $d['status']=='dipinjam') ? "telat" : "";

?>

<tr class="<?= $rowClass ?>">

<td><b><?= $d['username']?></b></td>

<td><?= $d['tanggal_pinjam']?></td>

<td><?= $d['tanggal_kembali']?></td>

<td><?= $lama ?> hari</td>

<td>
<?php if($d['status']=='dipinjam'){ ?>

    <?php if($telat > 0){ ?>
        <span class="badge bg-danger">
            Telat <?= $telat ?> hari
        </span>
    <?php } else { ?>
        <span class="badge bg-warning text-dark">
            Dipinjam
        </span>
    <?php } ?>

<?php } else { ?>
    <span class="badge bg-success">Selesai</span>
<?php } ?>
</td>

<td>
<?php if($d['status']=='dipinjam'){ ?>
    <span class="<?= $telat > 0 ? 'text-danger fw-bold' : '' ?>">
        Rp <?= number_format($denda_hitung) ?>
    </span>
<?php } else { ?>
    <span class="fw-bold text-success">
        Rp <?= number_format($d['denda']) ?>
    </span>
<?php } ?>
</td>

<td>
<?php if($d['status']=='dipinjam'){ ?>
    <a href="proses_kembali.php?id=<?= $d['id']?>" 
    class="btn btn-danger btn-sm fw-bold"
    onclick="return confirm('Kembalikan buku ini?')">
    Kembalikan
    </a>
<?php } else { ?>
    <span class="badge bg-success">Selesai</span>
<?php } ?>
</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>