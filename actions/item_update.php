<?php
// actions/item_update.php
session_start();
require_once __DIR__ . '/../config/database.php';

// Pastikan login dan request via POST
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard_seller.php");
    exit;
}

$seller_id        = $_SESSION['user_id'];
$item_id          = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$title            = trim($_POST['title'] ?? '');
$series           = trim($_POST['series'] ?? '');
$category_id      = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$price            = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_INT);
$condition_badge  = $_POST['condition_badge'] ?? '';
$is_mystery       = isset($_POST['is_mystery']) ? 1 : 0;

if (!$item_id || empty($title) || empty($series) || empty($category_id) || empty($price) || empty($condition_badge)) {
    $_SESSION['error_item_edit'] = "Semua kolom bertanda wajib harus diisi.";
    header("Location: ../item_edit.php?id=" . $item_id);
    exit;
}

$allowed_conditions = ['MIB', 'BIB', 'Loose'];
if (!in_array($condition_badge, $allowed_conditions)) {
    $_SESSION['error_item_edit'] = "Kondisi barang tidak valid.";
    header("Location: ../item_edit.php?id=" . $item_id);
    exit;
}

try {
    // Verifikasi kepemilikan barang dan status
    $stmt = $pdo->prepare("SELECT id, image_path, status FROM items WHERE id = :id AND seller_id = :seller_id LIMIT 1");
    $stmt->execute(['id' => $item_id, 'seller_id' => $seller_id]);
    $current_item = $stmt->fetch();

    if (!$current_item) {
        die("Barang tidak ditemukan atau akses ditolak.");
    }

    if ($current_item['status'] !== 'Available') {
        die("Barang sedang dipesan atau telah terjual.");
    }

    $image_to_save = $current_item['image_path'];

    // Cek apakah ada file foto baru yang diunggah
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp  = $_FILES['image']['tmp_name'];
        $file_size = $_FILES['image']['size'];
        $file_name = $_FILES['image']['name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($file_ext, $allowed_ext)) {
            $_SESSION['error_item_edit'] = "Format foto tidak didukung (Gunakan JPG, PNG, atau WEBP).";
            header("Location: ../item_edit.php?id=" . $item_id);
            exit;
        }

        if ($file_size > 2097152) { // 2MB
            $_SESSION['error_item_edit'] = "Ukuran gambar melebihi batas 2 MB.";
            header("Location: ../item_edit.php?id=" . $item_id);
            exit;
        }

        $upload_dir   = __DIR__ . '/../assets/uploads/';
        $new_filename = 'item_' . time() . '_' . uniqid() . '.' . $file_ext;
        $target_file  = $upload_dir . $new_filename;

        if (move_uploaded_file($file_tmp, $target_file)) {
            // Hapus berkas gambar fisik lama jika bukan URL internet
            if (!filter_var($current_item['image_path'], FILTER_VALIDATE_URL) && !empty($current_item['image_path'])) {
                $old_file = $upload_dir . $current_item['image_path'];
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            $image_to_save = $new_filename;
        }
    }

    // Eksekusi UPDATE ke database
    $upd_stmt = $pdo->prepare("
        UPDATE items 
        SET 
            category_id = :category_id,
            title = :title,
            series = :series,
            price = :price,
            condition_badge = :condition_badge,
            image_path = :image_path,
            is_mystery = :is_mystery
        WHERE id = :id AND seller_id = :seller_id
    ");

    $upd_stmt->execute([
        'category_id'     => $category_id,
        'title'           => $title,
        'series'          => $series,
        'price'           => $price,
        'condition_badge' => $condition_badge,
        'image_path'      => $image_to_save,
        'is_mystery'      => $is_mystery,
        'id'              => $item_id,
        'seller_id'       => $seller_id
    ]);

    $_SESSION['success_item'] = "Data barang koleksi berhasil diperbarui!";
    header("Location: ../dashboard_seller.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['error_item_edit'] = "Gangguan database saat memperbarui: " . $e->getMessage();
    header("Location: ../item_edit.php?id=" . $item_id);
    exit;
}