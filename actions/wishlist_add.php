<?php
// actions/wishlist_add.php
session_start();
require_once __DIR__ . '/../config/database.php';

// Pastikan pengguna telah login dan request dikirim via POST
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard_buyer.php");
    exit;
}

$user_id     = $_SESSION['user_id'];
$category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$series_name = trim($_POST['series_name'] ?? '');

// Validasi input
if (empty($category_id) || empty($series_name)) {
    $_SESSION['wish_error'] = "Pilih kategori dan masukkan nama seri anime buruanmu.";
    header("Location: ../dashboard_buyer.php");
    exit;
}

try {
    // Cegah duplikasi wishlist yang persis sama untuk user yang sama
    $check_stmt = $pdo->prepare("
        SELECT id FROM wishlists 
        WHERE user_id = :user_id AND category_id = :category_id AND LOWER(series_name) = LOWER(:series_name)
        LIMIT 1
    ");
    $check_stmt->execute([
        'user_id'     => $user_id,
        'category_id' => $category_id,
        'series_name' => $series_name
    ]);

    if ($check_stmt->fetch()) {
        $_SESSION['wish_error'] = "Item dengan kategori dan seri anime ini sudah ada di wishlist-mu.";
        header("Location: ../dashboard_buyer.php");
        exit;
    }

    // Insert data ke tabel wishlists
    $insert_stmt = $pdo->prepare("
        INSERT INTO wishlists (user_id, category_id, series_name) 
        VALUES (:user_id, :category_id, :series_name)
    ");
    $insert_stmt->execute([
        'user_id'     => $user_id,
        'category_id' => $category_id,
        'series_name' => $series_name
    ]);

    $_SESSION['wish_success'] = "Item berhasil ditambahkan ke wishlist buruan!";
    header("Location: ../dashboard_buyer.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['wish_error'] = "Gangguan database saat menyimpan wishlist: " . $e->getMessage();
    header("Location: ../dashboard_buyer.php");
    exit;
}