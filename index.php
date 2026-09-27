<?php
require_once __DIR__ . '/config/database.php';

$page_title = "";
require_once __DIR__ . '/includes/header.php';

$search_query = trim($_GET['q'] ?? '');
$category_filter = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT);

try {
    $cat_stmt = $pdo->query("SELECT id, name FROM categories ORDER BY id ASC");
    $categories = $cat_stmt->fetchAll();

    $sql = "
        SELECT 
            items.id, 
            items.title, 
            items.series, 
            items.price, 
            items.condition_badge, 
            items.image_path, 
            items.is_mystery, 
            categories.name AS category_name, 
            users.username AS seller_name
        FROM items
        JOIN categories ON items.category_id = categories.id
        JOIN users ON items.seller_id = users.id
        WHERE items.status = 'Available'
    ";

    $params = [];

    if (!empty($category_filter)) {
        $sql .= " AND items.category_id = :category_id";
        $params['category_id'] = $category_filter;
    }

    if (!empty($search_query)) {
        $sql .= " AND (items.title LIKE :search_title OR items.series LIKE :search_series)";
        $params['search_title'] = "%{$search_query}%";
        $params['search_series'] = "%{$search_query}%";
    }

    $sql .= " ORDER BY items.created_at DESC";

    $item_stmt = $pdo->prepare($sql);
    $item_stmt->execute($params);
    $items = $item_stmt->fetchAll();

} catch (PDOException $e) {
    die("Terjadi gangguan saat mengambil data katalog: " . $e->getMessage());
}
?>

<section class="hero">
    <h1>Bursa Koleksi &amp; Barter Wibu Terverifikasi</h1>
    <p>Jual beli barang koleksi anime berlisensi, temukan wishlist tersembunyi, dan kumpulkan poin misi pengawalan kurir isekai.</p>
</section>

<div class="category-container">
    <a href="index.php" class="category-pill <?= empty($category_filter) ? 'active' : ''; ?>">
        Semua Kategori
    </a>
    <?php foreach ($categories as $cat): ?>
        <a 
            href="index.php?cat=<?= $cat['id']; ?><?= !empty($search_query) ? '&q=' . urlencode($search_query) : ''; ?>" 
            class="category-pill <?= ($category_filter == $cat['id']) ? 'active' : ''; ?>"
        >
            <?= htmlspecialchars($cat['name']); ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="container">
    <div class="section-header">
        <div>
            <div class="section-title">
                <?= !empty($search_query) ? 'Hasil Pencarian: "' . htmlspecialchars($search_query) . '"' : 'Etalase Rekomendasi'; ?>
            </div>
            <small style="color: var(--text-muted); font-size: 0.85rem;">
                Ditemukan <?= count($items); ?> barang siap dipinang
            </small>
        </div>
        <?php if (!empty($search_query) || !empty($category_filter)): ?>
            <a href="index.php" style="font-size: 0.85rem; color: var(--akane-iro); font-weight: 600;">
                Reset Filter <i class="fas fa-times"></i>
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($items)): ?>
        <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 40px 20px; text-align: center; margin: 30px 0;">
            <div style="font-size: 2.5rem; margin-bottom: 10px; color: var(--text-muted);">
                <i class="fas fa-magnifying-glass"></i>
            </div>
            <h3 style="color: var(--tetsukon); font-size: 1.1rem; margin-bottom: 6px;">Barang Tidak Ditemukan</h3>
            <p style="color: var(--text-muted); font-size: 0.85rem; max-width: 400px; margin: 0 auto 16px;">
                Belum ada kolektor yang memasukkan barang dengan kategori atau kata kunci tersebut.
            </p>
            <a href="index.php" class="btn btn-outline">Lihat Semua Barang</a>
        </div>
    <?php else: ?>
        <div class="grid-katalog">
            <?php foreach ($items as $item): ?>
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
                            loading="lazy"
                            onerror="this.src='https://images.unsplash.com/photo-1578632767115-351597cf2477?w=500&auto=format&fit=crop&q=60';"
                        >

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
                            <span class="seller-info" title="Penjual: <?= htmlspecialchars($item['seller_name']); ?>">
                                <i class="fas fa-user"></i> <?= htmlspecialchars($item['seller_name']); ?>
                            </span>
                            <a href="detail.php?id=<?= $item['id']; ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>