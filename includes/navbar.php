<?php
$base_url = (isset($is_subfolder) && $is_subfolder) ? "../" : "";

$is_logged_in = isset($_SESSION['user_id']);
$user_points  = $_SESSION['gacha_points'] ?? 0;
$user_name    = $_SESSION['username'] ?? 'User';
?>

<header>
    <div class="navbar">
        <a href="<?= $base_url; ?>index.php" class="logo">
            Gacha<span>Vault</span>
        </a>

        <form action="<?= $base_url; ?>index.php" method="GET" class="search-form">
            <input
                type="text"
                name="q"
                class="search-input"
                placeholder="Cari figur, aksta, TCG, atau nama anime..."
                value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
        </form>

        <div class="nav-actions">
            <?php if ($is_logged_in): ?>
                <a href="<?= $base_url; ?>gacha.php" class="gacha-badge" title="Tarik Gacha Hadiah Koleksi">
                    <i class="fas fa-coins"></i> <?= number_format($user_points); ?> P
                </a>

                <a href="<?= $base_url; ?>dashboard_buyer.php" class="btn btn-outline" style="color: var(--white); border-color: rgba(255,255,255,0.4); padding: 6px 12px; font-size: 0.8rem;" title="Pesanan & Wishlist Saya">
                    <i class="fas fa-cart-shopping"></i> Pesanan
                </a>

                <a href="<?= $base_url; ?>dashboard_seller.php" class="btn btn-outline" style="color: var(--white); border-color: rgba(255,255,255,0.4); padding: 6px 12px; font-size: 0.8rem;" title="Etalase Toko Saya">
                    <i class="fas fa-box-open"></i> Toko
                </a>

                <a href="<?= $base_url; ?>profile.php?id=<?= $_SESSION['user_id']; ?>" class="btn btn-outline" style="color: var(--white); border-color: rgba(255,255,255,0.4); padding: 6px 12px; font-size: 0.8rem;" title="Lihat Profil & Etalase Saya">
                    <i class="fas fa-user"></i> Profil
                </a>

                <a href="<?= $base_url; ?>actions/auth_logout.php" class="btn btn-primary" style="padding: 6px 10px; font-size: 0.8rem;" title="Keluar">
                    Logout
                </a>

            <?php else: ?>
                <a href="<?= $base_url; ?>auth/login.php" class="btn btn-outline" style="color: var(--white); border-color: var(--white); padding: 6px 14px; font-size: 0.85rem;">
                    Masuk
                </a>
                <a href="<?= $base_url; ?>auth/register.php" class="btn btn-primary" style="padding: 6px 14px; font-size: 0.85rem;">
                    Daftar
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>