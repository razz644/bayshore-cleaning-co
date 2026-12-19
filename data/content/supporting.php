<?php
declare(strict_types=1);

$brand = brand();
$email = (string) config('email');
$phone = (string) config('phone_display');
$address = address_one_line();
$notice = (string) config('cancellation_notice');
$law = (string) config('governing_law');

return [
    '/pricing/' => [
        'template' => 'pricing',
        'title' => 'Cleaning Prices in Miami',
        'meta' => 'Cleaning prices in Miami as sample ranges by service and size. See what changes a quote, compare visit types, and request a price from ' . rtrim($brand, '.') . '.',
        'h1' => 'Cleaning prices in Miami',
        'crumb' => 'Pricing',
        'schema_page' => 'WebPage',
        'intro' => [
            ['p', 'These are sample ranges for planning a cleaning visit in Miami-Dade. They update from one configuration file when the company replaces them with the rates it actually charges. Until that switch, every figure is labeled a sample and is left out of the price markup search engines read.'],
            ['p', 'A written price still comes after the scope is clear: rooms, condition, access, and the tasks that are not included. The estimator on this page does that math before it asks for your name.'],
        ],
        'sections' => [
            [
                'id' => 'what-changes-price',
                'h2' => 'What changes the price',
                'blocks' => [
                    ['ul', [
                        'Size: bedrooms, pane counts, or the square footage of the zone being cleaned',
                        'Condition: a maintained home is not the same visit as a home with buildup',
                        'The service itself: a turnover, a clinic, and a tile restoration are not one rate',
                        'Access: freight elevators, certificates, and parking that shorten the working day',
                        'Add-ons: inside an oven, linen, balcony floors, or a second phase on a job site',
                        'Pets and occupied rooms, which slow a careful crew down',
                    ]],
                    ['p', 'Salt film, shower scale, and sand are common in Miami and they are a condition issue, not a surprise fee invented at the door. Describe them when you request the visit so the written price includes them.'],
                ],
            ],
            [
                'id' => 'recurring',
                'h2' => 'Recurring visits and single visits',
                'blocks' => [
                    ['p', 'A repeating maid plan is priced as maintenance. The sample factor is lower than a heavy reset because the home does not start over each time. A single occupied-home visit uses the standard factor. A short-notice visit uses a higher sample because the crew is fitting you into a day that was already routed.'],
                    ['p', 'Workplace plans work the same way. A weekly office visit and a nightly visit are different amounts of labor, so they are different rows in the estimator. Do not compare a nightly restaurant close with a bi-weekly house visit and expect one number.'],
                ],
            ],
            [
                'id' => 'not-included',
                'h2' => 'What a sample range does not include',
                'blocks' => [
                    ['p', 'The range is not a coupon, not a deposit quote, and not a promise that an inspector will sign off. It excludes repairs, haul-away, licensed duct work, regulated medical waste, and any task the service page lists as outside the scope. When the company publishes its real rate card, the label changes from sample to starting. The written confirmation still governs either way.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Are these the final cleaning prices?',
                'a' => 'No. They are sample planning ranges until you receive a written price for a named scope. Condition and access move the number.',
            ],
            [
                'q' => 'Why do two services with the same bedroom count differ?',
                'a' => 'Because the work differs. A turnover with linen is not a maintenance maid visit, and a deep reset is not a standard visit. The estimator applies the visit type you pick.',
            ],
            [
                'q' => 'Do recurring plans cost less?',
                'a' => 'The sample math is lower for a repeating maintenance visit than for a heavy reset of the same home. Your written plan is what you actually pay.',
            ],
            [
                'q' => 'Can I see every service in one place?',
                'a' => 'Yes. The tables on this page list each service at its default visit type. Open a service page for the checklist that goes with the number.',
            ],
        ],
    ],

    '/areas-we-serve/' => [
        'template' => 'areas',
        'title' => 'Areas We Serve in Miami-Dade',
        'meta' => 'Miami-Dade areas we serve: Brickell, Miami Beach, Coral Gables, Doral, Kendall, and Aventura. Building access, salt air, and how to request a visit.',
        'h1' => 'Areas we serve in Miami-Dade',
        'crumb' => 'Areas We Serve',
        'schema_page' => 'WebPage',
        'intro' => [
            ['p', $brand . ' schedules cleaning across Miami and the rest of Miami-Dade. The work changes with the building, not just the neighborhood name. A Brickell tower, a Miami Beach rental, and a Kendall house should not share one pasted paragraph.'],
            ['p', 'The notes below are the launch coverage. Dedicated neighborhood pages can be turned on later, one at a time, when each one has its own detail. They are not published as thin copies of this page.'],
        ],
        'sections' => [
            [
                'id' => 'how-scheduling-works',
                'h2' => 'How scheduling works across the county',
                'blocks' => [
                    ['p', 'Send the ZIP with the request. Travel is real: a morning in Aventura and a morning in Kendall are not the same route. If a same-day window is open, it is open near a crew that is already out, not in theory across the whole county.'],
                    ['p', 'Buildings ask for certificates, freight elevators, and visitor names. Houses ask for a gate code and a place to park. Put that in the note so the first visit is not spent on logistics. If your city is in Miami-Dade and is not named above, you can still request a visit. The six neighborhoods are where the building types are most different, not a closed border.'],
                ],
            ],
        ],
        'faqs' => [],
    ],

    '/about/' => [
        'template' => 'document',
        'title' => 'About ' . $brand,
        'meta' => 'About ' . $brand . ', a Miami-Dade cleaning company for homes and workplaces. How a visit is scoped, what we publish, and how to reach the team.',
        'h1' => 'About ' . $brand,
        'crumb' => 'About',
        'eyebrow' => 'The company',
        'schema_page' => 'AboutPage',
        'show_cta' => true,
        'intro' => [
            ['p', $brand . ' cleans homes and workplaces in Miami-Dade. A visit starts as a written scope: the service, the rooms, and what is not included. The crew works to that list. Humidity, salt air, and high-rise rules are part of the plan.'],
        ],
        'sections' => array_values(array_filter([
            config('about_story') !== '' ? [
                'id' => 'story',
                'h2' => 'Our story',
                'blocks' => [['p', (string) config('about_story')]],
            ] : null,
            [
                'id' => 'method',
                'h2' => 'The method',
                'blocks' => [
                    ['p', 'The method is deliberately plain. You choose a service that already has a checklist. You see a sample range before you send contact details. We confirm the price in writing after the condition and the access are clear. If a task is not on the list, it is not assumed at the door.'],
                    ['p', 'That is the opposite of a vague promise to "just make it shine." Miami homes punish vague work. The wrong chemical on marble, a bucket of balcony water against house rules, or a turnover that misses the checkout clock are specific failures. The pages on this site exist so those failures are designed out of the scope.'],
                ],
            ],
            [
                'id' => 'credentials',
                'h2' => 'Credentials',
                'blocks' => [
                    ['p', 'Insurance, bonding, background checks, and years in business are published here only when they are on file. Empty fields stay empty. This page will not invent a founding year, a headcount, or a review score to look finished.'],
                    filled_credentials() === []
                        ? ['note', 'No insurance, bonding, or tenure line is on file in the site configuration yet. Ask us directly, and add the true lines before you rely on them in an ad.']
                        : ['ul', array_map(
                            static fn (string $key, string $value): string => credential_label($key) . ': ' . $value,
                            array_keys(filled_credentials()),
                            array_values(filled_credentials())
                        )],
                ],
            ],
            [
                'id' => 'photos',
                'h2' => 'Photos',
                'blocks' => [
                    ['p', 'Job photos belong on this site when they are from real visits. Until then, the pages stay typographic. A stock photo of a stranger with a spray bottle would be a false claim about who shows up.'],
                ],
            ],
        ])),
        'faqs' => [],
    ],

    '/contact/' => [
        'template' => 'contact',
        'title' => 'Contact ' . $brand,
        'meta' => 'Contact ' . $brand . ' for a Miami cleaning quote. See a sample range first, then call ' . $phone . ' or email ' . $email . '.',
        'h1' => 'Request a cleaning quote in Miami',
        'crumb' => 'Contact',
        'schema_page' => 'ContactPage',
        'intro' => [
            ['p', 'Use the estimator, read the sample range, then send your details if the scope is right. You can also call ' . $phone . ' or email ' . $email . ' during ' . hours_inline() . '.'],
            ['p', $address . '. If that street line is still a placeholder, the map link will show it that way until the real address is saved in configuration. The service area is Miami-Dade either way.'],
        ],
        'faqs' => [],
    ],

    '/thank-you/' => [
        'template' => 'thank-you',
        'title' => 'Thank You',
        'meta' => 'Your cleaning request was received by ' . rtrim($brand, '.') . '. We will reply using the phone or email you sent. This page is not a confirmed booking.',
        'h1' => 'We received your request',
        'crumb' => 'Thank you',
        'robots' => 'noindex, follow',
        'indexable' => false,
        'schema_page' => 'WebPage',
        'intro' => [
            ['p', 'Thank you. The request is in. If email delivery is delayed, the copy stored for the company is the backup, and you can still call ' . $phone . '.'],
            ['p', 'We reply to the phone number and email you gave. The message is about this visit only. It is not an enrollment in a marketing list.'],
        ],
    ],

    '/privacy-policy/' => [
        'template' => 'document',
        'title' => 'Privacy Policy',
        'meta' => 'Privacy policy for ' . rtrim($brand, '.') . '. What the quote form collects, why the message is kept, the session cookie, and how to ask about your information.',
        'h1' => 'Privacy policy',
        'crumb' => 'Privacy',
        'eyebrow' => 'Legal',
        'schema_page' => 'WebPage',
        'intro' => [
            ['p', 'This policy describes how ' . $brand . ' handles information you send through this website. It is a practical notice for the quote form, not a promise that a lawyer has reviewed your final version. Have it read before you rely on it.'],
        ],
        'sections' => [
            [
                'id' => 'who',
                'h2' => 'Who we are',
                'blocks' => [
                    ['p', $brand . ' can be reached at ' . $email . ', ' . $phone . ', and ' . $address . '. Those details come from the site configuration and should match the footer.'],
                ],
            ],
            [
                'id' => 'collect',
                'h2' => 'What the form collects',
                'blocks' => [
                    ['p', 'The quote form asks for your name, phone, email, ZIP code, the service, the size, the visit type, a property type, how often you need the visit, an optional date, and optional notes. It also records that you consented to be contacted about that request. A hidden field is there to catch automated spam. Leave it blank.'],
                ],
            ],
            [
                'id' => 'why',
                'h2' => 'Why it is used',
                'blocks' => [
                    ['p', 'We use it to reply about the cleaning request, to calculate the sample range on the server, and to schedule a visit if you book. We do not sell the list. We do not use it to build an advertising audience.'],
                ],
            ],
            [
                'id' => 'cookies',
                'h2' => 'Cookies',
                'blocks' => [
                    ['p', 'The site sets a session cookie so the form can resist cross-site forgery. It is not an advertising cookie. If you leave the site, you do not need an account to come back. Blocking cookies will make the form fail its security check.'],
                ],
            ],
            [
                'id' => 'storage',
                'h2' => 'Where it is stored',
                'blocks' => [
                    ['p', 'The message is emailed to ' . $email . '. If logging is enabled, a copy is also saved in a private file on the web server that is not meant to be public. That file holds the same details you typed. Delete it on a schedule you choose. Hosting and email providers process the message in order to deliver it.'],
                ],
            ],
            [
                'id' => 'sms',
                'h2' => 'Phone and text messages',
                'blocks' => [
                    ['p', 'We use your number to reply about this request. Sending the form is not an opt-in to a marketing text campaign. If you text or WhatsApp the published number, that conversation is you contacting us.'],
                ],
            ],
            [
                'id' => 'children',
                'h2' => 'Children',
                'blocks' => [
                    ['p', 'The service is not directed at children, and the form is not meant for anyone under 18. Do not send someone else’s personal details unless you are allowed to make the request for them.'],
                ],
            ],
            [
                'id' => 'rights',
                'h2' => 'Questions and deletion',
                'blocks' => [
                    ['p', 'Email ' . $email . ' to ask what we still have from your form, or to ask us to delete the email and the server copy. We may keep a record if we need it for a booking you still want, or if the law requires it.'],
                ],
            ],
        ],
    ],

    '/terms/' => [
        'template' => 'document',
        'title' => 'Terms of Service',
        'meta' => 'Terms for booking cleaning with ' . $brand . ' in Miami-Dade. Estimates, access, cancellations, and what a checklist visit does not promise.',
        'h1' => 'Terms of service',
        'crumb' => 'Terms',
        'eyebrow' => 'Legal',
        'schema_page' => 'WebPage',
        'intro' => [
            ['p', 'These terms cover quote requests and cleaning visits arranged through this site with ' . rtrim($brand, '.') . '. They are a clear starter. Have a lawyer review them before you treat them as the company’s final contract.'],
        ],
        'sections' => [
            [
                'id' => 'estimates',
                'h2' => 'Estimates and confirmed prices',
                'blocks' => [
                    ['p', 'Numbers shown by the estimator are planning ranges. A visit is priced in writing after the service, the size, the condition, and access are understood. You do not owe a confirmed price until you accept that written scope. If the site still marks prices as samples, they are samples.'],
                ],
            ],
            [
                'id' => 'scope',
                'h2' => 'Scope',
                'blocks' => [
                    ['p', 'The crew performs the checklist for the service you booked. Tasks that the page lists as excluded are excluded unless the written confirmation adds them. A different service is a different visit. We may stop if a site is unsafe, if access was not actually granted, or if the condition is far beyond what was described.'],
                ],
            ],
            [
                'id' => 'access',
                'h2' => 'Access, water, and power',
                'blocks' => [
                    ['p', 'You provide a way in, working water and power when the service needs them, and any building permission, elevator booking, or certificate the property requires. Parking instructions are part of access. A lockout or a refused certificate can end the appointment. The visit may still be billed for time that was reserved if we could not start for a reason on your side.'],
                ],
            ],
            [
                'id' => 'limits',
                'h2' => 'Limits of the work',
                'blocks' => [
                    ['p', 'Cleaning does not guarantee stain removal, deposit refunds, etch repair, or a particular inspection result. Pre-existing damage should be pointed out. We do not haul junk, repair fixtures, pump grease traps, transport medical waste, or perform rope-access glass. Fragile and sentimental items should be secured by you.'],
                ],
            ],
            [
                'id' => 'pets',
                'h2' => 'Pets',
                'blocks' => [
                    ['p', 'Pets should be secured if they are not comfortable with strangers. Tell us about a dog that must stay in a room. We do not let animals out, and we do not clean pet waste in a yard unless that task was written into the visit.'],
                ],
            ],
            [
                'id' => 'cancel',
                'h2' => 'Cancellations',
                'blocks' => [
                    ['p', 'Cancel or move a confirmed visit with at least ' . $notice . ' of notice. Later changes may forfeit the reserved time. Same-day requests are confirmed only when a crew is actually free.'],
                ],
            ],
            [
                'id' => 'missed',
                'h2' => 'Missed checklist items',
                'blocks' => [
                    ['p', 'If an item on the agreed checklist was missed, tell us the same day and we return to correct it. Complaints about tasks that were never in the scope are a conversation about a future visit, not a return trip.'],
                ],
            ],
            [
                'id' => 'law',
                'h2' => 'Law',
                'blocks' => [
                    ['p', 'These terms are governed by ' . $law . ', without a special venue clause until your counsel adds one. If a sentence here conflicts with a law that cannot be waived, that law wins and the rest of the terms stay.'],
                ],
            ],
        ],
    ],
];
