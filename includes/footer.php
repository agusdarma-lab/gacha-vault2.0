<?php
$base_url = (isset($is_subfolder) && $is_subfolder) ? "../" : "";
?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y'); ?> <strong>GachaVault</strong> - Solusi Bursa &amp; Barter Koleksi Anime.</p>
        </div>
    </footer>

    <script src="<?= $base_url; ?>assets/js/script.js"></script>
</body>
</html>