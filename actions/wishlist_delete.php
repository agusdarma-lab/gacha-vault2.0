<?php
// actions/wishlist_delete.php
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

$user_id = $_SESSION['user_id'];
$wish_id = filter_input(INPUT_POST, 'wish_id', FILTER_VALIDATE_INT);

if (!$wish_id) {
    header("Location: ../dashboard_buyer.php");
    exit;
}

try {
    // Hapus hanya jika wishlist tersebut benar-benar milik pengguna yang sedang login
    $del_stmt = $pdo->prepare("DELETE FROM wishlists WHERE id = :id AND user_id = :user_id");
    $del_stmt->execute([
        'id'      => $wish_id,
        'user_id' => $user_id
    ]);

    $_SESSION['wish_success'] = "Item berhasil dihapus dari daftar buruan.";
    header("Location: ../dashboard_buyer.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['wish_error'] = "Gangguan saat menghapus wishlist: " . $e->getMessage();
    header("Location: ../dashboard_buyer.php");
    exit;
}