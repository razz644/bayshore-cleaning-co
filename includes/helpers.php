<?php
declare(strict_types=1);

final class Site
{
    public static array $config = [];
    public static array $services = [];
    public static array $pages = [];
    public static array $comparison = [];
    public static array $neighborhoods = [];
    public static array $page = [];
    public static array $errors = [];
    public static array $old = [];
    public static string $schemaJson = '';
    public static string $cspNonce = '';

    public static function boot(array $config): void
    {
        self::$config = $config;
        self::$services = require dirname(__DIR__) . '/data/services.php';
        self::$comparison = require dirname(__DIR__) . '/data/comparison.php';
        self::$neighborhoods = require dirname(__DIR__) . '/data/neighborhoods.php';
        self::$pages = require dirname(__DIR__) . '/data/pages.php';
        $root = dirname(__DIR__);
        foreach (['/logs', '/storage', '/storage/ratelimit'] as $dir) {
            if (!is_dir($root . $dir)) {
                mkdir($root . $dir, 0755, true);
            }
        }
    }
}

function config(?string $key = null, mixed $default = null): mixed
{
    if ($key === null) {
        return Site::$config;
    }
    return Site::$config[$key] ?? $default;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function brand(): string
{
    return (string) config('brand');
}

function brand_parts(): array
{
    $name = brand();
    if (preg_match('/^(.*)\s+(Cleaning Co\.)$/u', $name, $match) === 1) {
        return [trim($match[1]), $match[2]];
    }
    return [$name, ''];
}

function base_url(): string
{
    return rtrim((string) config('base_url'), '/');
}

function url(string $path): string
{
    if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:') || str_starts_with($path, 'sms:')) {
        return $path === '' ? '/' : $path;
    }
    $hash = '';
    $query = '';
    if (str_contains($path, '#')) {
        [$path, $hash] = explode('#', $path, 2);
        $hash = '#' . $hash;
    }
    if (str_contains($path, '?')) {
        [$path, $query] = explode('?', $path, 2);
        $query = '?' . $query;
    }
    if ($path === '' || $path === '/') {
        return '/' . $query . $hash;
    }
    $trimmed = trim($path, '/');
    $suffix = pathinfo($trimmed, PATHINFO_EXTENSION) !== '' ? '' : '/';
    return '/' . $trimmed . $suffix . $query . $hash;
}

function absolute_url(string $path): string
{
    $local = url($path);
    if (str_starts_with($local, 'http://') || str_starts_with($local, 'https://')) {
        return $local;
    }
    return base_url() . $local;
}

function asset(string $path): string
{
    $version = rawurlencode((string) config('asset_version'));
    return '/assets/' . ltrim($path, '/') . '?v=' . $version;
}

function request_is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

function request_path(): string
{
    $raw = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
    $path = rawurldecode($raw);
    if ($path === '') {
        $path = '/';
    }
    $collapsed = preg_replace('#/+#', '/', $path) ?? $path;
    if ($collapsed !== $path) {
        redirect_301($collapsed === '' ? '/' : $collapsed);
    }
    if ($path === '/index.php') {
        redirect_301('/');
    }
    if (str_ends_with($path, '/index.php')) {
        $trimmed = substr($path, 0, -strlen('index.php'));
        redirect_301($trimmed === '' ? '/' : $trimmed);
    }
    if ($path !== '/' && !str_ends_with($path, '/') && pathinfo($path, PATHINFO_EXTENSION) === '') {
        redirect_301($path . '/');
    }
    return $path;
}

function redirect_301(string $path): void
{
    $qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
    $target = $path . ($qs !== '' ? '?' . $qs : '');
    header('Location: ' . $target, true, 301);
    exit;
}

function redirect_303(string $path): void
{
    header('Location: ' . $path, true, 303);
    exit;
}

function services(): array
{
    return Site::$services;
}

function service(string $slug): ?array
{
    return Site::$services[$slug] ?? null;
}

function pages(): array
{
    return Site::$pages;
}

function page_by_path(string $path): ?array
{
    return Site::$pages[$path] ?? null;
}

function current_page(): array
{
    return Site::$page;
}

function nav_services(string $group): array
{
    $items = array_filter(services(), static fn (array $service): bool => ($service['group'] ?? '') === $group);
    uasort($items, static fn (array $a, array $b): int => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));
    return $items;
}

function full_title(array $page): string
{
    $title = (string) ($page['title'] ?? brand());
    if (!str_contains($title, brand())) {
        $title .= ' | ' . brand();
    }
    return $title;
}

