<?php
declare(strict_types=1);
$page = current_page();
$brand = brand();
$smsOrWa = whatsapp_href() !== '' ? whatsapp_href() : sms_href();
$smsOrWaLabel = whatsapp_href() !== '' ? 'Message on WhatsApp' : 'Send a text message';

$residential = [
    ['href' => '/house-cleaning-miami/', 'name' => 'House cleaning', 'text' => 'Cleaning support for everyday household needs.'],
    ['href' => '/deep-cleaning-miami/', 'name' => 'Deep cleaning', 'text' => 'A more detailed clean for areas that need extra attention.'],
    ['href' => '/move-in-move-out-cleaning-miami/', 'name' => 'Move-in and move-out cleaning', 'text' => 'Cleaning for properties before moving in or after moving out.'],
    ['href' => '/maid-service-miami/', 'name' => 'Maid service', 'text' => 'Cleaning assistance for regular household upkeep.'],
    ['href' => '/apartment-condo-cleaning-miami/', 'name' => 'Apartment and condo cleaning', 'text' => 'Cleaning for apartments and condominium units.'],
    ['href' => '/airbnb-cleaning-miami/', 'name' => 'Airbnb and vacation rental cleaning', 'text' => 'Cleaning for short-term rentals between guest stays.'],
    ['href' => '/same-day-cleaning-miami/', 'name' => 'Same-day cleaning', 'text' => 'For needs that require prompt attention, subject to availability.'],
    ['href' => '/carpet-upholstery-cleaning-miami/', 'name' => 'Carpet and upholstery cleaning', 'text' => 'Cleaning for carpets and upholstered furniture.'],
];
$commercial = [
    ['href' => '/commercial-cleaning-miami/', 'name' => 'Commercial cleaning', 'text' => 'Cleaning for different types of commercial properties.'],
    ['href' => '/office-cleaning-miami/', 'name' => 'Office cleaning', 'text' => 'Cleaning support for offices and professional workspaces.'],
    ['href' => '/medical-office-cleaning-miami/', 'name' => 'Medical office cleaning', 'text' => 'Cleaning for medical offices and healthcare facilities.'],
    ['href' => '/restaurant-cleaning-miami/', 'name' => 'Restaurant cleaning', 'text' => 'Cleaning support for restaurant spaces.'],
    ['href' => '/post-construction-cleaning-miami/', 'name' => 'Post-construction cleaning', 'text' => 'Cleaning after renovation or construction work.'],
];
$guide = [
    [
        'href' => '/house-cleaning-miami/',
        'kicker' => 'Regular home cleaning',
        'title' => 'House cleaning or maid service',
        'text' => 'For regular home cleaning, start with house cleaning or a recurring maid plan tailored to your routine.',
        'img' => 'images/residential-house.webp',
        'alt' => 'Modern Miami home interior prepared for recurring house cleaning',
        'accent' => 'teal',
    ],
    [
        'href' => '/deep-cleaning-miami/',
        'kicker' => 'Detailed cleaning',
        'title' => 'Deep cleaning',
        'text' => 'Choose deep cleaning when kitchens, baths, baseboards, and edges need more than a maintenance visit.',
        'img' => 'images/interior-open.webp',
        'alt' => 'Bright white kitchen and open living area after a detailed deep clean',
        'accent' => 'aqua',
    ],
    [
        'href' => '/move-in-move-out-cleaning-miami/',
        'kicker' => 'Before or after a move',
        'title' => 'Move-in or move-out',
        'text' => 'Use move-in or move-out cleaning when an empty property is being handed off for new keys or inspection.',
        'img' => 'images/interior-bath.webp',
        'alt' => 'Spotless luxury bathroom prepared for move-in walkthrough',
        'accent' => 'gold',
    ],
    [
        'href' => '/airbnb-cleaning-miami/',
        'kicker' => 'Rental properties',
        'title' => 'Airbnb and vacation rentals',
        'text' => 'Turnovers between guests follow a crisp hospitality rhythm so every check-in feels spotless.',
        'img' => 'images/miami-beach.webp',
        'alt' => 'Miami Beach coastal condominium towers for vacation rental turnovers',
        'accent' => 'coral',
    ],
    [
        'href' => '/commercial-cleaning-miami/',
        'kicker' => 'Workplaces',
        'title' => 'Office or commercial cleaning',
        'text' => 'Offices, clinics, and commercial properties get a written scope built around your operating hours.',
        'img' => 'images/commercial-office.webp',
        'alt' => 'Modern commercial office corridor with glass walls and polished floors',
        'accent' => 'teal',
    ],
    [
        'href' => '/carpet-upholstery-cleaning-miami/',
        'kicker' => 'Specific surfaces',
        'title' => 'Carpet, floors, and glass',
        'text' => 'Carpet and upholstery, stone or tile floors, and window cleaning are scoped separately for the surface.',
        'img' => 'images/hero-living.webp',
        'alt' => 'Sunlit living room with clean pale rug, sofa, and tall glass windows',
        'accent' => 'aqua',
    ],
];
?>
<div class="home">
<section class="hero-fullbleed">
    <img class="hero-bg-img" src="<?= e(asset('images/hero-living.webp')) ?>" width="1600" height="1244" alt="Sunlit Miami luxury living room with a pale rug and tall windows" fetchpriority="high">
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="hero-eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>MIAMI-DADE · RESIDENTIAL &amp; COMMERCIAL</p>
            <h1><?= e($page['h1']) ?></h1>
            <div class="hero-lede"><?php render_blocks($page['intro']); ?></div>
            <ul class="hero-badges">
                <li><span class="dot-gold" aria-hidden="true"></span>Written scope before every visit</li>
                <li><span class="dot-aqua" aria-hidden="true"></span>Instant sample estimate upfront</li>
                <li><span class="dot-coral" aria-hidden="true"></span>Homes, condos &amp; workplaces</li>
            </ul>
            <div class="hero-actions">
                <a class="btn-hero-white" href="#quote"><span>Book a Cleaning</span><span aria-hidden="true">→</span></a>
                <a class="btn-hero-glass" href="<?= e(tel_href()) ?>"><?= icon('phone', 'icon-sm') ?><span>Call <?= e((string) config('phone_display')) ?></span></a>
                <a class="btn-hero-chat" href="<?= e($smsOrWa) ?>" aria-label="<?= e($smsOrWaLabel) ?>" title="<?= e($smsOrWaLabel) ?>"<?= whatsapp_href() !== '' ? ' rel="noopener"' : '' ?>>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                </a>
            </div>
        </div>
        <div class="hero-form-col">
            <?php render_hero_lead_form('house-cleaning-miami'); ?>
        </div>
    </div>
    <svg class="hero-sweep" viewBox="0 0 1440 96" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,96 L1120,96 C1260,96 1365,64 1440,0 L1440,96 Z" fill="#0B4A48"/>
    </svg>
