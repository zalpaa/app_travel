<?php
session_start();

// Database connection
include "koneksi.php";

// Get destination by slug
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$slug = mysqli_real_escape_string($koneksi, $slug);

$query = "SELECT * FROM destinations WHERE slug = '$slug'";
$result = mysqli_query($koneksi, $query);
$destination = mysqli_fetch_assoc($result);

if (!$destination) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($destination['name']) ?>Jawa Tengah</title>

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f5f5f5;
    }

    /* NAVBAR SAMA DENGAN INDEX */
    .navbar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 1rem 5%;
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .nav-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1400px;
        margin: 0 auto;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: bold;
        background: linear-gradient(135deg,#667eea,#764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .nav-menu {
        display: flex;
        gap: 2rem;
        list-style: none;
    }

    .nav-menu a {
        color: #333;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .nav-menu a:hover {
        color: #667eea;
    }

    .nav-buttons {
        display: flex;
        gap: 1rem;
    }

    .btn {
        padding: 0.6rem 1.5rem;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-login {
        background: transparent;
        color: #667eea;
        border: 2px solid #667eea;
    }

    .btn-login:hover {
        background: #667eea;
        color: white;
    }

    .btn-register {
        background: linear-gradient(135deg,#667eea,#764ba2);
        color: white;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102,126,234,0.4);
    }

    /* CONTAINER */
    .container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 5%;
        display: grid;
        gap: 2rem;
    }

    .gallery-info-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        display: grid;
        grid-template-columns: 1.5fr 1fr;
    }

    .gallery-section { padding: 1.5rem; }

    .main-image {
        width: 100%;
        height: 420px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .main-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .thumbnail-grid { display: none !important; }

    .info-section {
        padding: 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        position: sticky;
        top: 120px;
        height: fit-content;
    }

    .destination-title { font-size: 1.8rem; margin-bottom: 0.5rem; }
    .destination-location { color: #666; margin-bottom: 1rem; }

    .category-badge {
        padding: 0.4rem 0.9rem;
        background: linear-gradient(135deg,#667eea,#764ba2);
        color: white;
        border-radius: 20px;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 1.5rem;
    }

    .description { color: #666; line-height: 1.7; margin-bottom: 1.5rem; }

    .info-divider { border-top: 1px solid #ddd; margin: 1.5rem 0; }

    .rating-summary { display: flex; gap: 1rem; align-items: center; }
    .rating-number { font-size: 2.5rem; font-weight: bold; color: #667eea; }
    .rating-stars { color: #ffa500; }
    .rating-count { color: #777; font-size: 0.85rem; }

    .reviews-section {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .section-title { font-size: 1.5rem; margin-bottom: 1rem; }

    /* FOOTER SAMA DENGAN INDEX */
    .footer {
        background: rgba(0, 0, 0, 0.85);
        color: white;
        padding: 2.5rem 5%;
        margin-top: 5rem;
    }

    .footer-content {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 2rem;
    }

    .footer-section h3 {
        margin-bottom: 1rem;
        color: #667eea;
        font-size: 1rem;
    }

    .footer-section p,
    .footer-section a {
        color: rgba(255,255,255,0.8);
        line-height: 1.8;
        text-decoration: none;
        font-size: 0.9rem;
        display: block;
    }

    .footer-section a:hover {
        color: #667eea;
    }

    .social-links {
        display: flex;
        gap: 0.8rem;
        margin-top: 0.8rem;
    }

    .social-links a {
        width: 36px;
        height: 36px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        font-size: 1rem;
        text-decoration: none;
        color: white;
    }

    .social-links a:hover {
        background: #667eea;
        transform: translateY(-3px);
    }

    .footer-bottom {
        text-align: center;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.6);
        font-size: 0.85rem;
    }
</style>
</head>

<body>

<!-- NAVBAR SAME LIKE INDEX -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">Jawa Tengah</div>

        <ul class="nav-menu">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="index.php#destinations">Destinasi</a></li>
            <li><a href="index.php#culture">Budaya</a></li>
            <li><a href="index.php#about">Tentang</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="login.php" class="btn btn-login">Masuk</a>
            <a href="register.php" class="btn btn-register">Daftar</a>
        </div>
    </div>
</nav>

<div class="container">

    <div class="gallery-info-card">

        <div class="gallery-section">
            <div class="main-image">
                <img src="<?= htmlspecialchars($destination['image_url']) ?>"
                     alt="<?= htmlspecialchars($destination['name']) ?>">
            </div>
        </div>

        <div class="info-section">
            <h1 class="destination-title"><?= htmlspecialchars($destination['name']) ?></h1>
            <p class="destination-location">📍 <?= htmlspecialchars($destination['location']) ?></p>

            <span class="category-badge">
                <?= $destination['category'] == 'mountain' ? '🏔️ Pegunungan' : '🏖️ Pantai' ?>
            </span>

            <p class="description"><?= nl2br(htmlspecialchars($destination['description'])) ?></p>

            <hr class="info-divider">

            <h3>⭐ Rating</h3>

            <div class="rating-summary">
                <div class="rating-number"><?= number_format($destination['rating_avg'], 1) ?></div>
                <div>
                    <div class="rating-stars">
                        <?= str_repeat('⭐', round($destination['rating_avg'])) ?>
                    </div>
                    <p class="rating-count">0 ulasan</p>
                </div>
            </div>

            <button class="btn-register" style="margin-top:20px; width:100%;">
                🎫 Booking Sekarang
            </button>

            <button class="btn-login" style="margin-top:10px; width:100%;">
                ❤️ Tambah Wishlist
            </button>
        </div>
    </div>

    <!-- DESKRIPSI LENGKAP -->
    <div class="reviews-section">
        <h2 class="section-title">📘 Deskripsi Lengkap</h2>
        <p style="line-height:1.8; color:#555;">
            <?= nl2br(htmlspecialchars($destination['description'])) ?>
        </p>
    </div>

</div>

<!-- FOOTER SAME LIKE INDEX -->
<footer class="footer">
    <div class="footer-content">

        <div class="footer-section">
            <h3>Jelajahi Jawa Tengah</h3>
            <p>Platform terpercaya untuk menemukan destinasi wisata terbaik di Indonesia.</p>
            <div class="social-links">
                <a href="#">📘</a>
                <a href="#">📷</a>
                <a href="#">🐦</a>
                <a href="#">▶️</a>
            </div>
        </div>

        <div class="footer-section">
            <h3>Navigasi</h3>
            <a href="index.php">Beranda</a>
            <a href="index.php#destinations">Destinasi</a>
            <a href="index.php#culture">Budaya</a>
            <a href="index.php#about">Tentang Kami</a>
        </div>

        <div class="footer-section">
            <h3>Layanan</h3>
            <a href="#">Paket Wisata</a>
            <a href="#">Panduan Perjalanan</a>
            <a href="#">Booking Hotel</a>
            <a href="#">Transportasi</a>
        </div>

        <div class="footer-section">
            <h3>Hubungi Kami</h3>
            <p>📧 info@jelajahijawatengah.com</p>
            <p>📱 +62 812-3456-7890</p>
            <p>📍 Jakarta, Indonesia</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>byzalva</p>
    </div>
</footer>

</body>
</html>
