<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=3600');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
$lastmod = (string) config('content_updated');
foreach (pages() as $page) {
    if (!is_indexable($page)) {
        continue;
    }
    $priority = '0.5';
    $path = (string) ($page['path'] ?? '/');
    if ($path === '/') {
        $priority = '1.0';
    } elseif (!empty($page['slug']) && service((string) $page['slug'])) {
        $tier = (int) (service((string) $page['slug'])['tier'] ?? 2);
        $hub = !empty(service((string) $page['slug'])['hub']);
        $priority = $hub ? '0.9' : match ($tier) {
            1 => '0.8',
            2 => '0.7',
            default => '0.6',
        };
    }
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars(canonical_url($page), ENT_XML1) . "</loc>\n";
    echo '    <lastmod>' . htmlspecialchars($lastmod, ENT_XML1) . "</lastmod>\n";
    echo '    <priority>' . $priority . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
