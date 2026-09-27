<?php
require_once __DIR__ . '/config/database.php';

$item_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$item_id) {
    header("Location: index.php");
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            items.*, 
            categories.name AS category_name,
            users.username AS seller_name,
            users.id AS seller_user_id
        FROM items
        JOIN categories ON items.category_id = categories.id
        JOIN users ON items.seller_id = users.id
        WHERE items.id = :id
        LIMIT 1
    ");
    $stmt->execute(['id' => $item_id]);
    $item = $stmt->fetch();

    if (!$item) {
        die("Barang tidak ditemukan atau telah dihapus oleh penjual.");
    }
} catch (PDOException $e) {
    die("Terjadi gangguan saat memuat data: " . $e->getMessage());
}

$page_title = htmlspecialchars($item['title']);
require_once __DIR__ . '/includes/header.php';

$image_src = filter_var($item['image_path'], FILTER_VALIDATE_URL)
    ? $item['image_path']
    : 'assets/uploads/' . $item['image_path'];

$current_user_id = $_SESSION['user_id'] ?? null;
$is_own_item     = ($current_user_id && $current_user_id == $item['seller_user_id']);
?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">

    <div style="margin-bottom: 20px;">
        <a href="index.php" style="color: var(--ai-iro); font-size: 0.9rem; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Kembali ke Bursa Katalog
        </a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 25px;">

        <div style="position: relative; border-radius: 8px; overflow: hidden; background-color: #f1f3f5; min-height: 380px; display: flex; align-items: center; justify-content: center;">
            <span class="condition-badge badge-<?= strtolower($item['condition_badge']); ?>" style="top: 14px; left: 14px; font-size: 0.8rem; padding: 4px 10px;">
                Kondisi: <?= htmlspecialchars($item['condition_badge']); ?>
            </span>

            <img
                src="<?= htmlspecialchars($image_src); ?>"
                alt="<?= htmlspecialchars($item['title']); ?>"
                class="card-img <?= $item['is_mystery'] ? 'mystery-blur' : ''; ?>"
                style="max-height: 420px; width: 100%; object-fit: contain;"
                onerror="this.src='https://images.unsplash.com/photo-1578632767115-351597cf2477?w=600&auto=format&fit=crop&q=60';">

            <?php if ($item['is_mystery']): ?>
                <div class="mystery-badge-overlay" style="padding: 10px 18px; font-size: 0.9rem;">
                    <i class="fas fa-question"></i> Segel Mystery Box Aktif
                </div>
            <?php endif; ?>
        </div>

        <div style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 6px;">
                    <?= htmlspecialchars($item['category_name']); ?> &bull; Seri: <?= htmlspecialchars($item['series']); ?>
                </div>

                <h1 style="font-size: 1.6rem; color: var(--shikkoku); font-weight: 700; margin-bottom: 12px; line-height: 1.3;">
                    <?= htmlspecialchars($item['title']); ?>
                </h1>

                <div style="font-size: 1.8rem; font-weight: 800; color: var(--akane-iro); margin-bottom: 20px;">
                    Rp <?= number_format($item['price'], 0, ',', '.'); ?>
                </div>

                <div style="background-color: var(--geppaku); border-left: 4px solid var(--tetsukon); padding: 12px 16px; border-radius: 4px; margin-bottom: 25px;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--tetsukon); margin-bottom: 4px;">
                        Keterangan Kondisi: <?= htmlspecialchars($item['condition_badge']); ?>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--shikkoku); line-height: 1.4;">
                        <?php if ($item['condition_badge'] === 'MIB'): ?>
                            <strong>Mint In Box:</strong> Barang masih baru, berada di dalam segel pabrik aslinya, dan belum pernah dipajang.
                        <?php elseif ($item['condition_badge'] === 'BIB'): ?>
                            <strong>Back In Box:</strong> Barang pernah dibuka untuk inspeksi atau dipajang di lemari kaca tertutup, lengkap bersama kemasan aslinya.
                        <?php else: ?>
                            <strong>Loose:</strong> Dijual unit fisik saja tanpa kemasan asli, namun dipastikan dalam kondisi layak koleksi.
                        <?php endif; ?>
                    </p>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid var(--gray-border); border-bottom: 1px solid var(--gray-border); padding: 14px 0; margin-bottom: 25px;">
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Pemilik / Penjual:</div>
                        <div style="font-size: 1rem; font-weight: 700; color: var(--tetsukon);">
                            <i class="fas fa-user"></i> <?= htmlspecialchars($item['seller_name']); ?>
                        </div>
                    </div>
                    <a href="profile.php?id=<?= $item['seller_user_id']; ?>" class="btn btn-outline" style="font-size: 0.8rem; padding: 6px 12px;">
                        Lihat Etalase Toko <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div>
                <?php if ($item['status'] !== 'Available'): ?>
                    <button class="btn" style="width: 100%; padding: 14px; background-color: var(--gray-border); color: var(--text-muted); cursor: not-allowed;" disabled>
                        Barang Sedang Dipesan / Telah Terjual
                    </button>
                <?php elseif ($is_own_item): ?>
                    <a href="dashboard_seller.php" class="btn btn-outline" style="width: 100%; padding: 12px; display: block; text-align: center;">
                        Ini adalah barang jualanmu (Kelola di Panel Penjual)
                    </a>
                <?php else: ?>
                    <form action="actions/order_checkout.php" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin memesan barang koleksi ini?');">
                        <input type="hidden" name="item_id" value="<?= $item['id']; ?>">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 1rem; font-weight: 700; letter-spacing: 0.5px;">
                            <i class="fas fa-cart-shopping"></i> Beli Sekarang (Panggil Kurir Isekai)
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>