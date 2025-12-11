<?php
session_start();
include "../koneksi.php";

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<style>
    body{
        font-family:Segoe UI;
        background:#f3f5ff;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
    }
    .card{
        background:white;
        width:350px;
        padding:25px;
        border-radius:14px;
        box-shadow:0 10px 25px rgba(0,0,0,.1);
    }
    input{
        width:100%;
        padding:10px;
        margin-bottom:12px;
        border:1px solid #ddd;
        border-radius:8px;
    }
    button{
        width:100%;
        background:#667eea;
        border:none;
        padding:10px;
        color:white;
        border-radius:8px;
        cursor:pointer;
        font-weight:600;
    }
    .bottom{
        margin-top:10px;
        text-align:center;
    }
</style>
</head>
<body>

<div class="card">
    <h2 style="margin-bottom:15px;">Login Admin</h2>

    <?php if(isset($_GET['err'])): ?>
        <div style="color:red;margin-bottom:10px;">
            Username atau password salah!
        </div>
    <?php endif; ?>

    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username..." required>
        <input type="password" name="password" placeholder="Password..." required>
        <button type="submit">Masuk</button>
    </form>

    <div class="bottom">
        Belum punya akun? <a href="register.php">Daftar</a>
    </div>
</div>

</body>
</html>
