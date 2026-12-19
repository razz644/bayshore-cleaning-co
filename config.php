<?php
declare(strict_types=1);

/**
 * Bayshore Cleaning Co. — site configuration.
 *
 * Edit this file before you upload the site to Hostinger.
 * Titles, schema, the header wordmark, the footer, and the quote form
 * all read from here. You should not need to hunt through templates
 * to change the phone number or a price.
 *
 * SAMPLE PRICES
 * --------------
 * Every number under sample_bases / sample_services is a planning range
 * so the estimator can run. It is not a published rate card.
 * The site labels those figures as samples while prices_are_sample is true,
 * and it does not put them in JSON-LD Offer data.
 * When you replace the numbers with rates you actually charge, set
 * prices_are_sample to false.
 */

return [
    'brand' => 'Bayshore Cleaning Co.',
    'legal_name' => 'Bayshore Cleaning Co.',

    // Production origin used for canonical URLs, Open Graph, sitemap, and schema.
    // Swap this if you register a different domain. No trailing slash.
    'base_url' => 'https://bayshorecleaningco.com',

    // Public inbox. Swap this if you use a different mailbox.
    // The quote form sends here, and SMTP defaults to this address.
    'email' => 'hello@bayshorecleaningco.com',

    // CONFIGURABLE DEFAULT — (305) 555 is a reserved fictional prefix.
    // Replace with your real phone before launch.
    'phone_display' => '(305) 555-0148',
    'phone_e164' => '+13055550148',

    // Optional. Leave empty to hide WhatsApp and use SMS in the mobile bar.
    // Digits only, country code included, no plus sign: '13055550148'.
    'whatsapp' => '',

    // CONFIGURABLE DEFAULT — not a verified street address.
    // Replace street, postal code, and geo before you cite NAP in Google Business Profile.
    'address' => [
        'street' => '1000 Placeholder Avenue',
        'city' => 'Miami',
        'region' => 'FL',
        'postal' => '33131',
        'country' => 'US',
    ],
    'geo' => [
        'latitude' => null,
        'longitude' => null,
    ],

    // CONFIGURABLE DEFAULT hours. 24-hour clock, local Miami time.
    'hours' => [
        ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '08:00', 'closes' => '18:00'],
        ['days' => ['Saturday'], 'opens' => '09:00', 'closes' => '14:00'],
    ],
    'hours_note' => 'Sunday visits are arranged for commercial schedules and vacation-rental turnovers.',

    // Flip to true only if the crew answers in Spanish.
    'speaks_spanish' => false,

    // Published only when the string is non-empty. Do not invent these.
    'credentials' => [
        'insured' => '',
        'bonded' => '',
        'background_checks' => '',
        'years_in_business' => '',
    ],

    // Real reviews only. Leave the list empty until you have them.
    // Each item: quote, name, area, source_name, source_url.
    'reviews' => [],

    // Optional story inserted at the top of /about/. Leave empty to keep the method draft.
    'about_story' => '',

    // Operating promises shown instead of invented star ratings.
    'policies' => [
        [
            'title' => 'Written scope',
            'text' => 'The service, the rooms, and what is not included are confirmed before the crew arrives.',
        ],
        [
            'title' => 'Checklist on site',
            'text' => 'The visit follows the checklist for the service you booked, not a vague promise to "just clean."',
        ],
        [
            'title' => 'Missed-item return',
            'text' => 'If something on the agreed checklist was missed, tell us the same day and we come back to correct it.',
        ],
    ],

    'payment_methods' => 'Cash, check, and major cards',
    'cancellation_notice' => '24 hours',
    'governing_law' => 'the laws of the State of Florida',

    // Social profile URLs. Empty values are omitted from the footer and from schema.
    'social' => [
        'instagram' => '',
        'facebook' => '',
        'google_business' => '',
    ],

    'asset_version' => '20261219e',
    'content_updated' => '2026-12-18',

    // Optional hero photo. Leave empty to use the typographic hero (fast, and honest until you have a real job photo).
    // Example: '/assets/img/hero.webp'
    'hero_image' => '',
    'hero_image_width' => 1600,
    'hero_image_height' => 1200,
    'hero_image_alt' => 'Sunlit Miami interior after a professional clean',

    'smtp' => [
        // Set enabled to true after the mailbox exists in Hostinger hPanel.
        // Host: smtp.hostinger.com, port 465 with encryption ssl, or port 587 with tls.
        'enabled' => false,
        'host' => 'smtp.hostinger.com',
        'port' => 465,
        'encryption' => 'ssl',
        'username' => 'hello@bayshorecleaningco.com',
        'password' => '',
        'from_email' => 'hello@bayshorecleaningco.com',
        'from_name' => 'Bayshore Cleaning Co.',
    ],

    // Keep a private CSV of quote requests in /logs (blocked from the web).
    // The folder must be writable by PHP. Set false if you do not want a copy on the server.
    'log_quotes' => true,

    'price_disclaimer_sample' => 'Sample range for planning only. It is not a confirmed quote. The visit price is set in writing after the scope, the condition, and building access are clear.',
    'price_disclaimer_official' => 'Starting range for a typical visit. The final price is confirmed in writing after the scope, the condition, and building access are clear.',

    // While true, prices are labeled "Sample" and omitted from Offer schema.
    'prices_are_sample' => true,

    'size_sets' => [
        'home' => [
            'studio' => 'Studio',
            '1br' => '1 bedroom',
            '2br' => '2 bedrooms',
            '3br' => '3 bedrooms',
            '4br' => '4+ bedrooms',
        ],
        'rooms' => [
            'r2' => '1–2 rooms',
            'r4' => '3–4 rooms',
            'r5' => '5+ rooms',
        ],
        'panes' => [
            'p10' => 'Up to 10 panes',
            'p25' => '11–25 panes',
            'p26' => '26+ panes',
        ],
        'floor' => [
            'f500' => 'Up to 500 sq ft',
            'f1000' => '500–1,000 sq ft',
            'f2000' => '1,000–2,000 sq ft',
        ],
        'commercial' => [
            'c2' => 'Under 2,000 sq ft',
            'c5' => '2,000–5,000 sq ft',
            'c10' => '5,000–10,000 sq ft',
        ],
    ],

    // SAMPLE BASE RANGES in USD [low, high]. Replace every number.
    'sample_bases' => [
        'home' => [
            'studio' => [150, 200],
            '1br' => [180, 250],
            '2br' => [230, 320],
            '3br' => [300, 410],
            '4br' => [390, 540],
        ],
        'apartment' => [
            'studio' => [140, 190],
            '1br' => [170, 230],
            '2br' => [210, 300],
            '3br' => [280, 380],
            '4br' => [360, 500],
        ],
        'airbnb' => [
            'studio' => [160, 210],
            '1br' => [190, 260],
            '2br' => [240, 330],
            '3br' => [310, 430],
            '4br' => [400, 560],
        ],
        'maid' => [
            'studio' => [120, 160],
            '1br' => [140, 190],
            '2br' => [170, 230],
            '3br' => [220, 300],
            '4br' => [280, 380],
        ],
        'rooms' => [
            'r2' => [120, 190],
            'r4' => [200, 320],
            'r5' => [340, 540],
        ],
        'panes' => [
            'p10' => [90, 150],
            'p25' => [170, 290],
            'p26' => [320, 560],
        ],
        'floor' => [
            'f500' => [190, 300],
            'f1000' => [320, 520],
            'f2000' => [540, 880],
        ],
        'commercial' => [
            'c2' => [170, 280],
            'c5' => [320, 560],
            'c10' => [580, 980],
        ],
        'restaurant' => [
            'c2' => [250, 420],
            'c5' => [450, 760],
            'c10' => [800, 1300],
        ],
        'medical' => [
            'c2' => [220, 380],
            'c5' => [400, 680],
            'c10' => [720, 1200],
        ],
        'construction' => [
            'c2' => [350, 600],
            'c5' => [650, 1100],
            'c10' => [1200, 2200],
        ],
    ],

    // Multipliers apply to the base range. Customers see the resulting dollars, not the factor.
    'sample_services' => [
        'house-cleaning-miami' => [
            'size_set' => 'home',
            'bases' => 'home',
            'unit' => 'per visit',
            'default_level' => 'standard',
            'levels' => [
                'standard' => ['label' => 'Standard visit', 'multiplier' => 1],
                'deep' => ['label' => 'Deep visit', 'multiplier' => 1.6],
                'move' => ['label' => 'Move-in / move-out', 'multiplier' => 1.85],
                'recurring' => ['label' => 'Recurring plan', 'multiplier' => 0.85],
            ],
        ],
        'deep-cleaning-miami' => [
            'size_set' => 'home',
            'bases' => 'home',
            'unit' => 'per visit',
            'default_level' => 'deep',
            'levels' => [
                'deep' => ['label' => 'Deep clean', 'multiplier' => 1.6],
                'extreme' => ['label' => 'Extreme buildup', 'multiplier' => 2.2],
            ],
        ],
        'move-in-move-out-cleaning-miami' => [
            'size_set' => 'home',
            'bases' => 'home',
            'unit' => 'per handoff',
            'default_level' => 'move',
            'levels' => [
                'move' => ['label' => 'Empty home', 'multiplier' => 1.85],
                'move_furnished' => ['label' => 'Partly furnished', 'multiplier' => 1.55],
            ],
        ],
        'carpet-upholstery-cleaning-miami' => [
            'size_set' => 'rooms',
            'bases' => 'rooms',
            'unit' => 'per visit',
            'default_level' => 'carpet',
            'levels' => [
                'carpet' => ['label' => 'Carpet', 'multiplier' => 1],
                'heavy' => ['label' => 'Heavy soil or pets', 'multiplier' => 1.35],
                'with_upholstery' => ['label' => 'Carpet and upholstery', 'multiplier' => 1.5],
            ],
        ],
        'airbnb-cleaning-miami' => [
            'size_set' => 'home',
            'bases' => 'airbnb',
            'unit' => 'per turnover',
            'default_level' => 'turnover',
            'levels' => [
                'turnover' => ['label' => 'Turnover', 'multiplier' => 1],
                'linen' => ['label' => 'Turnover with linen reset', 'multiplier' => 1.2],
            ],
        ],
        'post-construction-cleaning-miami' => [
            'size_set' => 'commercial',
            'bases' => 'construction',
            'unit' => 'per phase',
            'default_level' => 'final',
            'levels' => [
                'rough' => ['label' => 'Rough clean', 'multiplier' => 0.8],
                'final' => ['label' => 'Final clean', 'multiplier' => 1],
                'touch' => ['label' => 'Touch-up', 'multiplier' => 0.45],
            ],
        ],
        'commercial-cleaning-miami' => [
            'size_set' => 'commercial',
            'bases' => 'commercial',
            'unit' => 'per visit',
            'default_level' => 'weekly',
            'levels' => [
                'weekly' => ['label' => 'Weekly visit', 'multiplier' => 1],
                'nightly' => ['label' => 'Nightly visit', 'multiplier' => 1.7],
                'single' => ['label' => 'Single visit', 'multiplier' => 1.15],
            ],
        ],
        'office-cleaning-miami' => [
            'size_set' => 'commercial',
            'bases' => 'commercial',
            'unit' => 'per visit',
            'default_level' => 'weekly',
            'levels' => [
                'weekly' => ['label' => 'Weekly', 'multiplier' => 1],
                'nightly' => ['label' => 'Nightly', 'multiplier' => 1.65],
                'single' => ['label' => 'Single visit', 'multiplier' => 1.1],
            ],
        ],
        'maid-service-miami' => [
            'size_set' => 'home',
            'bases' => 'maid',
            'unit' => 'per visit',
            'default_level' => 'weekly',
            'levels' => [
                'weekly' => ['label' => 'Weekly', 'multiplier' => 1],
                'biweekly' => ['label' => 'Every 2 weeks', 'multiplier' => 1.15],
                'monthly' => ['label' => 'Every 4 weeks', 'multiplier' => 1.3],
            ],
        ],
        'apartment-condo-cleaning-miami' => [
            'size_set' => 'home',
            'bases' => 'apartment',
            'unit' => 'per visit',
            'default_level' => 'standard',
            'levels' => [
                'standard' => ['label' => 'Standard visit', 'multiplier' => 1],
                'deep' => ['label' => 'Detailed visit', 'multiplier' => 1.5],
                'recurring' => ['label' => 'Recurring plan', 'multiplier' => 0.88],
            ],
        ],
        'window-cleaning-miami' => [
            'size_set' => 'panes',
            'bases' => 'panes',
            'unit' => 'per visit',
            'default_level' => 'interior',
            'levels' => [
                'interior' => ['label' => 'Interior glass', 'multiplier' => 1],
                'both' => ['label' => 'Interior and exterior', 'multiplier' => 1.75],
            ],
        ],
        'floor-cleaning-miami' => [
            'size_set' => 'floor',
            'bases' => 'floor',
            'unit' => 'per visit',
            'default_level' => 'tile',
            'levels' => [
                'tile' => ['label' => 'Tile and grout', 'multiplier' => 1],
                'marble' => ['label' => 'Marble or terrazzo', 'multiplier' => 1.4],
                'hardwood' => ['label' => 'Hardwood', 'multiplier' => 1.2],
            ],
        ],
        'restaurant-cleaning-miami' => [
            'size_set' => 'commercial',
            'bases' => 'restaurant',
            'unit' => 'per visit',
            'default_level' => 'nightly',
            'levels' => [
                'nightly' => ['label' => 'Nightly close', 'multiplier' => 1],
                'weekly' => ['label' => 'Weekly detail', 'multiplier' => 0.85],
                'single' => ['label' => 'Single reset', 'multiplier' => 1.1],
            ],
        ],
        'medical-office-cleaning-miami' => [
            'size_set' => 'commercial',
            'bases' => 'medical',
            'unit' => 'per visit',
            'default_level' => 'weekly',
            'levels' => [
                'weekly' => ['label' => 'Weekly', 'multiplier' => 1],
                'nightly' => ['label' => 'After hours, nightly', 'multiplier' => 1.15],
                'single' => ['label' => 'Single visit', 'multiplier' => 1.05],
            ],
        ],
        'same-day-cleaning-miami' => [
            'size_set' => 'home',
            'bases' => 'home',
            'unit' => 'per visit',
            'default_level' => 'short_notice',
            'levels' => [
                'short_notice' => ['label' => 'Next open window', 'multiplier' => 1.25],
            ],
        ],
    ],

    'property_types' => [
        'home' => 'House',
        'apartment' => 'Apartment or condo',
        'rental' => 'Vacation rental',
        'office' => 'Office',
        'commercial' => 'Other workplace',
        'restaurant' => 'Restaurant',
        'medical' => 'Clinic or dental office',
        'construction' => 'Construction site',
    ],

    'frequencies' => [
        'once' => 'One visit',
        'weekly' => 'Weekly',
        'biweekly' => 'Every 2 weeks',
        'monthly' => 'Every 4 weeks',
    ],
];