</section>

<section class="trust-bar" aria-label="What to expect">
    <div class="trust-marquee">
        <div class="trust-track">
    <ul class="trust-list">
            <li><span class="trust-dot"></span>Residential &amp; Commercial Services</li>
            <li><span class="trust-dot"></span>Clear Written Scope Before You Book</li>
            <li><span class="trust-dot"></span>Live Sample Estimate Upfront</li>
            <li><span class="trust-dot"></span>Brickell, Coral Gables, Miami Beach &amp; Beyond</li>
    </ul>
    <ul class="trust-list" aria-hidden="true">
            <li><span class="trust-dot"></span>Residential &amp; Commercial Services</li>
            <li><span class="trust-dot"></span>Clear Written Scope Before You Book</li>
            <li><span class="trust-dot"></span>Live Sample Estimate Upfront</li>
            <li><span class="trust-dot"></span>Brickell, Coral Gables, Miami Beach &amp; Beyond</li>
    </ul>
        </div>
    </div>
</section>

<section class="band band-ivory" id="services">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">01 — Services</p>
            <h2>Miami Home &amp; Business Cleaning</h2>
            <p>Every space has different cleaning needs. <?= e($brand) ?> delivers tailored residential, commercial, and specialty cleaning across Miami-Dade.</p>
        </div>

        <article class="pair">
            <figure class="media-frame">
                <img src="<?= e(asset('images/residential-house.webp')) ?>" width="1500" height="1313" alt="Modern Miami house at dusk with warm light in the living spaces" loading="lazy">
                <figcaption class="media-label badge-teal">Residential</figcaption>
            </figure>
            <div class="pair-copy">
                <div>
                    <p class="kicker kicker-inline">Homes &amp; Condos</p>
                    <h3>Residential cleaning services</h3>
                    <p>Keep your living space spotless with residential cleaning options designed for houses, high-rise condos, and short-term rentals.</p>
                    <?php render_linked_services($residential); ?>
                </div>
                <p class="pair-foot"><a class="btn btn-teal" href="<?= e(url('/house-cleaning-miami/')) ?>">Explore House Cleaning →</a></p>
            </div>
        </article>

        <article class="pair is-flip">
            <figure class="media-frame">
                <img src="<?= e(asset('images/commercial-office.webp')) ?>" width="1500" height="1313" alt="Office corridor with glass-walled rooms and a polished floor" loading="lazy">
                <figcaption class="media-label badge-gold">Commercial</figcaption>
            </figure>
            <div class="pair-copy">
                <div>
                    <p class="kicker kicker-inline">Workplaces &amp; Facilities</p>
                    <h3>Commercial cleaning services</h3>
                    <p>A clean workplace supports employees, patients, and guests. Explore structured commercial cleaning options for Miami businesses.</p>
                    <?php render_linked_services($commercial, 'commercial'); ?>
                </div>
                <p class="pair-foot"><a class="btn btn-teal" href="<?= e(url('/commercial-cleaning-miami/')) ?>">Explore Commercial Cleaning →</a></p>
            </div>
        </article>

        <div class="surface-row">
            <a class="surface-card accent-aqua" href="<?= e(url('/window-cleaning-miami/')) ?>">
                <div class="surface-media">
                    <img src="<?= e(asset('images/miami-beach.webp')) ?>" alt="Bright Miami beachfront towers and glass facades" loading="lazy">
                    <span class="card-pill pill-aqua">Specialty Glass</span>
                </div>
                <div class="surface-body">
                    <strong>Window Cleaning in Miami</strong>
                    <p>Interior panes, tracks, sliding doors, and reachable exterior glass for homes and storefronts.</p>
                    <span class="card-cta">Explore window cleaning <span class="cta-arrow" aria-hidden="true">→</span></span>
                </div>
            </a>
            <a class="surface-card accent-coral" href="<?= e(url('/floor-cleaning-miami/')) ?>">
                <div class="surface-media">
                    <img src="<?= e(asset('images/interior-open.webp')) ?>" alt="Polished wood and stone floors in a bright Miami home" loading="lazy">
                    <span class="card-pill pill-coral">Specialty Floors</span>
                </div>
                <div class="surface-body">
                    <strong>Floor Cleaning in Miami</strong>
                    <p>Tile, grout, marble, terrazzo, and hardwood care — scoped separately from carpet and upholstery.</p>
                    <span class="card-cta">Explore floor cleaning <span class="cta-arrow" aria-hidden="true">→</span></span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="band band-white" id="find-a-service">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">02 — Choose Your Service</p>
            <h2>Find the Right Cleaning Service</h2>
            <p>Not sure which service matches your property? Start with your space type, the surfaces that need attention, and the goal of your visit.</p>
        </div>
        <div class="guide-grid">
            <?php foreach ($guide as $item): ?>
                <a class="guide-card accent-<?= e($item['accent']) ?>" href="<?= e(url($item['href'])) ?>">
                    <div class="guide-media">
                        <img src="<?= e(asset($item['img'])) ?>" alt="<?= e($item['alt']) ?>" loading="lazy">
                        <span class="card-pill pill-<?= e($item['accent']) ?>"><?= e($item['kicker']) ?></span>
                    </div>
                    <div class="guide-body">
                        <strong><?= e($item['title']) ?></strong>
                        <p><?= e($item['text']) ?></p>
                        <span class="card-cta">Explore service <span class="cta-arrow" aria-hidden="true">→</span></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="services-callout">
            <span class="services-callout-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="3" width="7.5" height="7.5" rx="2"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="2"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="2"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="2"/></svg>
            </span>
            <div class="services-callout-copy">
                <p class="services-callout-kicker">Specialty &amp; suite cleaning</p>
                <p class="guide-note">You can also explore <a href="<?= e(url('/window-cleaning-miami/')) ?>">window cleaning</a> and <a href="<?= e(url('/floor-cleaning-miami/')) ?>">floor cleaning</a> for surface-specific jobs, or <a href="<?= e(url('/office-cleaning-miami/')) ?>">office cleaning</a> when the space is a dedicated suite rather than a whole commercial property.</p>
            </div>
            <button type="button" class="services-callout-btn" data-open-services-menu aria-controls="services-mega-menu" aria-haspopup="true">
                <span>Explore All 15 Services</span>
                <span class="services-callout-chev" aria-hidden="true">▾</span>
            </button>
        </div>
    </div>
