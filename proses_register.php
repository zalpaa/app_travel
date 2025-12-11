<?php
session_start();
include "../koneksi.php";

// Pastikan tabel admin ada
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS admin(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255)
)
");

$username = strtolower(trim($_POST['username']));
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// cek username double
$cek = mysqli_query($koneksi, "SELECT id FROM admin WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: register.php?err=1");
    exit;
}

mysqli_query($koneksi, "INSERT INTO admin(username,password) VALUES('$username','$password')");
header("Location: login.php?success=1");
exit;