function robots_directive(array $page): string
{
    if (!empty($page['robots'])) {
        return (string) $page['robots'];
    }
    if (array_key_exists('indexable', $page) && $page['indexable'] === false) {
        return 'noindex, follow';
    }
    return 'index, follow';
}

function is_indexable(array $page): bool
{
    return !str_contains(robots_directive($page), 'noindex');
}

function canonical_url(array $page): string
{
    return absolute_url((string) ($page['path'] ?? '/'));
}

function breadcrumbs_for(array $page): array
{
    if (!empty($page['breadcrumbs']) && is_array($page['breadcrumbs'])) {
        return $page['breadcrumbs'];
    }
    $crumbs = [['name' => 'Home', 'path' => '/']];
    $path = (string) ($page['path'] ?? '/');
    if ($path === '/') {
        return $crumbs;
    }
    $slug = (string) ($page['slug'] ?? '');
    $svc = $slug !== '' ? service($slug) : null;
    if ($svc && !empty($svc['parent']) && isset(services()[$svc['parent']])) {
        $parent = services()[$svc['parent']];
        $crumbs[] = ['name' => $parent['name'], 'path' => $parent['path']];
    } elseif (!empty($page['parent_path']) && !empty($page['parent_name'])) {
        $crumbs[] = ['name' => (string) $page['parent_name'], 'path' => (string) $page['parent_path']];
    }
    $crumbs[] = ['name' => (string) ($page['crumb'] ?? $page['h1'] ?? 'Page'), 'path' => $path];
    return $crumbs;
}

function rich(string|array $value): string
{
    if (is_string($value)) {
        return e($value);
    }
    $html = '';
    foreach ($value as $part) {
        if (is_string($part)) {
            $html .= e($part);
            continue;
        }
        $href = (string) ($part['href'] ?? '');
        $text = (string) ($part['text'] ?? '');
        $html .= '<a href="' . e(url($href)) . '">' . e($text) . '</a>';
    }
    return $html;
}

function plain(string|array $value): string
{
    if (is_string($value)) {
        return $value;
    }
    $text = '';
    foreach ($value as $part) {
        $text .= is_string($part) ? $part : (string) ($part['text'] ?? '');
    }
    return $text;
}

function page_faqs(array $page): array
{
    $faqs = [];
    foreach ($page['sections'] ?? [] as $section) {
        foreach ($section['blocks'] ?? [] as $block) {
            if (($block[0] ?? '') === 'faq') {
                foreach ($block[1] as $item) {
                    $faqs[] = $item;
                }
            }
        }
    }
    foreach ($page['faqs'] ?? [] as $item) {
        $faqs[] = $item;
    }
    return $faqs;
}

function related_links(array $page): array
{
    $slug = (string) ($page['slug'] ?? '');
    $keys = [];
    $svc = $slug !== '' ? service($slug) : null;
    if ($svc) {
        if (!empty($svc['parent'])) {
            $keys[] = (string) $svc['parent'];
        }
        foreach ($svc['also_hubs'] ?? [] as $key) {
            $keys[] = (string) $key;
        }
        foreach ($svc['children'] ?? [] as $key) {
            $keys[] = (string) $key;
        }
        foreach ($svc['also'] ?? [] as $key) {
            $keys[] = (string) $key;
        }
    }
    foreach ($page['related'] ?? [] as $key) {
        $keys[] = (string) $key;
    }
    $out = [];
    foreach ($keys as $key) {
        if ($key === '' || $key === $slug || isset($out[$key]) || !isset(services()[$key])) {
            continue;
        }
        $out[$key] = services()[$key];
    }
    return array_values($out);
}

function format_money(int $amount): string
{
    return '$' . number_format($amount);
}

function format_range(int $low, int $high): string
{
    return format_money($low) . '–' . format_money($high);
}

function price_word(): string
{
    return !empty(config('prices_are_sample')) ? 'Sample' : 'Starting';
}

function price_disclaimer(): string
{
    if (!empty(config('prices_are_sample'))) {
        return (string) config('price_disclaimer_sample');
    }
    return (string) config('price_disclaimer_official');
}

function format_clock(string $time): string
{
    $dt = DateTime::createFromFormat('H:i', $time);
    if (!$dt) {
        return $time;
    }
    return $dt->format('g:i a');
}

function hours_lines(): array
{
    $lines = [];
    foreach (config('hours') ?? [] as $row) {
        $days = $row['days'] ?? [];
        $label = count($days) > 1 ? $days[0] . '–' . $days[count($days) - 1] : ($days[0] ?? '');
        $lines[] = $label . ' ' . format_clock((string) $row['opens']) . '–' . format_clock((string) $row['closes']);
    }
    return $lines;
}

