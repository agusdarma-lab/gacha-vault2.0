<?php
// actions/auth_login.php
session_start();
require_once __DIR__ . '/../config/database.php';

// Pastikan request menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../auth/login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input dasar
if (empty($username) || empty($password)) {
    $_SESSION['error_login'] = "Username dan kata sandi wajib diisi.";
    header("Location: ../auth/login.php");
    exit;
}

try {
    // Ambil data user berdasarkan username
    $stmt = $pdo->prepare("SELECT id, username, password, gacha_points, role FROM users WHERE username = :username LIMIT 1");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    // Verifikasi keberadaan user dan kecocokan password hash
    if ($user && password_verify($password, $user['password'])) {
        // Regenerasi session ID untuk mencegah serangan Session Fixation
        session_regenerate_id(true);

        // Set variabel session pengguna
        $_SESSION['user_id']      = $user['id'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['gacha_points'] = $user['gacha_points'];
        $_SESSION['role']         = $user['role'];

        // Arahkan ke halaman beranda
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['error_login'] = "Username atau kata sandi salah.";
        header("Location: ../auth/login.php");
        exit;
    }

} catch (PDOException $e) {
    $_SESSION['error_login'] = "Terjadi gangguan sistem: " . $e->getMessage();
    header("Location: ../auth/login.php");
    exit;
}