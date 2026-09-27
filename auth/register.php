<?php
// auth/register.php
$is_subfolder = true;
$page_title   = "Daftar Akun Kolektor";
require_once __DIR__ . '/../includes/header.php';

// Jika pengguna sudah login, arahkan langsung ke beranda
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error_msg   = $_SESSION['error_register'] ?? '';
$success_msg = $_SESSION['success_register'] ?? '';
unset($_SESSION['error_register'], $_SESSION['success_register']);
?>

<div class="container">
    <div class="form-box">
        <h2 style="color: var(--tetsukon); font-size: 1.4rem; font-weight: 700; margin-bottom: 6px; text-align: center;">
            Registrasi Akun Baru
        </h2>
        <p style="color: var(--text-muted); font-size: 0.85rem; text-align: center; margin-bottom: 20px;">
            Bergabunglah dengan bursa barter &amp; jual beli koleksi anime GachaVault.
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

        <form action="../actions/auth_register.php" method="POST">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-control" 
                    placeholder="Contoh: OtakuCollector99" 
                    required 
                    minlength="4"
                    maxlength="50"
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
                    placeholder="Minimal 6 karakter" 
                    required 
                    minlength="6"
                >
            </div>

            <div class="form-group">
                <label for="password_confirm" class="form-label">Konfirmasi Kata Sandi</label>
                <input 
                    type="password" 
                    id="password_confirm" 
                    name="password_confirm" 
                    class="form-control" 
                    placeholder="Ulangi kata sandi" 
                    required 
                    minlength="6"
                >
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px; padding: 10px;">
                Buat Akun Sekarang
            </button>
        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 0.85rem; color: var(--text-muted);">
            Sudah memiliki akun? <a href="login.php" style="color: var(--ai-iro); font-weight: 600;">Masuk di sini</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>