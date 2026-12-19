<?php
declare(strict_types=1);

$brand = brand();
$link = static function (string $href, string $text): array {
    return ['href' => $href, 'text' => $text];
};

return [
    '/restaurant-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Restaurant Cleaning Services Miami',
        'meta' => 'Restaurant cleaning in Miami for kitchens, dining rooms, and restrooms. Hood work is quoted separately. See sample ranges and request a close-down plan.',
        'h1' => 'Restaurant Cleaning Services in Miami',
        'crumb' => 'Restaurant Cleaning',
        'eyebrow' => 'Commercial cleaning',
        'service_type' => 'Restaurant cleaning',
        'related' => ['commercial-cleaning-miami', 'floor-cleaning-miami'],
        'intro' => [
            ['p', 'Restaurant cleaning services in Miami reset a food business after service: the line, the prep surfaces, the dining room, and the restrooms guests actually judge. ' . $brand . ' schedules the work around your close, not around a generic office clock, for dining rooms from the beaches to Doral.'],
            ['p', 'This is a commercial kitchen and a front of house. It is not a residential kitchen, and it is not a standing janitorial contract for an unrelated office tower. If you run a restaurant, a café, or a prep kitchen, the lists below are the ones to use. Hood and exhaust work is called out on its own because it is not the same as wiping a line.'],
        ],
        'sections' => [
            [
                'id' => 'commercial-kitchen-cleaning',
                'h2' => 'Commercial kitchen cleaning',
                'blocks' => [
                    ['p', 'Commercial kitchen cleaning covers the surfaces that touch the night: prep tables, sinks, splash zones, the fronts of equipment, floors, and drains you want degreased. The crew works after the line is done, or in the gap you give them before prep starts again. Gas and power stay your responsibility. We do not relight pilots or service a walk-in.'],
                    ['p', 'Grease on a floor needs a degreaser suited to the tile, then a rinse so the floor is not a slick film at 6 a.m. Mats are taken up, the floor under them is cleaned, and the mats are cleaned if there is a place for them to dry. We do not dump grease traps. That is a pumping service. Tell us what the health inspector cited last time if you want those spots on the written list.'],
                    ['ul', [
                        'Prep surfaces and sinks',
                        'Equipment exteriors and handles',
                        'Floors, corners, and under reachable tables',
                        'Drain covers lifted and the rim cleaned',
                        'Trash to the dumpster path you specify',
                    ]],
                ],
            ],
            [
                'id' => 'hood-exhaust-cleaning',
                'h2' => 'Hood & exhaust cleaning',
                'blocks' => [
                    ['p', 'Hood and exhaust cleaning is the grease system above the line: filters, the hood canopy, and the visible metal a cook can see. Filters can be removed and degreased when you want that in the visit. The canopy can be wiped down to the accessible metal. That work reduces the film that drips back onto the line. It is not a substitute for a full exhaust-duct service.'],
                    ['p', 'Ducts, fans on the roof, and a certified fire-suppression clean need different access, different tools, and often a technician licensed for that system. ' . $brand . ' will not imply that a nightly kitchen crew has scraped the entire shaft. If you need the duct scope, ask and we will say whether it is part of your written agreement or a separate specialist visit. Filters on a schedule are the part most kitchens actually need every week. The shaft is periodic. Keeping those two sentences apart is how you stay honest with the fire marshal and with us.'],
                    ['note', 'Do not book a hood detail for a home range. Residential ovens and kitchen resets are outside this page.'],
                ],
            ],
            [
                'id' => 'dining-room-restroom',
                'h2' => 'Dining room & restroom cleaning',
                'blocks' => [
                    ['p', 'Dining room and restroom cleaning is what guests score without reading a single review. Tables, chair rails, the host stand, the entry glass at arm height, and the restroom from the door to the fixture. Floors are last so crumbs from the chairs are not left in the grout. Banquette upholstery, if it is fabric and it is soiled, is a fiber job and should be named rather than hoped for.'],
                    ['p', 'Restrooms in a busy restaurant need a cadence, not a single heroic wipe. A nightly close covers fixtures, floors, and restock if supplies are in the scope. A weekly detail gets the vents, the partition tracks, and the corners. We follow your product rules if a fragrance will clash with the dining room.'],
                ],
            ],
            [
                'id' => 'front-and-back',
                'h2' => 'Front of house and back of house on one schedule',
                'blocks' => [
                    ['p', 'Most restaurants want both sides, and they still should be listed separately. The back of house is grease, floors, and steel. The front of house is fingerprints, restrooms, and the floor a guest sees. A nightly close can include both. A weekly detail might only be the hood filters, the walk-in exterior, and a deeper restroom. Write the split so a busy Saturday does not silently drop the filters.'],
                    ['p', 'Send the close time, the prep time, and where a crew can park. Beach restaurants and Brickell locations often have a tighter loading story than a Doral plaza. If the dumpster is locked, we need the key. Sample ranges assume a normal close, not a banquet for three hundred with confetti in the grout. Describe the outlier nights.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Do you clean commercial kitchens in Miami after close?',
                'a' => 'Yes. The usual visit is after service, with a written list for the line, the floor, and the front of house. The start time has to beat your prep. Tell us both clocks.',
            ],
            [
                'q' => 'Is hood cleaning included every night?',
                'a' => 'Filter and canopy work can be on the schedule. A full exhaust duct and rooftop fan service is confirmed separately because it is a different scope. We will not describe a wipe-down as a certified duct cleaning.',
            ],
            [
                'q' => 'Can you clean a home kitchen the same way?',
                'a' => 'No. A household kitchen belongs on the residential deep-clean list. The soils, the equipment, and the hours are different, and mixing them makes both pages less useful.',
            ],
            [
                'q' => 'Do you handle grease traps?',
                'a' => 'No. Trap pumping and plumbing stay with those vendors. We clean around the floor and the drain covers you include.',
            ],
            [
                'q' => 'What if we also want the dining-room tile restored?',
                'a' => [
                    'Nightly mopping stays here. Grout restoration and stone polishing are ',
                    $link('/floor-cleaning-miami/', 'floor cleaning in Miami'),
                    ', scheduled when the room can dry.',
                ],
            ],
        ],
    ],

    '/medical-office-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Medical Office Cleaning Miami',
        'meta' => 'Medical office cleaning in Miami for clinics and dental offices. Infection-control scope, after-hours visits, and a written room list. Sample ranges included.',
        'h1' => 'Medical Office Cleaning in Miami',
        'crumb' => 'Medical Office Cleaning',
        'eyebrow' => 'Commercial cleaning',
        'service_type' => 'Medical office cleaning',
        'related' => ['commercial-cleaning-miami', 'office-cleaning-miami'],
        'intro' => [
            ['p', 'Medical office cleaning in Miami is the after-hours care of clinics and dental offices: waiting rooms, restrooms, floors, and the clinical rooms your practice assigns. ' . $brand . ' follows a written list, a product rule, and a waste rule. We do not invent a hospital credential.'],
            ['p', 'A dental suite and a primary-care office are not the same soil, and neither is a law firm with a nice lobby. If your workplace has exam tables, dental chairs, or a sterilization area, use this page. If it is desks and a pantry, use the office page. General touch-point programs for ordinary workplaces live on the commercial hub.'],
        ],
        'sections' => [
            [
                'id' => 'clinic-dental-cleaning',
                'h2' => 'Clinic & dental office cleaning',
                'blocks' => [
                    ['p', 'Clinic and dental office cleaning starts with the rooms you name. Waiting rooms get the chairs, tables, and the floor. Restrooms get a full fixture clean. Exam rooms get the surfaces you have cleared: counters, sinks, cabinet fronts, and the floor. Dental operatories add the cabinetry around the chair and the floors that see spray. We do not touch instruments, handpieces, or anything in a sterile pouch.'],
                    ['p', 'Tell us which rooms are off limits. Server closets, medication cabinets, and a doctor’s private office can be skipped. If a room must be cleaned in a sequence — clean to dirty, or the reverse of your internal rule — write the sequence. We will follow it. We will not guess a clinical workflow from a television show.'],
                ],
            ],
            [
                'id' => 'infection-control',
                'h2' => 'Infection control',
                'blocks' => [
                    ['p', 'Infection control, for this service, is a cleaning practice: color-marked cloths so a restroom cloth never enters an exam room, a product you approve, and wet contact time that is actually observed. Labels stay readable. We do not mix chemicals to make a "stronger" solution. If your compliance officer requires a specific EPA registration number on the bottle, send that requirement and we use it or we tell you we cannot.'],
                    ['p', 'We do not claim to sterilize a room, to replace your staff’s cleaning between patients, or to haul regulated medical waste. Sharps stay in the containers you manage. Red-bag waste stays with your licensed hauler. Our scope is the rooms, floors, touch points, and restrooms on the list. A broader sanitizing program for a non-clinical workplace is described with the commercial hub, not here, so the two standards are not blurred.'],
                    ['ul', [
                        'Cloths kept separate by zone',
                        'Approved product, used at label strength',
                        'No mixing, no mystery bottles',
                        'Waste left in your system, not ours',
                    ]],
                ],
            ],
            [
                'id' => 'after-hours-service',
                'h2' => 'After-hours service',
                'blocks' => [
                    ['p', 'After-hours service is the usual shape of this work. Patients are gone, the clinical staff has done the between-patient steps they own, and the crew resets the suite before the morning. Early mornings work when the first patient is late enough. A visit during clinic hours is possible only if you want a public-area crew and the clinical rooms are excluded.'],
                    ['p', 'Keys, alarms, and a living contact are mandatory. So is a note about which lights and which HVAC settings to leave. We close the suite the way you specify. If a door must be locked in a certain order, that order is on the checklist, not in someone’s memory.'],
                ],
            ],
            [
                'id' => 'products-waste',
                'h2' => 'Products, cloth colors, and waste',
                'blocks' => [
                    ['p', 'Products stay in a labeled caddy. If your office forbids a fragrance, we do not bring one. Cloth colors are a simple control: one color for restrooms, another for clinical rooms, another for glass. They are washed or retired on a rule, not used until they disintegrate.'],
                    ['p', 'Ordinary trash — paper towels, empty packaging — goes to the dumpster path you name. Anything that looks like a sharp, a vial, or a soaked clinical item stays where your staff left the official container. If we are unsure, we leave it and note it. That pause is the correct behavior.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Do you clean dental offices and medical clinics?',
                'a' => 'Yes. Both are in scope when the rooms, the products, and the waste rules are written down. We clean the environment. We do not process instruments.',
            ],
            [
                'q' => 'Are you a medical-waste company?',
                'a' => 'No. Regulated waste stays with the hauler you already use. We do not transport sharps or red-bag waste.',
            ],
            [
                'q' => 'Can you work from a compliance checklist we already have?',
                'a' => 'Yes. Send it. If a line asks for a certification we do not hold, we will say so before the first night rather than initial a box we cannot support.',
            ],
            [
                'q' => 'How is this different from office cleaning?',
                'a' => [
                    'A desk suite without clinical rooms should use ',
                    $link('/office-cleaning-miami/', 'office cleaning in Miami'),
                    '. This page adds zone control, product rules, and after-hours clinical rooms.',
                ],
            ],
            [
                'q' => 'Do you disinfect between every patient?',
                'a' => 'No. Between-patient steps belong to the clinical team during the day. Our visit is the scheduled reset of the suite. General disinfecting programs for non-clinical sites are on the commercial page.',
            ],
        ],
    ],

    '/window-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Window Cleaning Miami | High-Rise',
        'meta' => 'Window cleaning in Miami for homes, condo glass, and storefronts. Interior panes, tracks, and reachable exterior glass, plus sample ranges and a safety limit.',
        'h1' => 'Window Cleaning in Miami',
        'crumb' => 'Window Cleaning',
        'eyebrow' => 'Specialty',
        'service_type' => 'Window cleaning',
        'related' => ['apartment-condo-cleaning-miami', 'commercial-cleaning-miami'],
        'intro' => [
            ['p', 'Window cleaning in Miami is the glass: interior panes, the tracks that fill with grit, and the exterior panes that can be reached safely from the ground, from inside, or from a balcony the building allows. ' . $brand . ' does that work for houses, condos, and storefronts across Miami-Dade.'],
            ['p', 'Salt film is the local problem. Glass near the bay or the ocean dulls even when the room is clean. This page is not a balcony-floor wash and it is not a whole-home surface clean. If the floor of the terrace is the request, that belongs with the apartment visit. If the rooms are the request, start with the residential hub.'],
        ],
        'sections' => [
            [
                'id' => 'residential-windows',
                'h2' => 'Residential windows',
                'blocks' => [
                    ['p', 'Residential windows in a house are usually reachable. We clean the glass, the sill, and the track, and we wipe the frame. Screens come out, get a rinse when there is a place to do it, and go back. Sun-baked screens that crumble will be put back carefully and reported, not forced.'],
                    ['p', 'Hard-water spots that have etched the glass may lighten and still show. Etching is damage, not dirt. We will say so. Paint flecks and stickers from a renovation can be lifted from glass with the right blade and a steady hand. The same blade does not belong on aftermarket film. Tell us if the pane is filmed.'],
                ],
            ],
            [
                'id' => 'high-rise-condo-windows',
                'h2' => 'High-rise & condo windows',
                'blocks' => [
                    ['p', 'High-rise and condo windows are cleaned from inside the unit and, where the building allows, from the balcony without leaning past a safe stance. Tracks in Brickell and Miami Beach hold salt and a fine grit that streaks the next cleaning if it is left. The track is part of the visit, not an extra we mention afterward.'],
                    ['p', 'We do not use ropes, bosun’s chairs, or a suspended stage. If a pane cannot be reached safely from inside, from the balcony, or from the ground with a water-fed pole, we will tell you before the appointment and we will not improvise over a railing. Some associations forbid balcony work entirely. Their rule wins. Exterior glass above a pole’s reach needs a specialty access company, and we would rather name that limit than imply we are that company.'],
                ],
            ],
            [
                'id' => 'storefront-commercial-windows',
                'h2' => 'Storefront / commercial windows',
                'blocks' => [
                    ['p', 'Storefront and commercial windows are the glass at street level: a restaurant front, a salon, a lobby entry, an office on the first floors. The visit is scheduled when the sidewalk is usable and the sun is not baking the chemical dry mid-stroke. Early morning is often the practical hour on a Miami sidewalk.'],
                    ['p', 'We clean the glass and the frame the guest sees. We do not pressure-wash the facade, the awning, or the sidewalk. Signage stickers that are meant to stay, stay. If a building wants high lobby glass above a pole, we look at it and accept it only when the pole or an interior reach is enough. Above that, the same safety limit applies.'],
                ],
            ],
            [
                'id' => 'salt-film',
                'h2' => 'Salt film, tracks, and what glass cannot recover',
                'blocks' => [
                    ['p', 'Salt and mineral film is why a "quick wipe" fails near the water. The glass needs a proper wash and a dry edge, and the track needs to be cleared so the next rain does not pull grit back onto the pane. Interior glass in a sealed high-rise still gets a film from HVAC and from the slider that opens all winter.'],
                    ['ul', [
                        'Count panes, or send photos, so the sample range is about your glass',
                        'Note film, tint, and any pane that is cracked',
                        'Say whether screens should come out',
                        'Share association rules before we arrive',
                    ]],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Do you clean high-rise windows in Miami?',
                'a' => 'We clean condo and tower glass that can be reached safely from inside, from an allowed balcony, or from the ground with a pole. We do not provide rope access. If the pane is out of reach, we say so before you book.',
            ],
            [
                'q' => 'How often should beach glass be cleaned?',
                'a' => 'Glass facing the ocean often wants a shorter gap than inland glass. Every one to three months is a common planning range. The salt load on your particular exposure decides it, not a slogan.',
            ],
            [
                'q' => 'Will you wash the balcony floor too?',
                'a' => [
                    'Not as window cleaning. Balcony floors and rails are part of ',
                    $link('/apartment-condo-cleaning-miami/#balcony-patio-cleaning', 'balcony and patio cleaning'),
                    '.',
                ],
            ],
            [
                'q' => 'Can you remove etching?',
                'a' => 'No. Mineral etching is in the glass. We can remove the loose film and show you what remains. Polishing glass is a different trade and it is not always possible.',
            ],
            [
                'q' => 'Do you clean interior office partitions?',
                'a' => 'Yes. Interior glass and storefront glass can be on one visit when they are both in reach. A nightly smudge wipe can also live on an office plan if you only need spots, not a full detail.',
            ],
        ],
    ],

    '/floor-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Floor Cleaning Miami | Tile & Marble',
        'meta' => 'Floor cleaning in Miami for tile, grout, marble, terrazzo, and hardwood. See what stone can and cannot take, sample ranges, and request the right method.',
        'h1' => 'Floor Cleaning in Miami: Tile, Grout & Marble',
        'crumb' => 'Floor Cleaning',
        'eyebrow' => 'Specialty',
        'service_type' => 'Floor cleaning',
        'related' => ['house-cleaning-miami', 'commercial-cleaning-miami', 'window-cleaning-miami'],
        'intro' => [
            ['p', 'Floor cleaning in Miami is hard-floor work: tile and grout, marble and terrazzo polishing, and hardwood. ' . $brand . ' treats the surface that is actually installed. A mop that is fine on sealed porcelain will etch a marble floor, and Miami houses are full of both, sometimes in the same sightline.'],
            ['p', 'This page is not carpet, and it is not a rug. Fiber cleaning has its own method and its own page. If you have tile in the kitchen and carpet in the bedrooms, book both scopes instead of asking one visit to pretend they are the same material.'],
        ],
        'sections' => [
            [
                'id' => 'tile-grout',
                'h2' => 'Tile & grout',
                'blocks' => [
                    ['p', 'Tile and grout cleaning lifts the soil sitting in sanded grout lines and on the face of the tile. Indoor-outdoor tile, which Miami uses from the slider to the patio, holds grit. We rinse and extract rather than pushing dirty water into the next room. Porcelain and ceramic can take a stronger cleaner than natural stone. The first question is which one you have.'],
                    ['p', 'Grout can be cleaned and still look stained if the color is gone from the cement itself. A color seal is a different step, and it only belongs on grout that is clean and dry. We will not paint over dirty grout and call it clean. Cracked tile and loose grout are repairs. Point them out so a machine does not make them worse.'],
                    ['ul', [
                        'Identify porcelain, ceramic, or stone before any chemical',
                        'Say whether the floor is inside, on a patio, or both',
                        'Plan for the floor to be walked on carefully while it dries',
                        'Sealing is scheduled only after the grout is actually clean',
                    ]],
                ],
            ],
            [
                'id' => 'marble-terrazzo',
                'h2' => 'Marble & terrazzo polishing',
                'blocks' => [
                    ['p', 'Marble and terrazzo polishing is a measured process. Both are common in Coral Gables houses, older Miami buildings, and condo lobbies. Acid — including vinegar, many "grout boosters," and some bathroom chemicals — etches them. Etch marks look like dull spots. They are not dirt, and a mop will not fix them. Honing and polishing can improve the surface when the stone is sound.'],
                    ['p', 'Terrazzo with a failing coating needs a different plan than terrazzo that only needs a clean and a polish. We look before we grind. Aggressive polishing on a thin or already damaged floor can make a bigger repair. Lobbies that must stay open may need the work phased overnight. Send the hours the floor can be wet and the hours it must be walkable.'],
                    ['note', 'If a housekeeper has been using vinegar on the marble, stop that before the restoration visit. Otherwise the etch returns immediately.'],
                ],
            ],
            [
                'id' => 'hardwood-floors',
                'h2' => 'Hardwood floors',
                'blocks' => [
                    ['p', 'Hardwood floors in Miami live in air-conditioning, which helps, and they still see humidity when doors stay open. Cleaning is a barely damp method with a product made for the finish. Standing water cups the boards. Steam is a bad idea on most site-finished floors. We will not steam a hardwood floor to make it seem more thorough.'],
                    ['p', 'Screen-and-recoat or a full sand are refinishing, not cleaning. If the finish is worn through to bare wood in the traffic lane, a cleaner cannot put the finish back. We will say that. Area rugs that sit on hardwood should be lifted so the floor underneath is not a different color from trapped grit. The rug itself, if it needs washing, goes to the fiber page.'],
                ],
            ],
            [
                'id' => 'stone-limits',
                'h2' => 'What stone cannot take',
                'blocks' => [
                    ['p', 'Stone cannot take acid, and it cannot take a pad meant for porcelain. Marble, limestone, travertine, and many terrazzo matrices dull or etch. Sealed stone still etches if the product is wrong. The safe default is a neutral cleaner and a confirmation of the surface. When we are unsure, we test a closet and we wait.'],
                    ['ul', [
                        'No vinegar on marble, limestone, or terrazzo',
                        'No abrasive powder on a polished finish',
                        'No steam on hardwood',
                        'No grout colorant over soiled lines',
                    ]],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Do you clean tile and grout in Miami Beach homes?',
                'a' => 'Yes. Patio tile and indoor tile are both in scope when the material is identified. Salt and sand mean a rinse matters as much as the chemical.',
            ],
            [
                'q' => 'Can you polish marble without damaging it?',
                'a' => 'Polishing can improve sound marble and terrazzo. It is not a cure for cracks, stains that have penetrated, or etch that has gone deep. We look first and describe the limit before any machine starts.',
            ],
            [
                'q' => 'Do you clean carpets on this visit?',
                'a' => [
                    'No. Carpet and rugs are ',
                    $link('/carpet-upholstery-cleaning-miami/', 'carpet and upholstery cleaning in Miami'),
                    '. The methods do not belong in one bucket of water.',
                ],
            ],
            [
                'q' => 'How long is the floor out of service?',
                'a' => 'A clean may be walkable in shoes within a short time. Polishing and sealing need a longer dry. We will give you that window before the day so a lobby or a kitchen is not surprised.',
            ],
            [
                'q' => 'Is a regular mopping the same service?',
                'a' => 'No. A maintenance mop can live inside a house or office visit. This page is the trade visit: grout, stone, or a hardwood clean that goes beyond a weekly mop.',
            ],
        ],
    ],
];
