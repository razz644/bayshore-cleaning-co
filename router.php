<?php
declare(strict_types=1);

$uri = rawurldecode((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'));
if ($uri === '') {
    $uri = '/';
}

$blocked = '#^/(?:config\.php|router\.php|includes(?:/|$)|data(?:/|$)|logs(?:/|$)|storage(?:/|$)|tests(?:/|$)|README\.md$)#i';
if (preg_match($blocked, $uri) === 1 || str_contains($uri, '/.')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Forbidden\n";
    return true;
}

if ($uri === '/index.php') {
    header('Location: /', true, 301);
    return true;
}
if ($uri === '/sitemap.php') {
    header('Location: /sitemap.xml', true, 301);
    return true;
}
if ($uri === '/robots.php') {
    header('Location: /robots.txt', true, 301);
    return true;
}
if ($uri === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}
if ($uri === '/robots.txt') {
    require __DIR__ . '/robots.php';
    return true;
}

$extension = pathinfo($uri, PATHINFO_EXTENSION);
if ($uri !== '/' && $extension === '' && !str_ends_with($uri, '/')) {
    $qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $uri . '/' . ($qs !== '' ? '?' . $qs : ''), true, 301);
    return true;
}

$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    return false;
}
if ($uri !== '/' && is_dir($file)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Forbidden\n";
    return true;
}

require __DIR__ . '/index.php';
return true;
