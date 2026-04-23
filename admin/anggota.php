<?php
session_start();
include '../koneksi.php';

// 🔐 PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Anggota</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
:root {
    --navy:#1e2a38;
    --navy2:#2c3e50;
    --gold:#f1c40f;
    --gold-dark:#d4ac0d;
}

body {
    background:#f4f6f9;
    font-family:'Segoe UI', sans-serif;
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
.btn-custom:hover {
    background: var(--gold-dark);
}

.table th {
    background: var(--navy);
    color:white;
}
</style>

</head>

<body>


<nav class="navbar navbar-expand-lg navbar-custom px-3">
    <span class="navbar-brand">Kelola Anggota</span>
</nav>

<div class="container mt-4">


<div class="d-flex gap-2 mb-3">
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    <a href="tambah_anggota.php" class="btn btn-custom">Tambah Anggota</a>
</div>

<div class="card p-3">
<table class="table table-bordered table-striped">

<tr>
<th>No</th>
<th>Username</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$no=1;


$data = mysqli_query($koneksi,"
SELECT * FROM users 
WHERE role='user' AND status='aktif'
");

while($d=mysqli_fetch_assoc($data)){
?>
<tr>

<td><?= $no++ ?></td>
<td><b><?= $d['username'] ?></b></td>

<td>
<span class="badge bg-success">Aktif</span>
</td>

<td>
    <a href="edit_anggota.php?id=<?= $d['id'] ?>" 
    class="btn btn-warning btn-sm">Edit</a>

    <a href="hapus_anggota.php?id=<?= $d['id'] ?>" 
    class="btn btn-danger btn-sm"
    onclick="return confirm('Yakin hapus anggota ini?')">
    Hapus
    </a>
</td>

</tr>
<?php } ?>

</table>

<?php if(mysqli_num_rows($data) == 0){ ?>
<div class="text-center text-muted mt-3">
    Belum ada anggota aktif
</div>
<?php } ?>

</div>

</div>

</body>
</html>