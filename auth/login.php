<?php
// auth/login.php
$is_subfolder = true;
$page_title   = "Masuk Akun";
require_once __DIR__ . '/../includes/header.php';

// Jika pengguna sudah login, arahkan langsung ke beranda
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error_msg   = $_SESSION['error_login'] ?? '';
$success_msg = $_SESSION['success_login'] ?? '';
unset($_SESSION['error_login'], $_SESSION['success_login']);
?>

<div class="container">
    <div class="form-box">
        <h2 style="color: var(--tetsukon); font-size: 1.4rem; font-weight: 700; margin-bottom: 6px; text-align: center;">
            Masuk ke GachaVault
        </h2>
        <p style="color: var(--text-muted); font-size: 0.85rem; text-align: center; margin-bottom: 20px;">
            Akses etalase jualan, kelola pesanan, dan tarik gacha harianmu.
        </p>

        <!-- Alert Notifikasi Error/Sukses -->
        <?php if (!empty($error_msg)): ?>
            <div style="background-color: #FEE2E2; border: 1px solid var(--akane-iro); color: var(--akane-iro); padding: 10px 12px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 16px;">
                <?= htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_msg)): ?>
            <div style="background-color: #D1FAE5; border: 1px solid #059669; color: #065F46; padding: 10px 12px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 16px;">
                <?= htmlspecialchars($success_msg); ?>
            </div>
        <?php endif; ?>

        <form action="../actions/auth_login.php" method="POST">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-control" 
                    placeholder="Masukkan username terdaftar" 
                    required 
                    autocomplete="off"
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Masukkan kata sandi" 
                    required
                >
            </div>

            <button type="submit" class="btn btn-secondary" style="width: 100%; margin-top: 8px; padding: 10px;">
                Masuk Sekarang
            </button>
        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 0.85rem; color: var(--text-muted);">
            Belum punya akun? <a href="register.php" style="color: var(--akane-iro); font-weight: 600;">Daftar di sini</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>