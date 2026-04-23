<?php
session_start();
include '../koneksi.php';

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if($_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['judul'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp,"../assets/img/".$foto);

    mysqli_query($koneksi,"
    INSERT INTO buku (judul, penulis, foto, stok, deskripsi)
    VALUES ('$judul','$penulis','$foto','$stok','$deskripsi')
    ");

    echo "<script>alert('Berhasil tambah');location='buku.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Buku</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<script src="../assets/js/bootstrap.bundle.min.js"></script>

<style>
:root {
    --navy:#1e2a38;
    --navy2:#2c3e50;
    --gold:#f1c40f;
    --gold-dark:#d4ac0d;
}

/* BODY */
body {
    background:#f4f6f9;
    font-family:'Segoe UI', sans-serif;
}

/* NAVBAR */
.navbar-custom {
    background: linear-gradient(135deg, var(--navy), var(--navy2));
}
.navbar-brand {
    color:var(--gold) !important;
    font-weight:bold;
}

/* CARD */
.card {
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* BUTTON */
.btn-custom {
    background: var(--gold);
    color:var(--navy);
    font-weight:bold;
}
.btn-custom:hover {
    background: var(--gold-dark);
}

/* INPUT */
.form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 5px rgba(241,196,15,0.5);
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-3">
    <span class="navbar-brand">Tambah Buku</span>

</nav>

<div class="container-fluid mt-4">

<!-- TOMBOL -->
<div class="mb-3">
    <a href="buku.php" class="btn btn-secondary">
        ← Kembali
    </a>
</div>

<!-- FORM -->
<div class="card p-4">

<h4 class="mb-4">Form Tambah Buku</h4>

<form method="POST" enctype="multipart/form-data">

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul" 
                class="form-control" 
                placeholder="Masukkan judul buku" required>
        </div>

        <div class="col-md-6 mb-3">
            <label>Penulis</label>
            <input type="text" name="penulis" 
                class="form-control" 
                placeholder="Masukkan nama penulis">
        </div>

        <div class="col-md-6 mb-3">
            <label>Stok</label>
            <input type="number" name="stok" 
                class="form-control" 
                placeholder="Jumlah stok">
        </div>

        <div class="col-md-6 mb-3">
            <label>Foto Buku</label>
            <input type="file" name="foto" 
                class="form-control">
        </div>

        <div class="col-md-12 mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" 
                class="form-control" 
                rows="3"
                placeholder="Deskripsi buku..."></textarea>
        </div>

    </div>

    <button class="btn btn-custom">
        Simpan
    </button>

</form>

</div>

</div>

</body>
</html>