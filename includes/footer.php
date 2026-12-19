<?php
declare(strict_types=1);
[$logoName, $logoLine] = brand_parts();
$groups = [
    'Residential' => nav_services('residential'),
    'Commercial' => nav_services('commercial'),
    'Specialty' => nav_services('specialty'),
];
?>
</main>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <a class="logo logo-on-dark" href="<?= e(url('/')) ?>">
                <?= logo_mark() ?>
                <span class="logo-text">
                    <span class="logo-name"><?= e($logoName) ?></span>
                    <?php if ($logoLine !== ''): ?><span class="logo-co"><?= e($logoLine) ?></span><?php endif; ?>
                </span>
            </a>
            <p>Cleaning services in Miami for homes and workplaces. Scopes are written down. Prices on this site are <?= !empty(config('prices_are_sample')) ? 'sample ranges' : 'starting ranges' ?> until a visit is confirmed.</p>
            <ul class="footer-contact">
                <li><a href="<?= e(tel_href()) ?>"><?= e((string) config('phone_display')) ?></a></li>
                <li><a href="mailto:<?= e((string) config('email')) ?>"><?= e((string) config('email')) ?></a></li>
                <li><?= e(address_one_line()) ?></li>
                <li><?= e(hours_inline()) ?></li>
            </ul>
        </div>
        <?php foreach ($groups as $label => $items): ?>
            <div>
                <p class="footer-label"><?= e($label) ?></p>
                <ul>
                    <?php foreach ($items as $item): ?>
                        <li><a href="<?= e(url((string) $item['path'])) ?>"><?= e((string) $item['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
        <div>
            <p class="footer-label">Company</p>
            <ul>
                <li><a href="<?= e(url('/about/')) ?>">About</a></li>
                <li><a href="<?= e(url('/pricing/')) ?>">Pricing</a></li>
                <li><a href="<?= e(url('/areas-we-serve/')) ?>">Areas we serve</a></li>
                <li><a href="<?= e(url('/contact/')) ?>">Contact</a></li>
                <li><a href="<?= e(url('/privacy-policy/')) ?>">Privacy policy</a></li>
                <li><a href="<?= e(url('/terms/')) ?>">Terms</a></li>
            </ul>
        </div>
    </div>
    <div class="wrap footer-base">
        <p>© <?= e(date('Y')) ?> <?= e(brand()) ?>. Miami-Dade County.</p>
        <?php if (!empty(config('prices_are_sample'))): ?>
            <p>Sample prices are planning figures, not a confirmed quote.</p>
        <?php endif; ?>
    </div>
</footer>
<div class="dock" aria-label="Quick actions">
    <a href="<?= e(tel_href()) ?>">Call</a>
    <?php if (whatsapp_href() !== ''): ?>
        <a href="<?= e(whatsapp_href()) ?>" rel="noopener">WhatsApp</a>
    <?php else: ?>
        <a href="<?= e(sms_href()) ?>">Text</a>
    <?php endif; ?>
    <a href="<?= e(url('/contact/#quote')) ?>">Quote</a>
</div>
<script type="application/json" id="quote-data"><?= json_encode(price_payload(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
