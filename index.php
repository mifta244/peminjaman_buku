<?php 
session_start();
include 'koneksi.php'; 

if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: admin/dashboard.php");
        exit;
    } else {
        header("Location: user/dashboard.php");
        exit;
    }
}

if (!isset($koneksi) || !$koneksi) {
    $koneksi = mysqli_connect("localhost","root","","peminjamanbuku_ukk");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BukuKu</title>

<link rel="icon" href="assets/img/favicon.ico">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<script src="assets/js/bootstrap.bundle.min.js"></script>

<style>
:root {
    --navy:#1e2a38;
    --navy-soft:#2c3e50;
    --gold:#f1c40f;
    --gold-soft:#d4ac0d;
}

/* BODY */
body {
    background:#f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */
.navbar-custom {
    background: var(--navy);
}
.navbar-brand {
    color: var(--gold) !important;
    font-weight:bold;
}

/* HERO */
.hero {
    background: linear-gradient(rgba(30,42,56,0.85), rgba(30,42,56,0.85)),
                url('assets/img/library.jpg');
    background-size:cover;
    background-position:center;
    color:white;
    padding:110px 20px;
    text-align:center;
    border-radius:0 0 30px 30px;
}
.hero h1 {
    font-size:40px;
    font-weight:bold;
}

/* CARD */
.card {
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}
.card:hover {
    transform: scale(1.05);
}

/* BUTTON */
.btn-custom {
    background: var(--gold);
    color: var(--navy);
    font-weight:bold;
}
.btn-custom:hover {
    background: var(--gold-soft);
}

/* BADGE */
.badge-custom {
    background: var(--navy);
}

/* SECTION TITLE */
.section-title {
    color: var(--navy);
    font-weight:bold;
}

/* FITUR */
.fitur-card {
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 10px rgba(0,0,0,0.08);
    transition:0.3s;
}
.fitur-card:hover {
    transform:translateY(-5px);
}

/* FOOTER */
footer {
    background: var(--navy);
    color:white;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4">
    <a class="navbar-brand">BukuKu</a>

    <div class="ms-auto d-flex gap-2">
        <a href="login.php" class="btn btn-custom">Login</a>
        <a href="register.php" class="btn btn-outline-light">Register</a>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <h1>Selamat Datang di BukuKu </h1>
    <p class="mt-3">Sistem peminjaman buku modern, cepat & profesional</p>

    <a href="login.php" class="btn btn-custom mt-4 px-4 py-2">
        Mulai Sekarang
    </a>
</div>

<!-- KOLEKSI -->
<div class="container mt-5">
    <h3 class="text-center section-title mb-4"> Koleksi Buku Paling Popular</h3>

    <div class="row">
    <?php
    $q = mysqli_query($koneksi, "SELECT * FROM buku LIMIT 4");
    while($b = mysqli_fetch_assoc($q)){
    ?>
        <div class="col-md-3 col-sm-6">
            <div class="card p-2 mb-4">

                <img src="assets/img/<?= $b['foto']?>" 
                    class="card-img-top"
                    style="height:200px; object-fit:cover;"
                    onerror="this.src='assets/img/default.jpg'">

                <div class="card-body text-center">
                    <h6 class="fw-bold"><?= $b['judul']?></h6>
                    <small class="text-muted"><?= $b['penulis']?></small>

                    <div class="mt-2">
                        <span class="badge badge-custom">
                            Stok: <?= $b['stok']?>
                        </span>
                    </div>

                    <a href="login.php" class="btn btn-custom w-100 mt-3">
                        Pinjam
                    </a>
                </div>

            </div>
        </div>
    <?php } ?>
    </div>
</div>

<!-- FITUR -->
<div class="container mt-5">
    <h3 class="text-center section-title mb-4">Keunggulan</h3>

    <div class="row text-center">

        <div class="col-md-4 mb-3">
            <div class="fitur-card">
                <h5>Cepat</h5>
                <p>Peminjaman hanya dalam beberapa klik</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="fitur-card">
                <h5>Aman</h5>
                <p>Data pengguna terlindungi</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="fitur-card">
                <h5>Terstruktur</h5>
                <p>Manajemen rapi & mudah</p>
            </div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer class="text-center mt-5 p-4">
    <p>© 2026 BukuKu | Sistem Peminjaman Buku</p>
</footer>

</body>
</html>       