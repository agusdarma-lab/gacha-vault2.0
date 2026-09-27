<?php
require_once __DIR__ . '/config/database.php';

$page_title = "Mesin Gacha Koleksi";
require_once __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_login'] = "Silakan login terlebih dahulu untuk mengakses mesin gacha.";
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$gacha_result = $_SESSION['gacha_result'] ?? null;
$gacha_error  = $_SESSION['gacha_error'] ?? null;
unset($_SESSION['gacha_result'], $_SESSION['gacha_error']);

try {
    $user_stmt = $pdo->prepare("SELECT gacha_points FROM users WHERE id = :id LIMIT 1");
    $user_stmt->execute(['id' => $user_id]);
    $user_data = $user_stmt->fetch();
    $current_points = $user_data['gacha_points'] ?? 0;
    $_SESSION['gacha_points'] = $current_points;

    $pool_stmt = $pdo->query("SELECT * FROM gacha_pool ORDER BY min_roll ASC");
    $rewards = $pool_stmt->fetchAll();
} catch (PDOException $e) {
    die("Gangguan saat memuat mesin gacha: " . $e->getMessage());
}

$cost_per_roll = 500;
$can_roll = ($current_points >= $cost_per_roll);
?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">

    <div style="margin-bottom: 20px;">
        <a href="index.php" style="color: var(--ai-iro); font-size: 0.9rem; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Kembali ke Bursa Katalog
        </a>
    </div>

    <div style="text-align: center; margin-bottom: 35px;">
        <h1 style="font-size: 2rem; color: var(--tetsukon); font-weight: 800; letter-spacing: -0.5px;">
            <i class="fas fa-coins"></i> Kuil Keberuntungan GachaVault
        </h1>
        <p style="color: var(--text-muted); font-size: 0.95rem; max-width: 600px; margin: 8px auto 0;">
            Tukarkan <strong>500 Poin Misi</strong> yang kamu peroleh dari transaksi jual beli sukses untuk memenangkan action figure fisik, gantungan kunci eksklusif, atau voucher digital!
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; align-items: start;">

        <div style="background-color: var(--white); border: 2px solid var(--tetsukon); border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 8px 24px rgba(11, 19, 26, 0.08);">

            <div style="background-color: var(--geppaku); border-radius: 8px; padding: 18px; margin-bottom: 24px; border: 1px solid var(--gray-border);">
                <div style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">
                    Saldo Poin Kamu
                </div>
                <div style="font-size: 2.2rem; font-weight: 800; color: var(--akane-iro); margin-top: 4px;">
                    <?= number_format($current_points); ?> <span style="font-size: 1.1rem; color: var(--tetsukon);">Points</span>
                </div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
                    Biaya 1x Roll: <strong><?= $cost_per_roll; ?> Poin</strong>
                </div>
            </div>

            <?php if ($gacha_result): ?>
                <div style="background-color: #FEF3C7; border: 2px dashed #D97706; border-radius: 8px; padding: 20px; margin-bottom: 24px;">
                    <div style="font-size: 0.8rem; font-weight: 800; color: #92400E; text-transform: uppercase; letter-spacing: 1px;">
                        <i class="fas fa-sparkles"></i> Hasil Tarikan (Dadu: <?= $gacha_result['roll']; ?>) <i class="fas fa-sparkles"></i>
                    </div>
                    <div style="font-size: 1.3rem; font-weight: 800; color: var(--akane-iro); margin: 8px 0;">
                        <?= htmlspecialchars($gacha_result['reward']['reward_name']); ?>
                    </div>
                    <span class="status-pill" style="background-color: var(--tetsukon); color: var(--white); font-size: 0.75rem;">
                        Tipe: <?= htmlspecialchars($gacha_result['reward']['type']); ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if ($gacha_error): ?>
                <div style="background-color: #FEE2E2; border: 1px solid var(--akane-iro); color: var(--akane-iro); padding: 12px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 24px;">
                    <?= htmlspecialchars($gacha_error); ?>
                </div>
            <?php endif; ?>

            <form action="actions/gacha_roll.php" method="POST">
                <?php if ($can_roll): ?>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 1.1rem; font-weight: 800; letter-spacing: 0.5px; box-shadow: 0 4px 14px rgba(194, 43, 56, 0.4);">
                        <i class="fas fa-coins"></i> Tarik Gacha 1x (500 Poin)
                    </button>
                <?php else: ?>
                    <button type="button" class="btn" style="width: 100%; padding: 16px; font-size: 1rem; background-color: var(--gray-border); color: var(--text-muted); cursor: not-allowed;" disabled>
                        Poin Belum Cukup (Butuh <?= $cost_per_roll - $current_points; ?> Poin Lagi)
                    </button>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 10px;">
                        Selesaikan transaksi beli atau penjualan barang di bursa untuk mengumpulkan poin!
                    </p>
                <?php endif; ?>
            </form>

        </div>

        <div style="background-color: var(--white); border: 1px solid var(--gray-border); border-radius: 12px; padding: 25px;">
            <h2 style="font-size: 1.15rem; color: var(--tetsukon); font-weight: 700; margin-bottom: 6px;">
                <i class="fas fa-chart-simple"></i> Transparansi Drop Rate Hadiah
            </h2>
            <br>
            <div style="text-align: left; margin-bottom: 15px;">
                <a href="gacha_history.php" class="btn btn-outline" style="font-size: 0.85rem;">
                    <i class="fas fa-clipboard-list"></i> Lihat Riwayat &amp; Klaim Hadiah Gacha <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 18px;">
                Sistem penarikan menggunakan pengacakan angka acak RNG (1 - 100). Berikut adalah rentang peluang setiap kategori hadiah:
            </p>

            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Hadiah</th>
                            <th>Tipe</th>
                            <th>Rentang Dadu</th>
                            <th>Peluang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rewards as $r): ?>
                            <?php
                            $rate = ($r['max_roll'] - $r['min_roll']) + 1;
                            $is_ssr = ($rate <= 5);
                            ?>
                            <tr <?= $is_ssr ? 'style="background-color: rgba(241, 196, 15, 0.1);"' : ''; ?>>
                                <td>
                                    <strong><?= htmlspecialchars($r['reward_name']); ?></strong>
                                    <?= $is_ssr ? ' <span style="color:#d97706; font-size:0.75rem; font-weight:bold;">[SSR]</span>' : ''; ?>
                                </td>
                                <td>
                                    <span style="font-size: 0.75rem; font-weight: 600; color: <?= $r['type'] === 'Physical' ? 'var(--akane-iro)' : 'var(--ai-iro)'; ?>;">
                                        <?= htmlspecialchars($r['type']); ?>
                                    </span>
                                </td>
                                <td style="font-family: monospace; font-size: 0.85rem;">
                                    <?= $r['min_roll']; ?> - <?= $r['max_roll']; ?>
                                </td>
                                <td style="font-weight: 700; color: var(--tetsukon);">
                                    <?= $rate; ?>%
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 18px; font-size: 0.75rem; color: var(--text-muted); line-height: 1.4;">
                <em>Catatan:</em> Untuk hadiah bertipe <strong>Physical</strong> (seperti Action Figure / Nendoroid), klaim pengiriman fisik akan dikoordinasikan langsung via kontak akun profil pembeli.
            </div>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>