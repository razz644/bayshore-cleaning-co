<?php
declare(strict_types=1);

function service_image_for(string $slug, string $group = 'residential'): string
{
    $map = [
        'house-cleaning-miami' => 'images/residential-house.webp',
        'deep-cleaning-miami' => 'images/interior-open.webp',
        'move-in-move-out-cleaning-miami' => 'images/interior-bath.webp',
        'carpet-upholstery-cleaning-miami' => 'images/hero-living.webp',
        'airbnb-cleaning-miami' => 'images/miami-beach.webp',
        'maid-service-miami' => 'images/residential-house.webp',
        'apartment-condo-cleaning-miami' => 'images/miami-beach.webp',
        'same-day-cleaning-miami' => 'images/interior-bath.webp',
        'commercial-cleaning-miami' => 'images/commercial-office.webp',
        'office-cleaning-miami' => 'images/commercial-office.webp',
        'medical-office-cleaning-miami' => 'images/interior-bath.webp',
        'restaurant-cleaning-miami' => 'images/interior-open.webp',
        'post-construction-cleaning-miami' => 'images/residential-house.webp',
        'window-cleaning-miami' => 'images/miami-beach.webp',
        'floor-cleaning-miami' => 'images/interior-open.webp',
    ];
    if (isset($map[$slug])) {
        return $map[$slug];
    }
    return match ($group) {
        'commercial' => 'images/commercial-office.webp',
        'specialty' => 'images/miami-beach.webp',
        default => 'images/residential-house.webp',
    };
}

function render_blocks(array $blocks): void
{
    foreach ($blocks as $block) {
        $type = (string) ($block[0] ?? '');
        $data = $block[1] ?? null;
        if ($type === 'p') {
            echo '<p>' . rich($data) . '</p>';
        } elseif ($type === 'h3') {
            echo '<h3>' . e((string) $data) . '</h3>';
        } elseif ($type === 'ul' && is_array($data)) {
            echo '<ul class="list">';
            foreach ($data as $item) {
                echo '<li>' . rich($item) . '</li>';
            }
            echo '</ul>';
        } elseif ($type === 'ol' && is_array($data)) {
            echo '<ol class="list list-num">';
            foreach ($data as $item) {
                echo '<li>' . rich($item) . '</li>';
            }
            echo '</ol>';
        } elseif ($type === 'note') {
            echo '<aside class="note"><p>' . rich($data) . '</p></aside>';
        } elseif ($type === 'split' && is_array($data)) {
            render_split($data);
        } elseif ($type === 'checks' && is_array($data)) {
            render_checks($data);
        } elseif ($type === 'faq' && is_array($data)) {
            render_faq_items($data);
        } elseif ($type === 'steps' && is_array($data)) {
            render_steps($data);
        }
    }
}

function render_split(array $data): void
{
    echo '<div class="split">';
    echo '<div class="split-col"><h3>Included</h3><ul class="list ticks">';
    foreach ($data['included'] ?? [] as $item) {
        echo '<li>' . rich($item) . '</li>';
    }
    echo '</ul></div>';
    echo '<div class="split-col split-col-muted"><h3>Not included</h3><ul class="list">';
    foreach ($data['excluded'] ?? [] as $item) {
        echo '<li>' . rich($item) . '</li>';
    }
    echo '</ul></div></div>';
}

function render_checks(array $groups): void
{
    echo '<div class="checks">';
    foreach ($groups as $title => $items) {
        echo '<section class="check-card"><h3>' . e((string) $title) . '</h3><ul class="list ticks">';
        foreach ($items as $item) {
            echo '<li>' . rich($item) . '</li>';
        }
        echo '</ul></section>';
    }
    echo '</div>';
}

function render_faq_items(array $items): void
{
    echo '<div class="faq-list">';
    foreach ($items as $item) {
        echo '<details class="faq">';
        echo '<summary>' . e((string) ($item['q'] ?? '')) . '</summary>';
        echo '<div class="faq-a"><p>' . rich($item['a'] ?? '') . '</p></div>';
        echo '</details>';
    }
    echo '</div>';
}

function render_steps(array $steps): void
{
    echo '<ol class="steps">';
    $i = 1;
    foreach ($steps as $step) {
        $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
        echo '<li><span class="step-num">' . e($num) . '</span><div><h3>' . e((string) ($step['title'] ?? '')) . '</h3><p>' . rich($step['text'] ?? '') . '</p></div></li>';
        $i++;
    }
    echo '</ol>';
}

