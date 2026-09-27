<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../auth/register.php");
    exit;
}

$username         = trim($_POST['username'] ?? '');
$password         = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

if (empty($username) || empty($password) || empty($password_confirm)) {
    $_SESSION['error_register'] = "Seluruh kolom wajib diisi.";
    header("Location: ../auth/register.php");
    exit;
}

if (strlen($username) < 4) {
    $_SESSION['error_register'] = "Username minimal harus terdiri dari 4 karakter.";
    header("Location: ../auth/register.php");
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['error_register'] = "Kata sandi minimal harus terdiri dari 6 karakter.";
    header("Location: ../auth/register.php");
    exit;
}

if ($password !== $password_confirm) {
    $_SESSION['error_register'] = "Konfirmasi kata sandi tidak cocok.";
    header("Location: ../auth/register.php");
    exit;
}

try {
    $check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
    $check_stmt->execute(['username' => $username]);
    
    if ($check_stmt->fetch()) {
        $_SESSION['error_register'] = "Username sudah digunakan, silakan pilih yang lain.";
        header("Location: ../auth/register.php");
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $initial_points = 100;

    $insert_stmt = $pdo->prepare("
        INSERT INTO users (username, password, gacha_points, role) 
        VALUES (:username, :password, :gacha_points, 'user')
    ");
    $insert_stmt->execute([
        'username'     => $username,
        'password'     => $password_hash,
        'gacha_points' => $initial_points
    ]);

    $_SESSION['success_login'] = "Akun berhasil dibuat! Silakan masuk dengan akun barumu.";
    header("Location: ../auth/login.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['error_register'] = "Terjadi gangguan sistem: " . $e->getMessage();
    header("Location: ../auth/register.php");
    exit;
}