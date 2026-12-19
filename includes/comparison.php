<?php
declare(strict_types=1);

function render_comparison(string $active = 'standard'): void
{
    $table = Site::$comparison;
    $columns = $table['columns'] ?? [];
    if (!isset($columns[$active])) {
        $active = 'standard';
    }
    echo '<section class="block compare-block" id="compare-levels">';
    echo '<div class="section-head"><p class="kicker">Side by side</p><h2>Standard vs. Deep vs. Move-Out</h2>';
    echo '<p>Compare three residential visit levels on one clear checklist. Carpet, glass, stone, and workplace visits use dedicated scopes.</p></div>';
    echo '<div class="compare" data-compare data-active="' . e($active) . '">';
    echo '<div class="compare-tabs" role="tablist" aria-label="Cleaning levels">';
    foreach ($columns as $id => $label) {
        $selected = $id === $active ? 'true' : 'false';
        echo '<button type="button" class="compare-tab" role="tab" data-col="' . e($id) . '" aria-selected="' . $selected . '">' . e($label) . '</button>';
    }
    echo '</div>';
    echo '<div class="table-wrap"><table class="compare-table"><caption class="sr-only">Standard, deep, and move-in/move-out checklist</caption><thead><tr><th scope="col">Task</th>';
    foreach ($columns as $id => $label) {
        echo '<th scope="col" data-col="' . e($id) . '">' . e($label) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($table['rows'] as $row) {
        echo '<tr><th scope="row">' . e((string) $row['task']) . '</th>';
        foreach ($columns as $id => $label) {
            $cell = $row[$id] ?? ['no', 'Not included'];
            $state = (string) ($cell[0] ?? 'no');
            $text = (string) ($cell[1] ?? '');
            echo '<td data-col="' . e($id) . '" data-state="' . e($state) . '"><span class="mark mark-' . e($state) . '">' . e($text) . '</span></td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div></div></section>';
}

