<?php
declare(strict_types=1);
$page = current_page();
$title = full_title($page);
$meta = (string) ($page['meta'] ?? '');
$canonical = canonical_url($page);
$robots = robots_directive($page);
$ogImage = absolute_url('/assets/img/og.png');
[$logoName, $logoLine] = brand_parts();
$path = (string) ($page['path'] ?? '/');
$isHome = ($path === '/');
$quoteHref = ($isHome || ($page['kind'] ?? '') === 'service') ? '#quote' : url('/contact/#quote');

$megaCols = [
    'residential' => [
        'label' => 'Residential',
        'thumb' => 'images/residential-house.webp',
        'accent' => 'teal',
        'items' => [
            ['slug' => 'house-cleaning-miami', 'img' => 'images/residential-house.webp', 'sub' => 'Recurring or one-time home care'],
            ['slug' => 'deep-cleaning-miami', 'img' => 'images/interior-open.webp', 'sub' => 'Top-to-bottom kitchen, bath & edges'],
            ['slug' => 'move-in-move-out-cleaning-miami', 'img' => 'images/hero-living.webp', 'sub' => 'Empty-home handoffs & walkthroughs'],
            ['slug' => 'maid-service-miami', 'img' => 'images/interior-bath.webp', 'sub' => 'Weekly & bi-weekly household upkeep'],
        ],
    ],
    'rentals' => [
        'label' => 'Condos & Surfaces',
        'thumb' => 'images/interior-open.webp',
        'accent' => 'aqua',
        'items' => [
            ['slug' => 'apartment-condo-cleaning-miami', 'img' => 'images/miami-beach.webp', 'sub' => 'High-rise & condo building turnovers'],
            ['slug' => 'airbnb-cleaning-miami', 'img' => 'images/hero-living.webp', 'sub' => 'Fast guest-ready rental resets'],
            ['slug' => 'same-day-cleaning-miami', 'img' => 'images/interior-bath.webp', 'sub' => 'Prompt availability when urgent'],
            ['slug' => 'carpet-upholstery-cleaning-miami', 'img' => 'images/interior-open.webp', 'sub' => 'Hot-water extraction for fabric'],
        ],
    ],
    'commercial' => [
        'label' => 'Commercial',
        'thumb' => 'images/commercial-office.webp',
        'accent' => 'gold',
        'items' => [
            ['slug' => 'commercial-cleaning-miami', 'img' => 'images/commercial-office.webp', 'sub' => 'Full-scope business & facility care'],
            ['slug' => 'office-cleaning-miami', 'img' => 'images/commercial-office.webp', 'sub' => 'Suites, desks, conference & breakrooms'],
            ['slug' => 'medical-office-cleaning-miami', 'img' => 'images/interior-bath.webp', 'sub' => 'Clinics, exam rooms & waiting areas'],
            ['slug' => 'restaurant-cleaning-miami', 'img' => 'images/interior-open.webp', 'sub' => 'Dining floors, bars & front-of-house'],
            ['slug' => 'post-construction-cleaning-miami', 'img' => 'images/residential-house.webp', 'sub' => 'Fine dust & remodel cleanup'],
        ],
    ],
    'specialty' => [
        'label' => 'Specialty',
        'thumb' => 'images/miami-beach.webp',
        'accent' => 'coral',
        'items' => [
            ['slug' => 'window-cleaning-miami', 'img' => 'images/miami-beach.webp', 'sub' => 'Interior glass, tracks & storefronts'],
            ['slug' => 'floor-cleaning-miami', 'img' => 'images/interior-open.webp', 'sub' => 'Tile, grout, marble, terrazzo & wood'],
        ],
    ],
];
$allServices = services();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($meta) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <meta name="theme-color" content="#0B4A48">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(brand()) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($meta) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($meta) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
    <link rel="preload" href="<?= e(asset('fonts/fraunces-latin-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= e(asset('fonts/plus-jakarta-sans-latin-400-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
    <script type="application/ld+json"><?= Site::$schemaJson ?></script>
    <script nonce="<?= e(Site::$cspNonce) ?>">document.documentElement.classList.add('js')</script>
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">
<a class="skip" href="#content">Skip to content</a>

