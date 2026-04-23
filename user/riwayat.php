<?php
session_start();
include '../koneksi.php';
$id=$_SESSION['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
.navbar-custom { background:#1e2a38; }
.navbar-brand { color:#f1c40f !important; }
.navbar-brand {
    font-weight: bold;
}

.btn-custom {
    background:#f1c40f;
    color:#1e2a38;
}
</style>
</head>

<body>

<nav class="navbar navbar-custom px-3">
    <span class="navbar-brand"> Riwayat Pinjam</span>
</nav>

<div class="container mt-4">

<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

<?php if(isset($_GET['success'])){ ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index:9999">
    <div id="toastSuccess" class="toast align-items-center text-bg-success border-0">
        <div class="d-flex">
            <div class="toast-body">
                 Buku berhasil dipinjam selama <?= $_GET['durasi'] ?> hari!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<?php } ?>

<!--  NOTIFIKASI TELAT -->
<?php
$cek_telat = mysqli_query($koneksi,"
SELECT * FROM transaksi 
WHERE user_id='$id' AND status='dipinjam'
");

$ada_telat = false;

while($c = mysqli_fetch_assoc($cek_telat)){
    $hari_ini = strtotime(date('Y-m-d'));
    $deadline = strtotime($c['tanggal_kembali']);

    $telat = ($hari_ini - $deadline) / (60*60*24);

    if($telat > 0){
        $ada_telat = true;
    }
}

if($ada_telat){
?>
<div class="alert alert-danger">
     Anda memiliki buku yang sudah melewati deadline!
</div>
<?php } ?>

<table class="table table-bordered table-striped">
<tr>
<th>Tanggal Pinjam</th>
<th>Deadline</th>
<th>Lama Pinjam</th>
<th>Status</th>
<th>Denda</th>
<th>Aksi</th>
</tr>

<?php
$q=mysqli_query($koneksi,"SELECT * FROM transaksi WHERE user_id='$id'");
while($d=mysqli_fetch_assoc($q)){

$tgl_pinjam = strtotime($d['tanggal_pinjam']);
$hari_ini = strtotime(date('Y-m-d'));

$deadline = strtotime($d['tanggal_kembali']);

// lama pinjam
if($d['status']=='kembali'){
    $tgl_kembali = strtotime($d['tanggal_kembali']);
    $lama = ($tgl_kembali - $tgl_pinjam) / (60*60*24);
} else {
    $lama = ($hari_ini - $tgl_pinjam) / (60*60*24);
}

// telat
$telat = ($hari_ini - $deadline) / (60*60*24);
?>

<tr>
<td><?= $d['tanggal_pinjam']?></td>

<td><?= $d['tanggal_kembali']?></td>

<td><?= floor($lama) ?> hari</td>

<td>
<?php if($d['status']=='dipinjam'){ ?>

    <?php if($telat > 0){ ?>
        <span class="badge bg-danger">
            Telat <?= floor($telat) ?> hari
        </span>
    <?php } else { ?>
        <span class="badge bg-warning text-dark">
            Dipinjam
        </span>
    <?php } ?>

<?php } else { ?>
    <span class="badge bg-success">Kembali</span>
<?php } ?>
</td>

<td>Rp <?= number_format($d['denda']) ?></td>

<td>
<?php if($d['status']=='dipinjam'){ ?>
    <a href="kembalikan.php?id=<?= $d['id']?>" 
    class="btn btn-danger btn-sm">
    Kembalikan
    </a>
<?php } else { ?>
    <span class="badge bg-success">Selesai</span>
<?php } ?>
</td>

</tr>
<?php } ?>
</table>

</div>

<!-- JS WAJIB UNTUK TOAST -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>

<script>
<?php if(isset($_GET['success'])){ ?>
var toast = new bootstrap.Toast(document.getElementById('toastSuccess'));
toast.show();
<?php } ?>
</script>

</body>
</html>