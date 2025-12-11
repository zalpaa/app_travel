<?php
session_start();
include "../koneksi.php";

$username = strtolower(trim($_POST['username']));
$password = $_POST['password'];

$q = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' LIMIT 1");

if ($q && mysqli_num_rows($q) === 1) {
    $data = mysqli_fetch_assoc($q);

    if (password_verify($password, $data['password'])) {
        $_SESSION['admin_id'] = $data['id'];
        $_SESSION['admin_username'] = $data['username'];
        header("Location: admin_dashboard.php");
        exit;
    }
}

header("Location: login.php?err=1");
exit;
