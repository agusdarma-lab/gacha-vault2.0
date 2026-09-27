<?php
require_once __DIR__ . '/config/database.php';

$page_title = "Edit Koleksi Jualan";
require_once __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$item_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$item_id) {
    header("Location: dashboard_seller.php");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id AND seller_id = :seller_id LIMIT 1");
    $stmt->execute(['id' => $item_id, 'seller_id' => $user_id]);
    $item = $stmt->fetch();

    if (!$item) {
        die("Barang tidak ditemukan atau kamu tidak memiliki izin mengeditnya.");
    }

    if ($item['status'] !== 'Available') {
        die("Barang sedang dalam proses transaksi atau telah terjual dan tidak dapat diubah.");
    }

    $cat_stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $cat_stmt->fetchAll();

} catch (PDOException $e) {
    die("Gangguan database: " . $e->getMessage());
}

$error_msg = $_SESSION['error_item_edit'] ?? '';
unset($_SESSION['error_item_edit']);

$image_src = filter_var($item['image_path'], FILTER_VALIDATE_URL) 
    ? $item['image_path'] 
    : 'assets/uploads/' . $item['image_path'];
?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">

    <div style="margin-bottom: 16px;">
        <a href="dashboard_seller.php" style="color: var(--ai-iro); font-size: 0.9rem; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Kembali ke Panel Penjual
        </a>
    </div>

    <div class="form-box" style="max-width: 650px; margin: 0 auto;">
        <h2 style="font-size: 1.3rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 6px; text-align: center;">
            Edit Spesifikasi Koleksi
        </h2>
        <p style="color: var(--text-muted); font-size: 0.85rem; text-align: center; margin-bottom: 20px;">
            Perbarui rincian, harga, atau foto dari etalase barangmu.
        </p>

        <?php if (!empty($error_msg)): ?>
            <div style="background-color: #FEE2E2; border: 1px solid var(--akane-iro); color: var(--akane-iro); padding: 10px 14px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 18px;">
                <?= htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <form action="actions/item_update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="item_id" value="<?= $item['id']; ?>">

            <div class="form-group">
                <label for="title" class="form-label">Nama Koleksi / Judul Barang</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    class="form-control" 
                    value="<?= htmlspecialchars($item['title']); ?>" 
                    required
                >
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label for="series" class="form-label">Asal Seri Anime / Game</label>
                    <input 
                        type="text" 
                        id="series" 
                        name="series" 
                        class="form-control" 
                        value="<?= htmlspecialchars($item['series']); ?>" 
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>" <?= ($cat['id'] == $item['category_id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label for="price" class="form-label">Harga Pinang (Rp)</label>
                    <input 
                        type="number" 
                        id="price" 
                        name="price" 
                        class="form-control" 
                        value="<?= $item['price']; ?>" 
                        min="1000" 
                        step="1000" 
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="condition_badge" class="form-label">Kondisi Sertifikasi</label>
                    <select id="condition_badge" name="condition_badge" class="form-control" required>
                        <option value="MIB" <?= ($item['condition_badge'] === 'MIB') ? 'selected' : ''; ?>>MIB (Mint In Box)</option>
                        <option value="BIB" <?= ($item['condition_badge'] === 'BIB') ? 'selected' : ''; ?>>BIB (Back In Box)</option>
                        <option value="Loose" <?= ($item['condition_badge'] === 'Loose') ? 'selected' : ''; ?>>Loose (Batangan / No Box)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Foto Barang Saat Ini</label>
                <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 10px;">
                    <img 
                        src="<?= htmlspecialchars($image_src); ?>" 
                        alt="Foto Sekarang" 
                        style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid var(--gray-border);"
                        onerror="this.src='https://images.unsplash.com/photo-1578632767115-351597cf2477?w=100&auto=format&fit=crop&q=60';"
                    >
                    <span style="font-size: 0.8rem; color: var(--text-muted);">
                        Biarkan input foto di bawah kosong jika tidak ingin mengganti gambar.
                    </span>
                </div>
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    class="form-control" 
                    accept="image/jpeg,image/png,image/webp"
                >
            </div>

            <div style="background-color: rgba(14, 91, 142, 0.08); border: 1px dashed var(--ai-iro); padding: 12px 14px; border-radius: 6px; margin-bottom: 20px;">
                <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_mystery" value="1" <?= $item['is_mystery'] ? 'checked' : ''; ?> style="margin-top: 3px;">
                    <div>
                        <strong style="color: var(--tetsukon); font-size: 0.85rem;">Mystery Box Aktif</strong>
                        <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 2px;">
                            Beri efek sensor blur rahasia pada foto di etalase bursa katalog.
                        </p>
                    </div>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px; font-weight: 700;">
                Simpan Pembaruan Barang
            </button>
        </form>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>