function render_breadcrumbs(array $page): void
{
    $crumbs = breadcrumbs_for($page);
    if (count($crumbs) < 2) {
        return;
    }
    echo '<nav class="crumbs" aria-label="Breadcrumb"><ol>';
    $last = count($crumbs) - 1;
    foreach ($crumbs as $i => $crumb) {
        echo '<li>';
        if ($i === $last) {
            echo '<span aria-current="page">' . e($crumb['name']) . '</span>';
        } else {
            echo '<a href="' . e(url($crumb['path'])) . '">' . e($crumb['name']) . '</a>';
        }
        echo '</li>';
    }
    echo '</ol></nav>';
}

function render_faq_section(array $page): void
{
    $faqs = [];
    foreach ($page['faqs'] ?? [] as $item) {
        $faqs[] = $item;
    }
    if ($faqs === []) {
        return;
    }
    echo '<section class="block" id="faq"><div class="section-head"><p class="kicker">Questions</p><h2>Frequently Asked Questions</h2></div>';
    render_faq_items($faqs);
    echo '</section>';
}

function render_related(array $page): void
{
    $links = related_links($page);
    if ($links === []) {
        return;
    }
    $accents = ['teal', 'aqua', 'gold', 'coral'];
    echo '<section class="block" id="related"><div class="section-head"><p class="kicker">Keep Exploring</p><h2>Related Miami Cleaning Services</h2></div><div class="guide-grid">';
    $i = 0;
    foreach ($links as $link) {
        $slug = (string) ($link['slug'] ?? trim((string) ($link['path'] ?? ''), '/'));
        $group = (string) ($link['group'] ?? 'residential');
        $img = service_image_for($slug, $group);
        $acc = $accents[$i % 4];
        $i++;
        echo '<a class="guide-card accent-' . e($acc) . '" href="' . e(url((string) $link['path'])) . '">';
        echo '<div class="guide-media"><img src="' . e(asset($img)) . '" alt="' . e((string) $link['name']) . '" loading="lazy">';
        echo '<span class="card-pill pill-' . e($acc) . '">' . e(ucfirst($group)) . '</span></div>';
        echo '<div class="guide-body"><strong>' . e((string) $link['name']) . '</strong>';
        echo '<p>' . e((string) ($link['blurb'] ?? '')) . '</p>';
        echo '<span class="card-cta">' . e((string) ($link['link_label'] ?? $link['name'])) . ' <span class="cta-arrow" aria-hidden="true">→</span></span></div>';
        echo '</a>';
    }
    echo '</div></section>';
}

function render_price_section(string $slug): void
{
    $rows = price_rows($slug);
    $entry = price_entry($slug);
    if ($rows === [] || $entry === null) {
        return;
    }
    $word = price_word();
    echo '<section class="block" id="sample-pricing"><div class="section-head"><p class="kicker">' . e($word) . ' Ranges</p><h2>' . e($word) . ' Pricing</h2>';
    echo '<p>' . e($word) . ' ranges for a ' . e(strtolower($rows[0]['level'])) . ', ' . e($entry['unit']) . '. See the full rate card on our <a href="' . e(url('/pricing/')) . '">pricing page</a>.</p></div>';
    echo '<div class="table-wrap price-slim"><table class="price-table"><caption class="sr-only">' . e($word) . ' ' . e($entry['label']) . ' ranges</caption><thead><tr><th scope="col">Size</th><th scope="col">' . e($word) . ' range</th></tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr><th scope="row">' . e($row['size']) . '</th><td>' . e(format_range($row['low'], $row['high'])) . '</td></tr>';
    }
    echo '</tbody></table></div>';
    echo '<p class="fine-print centered-note">' . e(price_disclaimer()) . '</p></section>';
}

function render_process(array $page): void
{
    $steps = $page['process'] ?? default_process();
    if (!is_array($steps) || $steps === [] || $steps === false) {
        return;
    }
    echo '<section class="block" id="process"><div class="section-head"><p class="kicker">The Visit</p><h2>How Our Cleaning Visit Works</h2></div>';
    render_steps($steps);
    echo '</section>';
}

