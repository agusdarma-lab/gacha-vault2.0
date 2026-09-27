<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../gacha.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = rollGacha($pdo, $user_id);

if ($result['success']) {
    $_SESSION['gacha_result'] = [
        'roll'   => $result['roll'],
        'reward' => $result['reward']
    ];
} else {
    $_SESSION['gacha_error'] = $result['message'];
}

header("Location: ../gacha.php");
exit;