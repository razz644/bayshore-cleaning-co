<?php
declare(strict_types=1);
$page = current_page();
?>
<header class="page-hero page-hero-compact">
    <img class="hero-bg-img" src="<?= e(asset('images/hero-living.webp')) ?>" alt="" aria-hidden="true">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap page-hero-centered">
        <?php render_breadcrumbs($page); ?>
        <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Contact &amp; Quotes</p>
        <h1><?= e($page['h1']) ?></h1>
        <div class="hero-lede"><?php render_blocks($page['intro']); ?></div>
    </div>
</header>
<section class="band band-ivory">
    <div class="wrap contact-grid">
        <div class="contact-main">
            <?php render_quote_widget('house-cleaning-miami'); ?>
        </div>
        <aside class="contact-side">
            <div class="contact-card">
                <p class="kicker kicker-inline">Direct Contact</p>
                <h2>Reach <?= e(brand()) ?></h2>
                <ul class="contact-details">
                    <li><strong>Phone</strong><a href="<?= e(tel_href()) ?>"><?= e((string) config('phone_display')) ?></a></li>
                    <li><strong>Email</strong><a href="mailto:<?= e((string) config('email')) ?>"><?= e((string) config('email')) ?></a></li>
                    <li><strong>Address</strong><span><?= e(address_one_line()) ?></span></li>
                    <li><strong>Hours</strong><span><?= e(hours_inline()) ?></span></li>
                </ul>
            </div>
        </aside>
    </div>
</section>