function default_process(): array
{
    return [
        ['title' => 'Tell us the job', 'text' => 'Service, size, ZIP code, and the day you have in mind. The sample range appears before you send contact details.'],
        ['title' => 'Confirm the scope', 'text' => 'We reply with what is included, what is not, and a written price for that scope. Building rules and parking are part of this step.'],
        ['title' => 'The crew follows the list', 'text' => 'Work stays on the checklist for the service you booked. A different service is a different visit, not an extra squeezed into the same hour.'],
        ['title' => 'You check the result', 'text' => 'Walk the rooms against the list. If we missed an item that was in the scope, tell us the same day and we come back to correct it.'],
    ];
}

function render_cta(): void
{
    echo '<section class="cta-band"><div class="wrap cta-inner">';
    echo '<p class="kicker">Miami-Dade · Ready When You Are</p>';
    echo '<h2>Ready for a Cleaner Miami Space?</h2>';
    echo '<p>See a live sample range upfront, then share your details for a clear written scope. Call anytime if you prefer to talk it through.</p>';
    echo '<div class="btn-row">';
    echo '<a class="btn btn-coral" href="' . e(url('/contact/#quote')) . '">Get My Free Quote →</a>';
    echo '<a class="btn btn-ghost" href="' . e(tel_href()) . '">Call ' . e((string) config('phone_display')) . '</a>';
    echo '</div></div></section>';
}

function render_linked_services(array $items, string $variant = 'residential'): void
{
    $iconMap = [
        '/house-cleaning-miami/' => 'home',
        '/deep-cleaning-miami/' => 'spark',
        '/move-in-move-out-cleaning-miami/' => 'box',
        '/maid-service-miami/' => 'clock',
        '/apartment-condo-cleaning-miami/' => 'condo',
        '/airbnb-cleaning-miami/' => 'key',
        '/same-day-cleaning-miami/' => 'clock',
        '/carpet-upholstery-cleaning-miami/' => 'sofa',
        '/commercial-cleaning-miami/' => 'building',
        '/office-cleaning-miami/' => 'desk',
        '/medical-office-cleaning-miami/' => 'medical',
        '/restaurant-cleaning-miami/' => 'utensils',
        '/post-construction-cleaning-miami/' => 'hardhat',
    ];
    $variant = $variant === 'commercial' ? 'commercial' : 'residential';
    echo '<ul class="svc-list svc-list-' . e($variant) . '">';
    foreach ($items as $item) {
        $iconName = $iconMap[(string) $item['href']] ?? 'spark';
        echo '<li><a href="' . e(url((string) $item['href'])) . '">';
        echo '<span class="svc-icon" aria-hidden="true">' . icon($iconName, 'svc-icon-svg') . '</span>';
        echo '<span class="svc-copy"><span class="svc-name">' . e((string) $item['name']) . '</span>';
        echo '<span class="svc-text">' . e((string) $item['text']) . '</span></span>';
        echo '<span class="svc-arrow" aria-hidden="true">→</span>';
        echo '</a></li>';
    }
    echo '</ul>';
}

function render_service_cards(array $slugs): void
{
    $accents = ['teal', 'aqua', 'gold', 'coral'];
    echo '<div class="guide-grid">';
    $i = 0;
    foreach ($slugs as $slug) {
        $service = service($slug);
        if ($service === null) {
            continue;
        }
        $group = (string) ($service['group'] ?? 'residential');
        $img = service_image_for($slug, $group);
        $acc = $accents[$i % 4];
        $i++;
        echo '<a class="guide-card accent-' . e($acc) . '" href="' . e(url((string) $service['path'])) . '">';
        echo '<div class="guide-media"><img src="' . e(asset($img)) . '" alt="' . e((string) $service['name']) . '" loading="lazy">';
        echo '<span class="card-pill pill-' . e($acc) . '">' . e(ucfirst($group)) . '</span></div>';
        echo '<div class="guide-body"><strong>' . e((string) $service['name']) . '</strong>';
        echo '<p>' . e((string) ($service['blurb'] ?? '')) . '</p>';
        echo '<span class="card-cta">' . e((string) ($service['link_label'] ?? $service['name'])) . ' <span class="cta-arrow" aria-hidden="true">→</span></span></div>';
        echo '</a>';
    }
    echo '</div>';
}

