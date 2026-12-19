<?php
declare(strict_types=1);

function icon(string $name, string $class = 'icon'): string
{
    $paths = [
        'home' => '<path d="M4 11.2 12 4l8 7.2"/><path d="M7 10.8V20h10V10.8"/><path d="M10 20v-4.5h4V20"/>',
        'spark' => '<path d="M12 3.5 13.4 8.6 18.5 10 13.4 11.4 12 16.5 10.6 11.4 5.5 10 10.6 8.6 12 3.5Z"/><path d="M18 14.5 18.7 16.8 19 17.1 16.7 17.8 16.4 18.1 15.7 15.8 15.4 15.5 17.7 14.8 18 14.5Z"/>',
        'box' => '<path d="M3.5 8 12 4l8.5 4L12 12 3.5 8Z"/><path d="M3.5 8v8L12 20l8.5-4V8"/><path d="M12 12v8"/>',
        'sofa' => '<path d="M4 13V9.5A2.5 2.5 0 0 1 6.5 7h11A2.5 2.5 0 0 1 20 9.5V13"/><path d="M3 13h18v3.5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V13Z"/><path d="M6 18.5V20M18 18.5V20"/>',
        'key' => '<circle cx="8" cy="12" r="3.2"/><path d="M11 12h9l-1.6 1.8L20 15.5 18.2 17"/>',
        'hardhat' => '<path d="M4 14a8 8 0 0 1 16 0"/><path d="M3 14h18v2.2H3z"/><path d="M12 6v2"/>',
        'building' => '<path d="M5 20V5.5A1.5 1.5 0 0 1 6.5 4h7A1.5 1.5 0 0 1 15 5.5V20"/><path d="M15 9h3.2A1.3 1.3 0 0 1 19.5 10.3V20"/><path d="M3.5 20h17"/><path d="M8 8h2M8 12h2M8 16h2M16.5 13h1.2M16.5 16h1.2"/>',
        'desk' => '<path d="M3.5 9.5h17"/><path d="M6 9.5V19M18 9.5V19"/><path d="M3.5 9.5 5 6h14l1.5 3.5"/><path d="M9 14h6"/>',
        'apron' => '<path d="M9 4.5h6l-1 3H10l-1-3Z"/><path d="M8 7.5 5 20h14l-3-12.5"/><path d="M12 8v12"/>',
        'condo' => '<path d="M7 20V8l5-4 5 4v12"/><path d="M4 20h16"/><path d="M10 20v-4h4v4"/><path d="M9.5 11h2M12.5 11h2M9.5 14h2"/>',
        'window' => '<path d="M4 4.5h16v15H4z"/><path d="M12 4.5v15M4 12h16"/>',
        'floor' => '<path d="M3.5 16.5 12 20l8.5-3.5"/><path d="M3.5 12 12 15.5 20.5 12"/><path d="M3.5 7.5 12 11l8.5-3.5L12 4 3.5 7.5Z"/>',
        'utensils' => '<path d="M7 3.5v7a2 2 0 0 0 2 2V20"/><path d="M7 3.5v6M9.5 3.5V9"/><path d="M16 3.5c1.6 2 1.6 4.2 0 6.2V20"/>',
        'medical' => '<path d="M12 4.5v15M4.5 12h15"/><rect x="3.5" y="3.5" width="17" height="17" rx="3"/>',
        'clock' => '<circle cx="12" cy="12" r="8"/><path d="M12 8v4.5l3 2"/>',
        'shield' => '<path d="M12 3.5 19 6.2v5.4c0 4.2-2.8 7.2-7 8.9-4.2-1.7-7-4.7-7-8.9V6.2L12 3.5Z"/>',
        'leaf' => '<path d="M5 19s2-9 14-14c-8 2-12 8-14 14Z"/><path d="M9 14c2-1 4-3 6-6"/>',
        'phone' => '<path d="M8 4.5h2.2l1.2 3-1.6 1a12 12 0 0 0 5.7 5.7l1-1.6 3 1.2V18a1.5 1.5 0 0 1-1.6 1.5A14.5 14.5 0 0 1 4.5 6.1 1.5 1.5 0 0 1 6 4.5"/>',
        'pin' => '<path d="M12 21s6-5.2 6-10a6 6 0 1 0-12 0c0 4.8 6 10 6 10Z"/><circle cx="12" cy="11" r="2"/>',
        'check' => '<path d="M5 12.5 9.2 17 19 7"/>',
    ];
    $body = $paths[$name] ?? $paths['home'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $body . '</svg>';
}

function logo_mark(): string
{
    return '<svg class="logo-mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">'
        . '<rect width="40" height="40" rx="12" fill="#0E4F4A"/>'
        . '<path d="M8 25.2c3.5-5 7-5 10.5 0s7 5 10.5 0" fill="none" stroke="#C6A15B" stroke-width="1.7" stroke-linecap="round"/>'
        . '<path d="M11 16.5h18" stroke="#DCEBE6" stroke-width="1.5" stroke-linecap="round"/>'
        . '<circle cx="20" cy="12.2" r="1.45" fill="#C6A15B"/>'
        . '</svg>';
}