function hours_inline(): string
{
    return implode(' · ', hours_lines());
}

function tel_href(): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', (string) config('phone_e164'));
}

function sms_href(): string
{
    return 'sms:' . preg_replace('/[^\d+]/', '', (string) config('phone_e164'));
}

function whatsapp_href(): string
{
    $digits = preg_replace('/\D+/', '', (string) config('whatsapp'));
    return $digits === '' ? '' : 'https://wa.me/' . $digits;
}

function address_lines(): array
{
    $address = config('address');
    return [
        (string) ($address['street'] ?? ''),
        trim(($address['city'] ?? '') . ', ' . ($address['region'] ?? '') . ' ' . ($address['postal'] ?? '')),
    ];
}

function address_one_line(): string
{
    return implode(', ', array_filter(address_lines()));
}

function maps_href(): string
{
    return 'https://maps.google.com/?q=' . rawurlencode(address_one_line());
}

function filled_credentials(): array
{
    $out = [];
    foreach (config('credentials') ?? [] as $key => $value) {
        if (is_string($value) && trim($value) !== '') {
            $out[$key] = trim($value);
        }
    }
    return $out;
}

function credential_label(string $key): string
{
    return match ($key) {
        'insured' => 'Insured',
        'bonded' => 'Bonded',
        'background_checks' => 'Background checks',
        'years_in_business' => 'Years in business',
        default => ucfirst(str_replace('_', ' ', $key)),
    };
}

function social_links(): array
{
    $labels = [
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'google_business' => 'Google Business Profile',
    ];
    $out = [];
    foreach (config('social') ?? [] as $key => $href) {
        if (is_string($href) && $href !== '' && isset($labels[$key])) {
            $out[] = ['label' => $labels[$key], 'href' => $href];
        }
    }
    return $out;
}

function session_start_once(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => request_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    session_start_once();
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function form_time_pair(): array
{
    $time = (string) time();
    $sig = hash_hmac('sha256', $time, csrf_token());
    return [$time, $sig];
}

function load_flash(): void
{
    session_start_once();
    Site::$errors = is_array($_SESSION['flash_errors'] ?? null) ? $_SESSION['flash_errors'] : [];
    Site::$old = is_array($_SESSION['flash_old'] ?? null) ? $_SESSION['flash_old'] : [];
    unset($_SESSION['flash_errors'], $_SESSION['flash_old']);
}

function flash_set(string $key, array $value): void
{
    session_start_once();
    $_SESSION['flash_' . $key] = $value;
}

function old(string $key, string $default = ''): string
{
    $value = Site::$old[$key] ?? $default;
    return is_string($value) ? $value : $default;
}

function send_base_headers(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()');
    header('X-Permitted-Cross-Domain-Policies: none');
}

function content_security_policy(string $scriptHash, string $nonce): string
{
    $directives = [
        "default-src 'self'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'self'",
        "object-src 'none'",
        "img-src 'self' data:",
        "font-src 'self'",
        "style-src 'self'",
        "script-src 'self' 'nonce-{$nonce}' 'sha256-{$scriptHash}'",
        "connect-src 'self'",
    ];
    if (request_is_https()) {
        $directives[] = 'upgrade-insecure-requests';
    }
    return implode('; ', $directives);
}

function render_page(array $page): void
{
    Site::$page = $page;
    load_flash();
    $json = schema_json($page);
    $hash = base64_encode(hash('sha256', $json, true));
    $nonce = rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');
    Site::$schemaJson = $json;
    Site::$cspNonce = $nonce;
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Security-Policy: ' . content_security_policy($hash, $nonce));
        header('Cache-Control: no-cache, must-revalidate');
        $status = (int) ($page['status'] ?? 200);
        if ($status !== 200) {
            http_response_code($status);
        }
    }
    require __DIR__ . '/header.php';
    $template = __DIR__ . '/../templates/' . $page['template'] . '.php';
    require $template;
    require __DIR__ . '/footer.php';
}

function page_not_found(): array
{
    return [
        'template' => '404',
        'path' => request_path(),
        'title' => 'Page not found',
        'meta' => 'That address is not a page on the ' . brand() . ' site.',
        'h1' => 'This page is not on the site',
        'crumb' => 'Not found',
        'robots' => 'noindex, follow',
        'indexable' => false,
        'status' => 404,
        'slug' => '',
    ];
}
