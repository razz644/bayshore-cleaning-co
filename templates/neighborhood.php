<?php
declare(strict_types=1);
$page = current_page();
?>
<article class="band">
    <div class="wrap legal">
        <?php render_breadcrumbs($page); ?>
        <p class="kicker">Areas we serve</p>
        <h1><?= e($page['h1']) ?></h1>
        <?php render_blocks($page['intro']); ?>
        <?php foreach ($page['sections'] as $section): ?>
            <section class="block" id="<?= e($section['id']) ?>">
                <h2><?= e($section['h2']) ?></h2>
                <?php render_blocks($section['blocks']); ?>
            </section>
        <?php endforeach; ?>
    </div>
</article>
<?php render_cta(); ?>
