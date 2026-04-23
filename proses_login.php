<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

// 🔍 CEK USER
$query = mysqli_query($koneksi, "
SELECT * FROM users 
WHERE username='$username' AND password='$password'
");

$cek = mysqli_num_rows($query);

if($cek > 0){

    $user = mysqli_fetch_assoc($query);

    // 🔥 SESSION LENGKAP
    $_SESSION['id'] = $user['id'];
    $_SESSION['username'] = $user['username']; // ✅ FIX ERROR
    $_SESSION['role'] = $user['role'];

    // 🔄 REDIRECT
    if($user['role'] == 'admin'){
        header("Location: admin/dashboard.php");
    }else{
        header("Location: user/dashboard.php");
    }

}else{
    echo "<script>
        alert('Login gagal! Username / Password salah');
        window.location='login.php';
    </script>";
}
?>