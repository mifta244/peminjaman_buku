<?php
include '../koneksi.php';

// SETUJUI
if(isset($_GET['setujui'])){
    mysqli_query($koneksi,"
    UPDATE users SET status='aktif' 
    WHERE id='".$_GET['setujui']."'
    ");
    header("Location: approve_user.php");
}

// TOLAK
if(isset($_GET['tolak'])){
    mysqli_query($koneksi,"
    UPDATE users SET status='ditolak' 
    WHERE id='".$_GET['tolak']."'
    ");
    header("Location: approve_user.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Approve User</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
.navbar-custom { background:#1e2a38; }
.navbar-brand { color:#f1c40f !important; font-weight:bold; }

.btn-custom {
    background:#f1c40f;
    color:#1e2a38;
    font-weight:bold;
}
</style>
</head>

<body>

<nav class="navbar navbar-custom px-3">
    <span class="navbar-brand">Persetujuan User</span>
</nav>

<div class="container mt-4">

<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

<div class="card p-3">

<?php
$data = mysqli_query($koneksi,"SELECT * FROM users WHERE status='pending'");

if(mysqli_num_rows($data)==0){
?>
    <div class="alert alert-info text-center">
        Tidak ada user menunggu persetujuan
    </div>
<?php
}else{
?>

<table class="table table-hover">
<tr>
<th>No</th>
<th>Username</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['username'] ?></td>

<td>
    <span class="badge bg-warning">Pending</span>
</td>

<td>
    <!--SETUJUI -->
    <a href="?setujui=<?= $d['id'] ?>" 
       class="btn btn-success btn-sm"
       onclick="return confirm('Setujui user ini?')">
       Setujui
    </a>

    <!--TOLAK -->
    <a href="?tolak=<?= $d['id'] ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Tolak user ini?')">
       Tolak
    </a>
</td>

</tr>
<?php } ?>
</table>

<?php } ?>

</div>
</div>

</body>
</html>