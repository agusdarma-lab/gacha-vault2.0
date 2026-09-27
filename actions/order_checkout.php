<?php
// actions/order_checkout.php
session_start();
require_once __DIR__ . '/../config/database.php';

// 1. Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_login'] = "Silakan masuk ke akun terlebih dahulu sebelum membeli barang.";
    header("Location: ../auth/login.php");
    exit;
}

// 2. Pastikan metode pengiriman data adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];
$item_id  = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);

if (!$item_id) {
    header("Location: ../index.php");
    exit;
}

try {
    // 3. Mulai Database Transaction untuk mencegah race condition (dobel order)
    $pdo->beginTransaction();

    // Periksa status dan kepemilikan barang
    $stmt = $pdo->prepare("
        SELECT id, seller_id, title, price, status 
        FROM items 
        WHERE id = :id 
        FOR UPDATE
    ");
    $stmt->execute(['id' => $item_id]);
    $item = $stmt->fetch();

    // Validasi keberadaan barang
    if (!$item) {
        $pdo->rollBack();
        die("Barang tidak ditemukan di katalog.");
    }

    // Cegah penjual membeli barang miliknya sendiri
    if ($item['seller_id'] == $buyer_id) {
        $pdo->rollBack();
        die("Kamu tidak dapat membeli barang jualanmu sendiri.");
    }

    // Pastikan barang masih berstatus 'Available'
    if ($item['status'] !== 'Available') {
        $pdo->rollBack();
        $_SESSION['order_error'] = "Maaf, barang ini baru saja dipesan oleh pembeli lain.";
        header("Location: ../detail.php?id=" . $item_id);
        exit;
    }

    // 4. Ubah status barang di tabel items menjadi 'Booked'
    $update_item = $pdo->prepare("UPDATE items SET status = 'Booked' WHERE id = :id");
    $update_item->execute(['id' => $item_id]);

    // 5. Masukkan data pesanan baru ke tabel orders (Status awal: Pending)
    $create_order = $pdo->prepare("
        INSERT INTO orders (buyer_id, item_id, status) 
        VALUES (:buyer_id, :item_id, 'Pending')
    ");
    $create_order->execute([
        'buyer_id' => $buyer_id,
        'item_id'  => $item_id
    ]);

    // Simpan semua perubahan
    $pdo->commit();

    $_SESSION['order_success'] = "Pesanan berhasil dibuat! Segera konfirmasi pembayaran dummy untuk memanggil kurir isekai.";
    header("Location: ../dashboard_buyer.php");
    exit;
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Gangguan saat memproses pesanan: " . $e->getMessage());
}
