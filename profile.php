<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_user_id = $_SESSION['user_id'] ?? null;

$profile_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$profile_id && $current_user_id) {
    $profile_id = $current_user_id;
}

if (!$profile_id) {
    $_SESSION['error_login'] = "Silakan login terlebih dahulu untuk melihat profil tokomu.";
    header("Location: auth/login.php");
    exit;
}

try {
    $user_stmt = $pdo->prepare("SELECT id, username, gacha_points, role, created_at FROM users WHERE id = :id LIMIT 1");
    $user_stmt->execute(['id' => $profile_id]);
    $profile_user = $user_stmt->fetch();

    if (!$profile_user) {
        die("Profil pengguna atau toko tidak ditemukan.");
    }

    $items_stmt = $pdo->prepare("
        SELECT 
            items.*, 
            categories.name AS category_name 
        FROM items
        JOIN categories ON items.category_id = categories.id
        WHERE items.seller_id = :seller_id AND items.status = 'Available'
        ORDER BY items.created_at DESC
    ");
    $items_stmt->execute(['seller_id' => $profile_id]);
    $seller_items = $items_stmt->fetchAll();

    $rep_stmt = $pdo->prepare("
        SELECT COUNT(orders.id) AS total_sales
        FROM orders
        JOIN items ON orders.item_id = items.id
        WHERE items.seller_id = :seller_id AND orders.status = 'Completed'
    ");
    $rep_stmt->execute(['seller_id' => $profile_id]);
    $reputation = $rep_stmt->fetch();
    $total_sales = $reputation['total_sales'] ?? 0;
} catch (PDOException $e) {
    die("Terjadi gangguan saat memuat profil: " . $e->getMessage());
}

$is_own_profile = ($current_user_id && $current_user_id == $profile_id);

$match_data = [
    'percentage'     => 0,
    'total_matches'  => 0,
    'total_wishlist' => 0
];

if ($current_user_id && !$is_own_profile) {
    $match_data = calculateMatchPercentage($pdo, $current_user_id, $profile_id);
}

$page_title = $is_own_profile ? "Profil Saya: " . htmlspecialchars($profile_user['username']) : "Etalase Toko: " . htmlspecialchars($profile_user['username']);
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">

    <div style="margin-bottom: 16px;">
        <a href="index.php" style="color: var(--ai-iro); font-size: 0.9rem; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Kembali ke Bursa Katalog
        </a>
    </div>

    <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 24px; margin-bottom: 30px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px;">

        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 68px; height: 68px; border-radius: 50%; background-color: var(--tetsukon); color: var(--white); display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; border: 3px solid var(--akane-iro);">
                <?= strtoupper(substr($profile_user['username'], 0, 1)); ?>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <h1 style="font-size: 1.45rem; color: var(--shikkoku); font-weight: 700;">
                        <?= htmlspecialchars($profile_user['username']); ?>
                    </h1>
                    <?php if ($profile_user['role'] === 'admin'): ?>
                        <span class="status-pill" style="background-color: var(--akane-iro); color: var(--white); font-size: 0.7rem;">Admin Vault</span>
                    <?php endif; ?>
                </div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 3px;">
                    Bergabung sejak: <?= date('d M Y', strtotime($profile_user['created_at'])); ?> &bull;
                    <strong style="color: #2E7D32;"><i class="fas fa-check"></i> <?= $total_sales; ?> Transaksi Berhasil</strong>
                </div>
            </div>
        </div>

        <div>
            <?php if ($is_own_profile): ?>
                <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                    <a href="dashboard_seller.php" class="btn btn-primary" style="font-size: 0.85rem;">
                        <i class="fas fa-box-open"></i> Kelola Etalase Jualan
                    </a>
                    <a href="dashboard_buyer.php" class="btn btn-secondary" style="font-size: 0.85rem;">
                        <i class="fas fa-clipboard-list"></i> Pesanan &amp; Wishlist
                    </a>
                </div>
            <?php elseif ($current_user_id): ?>
                <div style="background-color: var(--geppaku); border: 1px solid var(--gray-border); padding: 12px 18px; border-radius: 8px; text-align: right;">
                    <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 4px;">
                        Kecocokan dengan Wishlist-mu
                    </div>
                    <div class="match-indicator" style="font-size: 0.95rem; padding: 6px 14px;">
                        <i class="fas fa-star"></i> <?= $match_data['percentage']; ?>% Match
                    </div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">
                        (<?= $match_data['total_matches']; ?> dari <?= $match_data['total_wishlist']; ?> buruan wishlist tersedia di sini)
                    </div>
                </div>
            <?php else: ?>
                <div style="font-size: 0.85rem; color: var(--text-muted); background-color: var(--geppaku); padding: 10px 14px; border-radius: 6px;">
                    <a href="auth/login.php" style="color: var(--ai-iro); font-weight: 600;">Masuk</a> untuk mengintip persentase kecocokan wishlist.
                </div>
            <?php endif; ?>
        </div>

    </div>

    <div class="section-header">
        <div class="section-title">
            <?= $is_own_profile ? 'Koleksi Aktif di Etalasemu' : 'Koleksi Siap Pinang dari ' . htmlspecialchars($profile_user['username']); ?> (<?= count($seller_items); ?>)
        </div>
        <?php if ($is_own_profile): ?>
            <a href="dashboard_seller.php#form-tambah" style="font-size: 0.85rem; color: var(--akane-iro); font-weight: 600;">
                <i class="fas fa-plus"></i> Tambah Koleksi Baru
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($seller_items)): ?>
        <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 40px 20px; text-align: center; color: var(--text-muted); font-size: 0.85rem;">
            <?= $is_own_profile ? 'Kamu belum memiliki barang yang siap dijual. Daftarkan koleksimu lewat panel penjual!' : 'Kolektor ini sedang tidak memiliki barang aktif di bursa.'; ?>
        </div>
    <?php else: ?>
        <div class="grid-katalog">
            <?php foreach ($seller_items as $item): ?>
                <?php
                $image_src = filter_var($item['image_path'], FILTER_VALIDATE_URL)
                    ? $item['image_path']
                    : 'assets/uploads/' . $item['image_path'];
                ?>
                <div class="card">
                    <div class="card-media">
                        <span class="condition-badge badge-<?= strtolower($item['condition_badge']); ?>">
                            <?= htmlspecialchars($item['condition_badge']); ?>
                        </span>

                        <img
                            src="<?= htmlspecialchars($image_src); ?>"
                            alt="<?= htmlspecialchars($item['title']); ?>"
                            class="card-img <?= $item['is_mystery'] ? 'mystery-blur' : ''; ?>"
                            onerror="this.src='https://images.unsplash.com/photo-1578632767115-351597cf2477?w=500&auto=format&fit=crop&q=60';">

                        <?php if ($item['is_mystery']): ?>
                            <div class="mystery-badge-overlay"><i class="fas fa-question"></i> Mystery Box</div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body">
                        <div class="item-category">
                            <?= htmlspecialchars($item['category_name']); ?> &bull; <?= htmlspecialchars($item['series']); ?>
                        </div>
                        <h2 class="item-title" title="<?= htmlspecialchars($item['title']); ?>">
                            <?= htmlspecialchars($item['title']); ?>
                        </h2>
                        <div class="item-price">
                            Rp <?= number_format($item['price'], 0, ',', '.'); ?>
                        </div>

                        <div class="card-footer">
                            <span class="seller-info" style="color: #2E7D32; font-weight: 600;">Tersedia</span>
                            <a href="detail.php?id=<?= $item['id']; ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">
                                Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>