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

if(isset($_POST['username'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    mysqli_query($koneksi,"
    INSERT INTO users (username,password,role)
    VALUES ('$username','$password','user')
    ");

    header("Location: anggota.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Anggota</title>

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
    <span class="navbar-brand">Tambah Anggota</span>

</nav>

<div class="container mt-4">

<!-- 🔥 TOMBOL ATAS -->
<div class="mb-3">
    <a href="anggota.php" class="btn btn-secondary">
        ← Kembali
    </a>
</div>

<!-- FORM -->
<div class="card p-4" style="max-width:500px;">

<h4 class="mb-3">Form Tambah Anggota</h4>

<form method="POST">

    <input type="text" name="username" 
        class="form-control mb-3" 
        placeholder="Username" required>

    <input type="password" name="password" 
        class="form-control mb-3" 
        placeholder="Password" required>

    <button class="btn btn-custom w-100">
        Simpan
    </button>

</form>

</div>

</div>

</body>
</html>