<?php
declare(strict_types=1);
$page = current_page();
?>
<header class="page-hero page-hero-compact">
    <img class="hero-bg-img" src="<?= e(asset('images/miami-beach.webp')) ?>" alt="" aria-hidden="true">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap page-hero-centered">
        <?php render_breadcrumbs($page); ?>
        <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Miami-Dade Service Areas</p>
        <h1><?= e($page['h1']) ?></h1>
        <div class="hero-lede"><?php render_blocks($page['intro']); ?></div>
    </div>
</header>
<article class="band band-ivory">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">Neighborhoods</p>
            <h2>Where We Clean Across Miami-Dade</h2>
        </div>
        <div class="area-grid">
            <?php foreach (Site::$neighborhoods as $area): ?>
                <article class="area-card" id="<?= e($area['slug']) ?>">
                    <h2>
                        <?php if (!empty($area['published'])): ?>
                            <a href="<?= e(url('/areas-we-serve/' . $area['slug'] . '/')) ?>"><?= e($area['name']) ?></a>
                        <?php else: ?>
                            <?= e($area['name']) ?>
                        <?php endif; ?>
                    </h2>
                    <?php foreach ($area['paragraphs'] as $paragraph): ?>
                        <p><?= e($paragraph) ?></p>
                    <?php endforeach; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="prose-layout">
            <?php foreach ($page['sections'] as $section): ?>
                <section class="block" id="<?= e($section['id']) ?>">
                    <div class="section-head"><h2><?= e($section['h2']) ?></h2></div>
                    <div class="prose-body"><?php render_blocks($section['blocks']); ?></div>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</article>
<?php render_cta(); ?>

