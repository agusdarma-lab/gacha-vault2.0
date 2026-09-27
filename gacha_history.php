<?php
require_once __DIR__ . '/config/database.php';

$page_title = "Riwayat Tarikan Gacha";
require_once __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_claim = $_SESSION['claim_success'] ?? '';
$error_claim   = $_SESSION['claim_error'] ?? '';
unset($_SESSION['claim_success'], $_SESSION['claim_error']);

try {
    $stmt = $pdo->prepare("
        SELECT * FROM user_gachas 
        WHERE user_id = :user_id 
        ORDER BY created_at DESC
    ");
    $stmt->execute(['user_id' => $user_id]);
    $history = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Gagal memuat riwayat: " . $e->getMessage());
}
?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <a href="gacha.php" style="color: var(--ai-iro); font-weight: 600;"><i class="fas fa-arrow-left"></i> Kembali ke Mesin Gacha</a>
        <span class="gacha-badge"><i class="fas fa-coins"></i> <?= number_format($_SESSION['gacha_points'] ?? 0); ?> P</span>
    </div>

    <div class="section-header">
        <div>
            <h1 class="section-title">Riwayat Hadiah Gacha Vault</h1>
            <p style="color: var(--text-muted); font-size: 0.85rem;">
                Unduh wallpaper eksklusif atau klaim pengiriman fisik ke alamat rumahmu.
            </p>
        </div>
    </div>

    <?php if (!empty($success_claim)): ?>
        <div style="background-color: #D1FAE5; border: 1px solid #059669; color: #065F46; padding: 12px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 20px;">
            <?= htmlspecialchars($success_claim); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_claim)): ?>
        <div style="background-color: #FEE2E2; border: 1px solid var(--akane-iro); color: var(--akane-iro); padding: 12px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 20px;">
            <?= htmlspecialchars($error_claim); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($history)): ?>
        <div style="background: var(--white); border: 1px solid var(--gray-border); padding: 40px; text-align: center; border-radius: 8px; color: var(--text-muted);">
            Kamu belum pernah menarik gacha. Yuk uji keberuntunganmu di <a href="gacha.php" style="color: var(--akane-iro); font-weight: 700;">Kuil Gacha</a>!
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Waktu Tarik</th>
                        <th>Hadiah Koleksi</th>
                        <th>Tipe</th>
                        <th>Status Klaim</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $item): ?>
                        <tr>
                            <td><?= date('d M Y, H:i', strtotime($item['created_at'])); ?></td>
                            <td><strong><?= htmlspecialchars($item['reward_name']); ?></strong></td>
                            <td>
                                <span style="font-weight: 600; font-size: 0.8rem; color: <?= $item['type'] === 'Physical' ? 'var(--akane-iro)' : 'var(--ai-iro)'; ?>;">
                                    <?= $item['type']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($item['type'] === 'Physical'): ?>
                                    <?php if ($item['status'] === 'Claimed'): ?>
                                        <span class="status-pill status-completed"><i class="fas fa-check"></i> Dikirim ke Alamat</span>
                                    <?php else: ?>
                                        <span class="status-pill status-pending"><i class="fas fa-hourglass-half"></i> Belum Diklaim</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 0.85rem;">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($item['download_url'])): ?>
                                    <a href="<?= htmlspecialchars($item['download_url']); ?>" target="_blank" download class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.75rem;">
                                        <i class="fas fa-floppy-disk"></i> Unduh Wallpaper
                                    </a>

                                <?php elseif ($item['type'] === 'Physical' && $item['status'] === 'Unclaimed'): ?>
                                    <form action="actions/gacha_claim.php" method="POST" style="display: flex; gap: 6px; align-items: center; margin: 0;">
                                        <input type="hidden" name="gacha_id" value="<?= $item['id']; ?>">
                                        <input
                                            type="text"
                                            name="address"
                                            placeholder="Ketik alamat pengiriman lengkap..."
                                            required
                                            class="form-control"
                                            style="padding: 4px 8px; font-size: 0.75rem; width: 220px;">
                                        <button type="submit" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.75rem; white-space: nowrap;">
                                            Kirim ke Alamat
                                        </button>
                                    </form>

                                <?php elseif ($item['type'] === 'Physical' && $item['status'] === 'Claimed'): ?>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);" title="<?= htmlspecialchars($item['shipping_address']); ?>">
                                        Terkirim ke: <?= htmlspecialchars(substr($item['shipping_address'], 0, 25)) . '...'; ?>
                                    </span>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>