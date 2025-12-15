<?php
// Mulai session
session_start();

// Ambil ID dari URL
$id = $_GET['id'] ?? null;

// Validasi ID
if (!$id || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}

// Inisialisasi wishlist jika belum ada
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Konversi ID ke integer
$id = (int)$id;

// Toggle wishlist (tambah jika belum ada, hapus jika sudah ada)
if (in_array($id, $_SESSION['wishlist'])) {
    // Hapus dari wishlist
    $_SESSION['wishlist'] = array_filter($_SESSION['wishlist'], function($item) use ($id) {
        return $item !== $id;
    });
    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // Reset index array
} else {
    // Tambah ke wishlist
    $_SESSION['wishlist'][] = $id;
}

// Kembali ke halaman sebelumnya
$referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $referer");
exit;