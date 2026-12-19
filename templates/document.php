<?php
declare(strict_types=1);
$page = current_page();
?>
<header class="page-hero page-hero-compact">
    <img class="hero-bg-img" src="<?= e(asset('images/interior-bath.webp')) ?>" alt="" aria-hidden="true">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap page-hero-centered">
        <?php render_breadcrumbs($page); ?>
        <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span><?= e(brand()) ?></p>
        <h1><?= e($page['h1']) ?></h1>
        <?php if (!empty($page['intro'])): ?><div class="hero-lede"><?php render_blocks($page['intro']); ?></div><?php endif; ?>
    </div>
</header>
<article class="band band-white">
    <div class="wrap prose-layout">
        <?php foreach ($page['sections'] as $section): ?>
            <section class="block" id="<?= e((string) $section['id']) ?>">
                <div class="section-head"><h2><?= e((string) $section['h2']) ?></h2></div>
                <div class="prose-body"><?php render_blocks($section['blocks']); ?></div>
            </section>
        <?php endforeach; ?>
    </div>
</article>
<?php render_cta(); ?>

