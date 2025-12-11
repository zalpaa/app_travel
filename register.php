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
<title>Register Admin</title>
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
        background:#28a745;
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
    <h2 style="margin-bottom:15px;">Register Admin</h2>

    <?php if(isset($_GET['err'])): ?>
        <div style="color:red;margin-bottom:10px;">
            Username sudah digunakan!
        </div>
    <?php endif; ?>

    <form action="proses_register.php" method="post">
        <input type="text" name="username" placeholder="Username..." required>
        <input type="password" name="password" placeholder="Password..." required>
        <button type="submit">Daftar</button>
    </form>

    <div class="bottom">
        Sudah punya akun? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>
