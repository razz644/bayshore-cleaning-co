<?php
declare(strict_types=1);

$brand = brand();
$link = static function (string $href, string $text): array {
    return ['href' => $href, 'text' => $text];
};

return [
    '/move-in-move-out-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Move Out & Move In Cleaning Miami',
        'meta' => 'Move-out cleaning in Miami for empty homes, deposits, and new-key move-ins. See the handoff checklist, a sample range, and book a dated visit.',
        'h1' => 'Move-In & Move-Out Cleaning in Miami',
        'crumb' => 'Move-In & Move-Out',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'Move-in and move-out cleaning',
        'show_comparison' => true,
        'comparison_active' => 'move',
        'related' => ['deep-cleaning-miami', 'apartment-condo-cleaning-miami'],
        'intro' => [
            ['p', 'Move-out cleaning in Miami is the empty-home handoff: a place with the furniture gone, a walkthrough on the calendar, and a landlord, buyer, or property manager who will look in the oven. ' . $brand . ' books it across Miami-Dade for houses and for apartments when the unit itself is empty.'],
            ['p', 'Move-in cleaning is the same kind of visit from the other side of the keys. You want the home washed before your boxes land, not a maintenance clean of rooms you already live in. The date matters more than a flexible window, so send the possession day when you ask.'],
        ],
        'sections' => [
            [
                'id' => 'move-in-cleaning',
                'h2' => 'Move in cleaning (new home)',
                'blocks' => [
                    ['p', 'Move-in cleaning happens before you unpack. Cabinets, closets, drawers, and the refrigerator should be empty, which is what makes the inside of them possible. We wash the shelves, wipe the rods, clean the bathrooms in detail, and mop so the first night is not spent on someone else’s dust.'],
                    ['p', 'Builders’ dust, paint flecks, and stickers on new windows are a different job. If the home was just renovated or just built, say so. That dust is fine and it travels. It belongs on the construction page, not squeezed into a move-in hour. If you are simply taking over a lived-in house, this list is the right one.'],
                    ['ul', [
                        'Inside empty cabinets, closets, and drawers',
                        'Inside the refrigerator and the oven if they are empty and cool',
                        'Bathrooms descaled, including the tracks',
                        'Floors, baseboards, switches, and door frames',
                        'Sills and interior glass you can reach from the floor',
                    ]],
                ],
            ],
            [
                'id' => 'move-out-deposit-checklist',
                'h2' => 'Move out cleaning & deposit checklist',
                'blocks' => [
                    ['p', 'Move-out cleaning is what a deposit walkthrough usually inspects. Managers open the oven, look under the sink, run a hand along the baseboard, and check the bathroom curb. The list below is written for that inspection. It is not a promise that every landlord will return every dollar. Pre-existing damage, nail holes, and faded paint are not cleaning.'],
                    ['p', 'Photograph the empty rooms after the visit if you want a record. We do not negotiate your deposit. We clean to the written list and we come back if an item on that list was missed and you tell us the same day.'],
                    ['checks', [
                        'Kitchen' => ['Oven interior', 'Refrigerator interior', 'Sink and disposal splash', 'Inside empty cabinets', 'Floor and toe-kick'],
                        'Bathrooms' => ['Toilet, tub, and shower glass', 'Cabinet shelves', 'Exhaust fan cover if it lifts off safely', 'Floor and baseboard'],
                        'Every room' => ['Closet shelves and rods', 'Switches and handles', 'Window sills', 'Floors after the rooms are empty'],
                    ]],
                ],
            ],
            [
                'id' => 'apartment-move-out',
                'h2' => 'Apartment move out',
                'blocks' => [
                    ['p', 'Apartment move-out uses the same empty-unit list, plus the building. Miami towers want a service elevator reservation, a time limit, and sometimes a certificate on file before a crew can come upstairs. Send the association name, the unit number, and the move-out slot the desk already gave you.'],
                    ['p', 'We clean the unit, not the hallway, the trash chute, or the parking garage. If the lease also expects the balcony floor swept, say so and it can be added. Balcony glass and storefront glass are not assumed. A furnished apartment that is still a home, with residents in it next week, is not a move-out. That is an occupied-unit visit.'],
                    ['note', 'Landlords and realtors: send the access code and the walkthrough time together. A crew standing in a lobby cannot start the oven.'],
                ],
            ],
            [
                'id' => 'realtors',
                'h2' => 'What landlords and realtors usually check',
                'blocks' => [
                    ['p', 'The pattern is consistent even when the lease is not: appliances, bathrooms, empty storage, and floors. Carpets with stains may still need a separate fiber clean after the unit is empty. Chipped tile and torn screens are maintenance, and we will not describe them as dirt.'],
                    ['ul', [
                        'Share the lease’s cleaning paragraph if it names appliances or balconies',
                        'Have utilities on so the lights and the water work',
                        'Remove trash and furniture before the appointment',
                        'Leave parking instructions for a crew vehicle',
                    ]],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Should the home be empty?',
                'a' => 'Yes for the full list. If sofas and a packed closet remain, we clean around them and the inside of those closets waits. A partly furnished handoff is a smaller scope and a different sample range in the estimator.',
            ],
            [
                'q' => 'Do you guarantee my deposit back?',
                'a' => 'No. We guarantee the written checklist. Deductions for damage, paint, and wear are between you and the landlord.',
            ],
            [
                'q' => 'Can you clean on the same day I hand over the keys?',
                'a' => 'Often, if the unit is empty early enough and the building allows the elevator. Send the deadline when you request the visit. We confirm a start time rather than imply we can appear at the last minute without a slot.',
            ],
            [
                'q' => 'Is this the same as a deep clean of a home I live in?',
                'a' => [
                    'No. An occupied reset is ',
                    $link('/deep-cleaning-miami/', 'deep cleaning in Miami'),
                    '. This page is the empty-home handoff, including closets and cabinets because they are empty.',
                ],
            ],
            [
                'q' => 'Do you haul away leftover furniture?',
                'a' => 'No. Junk removal, painting, and repairs are other trades. Bagged trash you have already gathered can go to the cans or the chute the building allows.',
            ],
        ],
    ],

    '/carpet-upholstery-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Carpet & Upholstery Cleaning Miami',
        'meta' => 'Carpet cleaning in Miami for wall-to-wall, rugs, and upholstery. See how extraction works in humid rooms, sample ranges, and how to request a visit.',
        'h1' => 'Carpet & Upholstery Cleaning in Miami',
        'crumb' => 'Carpet & Upholstery',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'Carpet and upholstery cleaning',
        'related' => ['house-cleaning-miami', 'floor-cleaning-miami'],
        'intro' => [
            ['p', 'Carpet cleaning in Miami has to account for humidity. Fibers dry slowly when the air is wet, and a room that never fully dries will smell musty no matter how clean the water was. ' . $brand . ' uses hot-water extraction, plans airflow, and tells you what an old stain can and cannot do.'],
            ['p', 'This page is fiber: wall-to-wall carpet, area rugs, and upholstered furniture. Tile, grout, marble, terrazzo, and hardwood are a different trade. A whole-home dusting is a different trade again. If you only need the sofa, say so. You do not have to book the carpet to get the couch.'],
        ],
        'sections' => [
            [
                'id' => 'how-extraction-works',
                'h2' => 'How fiber cleaning works in a humid city',
                'blocks' => [
                    ['p', 'Hot-water extraction flushes soil out of the pile instead of driving it deeper with a dry pass. The technician pre-treats traffic lanes, extracts, and leaves the pile as dry as the machine allows. In Miami that last step includes air moving across the room: the air-conditioning on, fans if you have them, and furniture tabs so wood legs are not sitting in damp fiber.'],
                    ['p', 'Drying often takes the rest of the day, longer in a closed condo with weak airflow. Walk on the carpet in socks if you must cross it. Do not put rugs back down until the wall-to-wall is dry. Pet urine that has sat in the pad may need a second visit or a pad replacement. We will not promise a one-time miracle on a stain that has been there for years.'],
                ],
            ],
            [
                'id' => 'rug-cleaning',
                'h2' => 'Rug cleaning',
                'blocks' => [
                    ['p', 'Rug cleaning on this page is on-location for most synthetic and wool rugs that can be cleaned in place. We move light furniture off the rug, test a corner for colorfastness, and extract. Fringe is cleaned by hand rather than chewed by a machine.'],
                    ['p', 'Silk, antique, and unstable dyes are a specialist conversation. If a rug is valuable, say so before the appointment. We would rather decline a piece than guess. Viscose and "bamboo silk" can brown when overwet, so those fibers get a conservative method or a referral. Outdoor polypropylene rugs can be cleaned, and they still need to dry before they go back on a damp patio.'],
                    ['ul', [
                        'Measure the rug or send a photo with a doorway for scale',
                        'Note wool, synthetic, or unknown fiber',
                        'Point out red wine, ink, or pet marks before we start',
                        'Plan a dry place to put the rug if it must come off the floor',
                    ]],
                ],
            ],
            [
                'id' => 'upholstery-couch-sofa',
                'h2' => 'Upholstery, couch & sofa cleaning',
                'blocks' => [
                    ['p', 'Upholstery, couch, and sofa cleaning is the fabric on the frame: seats, arms, backs, and the skirt if it is soil-holding. People search for the living room and mean the sofa. That work lives here, not as a separate room page. We identify the fiber when the tag is still on the frame and test a hidden spot. Cotton and linen spot differently from polyester.'],
                    ['p', 'Cushions that unzip can have the cover cleaned with care. We do not guarantee a cover will fit the same after it gets wet, and we do not machine-wash a cover unless you have already been doing that safely. Leather is conditioned and cleaned as leather, not soaked like cloth. A split seam or a cracked hide is wear, not soil.'],
                    ['ul', [
                        'Sofas, sectionals, and armchairs',
                        'Dining chairs with upholstered seats',
                        'Ottomans and headboards in fabric',
                        'Not: hardwood frames, tile, or mattresses soaked through',
                    ]],
                ],
            ],
            [
                'id' => 'commercial-carpet',
                'h2' => 'Commercial carpet',
                'blocks' => [
                    ['p', 'Commercial carpet is the same fiber work in an office, a showroom, or a lobby. It is usually scheduled after hours so the suite can dry before staff sit down. Entry mats, the path from the door, and the conference room take the traffic. Chair mats should be lifted if you want the carpet under them cleaned.'],
                    ['p', 'A janitorial contract that vacuums nightly is not this visit. Extraction is periodic. If you also want desks and restrooms on a weekly plan, that scope is written separately so the carpet appointment is not asked to dust the suite. Tell us the floor count, the elevator rules, and whether the water supply is in a janitor closet we are allowed to use.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'How long until I can walk on the carpet?',
                'a' => 'You can cross it carefully after the technician leaves. It should be dry to the touch before you put furniture pads away or lay a rug back down. Humidity stretches that window. Keep the air moving.',
            ],
            [
                'q' => 'Can you remove every pet stain?',
                'a' => 'Fresh soil often lifts. Old urine in the pad can return as a wick when the fiber gets wet. We will tell you if a second visit or a pad repair is the honest next step.',
            ],
            [
                'q' => 'Do you clean tile and grout too?',
                'a' => [
                    'Not on this page. Hard floors, including grout and stone, are ',
                    $link('/floor-cleaning-miami/', 'floor cleaning in Miami'),
                    '. Booking them together is fine. They are still two scopes.',
                ],
            ],
            [
                'q' => 'Is the sofa priced with the carpet?',
                'a' => 'The estimator has a level for carpet alone and a level that adds upholstery. A single chair is not the same as a sectional. Describe the pieces and we confirm the written price.',
            ],
            [
                'q' => 'Do you use a lot of detergent?',
                'a' => 'Only what the fiber needs. Residue that is left behind attracts soil again, and in a humid room it can stay tacky. Extraction is there to remove the chemistry, not to perfume the house.',
            ],
        ],
    ],

    '/airbnb-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Airbnb Cleaning Service Miami',
        'meta' => 'Airbnb cleaning service in Miami for turnovers, linen, and restocks in Miami Beach and Brickell. See the guest-ready list and request a host schedule.',
        'h1' => 'Airbnb & Vacation Rental Cleaning in Miami',
        'crumb' => 'Airbnb & Vacation Rentals',
        'eyebrow' => 'Residential cleaning',
        'service_type' => 'Vacation rental cleaning',
        'related' => ['apartment-condo-cleaning-miami', 'house-cleaning-miami'],
        'intro' => [
            ['p', 'An Airbnb cleaning service in Miami is a turnover: the guest leaves, the unit is reset, and the next guest should walk into a home that looks photographed. ' . $brand . ' builds that around checkout time, not around a vague afternoon. Hosts in Miami Beach and Brickell are the core of this page because the calendars there are tight and the buildings have rules.'],
            ['p', 'This is not a weekly clean for a resident who lives in the condo, and it is not a lease-end handoff. If nobody is checking in with a suitcase, you are on the wrong page. A host who owns one unit still belongs here. A whole building’s lobby does not.'],
        ],
        'sections' => [
            [
                'id' => 'turnover-cleaning',
                'h2' => 'Turnover cleaning',
                'blocks' => [
                    ['p', 'Turnover cleaning starts when the checkout clock starts. Send the calendar, the lockbox or smart-lock note, and the building’s service-elevator window. The crew works a fixed list: kitchen, bathrooms, floors, trash, and the surfaces a guest touches. Linens are stripped. Dishes are run or washed if the sink is a normal load, not a banquet.'],
                    ['p', 'A turnover is not a renovation clean and it is not the moment to descale a year of shower film unless that reset is booked between guests on a gap day. Tell us about early check-ins. If the next arrival is three hours after checkout, the list has to fit that clock, or the check-in has to move. We will say which one is realistic.'],
                    ['checks', [
                        'Guest-ready list' => [
                            'Kitchen counters, sink, and appliance exteriors',
                            'Bathrooms reset, including hair and product smears',
                            'Floors vacuumed and hard floors mopped',
                            'Trash and recycling taken to the building’s point',
                            'Beds made once fresh linen is on site',
                            'Remote, light, and thermostat back to the host’s default',
                        ],
                    ]],
                ],
            ],
            [
                'id' => 'linen-restocking',
                'h2' => 'Linen & restocking',
                'blocks' => [
                    ['p', 'Linen and restocking are optional parts of the turnover, and they should be explicit. Some hosts leave a locked closet of sheets and towels. Some use a laundry service that delivers to the unit. We make the beds with the linen you provide. We do not promise hotel laundry if there is nowhere to wash and dry a king set before the next check-in.'],
                    ['p', 'Restocking means the items you listed: paper goods, soap, coffee, a welcome card. We do not shop unless that errand is written into the visit and the supplies are already paid for. A photo of the closet, labeled, saves a five-minute guess on every turnover. If a coffee pod count is short, the note will say so instead of silently skipping it.'],
                    ['ul', [
                        'Two sets of linen on site is the practical minimum',
                        'Name the brand of soap if guests expect the listing photo',
                        'Keep a small bin for stained linens so they are not remade onto a bed',
                        'Say whether the washer in the unit may be used',
                    ]],
                ],
            ],
            [
                'id' => 'miami-beach-brickell-rentals',
                'h2' => 'Miami Beach & Brickell rentals',
                'blocks' => [
                    ['p', 'Miami Beach rentals deal with sand in the entry and salt on the tracks. The turnover includes a vacuum of that entry before the mop, and a wipe of the sill. It does not include hauling beach chairs down to the sand or cleaning the pool deck. Brickell rentals deal with the desk: a name on the visitor list, a freight elevator that is booked by someone else at 11 a.m., and a loading rule about bags of linen.'],
                    ['p', 'Send the house rules that affect cleaning. If the association forbids washing balcony floors, we will not wash them. If quiet hours block a vacuum before 10 a.m. and your checkout is 10 a.m., the schedule has to be honest. Hosts with several units can keep one checklist and one supply photo so a new cleaner is not inventing the listing.'],
                ],
            ],
            [
                'id' => 'photo-notes',
                'h2' => 'Photo notes after a turnover',
                'blocks' => [
                    ['p', 'A short photo note is useful when you are not in town: the made bed, the bathroom, the kitchen, and anything a guest damaged. Photos are for you. They are not posted, and they are not a substitute for your own inspection if a high-value claim is coming.'],
                    ['p', 'Report broken glass, a missing remote, or a stain that extraction will not fix in the same note. We do not file guest claims for you. We do leave the unit safe: no cleaner left in a wine glass, no trash by the door if the chute was available.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'What does an Airbnb cleaning service in Miami include?',
                'a' => 'A turnover of the unit on your checklist: kitchen, baths, floors, trash, and beds when linen is there. Restocking and laundry are included only when they are written into the visit.',
            ],
            [
                'q' => 'Can you handle back-to-back guests?',
                'a' => 'Yes, when checkout, the elevator, and the list fit the hours before check-in. Send the gap. If it is too short, we will tell you before the day instead of leaving a half-reset unit.',
            ],
            [
                'q' => 'Do you clean condos people live in full time?',
                'a' => [
                    'That is ',
                    $link('/apartment-condo-cleaning-miami/', 'apartment and condo cleaning in Miami'),
                    '. This page is for stays that turn over between guests.',
                ],
            ],
            [
                'q' => 'How should I price this as a host?',
                'a' => 'Use the sample turnover range as a planning number, then confirm in writing. Linen service, early check-ins, and a heavy reset between busy weeks change it. Your cleaning fee to the guest is your decision.',
            ],
            [
                'q' => 'Will you restage decor?',
                'a' => 'We put the host’s items back where the photo shows them when that layout is documented. We do not buy pillows or redesign the listing.',
            ],
        ],
    ],
];
