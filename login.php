<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="icon" href="assets/img/favicon.ico">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<script src="assets/js/bootstrap.bundle.min.js"></script>

<style>
:root {
    --navy:#1e2a38;
    --navy2:#2c3e50;
    --gold:#f1c40f;
    --gold-dark:#d4ac0d;
}

/* BACKGROUND SAMA INDEX */
body {
    background: linear-gradient(135deg, var(--navy), var(--navy2));
    height:100vh;
    font-family:'Segoe UI', sans-serif;
}

/* CARD */
.card {
    border:none;
    border-radius:15px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* TITLE */
h3 {
    color:var(--navy);
    font-weight:bold;
}

/* INPUT */
.form-control {
    border-radius:10px;
}
.form-control:focus {
    border-color:var(--gold);
    box-shadow:0 0 5px rgba(241,196,15,0.5);
}

/* BUTTON */
.btn-custom {
    background: var(--gold);
    color:var(--navy);
    font-weight:bold;
    border:none;
    border-radius:10px;
}
.btn-custom:hover {
    background: var(--gold-dark);
}

/* LINK */
a {
    color:var(--navy);
}
a:hover {
    color:var(--gold);
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card p-4" style="width:350px;">
    <h3 class="text-center mb-3">Login BukuKu</h3>

    <form method="POST" action="proses_login.php">
        <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button class="btn btn-custom w-100">Login</button>
    </form>

    <p class="text-center mt-3 mb-0">
        Belum punya akun?
        <a href="register.php" class="fw-bold">Register</a>
    </p>
</div>

</body>
</html>