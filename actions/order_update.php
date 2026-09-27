<?php
// actions/order_update.php
session_start();
require_once __DIR__ . '/../config/database.php';

// 1. Pastikan pengguna telah login dan request dikirim via POST
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

$user_id     = $_SESSION['user_id'];
$order_id    = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$next_status = trim($_POST['next_status'] ?? '');

if (!$order_id || empty($next_status)) {
    header("Location: ../index.php");
    exit;
}

try {
    // 2. Ambil data pesanan, pembeli, penjual, dan barangnya
    $stmt = $pdo->prepare("
        SELECT 
            orders.id,
            orders.status AS current_status,
            orders.buyer_id,
            orders.item_id,
            items.seller_id
        FROM orders
        JOIN items ON orders.item_id = items.id
        WHERE orders.id = :order_id
        LIMIT 1
    ");
    $stmt->execute(['order_id' => $order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        die("Pesanan tidak ditemukan.");
    }

    $buyer_id  = $order['buyer_id'];
    $seller_id = $order['seller_id'];
    $current   = $order['current_status'];
    $item_id   = $order['item_id'];

    // 3. Validasi alur transisi status dan otoritas pihak terkait

    // AKSI A: Pembeli klik "Saya Sudah Bayar" (Pending -> Paid)
    if ($next_status === 'Paid') {
        if ($user_id != $buyer_id) {
            die("Hanya pembeli yang dapat mengonfirmasi pembayaran.");
        }
        if ($current !== 'Pending') {
            $_SESSION['order_error'] = "Status pesanan tidak valid untuk dikonfirmasi bayar.";
            header("Location: ../dashboard_buyer.php");
            exit;
        }

        $upd = $pdo->prepare("UPDATE orders SET status = 'Paid' WHERE id = :order_id");
        $upd->execute(['order_id' => $order_id]);

        $_SESSION['order_success'] = "Pembayaran dikonfirmasi! Menunggu penjual menyerahkan paket ke kurir isekai.";
        header("Location: ../dashboard_buyer.php");
        exit;
    }

    // AKSI B: Penjual klik "Panggil Kurir Isekai" (Paid -> Shipping)
    elseif ($next_status === 'Shipping') {
        if ($user_id != $seller_id) {
            die("Hanya penjual yang dapat memproses pengiriman barang.");
        }
        if ($current !== 'Paid') {
            $_SESSION['error_item'] = "Pesanan belum dibayar oleh pembeli.";
            header("Location: ../dashboard_seller.php");
            exit;
        }

        $upd = $pdo->prepare("UPDATE orders SET status = 'Shipping' WHERE id = :order_id");
        $upd->execute(['order_id' => $order_id]);

        $_SESSION['success_item'] = "Paket berhasil diserahkan! Barang sedang dikawal party petualang menuju pembeli.";
        header("Location: ../dashboard_seller.php");
        exit;
    }

    // AKSI C: Pembeli klik "Paket Diterima" (Shipping -> Completed)
    elseif ($next_status === 'Completed') {
        if ($user_id != $buyer_id) {
            die("Hanya pembeli yang dapat mengonfirmasi penerimaan paket.");
        }
        if ($current !== 'Shipping') {
            $_SESSION['order_error'] = "Pesanan belum dalam status pengiriman.";
            header("Location: ../dashboard_buyer.php");
            exit;
        }

        // Jalankan Database Transaction untuk menjaga konsistensi poin dan status barang
        $pdo->beginTransaction();

        // 1. Update status pesanan menjadi Completed
        $upd_order = $pdo->prepare("UPDATE orders SET status = 'Completed' WHERE id = :order_id");
        $upd_order->execute(['order_id' => $order_id]);

        // 2. Update status barang menjadi Sold secara permanen
        $upd_item = $pdo->prepare("UPDATE items SET status = 'Sold' WHERE id = :item_id");
        $upd_item->execute(['item_id' => $item_id]);

        // 3. Tambahkan bonus poin Gacha (masing-masing 50 poin) untuk Pembeli & Penjual
        $reward_points = 50;

        $add_buyer_points = $pdo->prepare("
            UPDATE users 
            SET gacha_points = gacha_points + :pts 
            WHERE id = :buyer_id
        ");
        $add_buyer_points->execute(['pts' => $reward_points, 'buyer_id' => $buyer_id]);

        $add_seller_points = $pdo->prepare("
            UPDATE users 
            SET gacha_points = gacha_points + :pts 
            WHERE id = :seller_id
        ");
        $add_seller_points->execute(['pts' => $reward_points, 'seller_id' => $seller_id]);

        $pdo->commit();

        // Perbarui poin di sesi aktif pembeli saat ini
        $_SESSION['gacha_points'] = ($_SESSION['gacha_points'] ?? 0) + $reward_points;

        $_SESSION['order_success'] = "Misi pengawalan selesai! Paket diterima dan kamu mendapatkan +{$reward_points} Gacha Points!";
        header("Location: ../dashboard_buyer.php");
        exit;
    }

    else {
        die("Transisi status tidak valid.");
    }

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Gangguan saat memperbarui transaksi: " . $e->getMessage());
}