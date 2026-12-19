<?php
declare(strict_types=1);

$brand = brand();
$link = static function (string $href, string $text): array {
    return ['href' => $href, 'text' => $text];
};

return [
    '/commercial-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Commercial Cleaning Services Miami',
        'meta' => 'Commercial cleaning services in Miami for workplaces that need a written scope. Janitorial rhythms, sanitizing, events, and the industries we schedule.',
        'h1' => 'Commercial Cleaning Services in Miami',
        'crumb' => 'Commercial Cleaning',
        'eyebrow' => 'Commercial cleaning',
        'service_type' => 'Commercial cleaning',
        'related' => [],
        'intro' => [
            ['p', 'Commercial cleaning services in Miami cover workplaces that need a repeatable scope: lobbies, restrooms, break rooms, floors, and the touch points a workday actually uses. ' . $brand . ' writes that scope before a crew is put on a weekly or nightly rhythm across Miami-Dade.'],
            ['p', 'This page is the business hub. A specific workplace — a suite of desks, a dining room, a clinic, or a job site — has its own page so the words stay accurate. Glass and hard floors are shared services. If you only know that "the office needs cleaning," start here and we will point you to the tighter scope.'],
        ],
        'sections' => [
            [
                'id' => 'janitorial-services',
                'h2' => 'Janitorial services',
                'blocks' => [
                    ['p', 'Janitorial services are the recurring version of this work: a crew that knows the closet, the alarm, and which restroom runs out of towels first. The visit is a checklist, not a vibe. Nightly, weekly, or a few times a week are all valid. The right cadence is the one that matches soil, not the one that sounds impressive.'],
                    ['p', 'A janitorial plan names the zones. Restrooms and break rooms usually need more frequency than a private office with the door shut. Lobbies that open to a Miami sidewalk need the entry mats actually cleaned, not just straightened. Consumables — soap, paper, liners — are included only if you want us buying them and the cost is in the scope.'],
                    ['ul', [
                        'Restrooms stocked and sanitized on the agreed cadence',
                        'Break rooms: counters, sinks, and appliance exteriors',
                        'Trash and recycling to the building’s point',
                        'Hard floors dust-mopped and damp-mopped',
                        'Glass at the entry, spot-cleaned, unless a full window visit is booked',
                    ]],
                ],
            ],
            [
                'id' => 'disinfecting-sanitizing',
                'h2' => 'Disinfecting & sanitizing',
                'blocks' => [
                    ['p', 'Disinfecting and sanitizing, on a commercial visit, means the touch points you listed: handles, rails, switches, shared tables, and restroom fixtures. The product has to sit for the time on its label or it is just a wipe. We use products suited to the surface. We do not fog a suite and call the day done.'],
                    ['p', 'This is a layer on a janitorial plan, or a requested reset after a bug went through the office. It is not a clinical protocol. Clinics and dental offices have a separate page because their rooms, waste rules, and hours are different. If your workplace is an ordinary office that wants smarter touch-point work, keep it here and write the points down.'],
                ],
            ],
            [
                'id' => 'event-venue-cleanup',
                'h2' => 'Event & venue cleanup',
                'blocks' => [
                    ['p', 'Event and venue cleanup is the reset after a gathering in a workplace or a hired room: floors, restrooms, horizontal surfaces, and trash. It is scheduled around the load-out. If vendors are still striking tables, we start when there is a floor to clean. We do not pack rentals or haul a stage.'],
                    ['p', 'A party inside someone’s house is not this section. That is a residential visit the next day, on the house page, and only for household mess. A buyout of a restaurant or a corporate lobby belongs here. Tell us the headcount, the end time, and whether food service left a pantry that needs a real wipe rather than a glance.'],
                ],
            ],
            [
                'id' => 'industries-we-serve',
                'h2' => 'Industries we serve',
                'blocks' => [
                    ['p', 'The industries below are the ones with their own scopes. Naming them here is how you leave this hub for the right checklist. A generic "we clean everything" paragraph would only make the pages compete with each other.'],
                    ['ul', [
                        [
                            $link('/office-cleaning-miami/', 'Office cleaning in Miami'),
                            ' for suites, small floors, and nightly or weekly desk plans.',
                        ],
                        [
                            $link('/restaurant-cleaning-miami/', 'Restaurant cleaning services in Miami'),
                            ' for kitchens, dining rooms, and restrooms after service.',
                        ],
                        [
                            $link('/medical-office-cleaning-miami/', 'Medical office cleaning in Miami'),
                            ' for clinics and dental offices with an after-hours scope.',
                        ],
                        [
                            $link('/post-construction-cleaning-miami/', 'Post construction cleaning in Miami'),
                            ' for dust after a build or a renovation.',
                        ],
                        [
                            $link('/carpet-upholstery-cleaning-miami/#commercial-carpet', 'Commercial carpet cleaning'),
                            ' when the fiber needs extraction, not just a vacuum.',
                        ],
                        [
                            $link('/window-cleaning-miami/', 'Window cleaning'),
                            ' and ',
                            $link('/floor-cleaning-miami/', 'floor cleaning'),
                            ' when glass or stone is the actual job.',
                        ],
                    ]],
                ],
            ],
            [
                'id' => 'how-scope-is-written',
                'h2' => 'How a commercial scope is written',
                'blocks' => [
                    ['p', 'Square footage is a start and a poor finish. Two thousand square feet of private offices is not two thousand square feet of restroom and pantry. The scope lists zones, frequency, consumables, keys, alarms, and what is excluded. Exclusions are a kindness. They stop a crew from being judged against a task nobody priced.'],
                    ['p', 'Walkthroughs can be in person or by video if the site is occupied and a visit would disrupt the day. The written price follows that look. Sample ranges on this site are planning numbers until then, especially when a nightly visit is really three restrooms and a lobby rather than the whole floor.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'Do you offer janitorial services in Miami on a contract?',
                'a' => 'Yes, as a written rhythm: nightly, weekly, or a custom cadence. The document lists zones and exclusions. You can stop with the notice in the terms. We would rather keep the scope clear than hide it in a long agreement.',
            ],
            [
                'q' => 'Can one crew clean our office, the glass, and the tile?',
                'a' => 'They can be scheduled together and they are still separate scopes. Glass detail and stone care have their own methods and their own pages. Putting them in one sentence does not make them one price.',
            ],
            [
                'q' => 'Do you bring supplies?',
                'a' => 'The cleaning chemistry, yes. Paper, soap, and liners are included only when the scope says we are stocking them. Many buildings already have a closet we should use.',
            ],
            [
                'q' => 'What if we need a crew after an event this week?',
                'a' => 'Send the end time, the address, and the zones. If a team is free, we confirm a window. If not, we say so. Event cleanup is not a promise of an instant dispatch.',
            ],
            [
                'q' => 'Which page should a small suite use?',
                'a' => [
                    'If the space is desks, a pantry, and a restroom, start with ',
                    $link('/office-cleaning-miami/', 'office cleaning in Miami'),
                    '. Use this hub when the site is larger, mixed-use, or you are comparing industries.',
                ],
            ],
        ],
    ],

    '/office-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Office Cleaning Miami | Nightly',
        'meta' => 'Office cleaning in Miami for small suites and larger floors, on nightly or weekly plans. See the checklist, sample ranges, and request a written scope.',
        'h1' => 'Office Cleaning in Miami',
        'crumb' => 'Office Cleaning',
        'eyebrow' => 'Commercial cleaning',
        'service_type' => 'Office cleaning',
        'related' => ['commercial-cleaning-miami', 'window-cleaning-miami'],
        'intro' => [
            ['p', 'Office cleaning in Miami is the care of a workplace made of desks, a pantry, restrooms, and the floor between them. ' . $brand . ' sets it on a nightly or weekly plan for suites in Brickell, Doral, downtown, and the smaller offices tucked into neighborhood buildings.'],
            ['p', 'The language on this page stays with the office. A full building program with many zones is a broader commercial scope, and a clinic is not an office with extra wipes. If you are a five-person suite or a floor of workstations, you are in the right place.'],
        ],
        'sections' => [
            [
                'id' => 'small-office-cleaning',
                'h2' => 'Small office cleaning',
                'blocks' => [
                    ['p', 'Small office cleaning is a suite that a small crew can finish in a single visit: reception, a handful of rooms, one pantry, one or two restrooms. The work is visible because everyone sees the kitchen. Counters, the sink, the microwave door, and the table matter as much as the conference-room glass.'],
                    ['p', 'We do not shuffle papers, read screens, or "organize" a desk. Monitors are wiped only when they are off and you have asked. Personal items stay put. If a desk is a landslide of documents, we clean the exposed edges and leave the pile. Tell us if a particular office is private and should be skipped.'],
                ],
            ],
            [
                'id' => 'nightly-weekly-plans',
                'h2' => 'Nightly / weekly plans',
                'blocks' => [
                    ['p', 'Nightly plans fit offices that are used hard: a client-facing reception, restrooms that turn over all day, and a pantry that is a second kitchen. The crew comes after the last person who needs quiet, or early before the first meeting, depending on the building. Weekly plans fit smaller teams who wipe their own mugs and mainly need a reliable reset once a week.'],
                    ['p', 'A mixed plan is normal. Restrooms and the pantry three times a week, workstations once. Write that down. A nightly price for a weekly need is how offices overpay, and a weekly visit for a busy restroom is how they look neglected. Larger facilities that need a full janitorial program, with many zones and consumables, can start from the commercial hub and come back to this checklist for the desk areas.'],
                    ['note', [
                        'For a multi-zone contract beyond a typical suite, see ',
                        $link('/commercial-cleaning-miami/#janitorial-services', 'janitorial services in Miami'),
                        '.',
                    ]],
                ],
            ],
            [
                'id' => 'office-cleaning-checklist',
                'h2' => 'Office cleaning checklist',
                'blocks' => [
                    ['checks', [
                        'Work areas' => ['Empty trash', 'Wipe cleared desks and tables', 'Dust sills and open shelves', 'Spot glass on interior rooms'],
                        'Pantry' => ['Counters and sink', 'Appliance exteriors', 'Table and chair tops', 'Floor'],
                        'Restrooms' => ['Fixtures sanitized', 'Mirrors and hardware', 'Restock only if it is in the scope', 'Floor'],
                        'Floors' => ['Vacuum carpeted paths', 'Dust-mop and damp-mop hard floors', 'Entry mat'],
                    ]],
                    ['p', 'Not on the standard office list: inside refrigerators full of staff lunches, shampooing carpet, exterior high-rise glass, and server rooms we are not cleared to enter. Add them as their own lines.'],
                ],
            ],
            [
                'id' => 'after-hours-access',
                'h2' => 'After-hours access',
                'blocks' => [
                    ['p', 'After-hours access is the unglamorous half of office cleaning. Alarms, fobs, a lockbox, and a contact who answers if the code fails. Test the path before the first night. A crew outside a Brickell garage at 8 p.m. cannot invent a credential.'],
                    ['p', 'Tell us about cleaning closets, water fill points, and where trash actually goes. Some towers require a specific chute and a specific bag. We follow the building, including any rule about scents in a shared HVAC floor.'],
                ],
            ],
        ],
        'faqs' => [
            [
                'q' => 'How much does office cleaning in Miami cost?',
                'a' => 'The sample range follows square footage and whether the visit is weekly, nightly, or a single reset. A restroom-heavy suite will not match a quiet floor of closed doors. Confirm the written price after a look at the real rooms.',
            ],
            [
                'q' => 'Do you clean Doral offices?',
                'a' => 'Yes. Doral’s business parks are a normal part of the Miami-Dade schedule. Send the suite number and the gate instructions with the request.',
            ],
            [
                'q' => 'Can the crew come during the day?',
                'a' => 'Yes, if the team can work around meetings. Many small offices prefer a midday visit. Nightly is a choice, not a requirement.',
            ],
            [
                'q' => 'Will you dust my computer?',
                'a' => 'Only the exterior, and only if it is off and you have asked. We do not move keyboards full of notes or unplug anything.',
            ],
            [
                'q' => 'Is carpet shampooing included every night?',
                'a' => 'No. Nightly care is vacuuming. Extraction is periodic and booked as carpet cleaning so the suite has time to dry.',
            ],
        ],
    ],

    '/post-construction-cleaning-miami/' => [
        'template' => 'service',
        'title' => 'Post Construction Cleaning Miami',
        'meta' => 'Post construction cleaning in Miami for rough, final, and touch-up phases. Renovations and new builds, homes or commercial sites, with a written scope.',
        'h1' => 'Post Construction Cleaning in Miami',
        'crumb' => 'Post Construction',
        'eyebrow' => 'Commercial cleaning',
        'service_type' => 'Post-construction cleaning',
        'related' => ['commercial-cleaning-miami', 'floor-cleaning-miami'],
        'intro' => [
            ['p', 'Post construction cleaning in Miami removes the dust a build leaves behind: fine drywall film, stickers on glass, debris in tracks, and the grit that keeps resettling if you wipe too soon. ' . $brand . ' schedules it in phases for contractors, owners, and property managers across Miami-Dade.'],
            ['p', 'The work follows the job site, not a household checklist. Paint flecks, adhesive, and construction dust are the point. A home someone already lives in, with ordinary kitchen buildup, is a different appointment. So is an empty apartment being handed back to a landlord with no construction involved.'],
        ],
        'sections' => [
            [
                'id' => 'phases',
                'h2' => 'The three phases: rough, final, and touch-up',
                'blocks' => [
                    ['p', 'A rough clean happens after the heavy trades and before the finishes that cannot live in debris. It removes bags of dust, sweeps, and gets surfaces ready for the next crew. It is not pretty, and it is not the clean you show a buyer.'],
                    ['p', 'A final clean is the detailed pass after finishes are in: fixtures, glass, cabinets, floors, and the film on everything horizontal. A touch-up is the short return after punch-list work kicks dust up again. Skipping the rough clean and hoping the final pass survives is how a white floor looks gray by noon. The estimator separates the three so the sample range matches the phase.'],
                ],
            ],
            [
                'id' => 'post-renovation-cleaning',
                'h2' => 'Post renovation cleaning',
                'blocks' => [
                    ['p', 'Post renovation cleaning is the occupied or just-finished remodel: a kitchen that was opened up, a bathroom that was retiled, a condo where one wing was under plastic. Dust will be in rooms that were "closed off." We plan to clean beyond the taped line, or the rest of the home keeps receiving a film.'],
                    ['p', 'Tell us what the contractor already hauled. We are not a dumpster service. Leftover tile, cabinets, and paint cans need to be gone, or the clock is spent moving them. Adhesive on a new window can be lifted with the right solvent on glass. The same solvent on the wrong stone is a scar. Point out new marble before anyone sprays.'],
                ],
            ],
            [
                'id' => 'new-construction-cleaning',
                'h2' => 'New construction cleaning',
                'blocks' => [
                    ['p', 'New construction cleaning is a fuller version of the same idea: an entire home or suite that has never been lived in, with stickers, dust in every drawer, and debris in the tracks. The final phase includes inside the cabinets because they are empty and coated. Fixtures are polished. Floors are cleaned for the surface they actually are, not for a generic "shiny."'],
                    ['p', 'Builders often want this the day before a punch walk. That only works if the trades are done making dust. If an electrician is still above a ceiling, we schedule the touch-up rather than pretend the first pass will hold. Utilities need to be on. We cannot detail a bathroom with no water and no light.'],
                ],
            ],
            [
                'id' => 'residential-vs-commercial',
                'h2' => 'Residential vs commercial projects',
                'blocks' => [
                    ['p', 'Residential projects are houses and condos where a family or a buyer will sleep. The standard is visual: tracks, inside cabinets, the shower they will use tomorrow. Commercial projects are offices, retail, and common areas where a certificate of occupancy or a tenant walk is the deadline. Both get phased cleans. The commercial site usually adds after-hours rules, a general contractor as the contact, and a larger debris path.'],
                    ['p', 'A condo renovation in Brickell is residential work with commercial access rules. Send both: the unit list and the tower’s certificate requirement. A warehouse office in Doral may be a small finished area inside a large shell. We price the finished area, not the untouched shell, unless you want the shell swept too.'],
                    ['ul', [
                        'Name the phase: rough, final, or touch-up',
                        'Say whether trades will still be on site',
                        'List stone, glass, and new fixtures that cannot take the wrong chemical',
                        'Confirm dumpster and debris are already handled',
                    ]],
                ],
            ],
        ],
        'process' => [
            ['title' => 'Send the phase', 'text' => 'Rough, final, or touch-up, plus photos or a walkthrough and the date the trades will actually stop making dust.'],
            ['title' => 'Confirm access', 'text' => 'Water, power, elevator rules, and who can open the door. A certificate goes to the GC or the association before the day.'],
            ['title' => 'Clean in order', 'text' => 'High to low, so dust falls onto a floor that has not been finished yet. Detail is last.'],
            ['title' => 'Walk it', 'text' => 'You or the GC checks the list. A touch-up is scheduled if later punch work recreates the film.'],
        ],
        'faqs' => [
            [
                'q' => 'What is included in post construction cleaning?',
                'a' => 'Dust removal from finished surfaces, detail of fixtures and glass, inside empty cabinets on a final clean, and floors matched to their material. Debris haul-off and dumpster service are not included.',
            ],
            [
                'q' => 'How many visits does a new build need?',
                'a' => 'Usually a rough clean, a final clean, and a touch-up if punch work continues. One visit can be enough only when the site is truly finished and already broom-clean.',
            ],
            [
                'q' => 'Can you clean while painters are still there?',
                'a' => 'We can do a rough pass. A final clean while paint is still drying, or while sanding continues, will not hold. We would rather move the appointment.',
            ],
            [
                'q' => 'Is this the clean before someone moves in?',
                'a' => 'If the dust is from construction, yes, this is the page. If the home is simply empty after a tenant and no one built anything, use the move-in and move-out page. The soils are different.',
            ],
            [
                'q' => 'Do you remove paint from floors?',
                'a' => 'Small flecks on the right surface, carefully. A spill that has bonded to stone or a finished floor may need the flooring trade. We will not grind a new floor to chase a drip.',
            ],
        ],
    ],
];
