<?php
// actions/gacha_claim.php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../gacha_history.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$gacha_id = filter_input(INPUT_POST, 'gacha_id', FILTER_VALIDATE_INT);
$address  = trim($_POST['address'] ?? '');

if (!$gacha_id || empty($address)) {
    $_SESSION['claim_error'] = "Silakan masukkan alamat pengiriman dengan lengkap.";
    header("Location: ../gacha_history.php");
    exit;
}

try {
    // Pastikan hadiah milik user bersangkutan dan belum pernah diklaim
    $check_stmt = $pdo->prepare("
        SELECT id FROM user_gachas 
        WHERE id = :id AND user_id = :user_id AND status = 'Unclaimed' AND type = 'Physical'
        LIMIT 1
    ");
    $check_stmt->execute(['id' => $gacha_id, 'user_id' => $user_id]);

    if (!$check_stmt->fetch()) {
        $_SESSION['claim_error'] = "Hadiah tidak valid atau sudah pernah diklaim.";
        header("Location: ../gacha_history.php");
        exit;
    }

    // Update alamat dan ubah status langsung menjadi Claimed
    $upd = $pdo->prepare("
        UPDATE user_gachas 
        SET shipping_address = :address, status = 'Claimed' 
        WHERE id = :id AND user_id = :user_id
    ");
    $upd->execute([
        'address' => $address,
        'id'      => $gacha_id,
        'user_id' => $user_id
    ]);

    $_SESSION['claim_success'] = "Klaim berhasil! Paket fisik akan segera dikirimkan ke alamat tujuan.";
    header("Location: ../gacha_history.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['claim_error'] = "Gangguan server: " . $e->getMessage();
    header("Location: ../gacha_history.php");
    exit;
}