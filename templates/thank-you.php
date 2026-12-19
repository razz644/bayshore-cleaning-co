<?php
declare(strict_types=1);
?>
<header class="page-hero page-hero-compact">
    <img class="hero-bg-img" src="<?= e(asset('images/hero-living.webp')) ?>" alt="" aria-hidden="true">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap page-hero-centered">
        <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Request Received</p>
        <h1>Thank you for your quote request</h1>
        <p class="hero-lede">We received your scope details and will follow up with availability and a confirmed quote for your Miami property.</p>
        <div class="btn-row">
            <a class="btn btn-coral" href="<?= e(url('/')) ?>">Return Home →</a>
            <a class="btn btn-ghost" href="<?= e(tel_href()) ?>">Call <?= e((string) config('phone_display')) ?></a>
        </div>
    </div>
</header>