<header class="site-header-wrap" data-header>
    <div class="pill-nav-shell">
        <div class="pill-nav">
            <a class="pill-brand" href="<?= e(url('/')) ?>" aria-label="<?= e(brand()) ?> home">
                <span class="pill-emblem" aria-hidden="true">
                    <svg viewBox="0 0 40 40" focusable="false">
                        <circle cx="20" cy="20" r="18" fill="none" stroke="rgba(11,74,72,.28)" stroke-width="1.2"/>
                        <path d="M9 24.5c3.2-4.4 6.4-4.4 9.6 0s6.4 4.4 9.6 0" fill="none" stroke="#E4BD6B" stroke-width="1.9" stroke-linecap="round"/>
                        <path d="M12.5 16.5h15" stroke="#0B4A48" stroke-width="1.6" stroke-linecap="round"/>
                        <circle cx="20" cy="11.8" r="1.7" fill="#E4BD6B"/>
                    </svg>
                </span>
                <span class="pill-brand-text">
                    <span class="pill-brand-name"><?= e($logoName) ?><?php if ($logoLine !== ''): ?> <?= e($logoLine) ?><?php endif; ?></span>
                    <span class="pill-brand-sub">MIAMI-DADE CLEANING SPECIALISTS</span>
                </span>
            </a>

            <nav class="pill-links" aria-label="Primary">
                <a class="pill-link<?= $path === '/' ? ' is-current' : '' ?>" href="<?= e(url('/')) ?>"<?= $path === '/' ? ' aria-current="page"' : '' ?>>Home</a>

                <div class="pill-mega-item" data-mega-wrap>
                    <button class="pill-link pill-mega-trigger" type="button" data-mega-trigger aria-expanded="false" aria-controls="services-mega-menu">
                        <span>Services</span>
                        <svg class="chev" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M4 6.2 8 10.2 12 6.2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                <a class="pill-link<?= $path === '/pricing/' ? ' is-current' : '' ?>" href="<?= e(url('/pricing/')) ?>"<?= $path === '/pricing/' ? ' aria-current="page"' : '' ?>>Pricing</a>
                <a class="pill-link<?= $path === '/areas-we-serve/' ? ' is-current' : '' ?>" href="<?= e(url('/areas-we-serve/')) ?>"<?= $path === '/areas-we-serve/' ? ' aria-current="page"' : '' ?>>Areas</a>
                <a class="pill-link<?= $path === '/about/' ? ' is-current' : '' ?>" href="<?= e(url('/about/')) ?>"<?= $path === '/about/' ? ' aria-current="page"' : '' ?>>About</a>
                <a class="pill-link<?= $path === '/contact/' ? ' is-current' : '' ?>" href="<?= e(url('/contact/')) ?>"<?= $path === '/contact/' ? ' aria-current="page"' : '' ?>>Contact</a>
            </nav>

            <div class="pill-actions">
                <a class="pill-phone" href="<?= e(tel_href()) ?>">
                    <span class="pill-phone-icon" aria-hidden="true"><?= icon('phone', 'icon-sm') ?></span>
                    <span class="pill-phone-meta">
                        <span class="pill-phone-kicker">CALL THE TEAM</span>
                        <span class="pill-phone-num"><?= e((string) config('phone_display')) ?></span>
                    </span>
                </a>
                <a class="pill-cta" href="<?= e($quoteHref) ?>">
                    <span>Get a Quote</span>
                    <span class="arrow" aria-hidden="true">→</span>
                </a>
            </div>

            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-drawer">
                <span class="sr-only">Open menu</span>
                <span class="nav-toggle-bars" aria-hidden="true"></span>
            </button>
        </div>

        <div class="mega-panel" id="services-mega-menu" data-mega-panel hidden>
            <div class="mega-grid">
                <div class="mega-col">
                    <div class="mega-group">
                        <p class="mega-heading">
                            <span class="mega-heading-thumb"><img src="<?= e(asset($megaCols['residential']['thumb'])) ?>" alt="" width="40" height="40"></span>
                            <span><?= e($megaCols['residential']['label']) ?></span>
                        </p>
                        <ul class="mega-list">
                            <?php foreach ($megaCols['residential']['items'] as $m): $svc = $allServices[$m['slug']] ?? null; if (!$svc) continue; ?>
                                <li>
                                    <a class="mega-link<?= $path === $svc['path'] ? ' is-current' : '' ?>" href="<?= e(url((string) $svc['path'])) ?>">
                                        <span class="mega-thumb accent-teal"><img src="<?= e(asset($m['img'])) ?>" alt="" width="44" height="44" loading="lazy"></span>
                                        <span class="mega-copy">
                                            <strong><?= e((string) $svc['name']) ?></strong>
                                            <span><?= e($m['sub']) ?></span>
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="mega-group mega-group-second">
                        <p class="mega-heading">
                            <span class="mega-heading-thumb"><img src="<?= e(asset($megaCols['specialty']['thumb'])) ?>" alt="" width="40" height="40"></span>
                            <span><?= e($megaCols['specialty']['label']) ?></span>
                        </p>
                        <ul class="mega-list">
                            <?php foreach ($megaCols['specialty']['items'] as $m): $svc = $allServices[$m['slug']] ?? null; if (!$svc) continue; ?>
                                <li>
                                    <a class="mega-link<?= $path === $svc['path'] ? ' is-current' : '' ?>" href="<?= e(url((string) $svc['path'])) ?>">
                                        <span class="mega-thumb accent-coral"><img src="<?= e(asset($m['img'])) ?>" alt="" width="44" height="44" loading="lazy"></span>
                                        <span class="mega-copy">
                                            <strong><?= e((string) $svc['name']) ?></strong>
                                            <span><?= e($m['sub']) ?></span>
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="mega-col">
                    <div class="mega-group">
                        <p class="mega-heading">
                            <span class="mega-heading-thumb"><img src="<?= e(asset($megaCols['rentals']['thumb'])) ?>" alt="" width="40" height="40"></span>
                            <span><?= e($megaCols['rentals']['label']) ?></span>
                        </p>
                        <ul class="mega-list">
                            <?php foreach ($megaCols['rentals']['items'] as $m): $svc = $allServices[$m['slug']] ?? null; if (!$svc) continue; ?>
                                <li>
                                    <a class="mega-link<?= $path === $svc['path'] ? ' is-current' : '' ?>" href="<?= e(url((string) $svc['path'])) ?>">
                                        <span class="mega-thumb accent-aqua"><img src="<?= e(asset($m['img'])) ?>" alt="" width="44" height="44" loading="lazy"></span>
                                        <span class="mega-copy">
                                            <strong><?= e((string) $svc['name']) ?></strong>
                                            <span><?= e($m['sub']) ?></span>
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="mega-explore">
                        <p class="mega-explore-kicker">EXPLORE</p>
                        <a class="mega-explore-btn" href="<?= e(url('/pricing/')) ?>">
                            <span>Pricing &amp; Packages</span>
                            <span aria-hidden="true">→</span>
                        </a>
                        <a class="mega-explore-btn" href="<?= e(url('/areas-we-serve/')) ?>">
                            <span>Areas We Serve</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>

                <div class="mega-col">
                    <div class="mega-group">
                        <p class="mega-heading">
                            <span class="mega-heading-thumb"><img src="<?= e(asset($megaCols['commercial']['thumb'])) ?>" alt="" width="40" height="40"></span>
                            <span><?= e($megaCols['commercial']['label']) ?></span>
                        </p>
                        <ul class="mega-list">
                            <?php foreach ($megaCols['commercial']['items'] as $m): $svc = $allServices[$m['slug']] ?? null; if (!$svc) continue; ?>
                                <li>
                                    <a class="mega-link<?= $path === $svc['path'] ? ' is-current' : '' ?>" href="<?= e(url((string) $svc['path'])) ?>">
                                        <span class="mega-thumb accent-gold"><img src="<?= e(asset($m['img'])) ?>" alt="" width="44" height="44" loading="lazy"></span>
                                        <span class="mega-copy">
                                            <strong><?= e((string) $svc['name']) ?></strong>
                                            <span><?= e($m['sub']) ?></span>
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <aside class="mega-feature">
                    <img src="<?= e(asset('images/miami-beach.webp')) ?>" alt="Miami coastline and residential towers" loading="lazy">
                    <div class="mega-feature-body">
                        <p class="mega-feature-kicker">PERSONAL QUOTE</p>
                        <h3>Not sure which cleaning service fits your space?</h3>
                        <p>Every visit begins with a clear written scope tailored to your Miami-Dade home or workplace.</p>
                        <a class="mega-feature-cta" href="<?= e($quoteHref) ?>">Get a Free Quote <span aria-hidden="true">→</span></a>
                        <a class="mega-feature-phone" href="<?= e(tel_href()) ?>"><?= icon('phone', 'icon-sm') ?> <span><?= e((string) config('phone_display')) ?></span></a>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <div class="mobile-drawer" id="mobile-drawer" data-mobile-drawer hidden>
        <div class="mobile-drawer-inner">
            <nav class="mobile-nav" aria-label="Mobile navigation">
                <a class="mobile-top-link" href="<?= e(url('/')) ?>">Home</a>
                <details class="mobile-acc" open>
                    <summary>Residential Services</summary>
                    <ul>
                        <?php foreach (nav_services('residential') as $item): ?>
                            <li><a href="<?= e(url((string) $item['path'])) ?>"><?= e((string) $item['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
                <details class="mobile-acc">
                    <summary>Commercial Services</summary>
                    <ul>
                        <?php foreach (nav_services('commercial') as $item): ?>
                            <li><a href="<?= e(url((string) $item['path'])) ?>"><?= e((string) $item['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
                <details class="mobile-acc">
                    <summary>Specialty Services</summary>
                    <ul>
                        <?php foreach (nav_services('specialty') as $item): ?>
                            <li><a href="<?= e(url((string) $item['path'])) ?>"><?= e((string) $item['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
                <a class="mobile-top-link" href="<?= e(url('/pricing/')) ?>">Pricing</a>
                <a class="mobile-top-link" href="<?= e(url('/areas-we-serve/')) ?>">Areas We Serve</a>
                <a class="mobile-top-link" href="<?= e(url('/about/')) ?>">About</a>
                <a class="mobile-top-link" href="<?= e(url('/contact/')) ?>">Contact</a>
            </nav>
            <div class="mobile-drawer-cta">
                <a class="btn btn-coral" href="<?= e($quoteHref) ?>">Get My Free Quote →</a>
                <a class="btn btn-outline-light" href="<?= e(tel_href()) ?>">Call <?= e((string) config('phone_display')) ?></a>
            </div>
        </div>
    </div>
</header>
<main id="content">

