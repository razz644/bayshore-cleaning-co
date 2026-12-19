<?php
declare(strict_types=1);
$page = current_page();
$svc = service((string) ($page['slug'] ?? ''));
$group = (string) ($svc['group'] ?? 'residential');
$heroImg = match ($group) {
    'commercial' => 'images/commercial-office.webp',
    'specialty' => 'images/miami-beach.webp',
    default => 'images/residential-house.webp',
};
?>
<header class="page-hero page-hero-photo">
    <img class="hero-bg-img" src="<?= e(asset($heroImg)) ?>" alt="" aria-hidden="true" fetchpriority="high">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap page-hero-grid">
        <div class="page-hero-copy">
            <?php render_breadcrumbs($page); ?>
            <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span><?= e((string) ($page['eyebrow'] ?? 'Miami-Dade')) ?></p>
            <h1><?= e($page['h1']) ?></h1>
            <div class="hero-lede"><?php render_blocks($page['intro']); ?></div>
            <div class="hero-actions">
                <a class="btn-hero-glass" href="<?= e(tel_href()) ?>"><?= icon('phone', 'icon-sm') ?><span>Call <?= e((string) config('phone_display')) ?></span></a>
            </div>
        </div>
        <div class="page-hero-widget">
            <?php render_quote_widget((string) $page['slug']); ?>
        </div>
    </div>
</header>
<div class="band band-white">
    <div class="wrap prose-layout">
        <?php foreach ($page['sections'] as $section): ?>
            <section class="block" id="<?= e((string) $section['id']) ?>">
                <div class="section-head">
                    <h2><?= e((string) $section['h2']) ?></h2>
                </div>
                <div class="prose-body"><?php render_blocks($section['blocks']); ?></div>
            </section>
        <?php endforeach; ?>
        <?php if (!empty($page['show_comparison'])): ?>
            <?php render_comparison((string) ($page['comparison_active'] ?? 'standard')); ?>
        <?php endif; ?>
        <?php render_price_section((string) $page['slug']); ?>
        <?php if (($page['process'] ?? null) !== false): ?>
            <?php render_process($page); ?>
        <?php endif; ?>
        <?php render_faq_section($page); ?>
        <?php render_related($page); ?>
    </div>
</div>
<?php render_cta(); ?>

