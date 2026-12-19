<?php
declare(strict_types=1);
$page = current_page();
$featured = ['house-cleaning-miami', 'deep-cleaning-miami', 'move-in-move-out-cleaning-miami', 'airbnb-cleaning-miami', 'commercial-cleaning-miami', 'office-cleaning-miami'];
?>
<header class="page-hero page-hero-compact">
    <img class="hero-bg-img" src="<?= e(asset('images/interior-open.webp')) ?>" alt="" aria-hidden="true">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap page-hero-centered">
        <?php render_breadcrumbs($page); ?>
        <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span><?= e(price_word()) ?> Pricing · Miami-Dade</p>
        <h1><?= e($page['h1']) ?></h1>
        <div class="hero-lede"><?php render_blocks($page['intro']); ?></div>
    </div>
</header>
<div class="band band-white">
    <div class="wrap prose-layout">
        <div class="pricing-widget-wrap">
            <?php render_quote_widget('house-cleaning-miami'); ?>
        </div>
        <section class="block" id="ranges">
            <div class="section-head">
                <p class="kicker">Sample Ranges</p>
                <h2>Miami Cleaning Price Ranges by Service</h2>
            </div>
            <div class="pricing-tables-grid">
                <?php foreach ($featured as $slug): $svc = service($slug); $rows = price_rows($slug); if (!$svc || $rows === []) continue; ?>
                    <div class="pricing-table-card">
                        <h3><a href="<?= e(url((string) $svc['path'])) ?>"><?= e((string) $svc['name']) ?></a></h3>
                        <div class="table-wrap">
                            <table class="price-table">
                                <caption class="sr-only"><?= e((string) $svc['name']) ?> ranges</caption>
                                <thead><tr><th scope="col">Size</th><th scope="col"><?= e(price_word()) ?> range</th></tr></thead>
                                <tbody>
                                <?php foreach ($rows as $row): ?>
                                    <tr><th scope="row"><?= e($row['size']) ?></th><td><?= e(format_range($row['low'], $row['high'])) ?></td></tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="fine-print centered-note"><?= e(price_disclaimer()) ?></p>
        </section>
        <?php render_comparison('standard'); ?>
        <?php render_faq_section($page); ?>
    </div>
</div>
<?php render_cta(); ?>

