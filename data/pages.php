<?php
declare(strict_types=1);

$pages = [];
$files = glob(__DIR__ . '/content/*.php') ?: [];
sort($files);
foreach ($files as $file) {
    $chunk = require $file;
    if (!is_array($chunk)) {
        continue;
    }
    foreach ($chunk as $path => $page) {
        if (!is_string($path) || !is_array($page)) {
            continue;
        }
        $page['path'] = $path;
        $page['slug'] = $page['slug'] ?? trim($path, '/');
        $pages[$path] = $page;
    }
}

foreach (Site::$neighborhoods as $area) {
    if (empty($area['published'])) {
        continue;
    }
    $path = '/areas-we-serve/' . $area['slug'] . '/';
    $pages[$path] = [
        'template' => 'neighborhood',
        'path' => $path,
        'slug' => 'areas-we-serve/' . $area['slug'],
        'title' => 'Cleaning in ' . $area['name'],
        'meta' => $area['meta'],
        'h1' => 'Cleaning services in ' . $area['name'] . ', Miami',
        'crumb' => $area['name'],
        'parent_name' => 'Areas we serve',
        'parent_path' => '/areas-we-serve/',
        'schema_page' => 'WebPage',
        'intro' => array_map(static fn (string $paragraph): array => ['p', $paragraph], $area['paragraphs']),
        'sections' => $area['sections'] ?? [],
        'faqs' => $area['faqs'] ?? [],
    ];
}

return $pages;
