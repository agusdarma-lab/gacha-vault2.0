<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$site_title = isset($page_title) ? htmlspecialchars($page_title) . " - GachaVault" : "GachaVault - Marketplace Koleksi Jejepangan";

$base_url = (isset($is_subfolder) && $is_subfolder) ? "../" : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $site_title; ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/style.css">
</head>
<body>

    <?php include __DIR__ . '/navbar.php'; ?>

    <main>