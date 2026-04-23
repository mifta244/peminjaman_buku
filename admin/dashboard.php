<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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
    transition:0.3s;
}
.card:hover {
    transform:translateY(-5px);
}

.btn-custom {
    background: var(--gold);
    color:var(--navy);
    font-weight:bold;
}
.btn-custom:hover {
    background: var(--gold-dark);
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-3">
    <a class="navbar-brand" href="#">Admin BukuKu</a>

    <div class="ms-auto">
        <a href="../logout.php" class="btn btn-custom">Logout</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
    <h3 class="mb-4">Dashboard Admin</h3>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card p-4 text-center">
                <h5>Kelola Buku</h5>
                <a href="buku.php" class="btn btn-custom mt-3">Masuk</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 text-center">
                <h5>Transaksi</h5>
                <a href="transaksi.php" class="btn btn-custom mt-3">Masuk</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 text-center">
                <h5>Laporan</h5>
                <a href="laporan.php" class="btn btn-custom mt-3">Masuk</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 text-center">
                <h5>Kelola Anggota</h5>
                <a href="anggota.php" class="btn btn-custom mt-3">Masuk</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 text-center">
                <h5>Approve User</h5>
                <a href="approve_user.php" class="btn btn-custom mt-3">Masuk</a>
            </div>
        </div>

    </div>
</div>

<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    location.replace('../login.php');
};
</script>

</body>
</html>