</section>

<section class="band band-seafoam" id="why-bayshore">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">03 — Why Bayshore</p>
            <h2>Why Choose Bayshore Cleaning Co.</h2>
            <p>Great cleaning starts with clarity: knowing what is included, matching the right scope to your space, and seeing honest pricing before booking.</p>
        </div>
        <article class="pair">
            <figure class="media-frame">
                <img src="<?= e(asset('images/interior-open.webp')) ?>" width="1500" height="1313" alt="Open living room and white kitchen with wood floors and a marble table" loading="lazy">
                <figcaption class="media-label badge-aqua">The Bayshore Standard</figcaption>
            </figure>
            <div class="pair-copy">
                <div>
                    <p class="kicker kicker-inline">Built for Miami Properties</p>
                    <h3>Clear details, reliable scheduling, zero guesswork</h3>
                    <p>Choosing a cleaning partner involves more than finding someone to clean your space. When comparing options in Miami, look for:</p>
                    <ul class="list ticks">
                        <li><strong>Suitable service options:</strong> dedicated residential, commercial, and specialty categories.</li>
                        <li><strong>Clear service details:</strong> understand which rooms, tasks, and checklists are included before booking.</li>
                        <li><strong>Custom cleaning requirements:</strong> share priority areas, delicate stone, or building access rules upfront.</li>
                        <li><strong>Flexible scheduling:</strong> one-time resets, recurring plans, or turnover windows that fit your calendar.</li>
                        <li><strong>Transparent pricing:</strong> see an instant sample range before sharing your contact details.</li>
                    </ul>
                </div>
                <p class="pair-foot"><a class="btn btn-coral" href="<?= e(url('/contact/')) ?>">Contact <?= e($brand) ?> →</a></p>
            </div>
        </article>
        <?php render_comparison('standard'); ?>
    </div>
