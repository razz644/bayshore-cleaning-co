<?php
declare(strict_types=1);

function price_services(): array
{
    $services = config('sample_services') ?? [];
    return is_array($services) ? $services : [];
}

function size_sets(): array
{
    $sets = config('size_sets') ?? [];
    return is_array($sets) ? $sets : [];
}

function price_entry(string $slug): ?array
{
    $entry = price_services()[$slug] ?? null;
    if (!is_array($entry)) {
        return null;
    }
    $basesKey = (string) ($entry['bases'] ?? '');
    $bases = config('sample_bases')[$basesKey] ?? null;
    $sizeSet = (string) ($entry['size_set'] ?? '');
    $labels = size_sets()[$sizeSet] ?? null;
    if (!is_array($bases) || !is_array($labels) || empty($entry['levels']) || !is_array($entry['levels'])) {
        return null;
    }
    $sizes = [];
    foreach ($labels as $id => $label) {
        if (!isset($bases[$id]) || !is_array($bases[$id]) || count($bases[$id]) < 2) {
            continue;
        }
        $sizes[$id] = [
            'label' => (string) $label,
            'low' => (int) $bases[$id][0],
            'high' => (int) $bases[$id][1],
        ];
    }
    if ($sizes === []) {
        return null;
    }
    $levels = [];
    foreach ($entry['levels'] as $id => $level) {
        if (!is_array($level)) {
            continue;
        }
        $levels[(string) $id] = [
            'label' => (string) ($level['label'] ?? $id),
            'multiplier' => (float) ($level['multiplier'] ?? 1),
        ];
    }
    $default = (string) ($entry['default_level'] ?? array_key_first($levels));
    if (!isset($levels[$default])) {
        $default = (string) array_key_first($levels);
    }
    $svc = service($slug);
    return [
        'slug' => $slug,
        'label' => (string) ($svc['name'] ?? $slug),
        'size_set' => $sizeSet,
        'unit' => (string) ($entry['unit'] ?? 'per visit'),
        'default_level' => $default,
        'default_size' => (string) array_key_first($sizes),
        'sizes' => $sizes,
        'levels' => $levels,
    ];
}

function quote_range(string $slug, string $size, string $level): ?array
{
    $entry = price_entry($slug);
    if ($entry === null || !isset($entry['sizes'][$size], $entry['levels'][$level])) {
        return null;
    }
    $band = $entry['sizes'][$size];
    $multiplier = $entry['levels'][$level]['multiplier'];
    if ($multiplier <= 0) {
        return null;
    }
    return [
        'low' => (int) round($band['low'] * $multiplier),
        'high' => (int) round($band['high'] * $multiplier),
        'size_label' => $band['label'],
        'level_label' => $entry['levels'][$level]['label'],
        'unit' => $entry['unit'],
        'sample' => !empty(config('prices_are_sample')),
        'slug' => $slug,
    ];
}

function quote_default(string $slug): ?array
{
    $entry = price_entry($slug);
    if ($entry === null) {
        return null;
    }
    return quote_range($slug, $entry['default_size'], $entry['default_level']);
}

function price_rows(string $slug, ?string $level = null): array
{
    $entry = price_entry($slug);
    if ($entry === null) {
        return [];
    }
    $level = $level ?: $entry['default_level'];
    $rows = [];
    foreach ($entry['sizes'] as $sizeId => $size) {
        $range = quote_range($slug, (string) $sizeId, $level);
        if ($range === null) {
            continue;
        }
        $rows[] = [
            'size' => $size['label'],
            'low' => $range['low'],
            'high' => $range['high'],
            'level' => $range['level_label'],
            'unit' => $range['unit'],
        ];
    }
    return $rows;
}

function price_payload(): array
{
    $services = [];
    foreach (services() as $slug => $service) {
        $entry = price_entry($slug);
        if ($entry === null) {
            continue;
        }
        $sizes = [];
        foreach ($entry['sizes'] as $id => $size) {
            $sizes[] = ['id' => $id, 'range' => [$size['low'], $size['high']]];
        }
        $levels = [];
        foreach ($entry['levels'] as $id => $level) {
            $levels[] = [
                'id' => $id,
                'label' => $level['label'],
                'multiplier' => $level['multiplier'],
            ];
        }
        $services[$slug] = [
            'label' => $service['name'],
            'size_set' => $entry['size_set'],
            'default_level' => $entry['default_level'],
            'sizes' => $sizes,
            'levels' => $levels,
        ];
    }
    return [
        'sample' => !empty(config('prices_are_sample')),
        'disclaimer' => price_disclaimer(),
        'word' => price_word(),
        'size_labels' => size_sets(),
        'services' => $services,
    ];
}
