<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Pinjam Buku</title>

<link rel="icon" href="../assets/img/favicon.ico">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
.navbar-custom { background:#1e2a38; }
.navbar-brand { 
    color:#f1c40f !important; 
    font-weight: bold;
}

.card {
    border-radius:15px;
    transition:0.3s;
}
.card-body {
    min-height: 260px;
}
.card:hover {
    transform:scale(1.05);
}

/* BUTTON */
.btn-custom {
    background:#f1c40f;
    color:#1e2a38;
    font-weight:bold;
}

/* STOK TERSEDIA (NAVY) */
.stok-ada {
    background:#2c3e50 !important;
    color:white !important;
    font-weight:bold;
    border-radius:8px;
    padding:5px 10px;
}

/* STOK HABIS (MERAH) */
.stok-habis {
    background:#e74c3c !important;
    color:white !important;
    font-weight:bold;
    border-radius:8px;
    padding:5px 10px;
}

/* CARD HABIS */
.card.habis {
    opacity:0.7;
}
</style>
</head>

<body>

<nav class="navbar navbar-custom px-3">
    <span class="navbar-brand">Pinjam Buku</span>
</nav>

<div class="container mt-4">
<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

<div class="row">

<?php

$data = mysqli_query($koneksi,"SELECT * FROM buku");

while($d = mysqli_fetch_assoc($data)){
?>

<div class="col-md-3">
    <div class="card p-2 mb-3 <?= $d['stok']==0 ? 'habis' : '' ?>">

        <img src="../assets/img/<?= $d['foto']?>" 
        class="card-img-top img-fluid"
        style="height:200px; object-fit:cover;"
        onerror="this.src='../assets/img/default.jpg'">

        <div class="card-body text-center">
            <h6 class="fw-bold"><?= $d['judul']?></h6>
            <small><?= $d['penulis']?></small>

            <!-- DESKRIPSI -->
            <p style="font-size:12px;">
                <?= substr($d['deskripsi'],0,60) ?>...
            </p>

            <!-- STATUS STOK -->
            <?php if($d['stok'] > 0){ ?>
                <span class="badge stok-ada">
                    Stok: <?= $d['stok'] ?>
                </span>
            <?php } else { ?>
                <span class="badge stok-habis">
                    Stok Habis
                </span>
            <?php } ?>

            <!-- FORM -->
            <form action="proses_pinjam.php" method="GET">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">

                <!-- DURASI -->
                <select name="durasi" class="form-control mt-2 durasi" 
                onchange="hitungDeadline(this)">
                    <option value="3">3 Hari</option>
                    <option value="5">5 Hari</option>
                    <option value="7" selected>7 Hari</option>
                </select>

                <!-- DEADLINE -->
                <small class="text-muted deadline-text">
                    Deadline: -
                </small>

                <!-- BUTTON KONDISI -->
                <?php if($d['stok'] > 0){ ?>
                    <button class="btn btn-custom w-100 mt-2">
                        Pinjam
                    </button>
                <?php } else { ?>
                    <button class="btn btn-secondary w-100 mt-2" disabled>
                        Tidak Tersedia
                    </button>
                <?php } ?>
            </form>

        </div>
    </div>
</div>

<?php } ?>

</div>
</div>

<!-- SCRIPT DEADLINE -->
<script>
function hitungDeadline(select){
    let durasi = parseInt(select.value);

    let today = new Date();
    today.setDate(today.getDate() + durasi);

    let deadline = today.toISOString().split('T')[0];

    let parent = select.closest('form');
    let text = parent.querySelector('.deadline-text');

    text.innerHTML = "Deadline: " + deadline;
}

document.querySelectorAll('.durasi').forEach(function(select){
    hitungDeadline(select);
});
</script>

</body>
</html>