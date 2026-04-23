<?php include '../koneksi.php';
$id=$_GET['id'];
$data=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM buku WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Buku</title>
<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="container mt-5">

<h3>Edit Buku</h3>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="judul" value="<?= $data['judul']?>" class="form-control mb-2">
<input type="text" name="penulis" value="<?= $data['penulis']?>" class="form-control mb-2">
<input type="number" name="stok" value="<?= $data['stok']?>" class="form-control mb-2">
<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-warning">Update</button>
<a href="buku.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if(isset($_POST['judul'])){
    $judul=$_POST['judul'];
    $penulis=$_POST['penulis'];
    $stok=$_POST['stok'];

    $foto=$_FILES['foto']['name'];

    if($foto != ""){
        move_uploaded_file($_FILES['foto']['tmp_name'],"../assets/img/".$foto);
        mysqli_query($koneksi,"UPDATE buku SET judul='$judul',penulis='$penulis',stok='$stok',foto='$foto' WHERE id='$id'");
    } else {
        mysqli_query($koneksi,"UPDATE buku SET judul='$judul',penulis='$penulis',stok='$stok' WHERE id='$id'");
    }

    echo "<script>alert('Berhasil update');location='buku.php';</script>";
}
?>

</body>
</html>