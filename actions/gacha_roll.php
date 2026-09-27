<?php
// actions/gacha_roll.php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Pastikan pengguna telah login dan request dikirim melalui metode POST
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../gacha.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Eksekusi fungsi rollGacha yang telah disiapkan di includes/functions.php
$result = rollGacha($pdo, $user_id);

if ($result['success']) {
    $_SESSION['gacha_result'] = [
        'roll'   => $result['roll'],
        'reward' => $result['reward']
    ];
} else {
    $_SESSION['gacha_error'] = $result['message'];
}

// Kembalikan pengguna ke antarmuka mesin gacha
header("Location: ../gacha.php");
exit;