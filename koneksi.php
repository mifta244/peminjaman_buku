<?php
$koneksi = mysqli_connect("localhost", "root", "", "peminjamanbuku_ukk");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>