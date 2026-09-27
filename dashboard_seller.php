<?php
require_once __DIR__ . '/config/database.php';

$page_title = "Panel Penjual - Kelola Toko";
require_once __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id     = $_SESSION['user_id'];
$error_msg   = $_SESSION['error_item'] ?? '';
$success_msg = $_SESSION['success_item'] ?? '';
unset($_SESSION['error_item'], $_SESSION['success_item']);

try {
    $cat_stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $cat_stmt->fetchAll();

    $items_stmt = $pdo->prepare("
        SELECT 
            items.*, 
            categories.name AS category_name 
        FROM items
        JOIN categories ON items.category_id = categories.id
        WHERE items.seller_id = :seller_id
        ORDER BY items.created_at DESC
    ");
    $items_stmt->execute(['seller_id' => $user_id]);
    $my_items = $items_stmt->fetchAll();

    $orders_stmt = $pdo->prepare("
        SELECT 
            orders.id AS order_id,
            orders.status AS order_status,
            orders.order_date,
            items.title AS item_title,
            items.price AS item_price,
            users.username AS buyer_name
        FROM orders
        JOIN items ON orders.item_id = items.id
        JOIN users ON orders.buyer_id = users.id
        WHERE items.seller_id = :seller_id
        ORDER BY orders.order_date DESC
    ");
    $orders_stmt->execute(['seller_id' => $user_id]);
    $incoming_orders = $orders_stmt->fetchAll();
} catch (PDOException $e) {
    die("Gagal memuat data panel penjual: " . $e->getMessage());
}
?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">

    <div class="section-header">
        <div>
            <h1 class="section-title" style="font-size: 1.5rem;">Panel Etalase Penjual</h1>
            <p style="color: var(--text-muted); font-size: 0.85rem;">
                Kelola listing jualanmu, pantau pesanan wibu masuk, dan serahkan paket ke kurir isekai.
            </p>
        </div>
        <a href="#form-tambah" class="btn btn-secondary" style="font-size: 0.85rem;">
            <i class="fas fa-plus"></i> Buka Listing Baru
        </a>
    </div>

    <?php if (!empty($error_msg)): ?>
        <div style="background-color: #FEE2E2; border: 1px solid var(--akane-iro); color: var(--akane-iro); padding: 12px 14px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 20px;">
            <?= htmlspecialchars($error_msg); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success_msg)): ?>
        <div style="background-color: #D1FAE5; border: 1px solid #059669; color: #065F46; padding: 12px 14px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 20px;">
            <?= htmlspecialchars($success_msg); ?>
        </div>
    <?php endif; ?>

    <div style="margin-bottom: 40px;">
        <h2 style="font-size: 1.15rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 12px;">
            <i class="fas fa-box-open"></i> Pesanan Masuk dari Pembeli
        </h2>

        <?php if (empty($incoming_orders)): ?>
            <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 25px; text-align: center; color: var(--text-muted); font-size: 0.85rem;">
                Belum ada pesanan masuk saat ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Nama Barang</th>
                            <th>Pembeli</th>
                            <th>Total Tagihan</th>
                            <th>Status Transaksi</th>
                            <th>Aksi Pengiriman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($incoming_orders as $ord): ?>
                            <tr>
                                <td>#ORD-<?= str_pad($ord['order_id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><strong><?= htmlspecialchars($ord['item_title']); ?></strong></td>
                                <td><?= htmlspecialchars($ord['buyer_name']); ?></td>
                                <td style="color: var(--akane-iro); font-weight: 700;">
                                    Rp <?= number_format($ord['item_price'], 0, ',', '.'); ?>
                                </td>
                                <td>
                                    <?php if ($ord['order_status'] === 'Pending'): ?>
                                        <span class="status-pill status-pending"><i class="fas fa-hourglass-half"></i> Menunggu Pembayaran</span>
                                    <?php elseif ($ord['order_status'] === 'Paid'): ?>
                                        <span class="status-pill status-paid"><i class="fas fa-credit-card"></i> Lunas - Siap Dikirim</span>
                                    <?php elseif ($ord['order_status'] === 'Shipping'): ?>
                                        <span class="status-pill status-shipping"><i class="fas fa-truck-fast"></i> Dikawal Kurir Isekai</span>
                                    <?php elseif ($ord['order_status'] === 'Completed'): ?>
                                        <span class="status-pill status-completed"><i class="fas fa-check"></i> Selesai (+Poin)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($ord['order_status'] === 'Paid'): ?>
                                        <form action="actions/order_update.php" method="POST" style="margin: 0;">
                                            <input type="hidden" name="order_id" value="<?= $ord['order_id']; ?>">
                                            <input type="hidden" name="next_status" value="Shipping">
                                            <button type="submit" class="btn btn-secondary" style="padding: 4px 8px; font-size: 0.75rem;">
                                                Panggil Kurir Isekai <i class="fas fa-arrow-right"></i>
                                            </button>
                                        </form>
                                    <?php elseif ($ord['order_status'] === 'Pending'): ?>
                                        <span style="font-size: 0.75rem; color: var(--text-muted); font-style: italic;">Menunggu buyer konfirmasi bayar</span>
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: var(--text-muted);"><i class="fas fa-check"></i> Paket berjalan/selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 40px;">
        <h2 style="font-size: 1.15rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 12px;">
            <i class="fas fa-store"></i> Etalase Barang Saya (<?= count($my_items); ?>)
        </h2>

        <?php if (empty($my_items)): ?>
            <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; padding: 25px; text-align: center; color: var(--text-muted); font-size: 0.85rem;">
                Kamu belum mendaftarkan barang jualan. Gunakan form di bawah untuk mulai menjual!
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Judul &amp; Seri</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Harga</th>
                            <th>Status Barang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($my_items as $item): ?>
                            <?php
                            $img_src = filter_var($item['image_path'], FILTER_VALIDATE_URL)
                                ? $item['image_path']
                                : 'assets/uploads/' . $item['image_path'];
                            ?>
                            <tr>
                                <td style="width: 70px;">
                                    <img
                                        src="<?= htmlspecialchars($img_src); ?>"
                                        alt="Thumbnail"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"
                                        onerror="this.src='https://images.unsplash.com/photo-1578632767115-351597cf2477?w=100&auto=format&fit=crop&q=60';">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($item['title']); ?></strong>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                                        Seri: <?= htmlspecialchars($item['series']); ?>
                                        <?= $item['is_mystery'] ? ' &bull; <span style="color:#d97706; font-weight:bold;">[Mystery Box]</span>' : ''; ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($item['category_name']); ?></td>
                                <td>
                                    <span class="condition-badge badge-<?= strtolower($item['condition_badge']); ?>" style="position: static; display: inline-block;">
                                        <?= $item['condition_badge']; ?>
                                    </span>
                                </td>
                                <td style="color: var(--akane-iro); font-weight: 700;">
                                    Rp <?= number_format($item['price'], 0, ',', '.'); ?>
                                </td>
                                <td>
                                    <?php if ($item['status'] === 'Available'): ?>
                                        <span style="color: #2E7D32; font-weight: 600; font-size: 0.8rem;">Tersedia</span>
                                    <?php elseif ($item['status'] === 'Booked'): ?>
                                        <span style="color: #E65100; font-weight: 600; font-size: 0.8rem;">Dipesan</span>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.8rem;">Terjual</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($item['status'] === 'Available'): ?>
                                        <div style="display: flex; gap: 6px; align-items: center;">
                                            <a href="item_edit.php?id=<?= $item['id']; ?>" class="btn btn-secondary" style="padding: 4px 8px; font-size: 0.75rem; background-color: var(--ai-iro);">
                                                <i class="fas fa-pen-to-square"></i> Edit
                                            </a>

                                            <form action="actions/item_delete.php" method="POST" onsubmit="return confirm('Hapus barang ini dari etalase?');" style="margin: 0;">
                                                <input type="hidden" name="item_id" value="<?= $item['id']; ?>">
                                                <button type="submit" class="btn btn-primary" style="padding: 4px 8px; font-size: 0.75rem; background-color: #DC2626;">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: var(--text-muted);">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div id="form-tambah" class="form-box" style="max-width: 650px; margin: 0 auto;">
        <h2 style="font-size: 1.25rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 6px; text-align: center;">
            Buka Listing Barang Jualan Baru
        </h2>
        <p style="color: var(--text-muted); font-size: 0.85rem; text-align: center; margin-bottom: 20px;">
            Lengkapi spesifikasi koleksi anime dengan label sertifikasi yang transparan.
        </p>

        <form action="actions/item_add.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title" class="form-label">Nama Koleksi / Judul Barang</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="form-control"
                    placeholder="Contoh: Nendoroid Marin Kitagawa Ver. Casual"
                    required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label for="series" class="form-label">Asal Seri Anime / Game</label>
                    <input
                        type="text"
                        id="series"
                        name="series"
                        class="form-control"
                        placeholder="Contoh: My Dress-Up Darling"
                        required>
                </div>
                <div class="form-group">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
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
                        placeholder="Contoh: 450000"
                        min="1000"
                        step="1000"
                        required>
                </div>
                <div class="form-group">
                    <label for="condition_badge" class="form-label">Kondisi Sertifikasi</label>
                    <select id="condition_badge" name="condition_badge" class="form-control" required>
                        <option value="MIB">MIB (Mint In Box - Masih Segel)</option>
                        <option value="BIB">BIB (Back In Box - Pernah Buka)</option>
                        <option value="Loose">Loose (Batangan / Tanpa Box)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Foto Barang (JPG/PNG, Maks. 2MB)</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    required>
            </div>

            <div style="background-color: rgba(14, 91, 142, 0.08); border: 1px dashed var(--ai-iro); padding: 12px 14px; border-radius: 6px; margin-bottom: 20px;">
                <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_mystery" value="1" style="margin-top: 3px;">
                    <div>
                        <strong style="color: var(--tetsukon); font-size: 0.85rem;">Terapkan sebagai Mystery Box?</strong>
                        <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 2px;">
                            Jika dicentang, foto barang di katalog akan diberi efek blur emas rahasia hingga pembeli berhasil membelinya.
                        </p>
                    </div>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px;">
                Terbitkan ke Bursa Sekarang
            </button>
        </form>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>