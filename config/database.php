<?php
// config/database.php

// -------------------------------------------------------------------------
// PENGATURAN KREDENSIAL DATABASE
// -------------------------------------------------------------------------

// OPSI 1: KREDENSIAL SERVER LOKAL (XAMPP / Laragon)
$host     = '127.0.0.1';        // atau 'localhost'
$db_name  = 'gacha';       // sesuaikan dengan nama database di phpMyAdmin lokal
$username = 'root';
$password = '';

/*
// OPSI 2: KREDENSIAL HOSTING INFINITYFREE (Aktifkan saat deploy)
// Kredensial ini dapat dilihat di cPanel atau Client Area InfinityFree:
$host     = 'sqlxxx.infinityfree.com'; // Contoh: sql105.infinityfree.com
$db_name  = 'if0_xxxxxxx_gachavault';  // Format nama DB InfinityFree
$username = 'if0_xxxxxxx';             // vPanel Username
$password = 'PasswordAkunHostingAnda';
*/

// -------------------------------------------------------------------------
// INISIALISASI KONEKSI DENGAN PDO
// -------------------------------------------------------------------------
$dsn = "mysql:host={$host};dbname={$db_name};charset=utf8mb4";

$options = [
    // Melempar PDOException jika terjadi error SQL (sangat penting untuk debugging)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

    // Mengembalikan hasil query sebagai array asosiatif secara default ($row['kolom'])
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    // Menonaktifkan emulasi prepared statements agar query diproses native oleh MySQL
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Tampilkan pesan error jika koneksi gagal
    // Catatan: Pada fase produksi/hosting, sembunyikan $e->getMessage() agar tidak mengekspos kredensial
    die("Koneksi database GachaVault gagal: " . $e->getMessage());
}
