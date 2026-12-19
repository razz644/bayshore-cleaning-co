<?php
declare(strict_types=1);

function schema_json(array $page): string
{
    $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
    $json = json_encode(schema_graph($page), $flags);
    return is_string($json) ? $json : '{}';
}

function schema_graph(array $page): array
{
    $businessId = base_url() . '/#business';
    $websiteId = base_url() . '/#website';
    $canonical = canonical_url($page);
    $graph = [
        schema_business($businessId),
        schema_website($websiteId, $businessId),
    ];
    $crumbs = breadcrumbs_for($page);
    if (count($crumbs) >= 1) {
        $graph[] = schema_breadcrumbs($canonical, $crumbs);
    }
    $webPage = [
        '@type' => (string) ($page['schema_page'] ?? 'WebPage'),
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => full_title($page),
        'description' => (string) ($page['meta'] ?? ''),
        'isPartOf' => ['@id' => $websiteId],
        'about' => ['@id' => $businessId],
        'inLanguage' => 'en-US',
        'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
    ];
    $graph[] = $webPage;

    $slug = (string) ($page['slug'] ?? '');
    if ($slug !== '' && service($slug) && ($page['template'] ?? '') === 'service') {
        $graph[] = schema_service($page, $canonical, $businessId);
        $list = schema_item_list($page, $canonical);
        if ($list !== null) {
            $graph[] = $list;
        }
    }

    $faqs = page_faqs($page);
    if ($faqs !== []) {
        $graph[] = schema_faq($canonical, $faqs);
    }

    return [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
}

function schema_business(string $id): array
{
    $address = config('address');
    $node = [
        '@type' => 'HomeAndConstructionBusiness',
        '@id' => $id,
        'name' => brand(),
        'legalName' => (string) config('legal_name', brand()),
        'url' => base_url() . '/',
        'telephone' => (string) config('phone_e164'),
        'email' => (string) config('email'),
        'image' => absolute_url('/assets/img/og.png'),
        'logo' => absolute_url('/assets/img/logo.png'),
        'currenciesAccepted' => 'USD',
        'paymentAccepted' => (string) config('payment_methods'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => (string) ($address['street'] ?? ''),
            'addressLocality' => (string) ($address['city'] ?? 'Miami'),
            'addressRegion' => (string) ($address['region'] ?? 'FL'),
            'postalCode' => (string) ($address['postal'] ?? ''),
            'addressCountry' => (string) ($address['country'] ?? 'US'),
        ],
        'areaServed' => [
            [
                '@type' => 'City',
                'name' => 'Miami',
                'containedInPlace' => ['@type' => 'State', 'name' => 'Florida'],
            ],
            ['@type' => 'AdministrativeArea', 'name' => 'Miami-Dade County'],
        ],
        'knowsLanguage' => !empty(config('speaks_spanish')) ? ['English', 'Spanish'] : ['English'],
    ];
    $geo = config('geo') ?? [];
    if (!empty($geo['latitude']) && !empty($geo['longitude'])) {
        $node['geo'] = [
            '@type' => 'GeoCoordinates',
            'latitude' => (float) $geo['latitude'],
            'longitude' => (float) $geo['longitude'],
        ];
    }
    $hours = [];
    foreach (config('hours') ?? [] as $row) {
        $hours[] = [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => array_values($row['days'] ?? []),
            'opens' => (string) ($row['opens'] ?? ''),
            'closes' => (string) ($row['closes'] ?? ''),
        ];
    }
    if ($hours !== []) {
        $node['openingHoursSpecification'] = $hours;
    }
    $sameAs = [];
    foreach (social_links() as $link) {
        $sameAs[] = $link['href'];
    }
    if ($sameAs !== []) {
        $node['sameAs'] = $sameAs;
    }
    foreach (Site::$neighborhoods as $area) {
        $node['areaServed'][] = ['@type' => 'Place', 'name' => (string) $area['name'] . ', Florida'];
    }
    return $node;
}

function schema_website(string $id, string $businessId): array
{
    return [
        '@type' => 'WebSite',
        '@id' => $id,
        'url' => base_url() . '/',
        'name' => brand(),
        'description' => 'Cleaning services in Miami, FL for homes and workplaces.',
        'publisher' => ['@id' => $businessId],
        'inLanguage' => 'en-US',
    ];
}

function schema_breadcrumbs(string $canonical, array $crumbs): array
{
    $items = [];
    $position = 1;
    foreach ($crumbs as $crumb) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position,
            'name' => (string) $crumb['name'],
            'item' => absolute_url((string) $crumb['path']),
        ];
        $position++;
    }
    return [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => $items,
    ];
}

function schema_service(array $page, string $canonical, string $businessId): array
{
    $node = [
        '@type' => 'Service',
        '@id' => $canonical . '#service',
        'name' => (string) ($page['h1'] ?? ''),
        'serviceType' => (string) ($page['service_type'] ?? ($page['h1'] ?? '')),
        'description' => (string) ($page['meta'] ?? ''),
        'url' => $canonical,
        'provider' => ['@id' => $businessId],
        'areaServed' => [
            '@type' => 'City',
            'name' => 'Miami',
        ],
    ];
    if (empty(config('prices_are_sample'))) {
        $range = quote_default((string) ($page['slug'] ?? ''));
        if ($range !== null) {
            $node['offers'] = [
                '@type' => 'AggregateOffer',
                'priceCurrency' => 'USD',
                'lowPrice' => $range['low'],
                'highPrice' => $range['high'],
                'availability' => 'https://schema.org/InStock',
            ];
        }
    }
    return $node;
}

function schema_item_list(array $page, string $canonical): ?array
{
    $slug = (string) ($page['slug'] ?? '');
    $svc = service($slug);
    if ($svc === null || empty($svc['hub'])) {
        return null;
    }
    $keys = array_merge($svc['children'] ?? [], $svc['also'] ?? []);
    $elements = [];
    $position = 1;
    foreach ($keys as $key) {
        $child = service((string) $key);
        if ($child === null) {
            continue;
        }
        $elements[] = [
            '@type' => 'ListItem',
            'position' => $position,
            'name' => (string) $child['name'],
            'url' => absolute_url((string) $child['path']),
        ];
        $position++;
    }
    if ($elements === []) {
        return null;
    }
    return [
        '@type' => 'ItemList',
        '@id' => $canonical . '#itemlist',
        'name' => (string) ($svc['name'] ?? 'Services'),
        'itemListElement' => $elements,
    ];
}

function schema_faq(string $canonical, array $faqs): array
{
    $main = [];
    foreach ($faqs as $faq) {
        $main[] = [
            '@type' => 'Question',
            'name' => (string) ($faq['q'] ?? ''),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => plain($faq['a'] ?? ''),
            ],
        ];
    }
    return [
        '@type' => 'FAQPage',
        '@id' => $canonical . '#faq',
        'mainEntity' => $main,
    ];
}
