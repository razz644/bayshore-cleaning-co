<?php
declare(strict_types=1);

$brand = brand();

return [
    '/' => [
        'template' => 'home',
        'title' => 'Cleaning Services Miami, FL',
        'meta' => 'Cleaning services in Miami, FL for homes, apartments, and businesses. Compare options, see a sample range, and request a quote in Miami-Dade.',
        'h1' => 'Cleaning Services in Miami, FL',
        'schema_page' => 'WebPage',
        'intro' => [
            ['p', 'Looking for reliable cleaning services in Miami, FL? Find cleaning for your home, apartment, or business in one place. Whether you need regular cleaning or help with a specific task, explore the services and choose the option that suits your space.'],
            ['p', 'Need help choosing a service? Tell ' . $brand . ' what you need cleaned, and the team can help you find the right option.'],
        ],
        'process' => [
            ['title' => 'Choose a cleaning service', 'text' => 'Select the service that matches your home, apartment, rental property, or business. Each page describes its own checklist.'],
            ['title' => 'Share your requirements', 'text' => 'Tell us about the property, the areas that need cleaning, and any specific requests. Size, condition, and building access belong in this note.'],
            ['title' => 'Request a quote', 'text' => 'Use the estimator for a sample range, then send the details. A written price follows once the scope is clear. The number on the screen is a planning range, not a confirmed quote.'],
            ['title' => 'Confirm your appointment', 'text' => 'Discuss available dates and times before the booking is confirmed. A same-day visit depends on an open crew, not a promise that today is always free.'],
            ['title' => 'Prepare for the cleaning visit', 'text' => 'Follow any preparation notes shared before the appointment, such as access codes, pets, and rooms that should be left clear.'],
        ],
        'faqs' => [
            [
                'q' => 'What cleaning services are available in Miami?',
                'a' => [
                    'House cleaning, deep cleaning, maid service, move-in and move-out cleaning, apartment and condo cleaning, Airbnb turnovers, same-day visits when a crew is open, carpet and upholstery cleaning, commercial cleaning, office cleaning, and other specialized options. Window cleaning and floor cleaning are shared by homes and workplaces. Check the individual service pages for the checklist.',
                ],
            ],
            [
                'q' => 'How do I choose the right cleaning service?',
                'a' => [
                    'Start with the type of property and the areas that need attention. Choose ',
                    ['href' => '/house-cleaning-miami/', 'text' => 'house cleaning'],
                    ' or ',
                    ['href' => '/maid-service-miami/', 'text' => 'maid service'],
                    ' for general upkeep, ',
                    ['href' => '/deep-cleaning-miami/', 'text' => 'deep cleaning'],
                    ' for more detailed work, or a specialized service when the job is a move, a rental turnover, a workplace, or a specific surface.',
                ],
            ],
            [
                'q' => 'How much do cleaning services cost in Miami?',
                'a' => 'Cost depends on property size, cleaning type, condition, frequency, and extra requests. The estimator shows a sample range before it asks for your name. Contact Bayshore Cleaning Co. with the property details for a written quote. Treat every figure on this site as a planning range until that confirmation.',
            ],
            [
                'q' => 'Can I book a same-day cleaning service in Miami?',
                'a' => [
                    'Same-day cleaning may be available depending on the schedule and the service. Check ',
                    ['href' => '/same-day-cleaning-miami/', 'text' => 'same-day cleaning'],
                    ' and contact the team for the current opening. It is not a guaranteed same-hour arrival.',
                ],
            ],
            [
                'q' => 'Do you provide residential and commercial cleaning?',
                'a' => [
                    'Yes. They are two different categories. Homes start at ',
                    ['href' => '/house-cleaning-miami/', 'text' => 'house cleaning'],
                    '. Workplaces start at ',
                    ['href' => '/commercial-cleaning-miami/', 'text' => 'commercial cleaning'],
                    '. Open the page that matches the space, or contact the team if you are unsure which option is available.',
                ],
            ],
            [
                'q' => 'Do you provide cleaning services outside Miami?',
                'a' => 'Service covers Miami and the rest of Miami-Dade, including Brickell, Miami Beach, Coral Gables, Doral, Kendall, Aventura, Coconut Grove, and Wynwood. Availability outside that area depends on the confirmed coverage. Send the address and we will say whether the property can be serviced before anyone is booked.',
            ],
            [
                'q' => 'How can I request a cleaning quote?',
                'a' => 'Choose the service and share the property type, approximate size, what needs cleaning, and a preferred date. The sample range appears first. You can then send the form, call, or email to discuss pricing and availability.',
            ],
        ],
    ],
];
