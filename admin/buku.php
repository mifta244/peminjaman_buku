<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Data Buku</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
.navbar-custom { background:#1e2a38; }
.navbar-brand { 
    color:#f1c40f !important; 
    font-weight:bold; 
}

.card {
    border-radius:15px;
}

.btn-custom {
    background:#f1c40f;
    color:#1e2a38;
    font-weight:bold;
}

.stok-ada {
    background:#2c3e50 !important;
    color:white !important;
    font-weight:bold;
}

.stok-habis {
    background:#e74c3c !important;
    color:white !important;
    font-weight:bold;
}
</style>
</head>

<body>

<nav class="navbar navbar-custom px-3">
    <span class="navbar-brand">Data Buku</span>
</nav>

<div class="container mt-4">

<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>
<a href="tambah_buku.php" class="btn btn-custom mb-3">Tambah Buku</a>

<div class="card p-3">

<?php
$data = mysqli_query($koneksi,"SELECT * FROM buku");

// CEK DATA KOSONG
if(mysqli_num_rows($data) == 0){
?>
    <div class="alert alert-warning text-center">
        Data buku masih kosong
    </div>
<?php
}else{
?>

<table class="table table-hover">
<tr>
<th>No</th>
<th>Foto</th>
<th>Judul</th>
<th>Penulis</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $no++ ?></td>

<td>
<img src="../assets/img/<?= $d['foto']?>" width="60">
</td>

<td><?= $d['judul']?></td>
<td><?= $d['penulis']?></td>

<td>
    <?php if($d['stok'] > 0){ ?>
        <span class="badge stok-ada">
            <?= $d['stok'] ?>
        </span>
    <?php } else { ?>
        <span class="badge stok-habis">
            Habis
        </span>
    <?php } ?>
</td>

<td>
<a href="edit_buku.php?id=<?= $d['id']?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus_buku.php?id=<?= $d['id']?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>

</tr>
<?php } ?>
</table>

<?php } ?>

</div>

</div>

</body>
</html>