<?php
// Mulai session
session_start();

// Koneksi database
include "koneksi.php";

// Inisialisasi wishlist jika belum ada
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Ambil data destinasi dari wishlist
$destinations = [];

if (!empty($_SESSION['wishlist'])) {
    // Konversi array ID ke string untuk SQL IN clause
    $idList = implode(',', array_map('intval', $_SESSION['wishlist']));
    
    // Query untuk ambil destinasi dengan ID yang ada di wishlist
    $query = "SELECT * FROM destinations WHERE id IN ($idList) ORDER BY rating_avg DESC";
    $result = mysqli_query($koneksi, $query);
    
    if ($result) {
        $destinations = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist Saya, Jawa Tengah</title>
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
            cursor: pointer;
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

        .nav-menu a.active {
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 0.5rem;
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

        /* Main Content */
        .container {
            max-width: 1400px;
            margin: 3rem auto;
            padding: 0 5%;
        }

        .wishlist-header {
            margin-bottom: 2rem;
        }

        .wishlist-header h1 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .wishlist-header p {
            color: #666;
            font-size: 1rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-state h2 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #666;
            margin-bottom: 2rem;
        }

        .empty-state .btn {
            display: inline-block;
        }

        /* Grid Layout */
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        /* Card Styling */
        .wishlist-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
        }

        .wishlist-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(102, 126, 234, 0.25);
        }

        .card-image-wrapper {
            position: relative;
            width: 100%;
            height: 140px;
            overflow: hidden;
        }

        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .remove-wishlist-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            font-size: 1.2rem;
            transition: all 0.3s;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .remove-wishlist-btn:hover {
            background: #ff6b6b;
            color: white;
            transform: scale(1.15);
        }

        .wishlist-info {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            flex: 1;
        }

        .wishlist-name {
            font-size: 1.1rem;
            color: #333;
            font-weight: 700;
            margin: 0;
            line-height: 1.3;
        }

        .wishlist-location {
            color: #666;
            font-size: 0.85rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .wishlist-category {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: #f0f0f0;
            color: #666;
            border-radius: 15px;
            font-size: 0.8rem;
            width: fit-content;
        }

        .wishlist-rating {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: #ffa500;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .wishlist-rating-number {
            background: #fff3e0;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            color: #ff9800;
            font-size: 0.9rem;
        }

        .card-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: auto;
        }

        .btn-detail {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-remove-sm {
            background: #ff6b6b;
            color: white;
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-remove-sm:hover {
            background: #ff5252;
            transform: translateY(-2px);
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
            .nav-menu {
                display: none;
            }

            .wishlist-header h1 {
                font-size: 1.5rem;
            }

            .wishlist-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 1rem;
            }

            .card-image {
                height: 120px;
            }

            .card-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo" onclick="window.location.href='index.php'">Jawa Tengah</div>

            <ul class="nav-menu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="index.php#destinations">Destinasi</a></li>
                <li><a href="wishlist.php" class="active">Wishlist</a></li>
                <li><a href="#about">Tentang</a></li>
            </ul>

            <div class="nav-buttons">
                <a href="login.php" class="btn btn-login">Masuk</a>
                <a href="register.php" class="btn btn-register">Daftar</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="wishlist-header">
            <h1>Wishlist Saya</h1>
            <p><?= count($destinations) ?> destinasi tersimpan</p>
        </div>

        <?php if(empty($destinations)): ?>
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h2>Wishlist Kosong</h2>
                <p>Belum ada destinasi yang disimpan. Mulai jelajahi dan simpan destinasi favorit Anda!</p>
                <a href="index.php" class="btn btn-register">Jelajahi Destinasi</a>
            </div>
        <?php else: ?>
            <!-- Wishlist Grid -->
            <div class="wishlist-grid">
                <?php foreach($destinations as $dest): ?>
                <div class="wishlist-card">
                    <div class="card-image-wrapper">
                        <img src="<?= htmlspecialchars($dest['image_url'] ?: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400') ?>" 
                             alt="<?= htmlspecialchars($dest['name']) ?>" 
                             class="card-image">
                        <button class="remove-wishlist-btn" 
                                onclick="removeWishlist(<?= $dest['id'] ?>)" 
                                title="Hapus dari wishlist">
                            ❌
                        </button>
                    </div>
                    
                    <div class="wishlist-info">
                        <h3 class="wishlist-name"><?= htmlspecialchars($dest['name']) ?></h3>
                        <p class="wishlist-location">📍 <?= htmlspecialchars($dest['location']) ?></p>
                        
                        <span class="wishlist-category">
                            <?= $dest['category'] == 'mountain' ? '🏔️ Pegunungan' : '🏖️ Pantai' ?>
                        </span>
                        
                        <div class="wishlist-rating">
                            ⭐ <span class="wishlist-rating-number"><?= number_format($dest['rating_avg'], 1) ?></span>
                        </div>

                        <div class="card-buttons">
                            <a href="destination.php?slug=<?= htmlspecialchars($dest['slug']) ?>" class="btn-detail">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Jelajahi Jawa Tengah</h3>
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
                <a href="index.php">Beranda</a>
                <a href="index.php#destinations">Destinasi</a>
                <a href="wishlist.php">Wishlist</a>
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

    <script>
        function removeWishlist(id) {
            fetch('wishlist_action.php?id=' + id)
                .then(() => {
                    location.reload();
                });
        }
    </script>
</body>
</html>