<?php
declare(strict_types=1);

$brand = brand();

$link = static function (string $href, string $text): array {
    return ['href' => $href, 'text' => $text];
};

return [
    '/house-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'House Cleaning Miami',
        'meta' => 'House cleaning in Miami for occupied homes, with no contract required. See the checklist, a sample price range, and request a quote across Miami-Dade.',
        'h1' => 'House Cleaning in Miami',
        'crumb' => 'House Cleaning',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'House cleaning',
        'show_comparison' => true,
        'comparison_active' => 'standard',
        'related' => ['maid-service-miami', 'deep-cleaning-miami', 'apartment-condo-cleaning-miami'],
        'intro' => [
            ['p', 'House cleaning in Miami is the regular care of a home people are living in: kitchens, bathrooms, floors, and the dust that settles while the air-conditioning runs. ' . $brand . ' schedules it across Miami-Dade, from Coral Gables houses to Kendall townhomes, where sand, humidity, and pets are part of the week.'],
            ['p', 'You can book one visit or a repeating rhythm. The rooms and the tasks are written down before arrival, so a standard house clean stays a standard house clean. Heavier resets, empty-home handoffs, and tower rules each have their own page.'],
        ],
        'sections' => [
            [
                'id' => 'one-time-cleaning',
                'h2' => 'One-time cleaning (no contract)',
                'blocks' => [
                    ['p', 'A one-time house cleaning is a single visit with no plan attached. It fits a seasonal resident coming back to a closed-up house, a month when guests are arriving, or a week when the regular rhythm slipped. You are not enrolled in anything, and you do not have to book a second date to get the first one.'],
                    ['p', 'The visit still uses the standard list below. It is not a silent upgrade into a top-to-bottom reset, and it is not a maid plan under another name. If you want the same rooms kept on a weekly or bi-weekly rhythm, that is a different agreement. If the oven, the baseboards, and the inside of the fridge are the point of the visit, book the heavier scope instead of stretching this one.'],
                    ['ul', [
                        'No minimum number of future visits',
                        'Same written checklist as a recurring standard visit',
                        'Useful after travel, before houseguests, or between longer gaps',
                        'Price follows the home size and the condition you describe',
                    ]],
                ],
            ],
            [
                'id' => 'standard-checklist',
                'h2' => 'What a standard visit covers',
                'blocks' => [
                    ['p', 'A standard visit keeps an occupied house presentable. It does not empty cabinets, pull appliances out, or wash every wall. If a task is not on the included list, it is not assumed.'],
                    ['split', [
                        'included' => [
                            'Kitchen counters, sink, and stovetop',
                            'Exterior of the refrigerator and dishwasher',
                            'Bathroom toilet, tub or shower, and sink',
                            'Mirrors wiped, and hardware given a pass',
                            'Floors vacuumed and hard floors mopped',
                            'Dusting of reachable shelves, tables, and sills',
                            'Beds made if you leave linens out',
                            'Trash taken to the cans you point out',
                        ],
                        'excluded' => [
                            'Inside the oven or refrigerator',
                            'Inside cabinets, closets, or drawers',
                            'Wall washing and full baseboard washing',
                            'Interior window tracks',
                            'Laundry, dishes left in a full sink, and pet waste',
                            'Patio screens, garage storage, and balconies',
                        ],
                    ]],
                ],
            ],
            [
                'id' => 'eco-friendly-cleaning',
                'h2' => 'Eco-friendly / green cleaning',
                'blocks' => [
                    ['p', 'Eco-friendly cleaning, on this page, means a deliberate product choice for an occupied house: fragrance level, residue, and what touches food surfaces. It is not a separate brand of visit and it is not a claim that every bottle is magic. Tell us if someone in the home is sensitive to scent, if a baby crawls the floors, or if a pet licks the kitchen tile.'],
                    ['p', 'We can work with a neutral, low-fragrance routine on sealed surfaces. Stone is the exception. Vinegar and other acids etch marble, terrazzo, and many limestones that show up in Miami houses, so those floors get a pH-neutral cleaner even when the rest of the home is on a "green" request. If you require a specific product, leave it out and say so. We will not invent a certification the bottle does not have.'],
                    ['note', 'A greener product list does not change the tasks. Inside the oven is still a heavier scope. The product and the checklist are two different decisions.'],
                ],
            ],
            [
                'id' => 'miami-houses',
                'h2' => 'Humidity, sand, and air-conditioning',
                'blocks' => [
                    ['p', 'Miami houses stay closed and cool, which keeps dust on fan blades and a damp line in showers that do not get a long dry-out. Bathrooms need the glass and the curb wiped, not just the mirror. Entries need a vacuum before a mop when shoes have been on the patio, or the sand becomes a film.'],
                    ['p', 'Say if the home has been empty with the air off. A musty closed house is still a house clean if the list above is what you want. If you can see buildup on baseboards, inside the fridge, or along the shower door, the standard list will disappoint you. That is the moment to book a heavier reset instead of hoping a regular visit stretches.'],
                ],
            ],
            [
                'id' => 'post-party-cleanup',
                'h2' => 'Post-party cleanup FAQ',
                'blocks' => [
                    ['p', 'A party in your own house can be handled as a one-time house cleaning the next day, as long as the work is still the standard list: surfaces, bathrooms, and floors. A ballroom, a restaurant buyout, or a venue teardown is not this page.'],
                    ['faq', [
                        [
                            'q' => 'Can you clean after a party at my house?',
                            'a' => 'Yes, when the mess is household mess: counters, floors, bathrooms, and trash taken to your cans. Food stuck to walls, confetti in every vent, and a full oven of catering trays move the visit off the standard list and should be described before we confirm a time.',
                        ],
                        [
                            'q' => 'Do you remove party rentals or stack chairs?',
                            'a' => 'No. Rentals, stages, and vendor equipment stay with the vendor. We clean the home around what is still in the room, or after it has been removed.',
                        ],
                        [
                            'q' => 'Is a home party the same as event cleaning?',
                            'a' => [
                                'No. Event and venue cleanup for a workplace or a hired space is described under ',
                                $link('/commercial-cleaning-miami/#event-venue-cleanup', 'event and venue cleanup'),
                                '. A living room after friends came over stays a house visit.',
                            ],
                        ],
                    ]],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'How often should a Miami house be cleaned?',
                'a' => 'Every two weeks is a common rhythm for an occupied house. Weekly fits pets, kids, or a home that opens to a patio every day. Every four weeks can work for a smaller household if you are tidy between visits. The gap changes the condition, and the condition changes the time on site.',
            ],
            [
                'q' => 'Do I need to be home?',
                'a' => 'No. Leave a way in, notes about alarms, and a clear path in the rooms on the list. If a building needs a name at the desk, send it the day before.',
            ],
            [
                'q' => 'Do you bring supplies?',
                'a' => 'Yes, unless you want a specific product used. Tell us about stone floors, scent limits, and pets before the visit so the caddy matches the house.',
            ],
            [
                'q' => 'How long does a standard visit take?',
                'a' => 'It depends on bedrooms, bathrooms, and how long it has been since the last thorough clean. A typical occupied home is a few hours, not a full day. The heavier scope is a longer appointment on purpose.',
            ],
            [
                'q' => 'Is the oven included?',
                'a' => [
                    'Not on a standard visit. Inside the oven, the refrigerator, and a full baseboard wash belong on the ',
                    $link('/deep-cleaning-miami/', 'deep cleaning'),
                    ' page. Compare the three residential levels in the table above.',
                ],
            ],
        ],
    ],

    '/deep-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Deep Cleaning Miami | Top-to-Bottom',
        'meta' => 'Deep cleaning in Miami for kitchens, bathrooms, walls, and baseboards. See the room-by-room scope, a sample range, and request a top-to-bottom visit.',
        'h1' => 'Deep Cleaning Services in Miami',
        'crumb' => 'Deep Cleaning',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'Deep cleaning',
        'show_comparison' => true,
        'comparison_active' => 'deep',
        'related' => ['move-in-move-out-cleaning-miami', 'house-cleaning-miami'],
        'intro' => [
            ['p', 'Deep cleaning in Miami is a top-to-bottom reset of a home that has gone past a regular visit. ' . $brand . ' uses it for buildup in kitchens and bathrooms, washable wall marks, baseboards, and the corners a weekly rhythm never reaches. It is scheduled as its own appointment across Miami-Dade.'],
            ['p', 'People book it before a season of guests, after a long gap, or when a standard list would leave the parts they can already see. It is still a home clean. It is not a dust-out after construction, and it is not the empty-home list used at a lease handoff.'],
        ],
        'sections' => [
            [
                'id' => 'when-deep',
                'h2' => 'When a deep clean is the right visit',
                'blocks' => [
                    ['p', 'Choose this scope when the inside of the oven, the shower door, and the baseboards are the reason you called. A home that is already on a steady rhythm usually does not need it every time. One deep visit, then a regular rhythm, is a common sequence.'],
                    ['p', 'Tell us about pets, last professional visit, and whether anyone will be cooking or bathing during the appointment. A deep clean moves items to reach edges. Fragile pieces should be put away, or pointed out, before we start.'],
                ],
            ],
            [
                'id' => 'kitchen-deep-cleaning',
                'h2' => 'Kitchen deep cleaning',
                'blocks' => [
                    ['p', 'Kitchen deep cleaning covers the surfaces a daily wipe misses. That includes the stovetop in detail, the front and sides of cabinets you can reach, the backsplash, and the inside of the microwave. The inside of the oven and the inside of the refrigerator are included when they are part of the booked scope and can be emptied enough to clean.'],
                    ['p', 'We do not pull a gas range out of a tight alcove if the line or the floor makes it unsafe. We do not discard food. Expired items stay for you to decide. Grease that has become a baked film may need a second pass; we will say so rather than claim a single wipe removes years of it.'],
                    ['ul', [
                        'Counters, sink, and faucet in detail',
                        'Stovetop, control panel, and backsplash',
                        'Exterior of cabinets and the hardware',
                        'Inside the oven when booked and cool',
                        'Inside the refrigerator when shelves are accessible',
                        'Floor edges and the toe-kick where reachable',
                    ]],
                ],
            ],
            [
                'id' => 'bathroom-deep-cleaning',
                'h2' => 'Bathroom deep cleaning',
                'blocks' => [
                    ['p', 'Bathroom deep cleaning is where Miami humidity shows. Soap film on glass, a pink or gray line in the curb, and mineral spots on fixtures are the work. We descale glass and chrome with a product matched to the surface, then dry it so the film does not reset overnight.'],
                    ['p', 'Tile in the shower is cleaned. Grout that is stained below the surface may lighten and still look old. Restoring grout color is a floor trade, not a bathroom reset. Mold that is growing inside a wall is not a cleaning task. We will stop and tell you if a stain is soft, spreading, or behind a fixture.'],
                    ['checks', [
                        'Shower and tub' => ['Glass and tracks', 'Curb and corners', 'Fixtures and drain cover', 'Shelf and niche'],
                        'Toilet and sink' => ['Bowl, base, and behind the hinge', 'Sink overflow and hardware', 'Mirror and light switch'],
                    ]],
                ],
            ],
            [
                'id' => 'wall-baseboard-washing',
                'h2' => 'Wall & baseboard washing',
                'blocks' => [
                    ['p', 'Wall and baseboard washing covers washable marks: scuffs along hallways, splashes behind a trash can, and the dust line on a baseboard. We test a hidden spot when the paint looks flat or old. Some paints burnish if you scrub them, and we would rather leave a mark than leave a shiny patch.'],
                    ['p', 'We do not repaint, patch nail holes, or wash unpainted brick. High walls and stair volumes are included only when they can be reached safely from the floor or a sturdy step you approve. Ceiling texture is dusted, not soaked.'],
                ],
            ],
            [
                'id' => 'garage-attic-storage',
                'h2' => 'Garage, attic & storage areas',
                'blocks' => [
                    ['p', 'Miami houses rarely have a basement. The storage that matters is the garage, the utility closet, and the indoor room that became a landing place for boxes. This section is a sweep and a cobweb pass of areas you have cleared, not a sorting service and not a haul-away.'],
                    ['p', 'Attics, when a home has one, are hot and often unfinished. We do not go into a space without a safe floor, a light, and a clear path. We do not treat insulation, rodents, or standing water. If the garage is packed to the door, say so. A path has to exist before a broom is useful.'],
                    ['note', 'Surface cleaning is not mold remediation. Painted-over spots and a musty closet can be wiped. Growth inside drywall needs a different trade.'],
                ],
            ],
            [
                'id' => 'hoarder-extreme-cleaning',
                'h2' => 'Hoarder & extreme cleaning',
                'blocks' => [
                    ['p', 'Hoarder and extreme cleaning is a careful reset when buildup, not ordinary dust, is the job. The work is slower, it is priced as its own visit, and it is done with the client or a representative deciding what stays. Nothing is thrown away on a guess. Bags leave only when you have said that bag can leave.'],
                    ['p', 'There are limits. We do not remove biohazard, needles, animal remains, or human waste beyond a normal bathroom. We do not demolish, and we do not pretend a single day restores a home that took years to fill. If the first visit is only enough to open a path and clean one zone, we will say that before we start, and we will schedule the next zone instead of rushing the house.'],
                    ['ul', [
                        'A walkthrough, in person or by detailed photos, before the day',
                        'Zones agreed in order, so one room can be finished',
                        'Your decision on every item that might be discarded',
                        'A stop rule if the crew hits a safety limit',
                    ]],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'How is deep cleaning different from a regular visit?',
                'a' => 'A regular visit maintains what is already in reach. A deep clean adds the inside of the oven and fridge, detail in the bathrooms, baseboards, and washable wall marks. The comparison table on this page shows the split line by line.',
            ],
            [
                'q' => 'Do you move furniture?',
                'a' => 'Light pieces can be shifted to reach a baseboard and then put back. Beds, sofas, and loaded bookcases stay put unless we agreed otherwise. We do not drag heavy furniture across tile.',
            ],
            [
                'q' => 'Can you remove mold?',
                'a' => 'We can clean surface film on tile and glass. We do not open walls, treat structural mold, or certify a home as mold-free. If the spot is soft or behind a fixture, we stop and tell you.',
            ],
            [
                'q' => 'Is this the clean I need before I move out?',
                'a' => [
                    'Only if you still live in the home and want a reset of occupied rooms. An empty home being handed to a landlord is ',
                    $link('/move-in-move-out-cleaning-miami/', 'move-out cleaning in Miami'),
                    ', with cabinets and closets on the list because they are empty.',
                ],
            ],
            [
                'q' => 'Will one visit fix years of grease?',
                'a' => 'Often it improves the room a great deal and still leaves a stain that is under the finish. We would rather describe what a second pass would do than promise a showroom oven.',
            ],
        ],
    ],
];
