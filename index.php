<?php
// Database connection
include "koneksi.php";

// Fetch recommended destinations (mountain)
$query = "SELECT * FROM destinations WHERE category = 'mountain' ORDER BY rating_avg DESC LIMIT 6";
$result = mysqli_query($koneksi, $query);
$mountainDestinations = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Fetch beach destinations
$query = "SELECT * FROM destinations WHERE category = 'beach' ORDER BY rating_avg DESC LIMIT 6";
$result = mysqli_query($koneksi, $query);
$beachDestinations = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajahi Jawa Tengah Destinasi Wisata Terbaik</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
        }

        /* Navbar */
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        /* Hero Section */
        .hero {
            max-width: 1400px;
            margin: 3rem auto;
            padding: 0 5%;
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }

        .hero-content {
            color: #333;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.1rem;
            opacity: 0.8;
            margin-bottom: 2rem;
            color: #555;
        }

        /* Featured Card */
        .featured-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 0;
        }

        .featured-image {
            width: 100%;
            height: 350px;
            overflow: hidden;
        }

        .featured-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .featured-content {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .featured-title {
            font-size: 1.2rem;
            color: #999;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .featured-name {
            font-size: 1.8rem;
            color: #333;
            font-weight: 700;
            margin-bottom: 0.8rem;
        }

        .featured-location {
            color: #666;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .featured-category {
            display: inline-block;
            padding: 0.4rem 0.9rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            width: fit-content;
        }

        .featured-desc {
            color: #666;
            line-height: 1.7;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .featured-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .featured-rating-stars {
            color: #ffa500;
            font-size: 1.2rem;
        }

        .featured-rating-number {
            font-size: 1.3rem;
            font-weight: bold;
            color: #667eea;
        }

        .featured-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.9rem 1.5rem;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            width: fit-content;
        }

        .featured-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }

        /* Destinations Section */
        .destinations {
            max-width: 1400px;
            margin: 3rem auto;
            padding: 0 5%;
        }

        .section-title {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .destinations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        /* CARD STYLING */
        .destination-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .destination-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(102, 126, 234, 0.25);
        }

        .destination-image {
            width: 100%;
            height: 140px;
            object-fit: cover;
            display: block;
        }

        .destination-info {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            flex: 1;
        }

        .destination-name {
            font-size: 1.1rem;
            color: #333;
            font-weight: 700;
            margin: 0;
            line-height: 1.3;
        }

        .destination-location {
            color: #666;
            font-size: 0.85rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: #ffa500;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .rating-number {
            background: #fff3e0;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            color: #ff9800;
            font-size: 0.9rem;
        }

        .btn-detail {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            width: 100%;
            margin-top: auto;
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        /* Footer */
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

        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
            text-decoration: none;
            display: block;
            font-size: 0.9rem;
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
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .social-links a:hover {
            background: #667eea;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .featured-card {
                grid-template-columns: 1fr;
            }

            .featured-image {
                height: 250px;
            }

            .nav-menu {
                display: none;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .destinations-grid {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 1rem;
            }

            .destination-image {
                height: 120px;
            }

            .section-title {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">Jawa Tengah</div>
            <ul class="nav-menu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#destinations">Destinasi</a></li>
                <li><a href="#culture">Budaya</a></li>
                <li><a href="#about">Tentang</a></li>
            </ul>
            <div class="nav-buttons">
                <a href="login.php" class="btn btn-login">Masuk</a>
                <a href="register.php" class="btn btn-register">Daftar</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Jelajahi Keindahan Alam Jawa Tengah dari Pantai hingga Puncak Gunung</h1>
            <p>Temukan destinasi wisata terbaik di Jawa Tengah. Dari pantai eksotis hingga gunung yang menawan, semua menanti petualangan Anda.</p>
            <a href="#destinations" class="btn btn-register">Mulai Jelajah</a>
        </div>
    </section>



    <!-- Mountain Destinations -->
    <section class="destinations" id="destinations">
        <h2 class="section-title">🏔️ Destinasi Pegunungan</h2>
        <div class="destinations-grid">
            <?php if(empty($mountainDestinations)): ?>
                <p style="color: #666; grid-column: 1/-1; text-align: center; padding: 2rem;">
                    Belum ada destinasi pegunungan. Silakan tambahkan melalui dashboard admin.
                </p>
            <?php else: ?>
                <?php foreach($mountainDestinations as $dest): ?>
                <div class="destination-card">
                    <img src="<?= htmlspecialchars($dest['image_url'] ?: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400') ?>" 
                         alt="<?= htmlspecialchars($dest['name']) ?>" 
                         class="destination-image">
                    <div class="destination-info">
                        <h3 class="destination-name"><?= htmlspecialchars($dest['name']) ?></h3>
                        <p class="destination-location">📍 <?= htmlspecialchars($dest['location']) ?></p>
                        <div class="rating">
                            ⭐ <span class="rating-number"><?= number_format($dest['rating_avg'], 1) ?></span>
                        </div>
                        <button class="btn-detail" onclick="window.location.href='destination.php?slug=<?= $dest['slug'] ?>'">
                            Lihat Detail
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <h2 class="section-title">🏖️ Destinasi Pantai</h2>
        <div class="destinations-grid">
            <?php if(empty($beachDestinations)): ?>
                <p style="color: #666; grid-column: 1/-1; text-align: center; padding: 2rem;">
                    Belum ada destinasi pantai. Silakan tambahkan melalui dashboard admin.
                </p>
            <?php else: ?>
                <?php foreach($beachDestinations as $dest): ?>
                <div class="destination-card">
                    <img src="<?= htmlspecialchars($dest['image_url'] ?: 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=400') ?>" 
                         alt="<?= htmlspecialchars($dest['name']) ?>" 
                         class="destination-image">
                    <div class="destination-info">
                        <h3 class="destination-name"><?= htmlspecialchars($dest['name']) ?></h3>
                        <p class="destination-location">📍 <?= htmlspecialchars($dest['location']) ?></p>
                        <div class="rating">
                            ⭐ <span class="rating-number"><?= number_format($dest['rating_avg'], 1) ?></span>
                        </div>
                        <button class="btn-detail" onclick="window.location.href='destination.php?slug=<?= $dest['slug'] ?>'">
                            Lihat Detail
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3> Jelajahi Jawa Tengah</h3>
                <p>Platform terpercaya untuk menemukan destinasi wisata terbaik di Jawa Tengah</p>
                <div class="social-links">
                    <a href="#">📘</a>
                    <a href="#">📷</a>
                    <a href="#">🐦</a>
                    <a href="#">▶️</a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Navigasi</h3>
                <a href="#home">Beranda</a>
                <a href="#destinations">Destinasi</a>
                <a href="#culture">Budaya</a>
                <a href="#about">Tentang Kami</a>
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
                <p>📧 info@jelajahjawatengah.com</p>
                <p>📱 +62 812-3456-7890</p>
                <p>📍 Indonesia</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>byzalva</p>
        </div>
    </footer>
</body>
</html>