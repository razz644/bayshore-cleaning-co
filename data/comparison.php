<?php
declare(strict_types=1);

/**
 * Standard vs deep vs move-in/move-out.
 * Values: yes, no, partial. The label is the visible text.
 */
return [
    'columns' => [
        'standard' => 'Standard',
        'deep' => 'Deep',
        'move' => 'Move-in / move-out',
    ],
    'rows' => [
        ['task' => 'Kitchen counters, sink, and stovetop', 'standard' => ['yes', 'Included'], 'deep' => ['yes', 'Included'], 'move' => ['yes', 'Included']],
        ['task' => 'Exterior of the refrigerator and dishwasher', 'standard' => ['yes', 'Included'], 'deep' => ['yes', 'Included'], 'move' => ['yes', 'Included']],
        ['task' => 'Inside the oven', 'standard' => ['no', 'Not included'], 'deep' => ['yes', 'Included'], 'move' => ['yes', 'Included']],
        ['task' => 'Inside the refrigerator', 'standard' => ['no', 'Not included'], 'deep' => ['yes', 'Included'], 'move' => ['yes', 'Included if empty']],
        ['task' => 'Inside cabinets and drawers', 'standard' => ['no', 'Not included'], 'deep' => ['partial', 'Add-on if full'], 'move' => ['yes', 'Included if empty']],
        ['task' => 'Bathrooms: toilet, tub, shower, sink', 'standard' => ['yes', 'Sanitized'], 'deep' => ['yes', 'Descaled'], 'move' => ['yes', 'Descaled']],
        ['task' => 'Dusting of occupied rooms', 'standard' => ['yes', 'Included'], 'deep' => ['yes', 'Included'], 'move' => ['partial', 'If furniture remains']],
        ['task' => 'Floors vacuumed and hard floors mopped', 'standard' => ['yes', 'Included'], 'deep' => ['yes', 'Edges included'], 'move' => ['yes', 'Edges included']],
        ['task' => 'Baseboards', 'standard' => ['partial', 'Spot only'], 'deep' => ['yes', 'Washed'], 'move' => ['yes', 'Washed']],
        ['task' => 'Interior glass, sills, and tracks', 'standard' => ['no', 'Not included'], 'deep' => ['yes', 'Sills and tracks'], 'move' => ['yes', 'Sills and tracks']],
        ['task' => 'Switches, handles, and door frames', 'standard' => ['yes', 'Wiped'], 'deep' => ['yes', 'Detailed'], 'move' => ['yes', 'Detailed']],
        ['task' => 'Wall marks', 'standard' => ['partial', 'Spot only'], 'deep' => ['yes', 'Washable marks'], 'move' => ['yes', 'Washable marks']],
        ['task' => 'Blinds', 'standard' => ['partial', 'Light dust'], 'deep' => ['yes', 'Detailed'], 'move' => ['yes', 'Detailed']],
        ['task' => 'Garage or storage room', 'standard' => ['no', 'Not included'], 'deep' => ['partial', 'On request'], 'move' => ['partial', 'Swept if empty']],
    ],
];
