<?php
declare(strict_types=1);

$brand = brand();
$link = static function (string $href, string $text): array {
    return ['href' => $href, 'text' => $text];
};

return [
    '/maid-service-miami/' => [
        'template' => 'service',
        'title' => 'Maid Service Miami | Weekly Plans',
        'meta' => 'Maid service in Miami with weekly and bi-weekly plans. See how a housekeeper visit differs from a single clean, sample ranges, and how to request a rhythm.',
        'h1' => 'Maid Service in Miami',
        'crumb' => 'Maid Service',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'Maid service',
        'related' => ['house-cleaning-miami', 'apartment-condo-cleaning-miami'],
        'intro' => [
            ['p', 'Maid service in Miami is a repeating visit that keeps the same home in order: the kitchen after real meals, the bathrooms after real showers, the floors after a week of shoes. ' . $brand . ' books it weekly, every two weeks, or every four weeks for people who want a housekeeper’s rhythm rather than a one-off reset.'],
            ['p', 'The work is maintenance. It assumes the home was brought to a reasonable baseline and that someone lives there between visits. It is not a promise that a stranger will manage your household, your laundry pile, or your calendar. The list is short on purpose so the same tasks actually get finished.'],
        ],
        'sections' => [
            [
                'id' => 'weekly-biweekly-maid-plans',
                'h2' => 'Weekly / bi-weekly maid plans',
                'blocks' => [
                    ['p', 'A weekly maid plan fits homes with pets, children, or a kitchen that is cooked in every night. The gap is short, so the visit stays on surfaces, floors, and bathrooms instead of fighting buildup. A bi-weekly plan is the usual middle for a couple or a smaller household. Every four weeks still counts as a plan, and the home will look more lived-in when the crew arrives, which is why that sample range sits higher.'],
                    ['p', 'You are not trapped. The plan is a rhythm we both can pause, not a lock-in with a penalty invented to scare you. If you travel for a month, skip the visits. If you want to stop, say so with the notice in the terms. The value of the plan is that the same checklist happens on the same kind of day, so you are not re-explaining the hall closet every time.'],
                    ['ul', [
                        'Weekly: best when the home is busy every day',
                        'Every two weeks: the common Miami rhythm',
                        'Every four weeks: lighter households, higher condition when we arrive',
                        'A written list so the visit does not drift',
                    ]],
                ],
            ],
            [
                'id' => 'housekeeper-vs-cleaning-service',
                'h2' => 'Housekeeper vs cleaning service',
                'blocks' => [
                    ['p', 'A housekeeper, in the way Miami clients use the word, is the person who returns. The relationship is the point: they know the fragile bowl, the dog’s gate, and which towel is decorative. A cleaning service, in the way people search for it, is often a single crew sent to perform a list. ' . $brand . ' can work either way. This page is the returning rhythm. A single occupied-home visit is described on the house page so the two offers do not pretend to be the same search.'],
                    ['p', 'What a maid visit does not automatically include: laundry folded your way, dishes from a sink left overnight, plant care, or errands. Those can be added only if they are written down and the time is real. Calling someone a housekeeper does not create extra hours. If you want a live-in or a full-day household manager, say that at the start. This service is a scheduled clean of an agreed list, not a staff position.'],
                    ['note', [
                        'For a single visit with no rhythm, use ',
                        $link('/house-cleaning-miami/', 'house cleaning in Miami'),
                        '. For a top-to-bottom reset before a plan begins, book that heavier scope first so the weekly list is not asked to undo months of buildup.',
                    ]],
                ],
            ],
            [
                'id' => 'maid-list',
                'h2' => 'What a maid visit keeps up',
                'blocks' => [
                    ['split', [
                        'included' => [
                            'Kitchen surfaces, sink, and stovetop',
                            'Bathrooms sanitized, glass given a wipe',
                            'Floors vacuumed and hard floors mopped',
                            'Dusting of the open surfaces in lived-in rooms',
                            'Beds made when linens are already on the bed',
                            'Trash emptied to the cans',
                        ],
                        'excluded' => [
                            'Inside ovens, refrigerators, and cabinets',
                            'Laundry service and grocery runs',
                            'Organizing closets or paperwork',
                            'Interior of windows and tracks',
                            'Pet waste in the yard',
                        ],
                    ]],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Do I have to sign a long contract for maid service in Miami?',
                'a' => 'No. The plan is a repeating schedule you can pause. We confirm the cadence and the list in writing. Notice for stopping is in the terms, not hidden in a paragraph of fine print.',
            ],
            [
                'q' => 'Will the same person come every time?',
                'a' => 'That is the goal of a housekeeper rhythm, and it is also subject to illness and days off. If a backup visit is required, they get the same written list. We do not invent a promise that one named person is available every week of the year.',
            ],
            [
                'q' => 'Can a maid plan start in a very dirty home?',
                'a' => 'It can, and the first visit should be the heavier scope so the rhythm is not spent catching up forever. After that, the maintenance list holds the line.',
            ],
            [
                'q' => 'Do you work in Miami Beach condos?',
                'a' => 'Yes, when the desk will admit the crew and the list is a home list. Building rules are part of scheduling. A short-term rental with a checkout clock is a turnover, not this plan.',
            ],
            [
                'q' => 'What if I am not happy with a visit?',
                'a' => 'Tell us the same day and name the checklist item. If it was in the scope and it was missed, we come back. Preferences that were never written down are a conversation, not a missed task.',
            ],
        ],
    ],

    '/apartment-condo-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Apartment & Condo Cleaning Miami',
        'meta' => 'Apartment cleaning in Miami and condo cleaning for high-rises. Balconies, building access, Brickell and Miami Beach towers, sample ranges, and a request form.',
        'h1' => 'Apartment & Condo Cleaning in Miami',
        'crumb' => 'Apartment & Condo',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'Apartment and condo cleaning',
        'related' => ['airbnb-cleaning-miami', 'window-cleaning-miami', 'house-cleaning-miami'],
        'intro' => [
            ['p', 'Apartment cleaning in Miami is a visit inside a unit: the kitchen, the bathrooms, the floors, and the balcony if you want the floor of it cleaned. ' . $brand . ' works in walk-ups and in high-rise condos. The unit is the job. The lobby, the gym, and the garage are not, unless a commercial contract says they are.'],
            ['p', 'Condo cleaning adds the building. A crew needs a name at the desk, a rule about the service elevator, and sometimes a certificate on file before the first visit. Residents who live in the unit full time belong on this page. Hosts turning a unit over between guests belong on the rental page. An empty unit at the end of a lease belongs on the handoff page.'],
        ],
        'sections' => [
            [
                'id' => 'condo-cleaning',
                'h2' => 'Condo cleaning (high-rise buildings)',
                'blocks' => [
                    ['p', 'Condo cleaning in a high-rise starts before the door opens. Tell us the tower, the unit, the parking rule, and whether the association wants insurance paperwork. We arrive with a caddy that fits a service elevator, not a truck’s worth of equipment parked in a guest spot you do not have.'],
                    ['p', 'Inside, the visit follows a home list sized to the unit. Studios and one-bedrooms are quicker. A three-bedroom line with two baths is a different sample range. We do not assume we can run water after quiet hours or vacuum at 7 a.m. if the rules forbid it. Send the house rules that mention contractors.'],
                    ['ul', [
                        'Name and unit on the visitor list',
                        'Service elevator or loading instructions',
                        'Where to take trash and recycling',
                        'Any ban on certain chemicals or scents',
                    ]],
                ],
            ],
            [
                'id' => 'balcony-patio-cleaning',
                'h2' => 'Balcony & patio cleaning',
                'blocks' => [
                    ['p', 'Balcony and patio cleaning, for an apartment, means the floor, the rail you can wipe from the safe side, and the furniture you want included. Miami balconies collect pollen, salt, and the grit that blows in. We sweep and mop the tile with a method the association allows. Some buildings forbid buckets of water over the edge. We follow that.'],
                    ['p', 'This is not window cleaning and it is not a pressure wash of the facade. Glass you want detailed is a separate scope, especially above the first floors. Screens can be wiped. Screens that are torn stay torn. If the balcony is a jungle of storage, clear a path or expect the visit to clean only what can be reached.'],
                ],
            ],
            [
                'id' => 'brickell-miami-beach-buildings',
                'h2' => 'Brickell & Miami Beach buildings',
                'blocks' => [
                    ['p', 'Brickell buildings are dense, the loading docks are scheduled, and the desk is serious about certificates. A first visit should be requested with the management company’s name so paperwork is not the thing we discover at noon. Miami Beach buildings add salt film at the slider and sand in the entry. The unit clean includes that threshold. It does not include the pool deck or the cabana the association maintains.'],
                    ['p', 'Both neighborhoods have residents and rentals in the same tower. If your calendar is checkouts, do not book this page and hope the list becomes a turnover. The tasks, the timing, and the linen are different. A resident who wants every two weeks is exactly who this page is for.'],
                ],
            ],
            [
                'id' => 'building-access',
                'h2' => 'Building access, insurance letters, and elevators',
                'blocks' => [
                    ['p', 'Access is part of the scope, not a courtesy. If the association needs a certificate, send the requirements and the email address before the day. If the freight elevator is booked in one-hour blocks, the visit has to fit or the desk has to extend it. We will not prop a passenger elevator and argue with security.'],
                    ['p', 'Keys, fobs, and codes should be tested. A lockout is a lost appointment. Parking that requires a guest pass should be arranged, or tell us to use a garage you have already approved. These details sound small until a crew is standing on Brickell Avenue with a caddy and no way up.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Do you clean the whole condo building?',
                'a' => 'Not from this page. This is the residence. Lobbies and shared restrooms are a commercial scope if a board wants them contracted.',
            ],
            [
                'q' => 'Is balcony cleaning included?',
                'a' => 'When you add it. The floor and reachable rail are the usual add. Facade glass and high exterior panes are window cleaning, booked separately.',
            ],
            [
                'q' => 'Can you clean my rental between guests?',
                'a' => [
                    'Use ',
                    $link('/airbnb-cleaning-miami/', 'Airbnb cleaning service in Miami'),
                    ' so the checkout clock and the linen are part of the plan.',
                ],
            ],
            [
                'q' => 'What about a lease-end empty unit?',
                'a' => [
                    'That handoff, including empty cabinets, is ',
                    $link('/move-in-move-out-cleaning-miami/#apartment-move-out', 'apartment move-out cleaning'),
                    '. This page assumes a home someone is living in.',
                ],
            ],
            [
                'q' => 'How do sample prices work for a studio versus a two-bedroom?',
                'a' => 'The estimator uses bedroom count as the size. A denser tower does not automatically cost more. Access rules can, if they shorten the working window or require a return trip. That is confirmed in writing.',
            ],
        ],
    ],

    '/same-day-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Same Day Cleaning Service Miami',
        'meta' => 'Same-day cleaning service in Miami when a crew has an opening. See how arrival windows work, what a short visit can cover, and request the next slot.',
        'h1' => 'Same Day Cleaning Service in Miami',
        'crumb' => 'Same-Day Cleaning',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'Same-day cleaning',
        'related' => ['house-cleaning-miami', 'airbnb-cleaning-miami'],
        'intro' => [
            ['p', 'Same-day cleaning service in Miami means a visit placed in the next open window, sometimes later today, when the schedule actually has room. ' . $brand . ' will tell you the window on the phone. If today is full, you get the next real time instead of a promise that cannot be kept.'],
            ['p', 'The wording on this page is about speed of scheduling. It is not a new kind of clean, and it is not a claim that every task in a large home can be finished in an hour. Urgency changes when we arrive. It does not change physics, traffic, or a building that will not let a crew upstairs.'],
        ],
        'sections' => [
            [
                'id' => 'how-fast-we-arrive',
                'h2' => 'How fast we arrive',
                'blocks' => [
                    ['p', 'Call during open hours and ask for the next window. If a crew is already routed near your ZIP and the visit fits the remaining day, we can often arrive the same day. The arrival is a window, not a minute. Miami traffic and a prior job that ran long are part of that honesty.'],
                    ['p', 'We do not advertise a guaranteed arrival within a fixed number of minutes. A same-day yes depends on crew openings, the size of the home, and whether the building will admit someone this afternoon. Evenings and Sundays are tighter. The hours note on the contact page is the starting point.'],
                    ['ul', [
                        'Have the address, the size, and the must-do rooms ready',
                        'Say if a desk, a code, or a dog gate will slow entry',
                        'A short list finishes; a whole-home wish list may not',
                        'If we cannot come today, we will say the next opening',
                    ]],
                ],
            ],
            [
                'id' => 'last-minute-emergency',
                'h2' => 'Last-minute & emergency cleaning',
                'blocks' => [
                    ['p', 'Last-minute and emergency cleaning, here, means a sudden need: guests landing, a showing moved up, a spill before people arrive. It does not mean a licensed disaster restoration after a flood, a fire, or a sewage backup. Those need other trades. We will not pretend a caddy is a restoration crew.'],
                    ['p', 'For a sudden guest arrival, name the rooms they will see. A kitchen, a bathroom, and the entry can be a useful short visit. Promising every closet in a four-bedroom house before dinner is how a same-day job goes wrong. We would rather narrow the list and finish it.'],
                    ['note', 'Sample ranges for a short-notice visit sit higher because the crew is fitting you into a day that was already built. The estimator shows that planning number before you send your details.'],
                ],
            ],
            [
                'id' => 'short-visit',
                'h2' => 'What a short-notice visit can finish',
                'blocks' => [
                    ['p', 'Think in rooms, not in adjectives. Two hours in a one-bedroom can reset the kitchen, the bath, and the floors. The same two hours in a large house can reset the public rooms and leave the upstairs for another day. Tell us which outcome you need.'],
                    ['split', [
                        'included' => [
                            'The rooms you named, on a surface-and-floor list',
                            'Bathrooms guests will use',
                            'A kitchen reset of counters, sink, and stovetop',
                            'Floors in the path of the visit',
                        ],
                        'excluded' => [
                            'A full-home top-to-bottom reset in a short window',
                            'Interior of every appliance',
                            'Moves, hauling, or repairs',
                            'Flood, fire, or sewage cleanup',
                        ],
                    ]],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Can you really come today?',
                'a' => 'Sometimes. It depends on an open crew, your ZIP, and the size of the list. Call and we will answer with a window or with the next day that works. We do not take the request and then go quiet.',
            ],
            [
                'q' => 'Does same-day cost more?',
                'a' => 'The sample range uses a short-notice factor because the day is already scheduled. The written price is confirmed before anyone is dispatched. If the only opening is later in the week, you are not forced into the higher sample.',
            ],
            [
                'q' => 'What if my building will not allow a visitor today?',
                'a' => 'Then the visit waits. We cannot bypass a desk. Send the rules when you call so we do not burn the window on a lobby.',
            ],
            [
                'q' => 'Is this for restaurants or offices too?',
                'a' => 'This page is the residential urgency offer. A workplace that needs a crew after an event should start on the commercial page and say the deadline. We will tell you if a team is free.',
            ],
            [
                'q' => 'How do I book the next window?',
                'a' => 'Use the form and choose same-day cleaning, or call the number in the header. The form still shows a sample range before it asks for your name.',
            ],
        ],
    ],
];
