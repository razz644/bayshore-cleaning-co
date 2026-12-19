<?php
declare(strict_types=1);
?>
<header class="page-hero page-hero-compact">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap page-hero-centered">
        <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>404</p>
        <h1>Page not found</h1>
        <p class="hero-lede">That link does not match an active page on <?= e(brand()) ?>.</p>
        <div class="btn-row">
            <a class="btn btn-coral" href="<?= e(url('/')) ?>">Back to Home →</a>
            <a class="btn btn-ghost" href="<?= e(url('/contact/#quote')) ?>">Get a Quote</a>
        </div>
    </div>
</header>