</section>

<section class="band band-white" id="areas-we-serve">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">04 — Coverage</p>
            <h2>Cleaning Services Across Miami-Dade</h2>
            <p>We serve homes, high-rise condos, vacation rentals, and workplaces across Brickell, Miami Beach, Coral Gables, Doral, Kendall, Aventura, Coconut Grove, and Wynwood.</p>
        </div>
        <article class="pair is-flip">
            <figure class="media-frame">
                <img src="<?= e(asset('images/miami-beach.webp')) ?>" width="1500" height="1125" alt="Palm trees and beachfront residential towers along the Miami shoreline" loading="lazy">
                <figcaption class="media-label badge-coral">Miami-Dade Coverage</figcaption>
            </figure>
            <div class="pair-copy">
                <div>
                    <p class="kicker kicker-inline">Local Neighborhoods</p>
                    <h3>From Brickell high-rises to Coral Gables homes</h3>
                    <p>Every Miami neighborhood has its own rhythm — concierge check-ins, coastal salt air on glass, or after-hours commercial access. Select your area to see local coverage details:</p>
                    <ul class="area-links">
                        <?php foreach (Site::$neighborhoods as $area): ?>
                            <li><a href="<?= e(url('/areas-we-serve/')) ?>#<?= e($area['slug']) ?>"><?= e($area['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p class="pair-foot"><a class="btn btn-teal" href="<?= e(url('/areas-we-serve/')) ?>">See All Service Areas →</a></p>
            </div>
        </article>
    </div>
</section>

<section class="band band-ivory" id="process">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">05 — Booking</p>
            <h2>How Our Cleaning Process Works</h2>
            <p>Arranging a cleaning visit in Miami should be straightforward. Here is how we take you from estimate to spotless space.</p>
        </div>
        <article class="pair">
            <figure class="media-frame">
                <img src="<?= e(asset('images/interior-bath.webp')) ?>" width="1500" height="1313" alt="Bright bathroom with a freestanding tub, stone tile, and a wide window" loading="lazy">
                <figcaption class="media-label badge-teal">Simple 4-Step Flow</figcaption>
            </figure>
            <div class="pair-copy">
                <div>
                    <p class="kicker kicker-inline">Start to Finish</p>
                    <h3>Four clear steps to a confirmed visit</h3>
                    <?php render_steps($page['process']); ?>
                </div>
                <p class="pair-foot"><a class="btn btn-coral" href="#quote">Get My Free Quote →</a></p>
            </div>
        </article>
    </div>
</section>

<section class="band band-white" id="pricing">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">06 — Pricing</p>
            <h2>Miami Cleaning Service Pricing</h2>
            <p>Pricing depends on service type, property size, current condition, and visit frequency. Review the factors and sample standard ranges below.</p>
        </div>
        <div class="factor-grid">
            <article class="factor-card accent-teal"><span class="factor-num">01</span><h3>Property size</h3><p>Larger homes, multi-bath layouts, and bigger commercial suites require more cleaning time.</p></article>
            <article class="factor-card accent-aqua"><span class="factor-num">02</span><h3>Type of cleaning</h3><p>Standard upkeep, deep cleaning, move-out resets, and specialty surfaces carry distinct scopes.</p></article>
            <article class="factor-card accent-gold"><span class="factor-num">03</span><h3>Property condition</h3><p>Spaces with heavier kitchen buildup, renovation dust, or overdue detailing need extra work.</p></article>
            <article class="factor-card accent-coral"><span class="factor-num">04</span><h3>Cleaning frequency</h3><p>Weekly and bi-weekly recurring visits typically cost less per visit than one-time deep resets.</p></article>
            <article class="factor-card accent-teal"><span class="factor-num">05</span><h3>Additional requests</h3><p>Inside ovens, refrigerators, interior windows, or specialty floors can be added to your written scope.</p></article>
        </div>
        <?php $rows = price_rows('house-cleaning-miami'); ?>
        <?php if ($rows !== []): ?>
            <div class="price-showcase">
                <div class="price-showcase-table">
                    <div class="table-wrap">
                        <div class="price-showcase-head">
                            <p class="price-showcase-kicker"><?= e(price_word()) ?> ranges</p>
                            <h3>Sample standard visit by home size</h3>
                        </div>
                        <table class="price-table">
                            <caption class="sr-only"><?= e(price_word()) ?> house-cleaning ranges for a standard visit</caption>
                            <thead><tr><th scope="col">Home size</th><th scope="col"><?= e(price_word()) ?> standard visit</th></tr></thead>
                            <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr><th scope="row"><?= e($row['size']) ?></th><td><span class="price-pill"><?= e(format_range($row['low'], $row['high'])) ?></span></td></tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="price-showcase-note"><?= e(price_disclaimer()) ?> <a href="<?= e(url('/pricing/')) ?>">See every sample range →</a></p>
                </div>
                <aside class="price-companion">
                    <p class="price-companion-kicker">Written pricing</p>
                    <h3>Lock In Your Written Quote</h3>
                    <p class="price-companion-lede">Sample ranges are a starting point. Your visit is priced in writing once the scope, condition, and building access are clear.</p>
                    <ul class="price-companion-list">
                        <li><span class="pc-check" aria-hidden="true">✓</span><span><strong>Transparent written scope</strong>Confirmed before the crew arrives, so you know what is included.</span></li>
                        <li><span class="pc-check" aria-hidden="true">✓</span><span><strong>Recurring plans</strong>Weekly and bi-weekly visits typically cost less per visit than one-time deep resets.</span></li>
                        <li><span class="pc-check" aria-hidden="true">✓</span><span><strong>Miami-Dade coverage</strong>Homes, condos, rentals, and workplaces across Miami-Dade County.</span></li>
                    </ul>
                    <div class="price-companion-actions">
                        <a class="btn btn-coral" href="#quote">Get My Custom Estimate →</a>
                        <a class="price-companion-call" href="<?= e(tel_href()) ?>"><?= icon('phone', 'icon-sm') ?> Call <?= e((string) config('phone_display')) ?></a>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="band band-seafoam" id="reviews">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">07 — Standards &amp; Feedback</p>
            <h2>What Our Miami Customers Expect</h2>
            <p>Real feedback matters only when it is verifiable. Here is our commitment to honest reviews and clear service standards.</p>
        </div>
        <div class="pillar-grid">
            <?php $accents = ['teal', 'aqua', 'gold', 'coral']; $pillarIcons = ['shield', 'check', 'spark']; $pi = 0; foreach (config('policies') as $policy): $acc = $accents[$pi % 4]; $pic = $pillarIcons[$pi % 3]; $pi++; ?>
                <article class="pillar accent-<?= e($acc) ?>">
                    <div class="pillar-top"><span class="pillar-icon" aria-hidden="true"><?= icon($pic, 'pillar-icon-svg') ?></span><span class="pillar-num">0<?= (int) $pi ?></span></div>
                    <h3><?= e($policy['title']) ?></h3>
                    <p><?= e($policy['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if (!empty(config('reviews'))): ?>
            <div class="review-list">
                <?php foreach (config('reviews') as $review): ?>
                    <blockquote class="review">
                        <p><?= e((string) ($review['quote'] ?? '')) ?></p>
                        <footer>
                            <?= e((string) ($review['name'] ?? '')) ?>
                            <?php if (!empty($review['area'])): ?> · <?= e((string) $review['area']) ?><?php endif; ?>
                            <?php if (!empty($review['source_url'])): ?>
                                · <a href="<?= e((string) $review['source_url']) ?>" rel="noopener"><?= e((string) ($review['source_name'] ?? 'Source')) ?></a>
                            <?php endif; ?>
                        </footer>
                    </blockquote>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="review-panel review-commitment">
                <div class="review-commitment-copy">
                    <span class="review-commitment-badge"><span aria-hidden="true">✓</span> Honest review policy</span>
                    <h3>Verified reviews will live here</h3>
                    <p><?= e($brand) ?> never publishes invented names, neighborhoods, or fake star counts. When a real client review can be opened at its original source, it is quoted here with a direct link.</p>
                </div>
                <div class="review-commitment-side">
                    <ul class="review-commitment-points">
                        <li><span aria-hidden="true">✓</span>No invented names</li>
                        <li><span aria-hidden="true">✓</span>No fake star counts</li>
                        <li><span aria-hidden="true">✓</span>Linked to the original source</li>
                    </ul>
                    <a class="review-commitment-link" href="#quote">Request a Quote <span aria-hidden="true">→</span></a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="band band-white" id="resources">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">08 — Guides</p>
            <h2>Cleaning Tips &amp; Service Guides</h2>
            <p>Choosing the right cleaning appointment is easier when you know what each service covers in practice.</p>
        </div>
        <ol class="tip-list guide-tips blog-grid">
            <li class="guide-tip blog-card blog-card-vertical accent-teal">
                <a class="blog-card-media" href="<?= e(url('/maid-service-miami/')) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e(asset('images/residential-house.webp')) ?>" alt="Modern Miami home interior ready for a scheduled recurring clean" loading="lazy" width="1500" height="1125">
                    <span class="blog-card-scrim" aria-hidden="true"></span>
                    <span class="blog-card-cat">Scheduling</span>
                    <span class="blog-card-read"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>4 min read</span>
                </a>
                <div class="blog-card-body">
                    <div class="blog-card-meta"><span class="blog-card-meta-cat">Scheduling</span><span class="blog-card-meta-dot" aria-hidden="true"></span><span>Guide 01</span></div>
                    <a class="guide-tip-title blog-card-title" href="<?= e(url('/maid-service-miami/')) ?>">How often different areas of a home may need cleaning</a>
                    <span class="guide-tip-text blog-card-excerpt">Weekly and bi-weekly maid plans, and what a rhythm visit covers.</span>
                    <a class="guide-tip-more blog-card-btn" href="<?= e(url('/maid-service-miami/')) ?>">Read Guide <span class="cta-arrow" aria-hidden="true">→</span></a>
                </div>
            </li>
            <li class="guide-tip blog-card blog-card-vertical accent-aqua">
                <a class="blog-card-media" href="<?= e(url('/deep-cleaning-miami/')) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e(asset('images/interior-open.webp')) ?>" alt="Bright open kitchen and living area after a detailed deep clean" loading="lazy" width="1500" height="1125">
                    <span class="blog-card-scrim" aria-hidden="true"></span>
                    <span class="blog-card-cat">Deep clean</span>
                    <span class="blog-card-read"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>5 min read</span>
                </a>
                <div class="blog-card-body">
                    <div class="blog-card-meta"><span class="blog-card-meta-cat">Deep clean</span><span class="blog-card-meta-dot" aria-hidden="true"></span><span>Guide 02</span></div>
                    <a class="guide-tip-title blog-card-title" href="<?= e(url('/deep-cleaning-miami/')) ?>">The difference between regular cleaning and deep cleaning</a>
                    <span class="guide-tip-text blog-card-excerpt">Why a maintenance visit and a top-to-bottom reset are different appointments.</span>
                    <a class="guide-tip-more blog-card-btn" href="<?= e(url('/deep-cleaning-miami/')) ?>">Read Guide <span class="cta-arrow" aria-hidden="true">→</span></a>
                </div>
            </li>
            <li class="guide-tip blog-card blog-card-vertical accent-gold">
                <a class="blog-card-media" href="<?= e(url('/move-in-move-out-cleaning-miami/')) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e(asset('images/interior-bath.webp')) ?>" alt="Spotless bathroom in an empty home prepared for a move-out walkthrough" loading="lazy" width="1500" height="1125">
                    <span class="blog-card-scrim" aria-hidden="true"></span>
                    <span class="blog-card-cat">Moving</span>
                    <span class="blog-card-read"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>4 min read</span>
                </a>
                <div class="blog-card-body">
                    <div class="blog-card-meta"><span class="blog-card-meta-cat">Moving</span><span class="blog-card-meta-dot" aria-hidden="true"></span><span>Guide 03</span></div>
                    <a class="guide-tip-title blog-card-title" href="<?= e(url('/move-in-move-out-cleaning-miami/')) ?>">What to consider before booking move-in or move-out cleaning</a>
                    <span class="guide-tip-text blog-card-excerpt">Empty-home handoffs, checklists, and what a deposit walkthrough actually needs.</span>
                    <a class="guide-tip-more blog-card-btn" href="<?= e(url('/move-in-move-out-cleaning-miami/')) ?>">Read Guide <span class="cta-arrow" aria-hidden="true">→</span></a>
                </div>
            </li>
            <li class="guide-tip blog-card blog-card-horizontal accent-coral">
                <a class="blog-card-media" href="<?= e(url('/contact/')) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e(asset('images/hero-living.webp')) ?>" alt="Sunlit living room with a pale rug and tall windows prepared for a cleaning appointment" loading="lazy" width="1500" height="1125">
                    <span class="blog-card-scrim" aria-hidden="true"></span>
                    <span class="blog-card-cat">Prep checklist</span>
                    <span class="blog-card-read"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>3 min read</span>
                </a>
                <div class="blog-card-body">
                    <div class="blog-card-meta"><span class="blog-card-meta-cat">Prep checklist</span><span class="blog-card-meta-dot" aria-hidden="true"></span><span>Guide 04</span></div>
                    <a class="guide-tip-title blog-card-title" href="<?= e(url('/contact/')) ?>">How to prepare a property for a cleaning appointment</a>
                    <span class="guide-tip-text blog-card-excerpt">Access, pets, building check-in, and helpful notes to send before arrival.</span>
                    <a class="guide-tip-more blog-card-btn" href="<?= e(url('/contact/')) ?>">Read Guide <span class="cta-arrow" aria-hidden="true">→</span></a>
                </div>
            </li>
            <li class="guide-tip blog-card blog-card-horizontal accent-emerald">
                <a class="blog-card-media" href="<?= e(url('/carpet-upholstery-cleaning-miami/')) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e(asset('images/miami-beach.webp')) ?>" alt="Miami beachfront towers with glass facades and coastal light" loading="lazy" width="1500" height="1125">
                    <span class="blog-card-scrim" aria-hidden="true"></span>
                    <span class="blog-card-cat">Surface care</span>
                    <span class="blog-card-read"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>5 min read</span>
                </a>
                <div class="blog-card-body">
                    <div class="blog-card-meta"><span class="blog-card-meta-cat">Surface care</span><span class="blog-card-meta-dot" aria-hidden="true"></span><span>Guide 05</span></div>
                    <a class="guide-tip-title blog-card-title" href="<?= e(url('/carpet-upholstery-cleaning-miami/')) ?>">How to maintain carpets, upholstery, and floors</a>
                    <span class="guide-tip-text blog-card-excerpt">Fabric cleaning, plus <a href="<?= e(url('/floor-cleaning-miami/')) ?>">stone, tile, and hardwood</a> when the floor is not carpet.</span>
                    <a class="guide-tip-more blog-card-btn" href="<?= e(url('/carpet-upholstery-cleaning-miami/')) ?>">Read Guide <span class="cta-arrow" aria-hidden="true">→</span></a>
                </div>
            </li>
        </ol>
    </div>
</section>

<section class="band band-ivory" id="faq">
    <div class="wrap">
        <div class="section-head">
            <p class="kicker">09 — Questions</p>
            <h2>Miami Cleaning Services FAQs</h2>
            <p>Quick answers about scheduling, pricing, checklists, and service coverage across Miami-Dade.</p>
        </div>
        <?php render_faq_items($page['faqs'] ?? []); ?>
    </div>
</section>

<section class="cta-band" id="request">
    <div class="wrap cta-inner">
        <p class="kicker">Miami-Dade · Ready When You Are</p>
        <h2>Ready for a Cleaner Miami Space?</h2>
        <p>Whether you need recurring home care, a deep reset, a rental turnover, or commercial cleaning, start with a live sample estimate and a clear written scope.</p>
        <div class="btn-row">
            <a class="btn btn-coral" href="#quote">Get My Free Quote →</a>
            <a class="btn btn-ghost" href="<?= e(tel_href()) ?>">Call <?= e((string) config('phone_display')) ?></a>
        </div>
    </div>
</section>
</div>

