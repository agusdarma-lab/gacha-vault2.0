<?php
// actions/item_add.php
session_start();
require_once __DIR__ . '/../config/database.php';

// 1. Pastikan pengguna telah login dan request dikirim via metode POST
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard_seller.php");
    exit;
}

$seller_id        = $_SESSION['user_id'];
$title            = trim($_POST['title'] ?? '');
$series           = trim($_POST['series'] ?? '');
$category_id      = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$price            = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_INT);
$condition_badge  = $_POST['condition_badge'] ?? '';
$is_mystery       = isset($_POST['is_mystery']) ? 1 : 0;

// 2. Validasi kelengkapan isian form dasar
if (empty($title) || empty($series) || empty($category_id) || empty($price) || empty($condition_badge)) {
    $_SESSION['error_item'] = "Semua kolom bertanda wajib harus diisi dengan benar.";
    header("Location: ../dashboard_seller.php#form-tambah");
    exit;
}

// Validasi ENUM kondisi sertifikasi
$allowed_conditions = ['MIB', 'BIB', 'Loose'];
if (!in_array($condition_badge, $allowed_conditions)) {
    $_SESSION['error_item'] = "Pilihan kondisi sertifikasi tidak valid.";
    header("Location: ../dashboard_seller.php#form-tambah");
    exit;
}

// 3. Validasi dan penanganan unggah berkas foto barang
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['error_item'] = "Silakan pilih dan unggah foto fisik barang jualanmu.";
    header("Location: ../dashboard_seller.php#form-tambah");
    exit;
}

$file_tmp   = $_FILES['image']['tmp_name'];
$file_size  = $_FILES['image']['size'];
$file_name  = $_FILES['image']['name'];
$file_ext   = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

// Batasi format gambar yang diizinkan
$allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
if (!in_array($file_ext, $allowed_ext)) {
    $_SESSION['error_item'] = "Format file tidak didukung! Gunakan format JPG, PNG, atau WEBP.";
    header("Location: ../dashboard_seller.php#form-tambah");
    exit;
}

// Batasi ukuran maksimal file (2 MB = 2.097.152 bytes)
if ($file_size > 2097152) {
    $_SESSION['error_item'] = "Ukuran gambar terlalu besar! Maksimal ukuran file adalah 2 MB.";
    header("Location: ../dashboard_seller.php#form-tambah");
    exit;
}

// Siapkan folder tujuan unggahan
$upload_dir = __DIR__ . '/../assets/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Buat nama unik agar nama file lama tidak tertimpa
$new_filename = 'item_' . time() . '_' . uniqid() . '.' . $file_ext;
$target_file  = $upload_dir . $new_filename;

if (!move_uploaded_file($file_tmp, $target_file)) {
    $_SESSION['error_item'] = "Gagal memindahkan file gambar ke server. Periksa hak akses folder uploads.";
    header("Location: ../dashboard_seller.php#form-tambah");
    exit;
}

// 4. Simpan data barang baru ke basis data
try {
    $stmt = $pdo->prepare("
        INSERT INTO items (
            seller_id, 
            category_id, 
            title, 
            series, 
            price, 
            condition_badge, 
            image_path, 
            is_mystery, 
            status
        ) VALUES (
            :seller_id, 
            :category_id, 
            :title, 
            :series, 
            :price, 
            :condition_badge, 
            :image_path, 
            :is_mystery, 
            'Available'
        )
    ");

    $stmt->execute([
        'seller_id'       => $seller_id,
        'category_id'     => $category_id,
        'title'           => $title,
        'series'          => $series,
        'price'           => $price,
        'condition_badge' => $condition_badge,
        'image_path'      => $new_filename,
        'is_mystery'      => $is_mystery
    ]);

    $_SESSION['success_item'] = "Barang jualan berhasil diterbitkan ke bursa katalog!";
    header("Location: ../dashboard_seller.php");
    exit;
} catch (PDOException $e) {
    // Hapus file yang sempat terunggah jika eksekusi SQL gagal
    if (file_exists($target_file)) {
        unlink($target_file);
    }

    $_SESSION['error_item'] = "Gangguan database saat menyimpan barang: " . $e->getMessage();
    header("Location: ../dashboard_seller.php#form-tambah");
    exit;
}
