<?php
declare(strict_types=1);
?>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a class="brand" href="<?= e(page_url('index.php')) ?>">
                    <span class="brand-mark" aria-hidden="true">J</span>
                    <span class="brand-text">
                        <strong><?= e(SITE_NAME) ?></strong>
                        <span><?= e(SITE_TAGLINE) ?></span>
                    </span>
                </a>
                <p>Reliable technology delivery and flexible outsourcing teams for businesses that need to move faster.</p>
            </div>

            <div>
                <h2>Explore</h2>
                <ul class="footer-links">
                    <?php foreach ($navItems as $href => $label): ?>
                        <li><a href="<?= e(page_url($href)) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h2>Contact</h2>
                <ul class="footer-contact">
                    <li><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                    <li><a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE) ?></a></li>
                    <li><?= e(SITE_ADDRESS) ?></li>
                </ul>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="<?= e(asset_url('assets/js/main.js')) ?>"></script>
</body>
</html>
