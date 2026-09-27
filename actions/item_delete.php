<?php
// actions/item_delete.php
session_start();
require_once __DIR__ . '/../config/database.php';

// 1. Pastikan pengguna sudah login dan metode request adalah POST
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard_seller.php");
    exit;
}

$seller_id = $_SESSION['user_id'];
$item_id   = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);

if (!$item_id) {
    $_SESSION['error_item'] = "ID barang tidak valid.";
    header("Location: ../dashboard_seller.php");
    exit;
}

try {
    // 2. Ambil data barang untuk memverifikasi kepemilikan dan status transaksi
    $stmt = $pdo->prepare("
        SELECT id, image_path, status 
        FROM items 
        WHERE id = :id AND seller_id = :seller_id 
        LIMIT 1
    ");
    $stmt->execute([
        'id'        => $item_id,
        'seller_id' => $seller_id
    ]);
    $item = $stmt->fetch();

    if (!$item) {
        $_SESSION['error_item'] = "Barang tidak ditemukan atau kamu tidak memiliki hak akses.";
        header("Location: ../dashboard_seller.php");
        exit;
    }

    // 3. Cegah penghapusan jika barang sedang dalam proses pesanan/transaksi
    if ($item['status'] !== 'Available') {
        $_SESSION['error_item'] = "Barang tidak dapat dihapus karena sedang dalam status pemesanan atau telah terjual.";
        header("Location: ../dashboard_seller.php");
        exit;
    }

    // 4. Hapus berkas gambar fisik dari server jika bukan gambar URL eksternal
    $image_path = $item['image_path'];
    if (!filter_var($image_path, FILTER_VALIDATE_URL) && !empty($image_path)) {
        $file_full_path = __DIR__ . '/../assets/uploads/' . $image_path;
        if (file_exists($file_full_path)) {
            unlink($file_full_path);
        }
    }

    // 5. Eksekusi penghapusan record dari tabel items
    $del_stmt = $pdo->prepare("DELETE FROM items WHERE id = :id AND seller_id = :seller_id");
    $del_stmt->execute([
        'id'        => $item_id,
        'seller_id' => $seller_id
    ]);

    $_SESSION['success_item'] = "Barang berhasil dihapus dari etalase tokomu.";
    header("Location: ../dashboard_seller.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['error_item'] = "Gangguan database saat menghapus barang: " . $e->getMessage();
    header("Location: ../dashboard_seller.php");
    exit;
}