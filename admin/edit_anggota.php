<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM users WHERE id='$id'"));

if(isset($_POST['username'])){
    $username = $_POST['username'];

    mysqli_query($koneksi,"
    UPDATE users SET username='$username'
    WHERE id='$id'
    ");

    header("Location: anggota.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Anggota</title>
<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="container mt-5">

<h3>Edit Anggota</h3>

<form method="POST">
<input type="text" name="username" class="form-control mb-2" value="<?= $data['username'] ?>">

<button class="btn btn-warning">Update</button>
<a href="anggota.php" class="btn btn-secondary">Kembali</a>
</form>

</body>
</html>