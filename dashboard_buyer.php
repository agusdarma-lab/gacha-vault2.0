<?php
require_once __DIR__ . '/config/database.php';

$page_title = "Panel Pembeli - Pesanan & Wishlist";
require_once __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$buyer_id    = $_SESSION['user_id'];
$order_error = $_SESSION['order_error'] ?? '';
$order_succ  = $_SESSION['order_success'] ?? '';
$wish_error  = $_SESSION['wish_error'] ?? '';
$wish_succ   = $_SESSION['wish_success'] ?? '';
unset($_SESSION['order_error'], $_SESSION['order_success'], $_SESSION['wish_error'], $_SESSION['wish_success']);

try {
    $orders_stmt = $pdo->prepare("
        SELECT 
            orders.id AS order_id,
            orders.status AS order_status,
            orders.order_date,
            items.id AS item_id,
            items.title AS item_title,
            items.price AS item_price,
            items.image_path,
            items.condition_badge,
            users.username AS seller_name
        FROM orders
        JOIN items ON orders.item_id = items.id
        JOIN users ON items.seller_id = users.id
        WHERE orders.buyer_id = :buyer_id
        ORDER BY orders.order_date DESC
    ");
    $orders_stmt->execute(['buyer_id' => $buyer_id]);
    $my_orders = $orders_stmt->fetchAll();

    $cat_stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $cat_stmt->fetchAll();

    $wish_stmt = $pdo->prepare("
        SELECT 
            wishlists.id AS wish_id,
            wishlists.series_name,
            categories.name AS category_name
        FROM wishlists
        JOIN categories ON wishlists.category_id = categories.id
        WHERE wishlists.user_id = :buyer_id
        ORDER BY wishlists.id DESC
    ");
    $wish_stmt->execute(['buyer_id' => $buyer_id]);
    $my_wishlists = $wish_stmt->fetchAll();

} catch (PDOException $e) {
    die("Gagal memuat data panel pembeli: " . $e->getMessage());
}
?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">

    <div class="section-header">
        <div>
            <h1 class="section-title" style="font-size: 1.5rem;">Panel Aktivitas Pembeli</h1>
            <p style="color: var(--text-muted); font-size: 0.85rem;">
                Pantau proses pengiriman paket kurir isekai dan daftarkan wishlist anime impianmu.
            </p>
        </div>
        <div class="gacha-badge">
            <i class="fas fa-coins"></i> Saldo Poin: <?= number_format($_SESSION['gacha_points'] ?? 0); ?> P
        </div>
    </div>

    <?php if (!empty($order_error)): ?>
        <div style="background-color: #FEE2E2; border: 1px solid var(--akane-iro); color: var(--akane-iro); padding: 12px 14px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 20px;">
            <?= htmlspecialchars($order_error); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($order_succ)): ?>
        <div style="background-color: #D1FAE5; border: 1px solid #059669; color: #065F46; padding: 12px 14px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 20px;">
            <?= htmlspecialchars($order_succ); ?>
        </div>
    <?php endif; ?>

    <div style="margin-bottom: 45px;">
        <h2 style="font-size: 1.15rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 12px;">
            <i class="fas fa-clipboard-list"></i> Daftar Pesanan Koleksi Saya (<?= count($my_orders); ?>)
        </h2>

        <?php if (empty($my_orders)): ?>
            <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 30px; text-align: center; color: var(--text-muted); font-size: 0.85rem;">
                Kamu belum pernah memesan barang koleksi. <a href="index.php" style="color: var(--ai-iro); font-weight: 600;">Jelajahi katalog bursa sekarang <i class="fas fa-arrow-right"></i></a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Koleksi</th>
                            <th>Penjual</th>
                            <th>Total Tagihan</th>
                            <th>Status Misi Pengawalan</th>
                            <th>Aksi Buyer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($my_orders as $ord): ?>
                            <tr>
                                <td>#ORD-<?= str_pad($ord['order_id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($ord['item_title']); ?></strong>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                                        Kondisi: <?= htmlspecialchars($ord['condition_badge']); ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="profile.php?id=<?= $ord['item_id']; ?>" style="color: var(--ai-iro); font-weight: 600;">
                                        <?= htmlspecialchars($ord['seller_name']); ?>
                                    </a>
                                </td>
                                <td style="color: var(--akane-iro); font-weight: 700;">
                                    Rp <?= number_format($ord['item_price'], 0, ',', '.'); ?>
                                </td>
                                <td>
                                    <?php if ($ord['order_status'] === 'Pending'): ?>
                                        <span class="status-pill status-pending"><i class="fas fa-hourglass-half"></i> Menunggu Pembayaran</span>
                                    <?php elseif ($ord['order_status'] === 'Paid'): ?>
                                        <span class="status-pill status-paid"><i class="fas fa-credit-card"></i> Lunas - Memanggil Kurir Isekai</span>
                                    <?php elseif ($ord['order_status'] === 'Shipping'): ?>
                                        <span class="status-pill status-shipping"><i class="fas fa-person-walking"></i> Sedang Dikawal Party Petualang</span>
                                    <?php elseif ($ord['order_status'] === 'Completed'): ?>
                                        <span class="status-pill status-completed"><i class="fas fa-check"></i> Misi Selesai (+50 Poin)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($ord['order_status'] === 'Pending'): ?>
                                        <form action="actions/order_update.php" method="POST" style="margin: 0;">
                                            <input type="hidden" name="order_id" value="<?= $ord['order_id']; ?>">
                                            <input type="hidden" name="next_status" value="Paid">
                                            <button type="submit" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.75rem;">
                                                Saya Sudah Bayar
                                            </button>
                                        </form>
                                    <?php elseif ($ord['order_status'] === 'Shipping'): ?>
                                        <form action="actions/order_update.php" method="POST" onsubmit="return confirm('Konfirmasi paket telah kamu terima? Poin Gacha akan ditambahkan ke akunmu!');" style="margin: 0;">
                                            <input type="hidden" name="order_id" value="<?= $ord['order_id']; ?>">
                                            <input type="hidden" name="next_status" value="Completed">
                                            <button type="submit" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.75rem; background-color: #059669;">
                                                Paket Diterima (Selesai)
                                            </button>
                                        </form>
                                    <?php elseif ($ord['order_status'] === 'Paid'): ?>
                                        <span style="font-size: 0.75rem; color: var(--text-muted); font-style: italic;">
                                            Menunggu penjual menyerahkan paket
                                        </span>
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: #059669; font-weight: 600;">
                                            Transaksi Tuntas
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
        
        <div class="form-box" style="margin: 0; max-width: 100%;">
            <h2 style="font-size: 1.15rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 6px;">
                <i class="fas fa-sparkles"></i> Tambah Wishlist Impian
            </h2>
            <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 18px;">
                Daftarkan kategori dan seri anime yang sedang kamu buru agar sistem dapat menghitung persentase kecocokan saat kamu mengunjungi profil toko penjual.
            </p>

            <?php if (!empty($wish_error)): ?>
                <div style="background-color: #FEE2E2; color: var(--akane-iro); padding: 8px 12px; border-radius: 4px; font-size: 0.8rem; margin-bottom: 14px;">
                    <?= htmlspecialchars($wish_error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($wish_succ)): ?>
                <div style="background-color: #D1FAE5; color: #065F46; padding: 8px 12px; border-radius: 4px; font-size: 0.8rem; margin-bottom: 14px;">
                    <?= htmlspecialchars($wish_succ); ?>
                </div>
            <?php endif; ?>

            <form action="actions/wishlist_add.php" method="POST">
                <div class="form-group">
                    <label for="category_id" class="form-label">Kategori Koleksi</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="series_name" class="form-label">Judul Seri Anime / Game</label>
                    <input 
                        type="text" 
                        id="series_name" 
                        name="series_name" 
                        class="form-control" 
                        placeholder="Contoh: Genshin Impact / Bleach" 
                        required
                    >
                </div>

                <button type="submit" class="btn btn-secondary" style="width: 100%; padding: 9px; font-size: 0.85rem;">
                    Simpan ke Wishlist
                </button>
            </form>
        </div>

        <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 20px;">
            <h2 style="font-size: 1.15rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 12px;">
                Daftar Buruan Saya (<?= count($my_wishlists); ?>)
            </h2>

            <?php if (empty($my_wishlists)): ?>
                <p style="color: var(--text-muted); font-size: 0.85rem; font-style: italic;">
                    Wishlist kamu masih kosong. Tambahkan buruan anime pertamamu di samping!
                </p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($my_wishlists as $wish): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; background-color: var(--geppaku); padding: 10px 14px; border-radius: 6px; border: 1px solid var(--gray-border);">
                            <div>
                                <strong style="font-size: 0.9rem; color: var(--shikkoku);">
                                    <?= htmlspecialchars($wish['series_name']); ?>
                                </strong>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                    Kategori: <?= htmlspecialchars($wish['category_name']); ?>
                                </div>
                            </div>
                            <form action="actions/wishlist_delete.php" method="POST" onsubmit="return confirm('Hapus item ini dari wishlist?');" style="margin: 0;">
                                <input type="hidden" name="wish_id" value="<?= $wish['wish_id']; ?>">
                                <button type="submit" style="background: none; border: none; color: var(--akane-iro); cursor: pointer; font-size: 1rem; font-weight: bold;" title="Hapus Wishlist">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>