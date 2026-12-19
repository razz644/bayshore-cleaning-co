<?php
declare(strict_types=1);

function render_hero_lead_form(?string $selected = 'house-cleaning-miami'): void
{
    $catalog = [];
    foreach (services() as $slug => $service) {
        if (price_entry($slug) !== null) {
            $catalog[$slug] = $service;
        }
    }
    if ($catalog === []) {
        return;
    }
    $selected = $selected && isset($catalog[$selected]) ? $selected : (string) array_key_first($catalog);
    if (old('service') !== '' && isset($catalog[old('service')])) {
        $selected = old('service');
    }
    $entry = price_entry($selected);
    if ($entry === null) {
        return;
    }
    $level = old('level') !== '' ? old('level') : $entry['default_level'];
    if (!isset($entry['levels'][$level])) {
        $level = $entry['default_level'];
    }
    $size = old('size') !== '' ? old('size') : $entry['default_size'];
    if (!isset($entry['sizes'][$size])) {
        $size = $entry['default_size'];
    }
    $initialRange = quote_range($selected, $size, $level);
    $errors = Site::$errors;
    $return = (string) (current_page()['path'] ?? '/');
    [$time, $sig] = form_time_pair();
    $propertyDefault = (string) (service($selected)['property_default'] ?? 'home');
    $property = old('property_type', $propertyDefault);
    $frequency = old('frequency', 'once');

    echo '<form class="hero-lead-card" id="quote" method="post" action="/submit-quote.php" data-hero-quote>';
    echo '<div class="hero-lead-top">';
    echo '<p class="hero-lead-kicker">FREE INSTANT ESTIMATE</p>';
    echo '<h2>Get Your Miami Cleaning Quote</h2>';
    echo '</div>';

    echo '<div class="hero-estimate-badge" data-hero-estimate aria-live="polite">';
    if ($initialRange !== null) {
        $labelWord = $initialRange['sample'] ? 'Sample Estimate' : 'Estimated Range';
        echo '<div class="hero-est-left">';
        echo '<span class="hero-est-kicker">' . e($labelWord) . '</span>';
        echo '<span class="hero-est-meta">' . e($initialRange['size_label'] . ' · ' . $initialRange['level_label']) . '</span>';
        echo '</div>';
        echo '<strong class="hero-est-price">' . e(format_range($initialRange['low'], $initialRange['high'])) . '</strong>';
    }
    echo '</div>';

    if ($errors !== []) {
        echo '<div class="form-errors" role="alert"><p>Please fix the following:</p><ul>';
        foreach ($errors as $error) {
            echo '<li>' . e((string) $error) . '</li>';
        }
        echo '</ul></div>';
    }

    echo '<div class="hero-form-grid">';
    echo '<div class="field"><label for="hq-service">Service</label><select id="hq-service" name="service" required data-hq-service>';
    foreach ($catalog as $slug => $service) {
        $propDef = (string) ($service['property_default'] ?? 'home');
        echo '<option value="' . e($slug) . '" data-prop="' . e($propDef) . '"' . ($slug === $selected ? ' selected' : '') . '>' . e((string) $service['name']) . '</option>';
    }
    echo '</select></div>';

    echo '<div class="field"><label for="hq-size">Property Size</label><select id="hq-size" name="size" required data-hq-size>';
    foreach ($entry['sizes'] as $id => $sizeRow) {
        echo '<option value="' . e((string) $id) . '"' . ($id === $size ? ' selected' : '') . '>' . e($sizeRow['label']) . '</option>';
    }
    echo '</select></div>';

    echo '<div class="field"><label for="hq-name">Full Name</label><input id="hq-name" name="name" type="text" placeholder="Your name" value="' . e(old('name')) . '" autocomplete="name" required></div>';
    echo '<div class="field"><label for="hq-phone">Phone</label><input id="hq-phone" name="phone" type="tel" placeholder="(305) 555-0199" value="' . e(old('phone')) . '" autocomplete="tel" required></div>';
    echo '<div class="field"><label for="hq-email">Email</label><input id="hq-email" name="email" type="email" placeholder="you@example.com" value="' . e(old('email')) . '" autocomplete="email" required></div>';
    echo '<div class="field"><label for="hq-zip">Miami ZIP Code</label><input id="hq-zip" name="zip" type="text" inputmode="numeric" placeholder="33131" value="' . e(old('zip')) . '" autocomplete="postal-code" required></div>';
    echo '</div>';

    echo '<label class="consent hero-consent"><input type="checkbox" name="consent" value="yes"' . (old('consent') === 'yes' ? ' checked' : '') . ' required> ';
    echo '<span>I agree to be contacted about my cleaning quote (<a href="' . e(url('/privacy-policy/')) . '">privacy policy</a>).</span></label>';

    echo '<button type="submit" class="btn btn-coral hero-submit-btn"><span>Get My Free Quote</span><span aria-hidden="true">→</span></button>';
    echo '<p class="hero-form-note">No obligation · Written scope before every visit</p>';

    echo '<input type="hidden" name="level" value="' . e($level) . '" data-hq-level>';
    echo '<input type="hidden" name="property_type" value="' . e($property) . '" data-hq-property>';
    echo '<input type="hidden" name="frequency" value="' . e($frequency) . '">';
    echo '<p class="hp" aria-hidden="true"><label>Leave this blank<input type="text" name="bs_leave_blank" tabindex="-1" autocomplete="off" value=""></label></p>';
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
    echo '<input type="hidden" name="form_time" value="' . e($time) . '">';
    echo '<input type="hidden" name="form_sig" value="' . e($sig) . '">';
    echo '<input type="hidden" name="return_to" value="' . e($return) . '">';
    echo '</form>';
}

function render_quote_widget(?string $selected = null): void
{
    $catalog = [];
    foreach (services() as $slug => $service) {
        if (price_entry($slug) !== null) {
            $catalog[$slug] = $service;
        }
    }
    if ($catalog === []) {
        return;
    }
    $selected = $selected && isset($catalog[$selected]) ? $selected : (string) array_key_first($catalog);
    $queryService = (string) ($_GET['service'] ?? '');
    if ($queryService !== '' && isset($catalog[$queryService]) && (current_page()['path'] ?? '') === '/contact/') {
        $selected = $queryService;
    }
    if (old('service') !== '' && isset($catalog[old('service')])) {
        $selected = old('service');
    }
    $entry = price_entry($selected);
    if ($entry === null) {
        return;
    }
    $level = old('level') !== '' ? old('level') : $entry['default_level'];
    if (!isset($entry['levels'][$level])) {
        $level = $entry['default_level'];
    }
    $size = old('size') !== '' ? old('size') : $entry['default_size'];
    if (!isset($entry['sizes'][$size])) {
        $size = $entry['default_size'];
    }
    $errors = Site::$errors;
    $open = $errors !== [];
    $preview = quote_range($selected, $size, $level);
    $return = (string) (current_page()['path'] ?? '/contact/');
    [$time, $sig] = form_time_pair();
    $propertyDefault = (string) (service($selected)['property_default'] ?? 'home');
    $property = old('property_type', $propertyDefault);
    $frequency = old('frequency', 'once');

    echo '<form class="quote" id="quote" method="post" action="/submit-quote.php" data-quote>';
    echo '<div class="quote-head"><p class="kicker">Instant estimate</p><h2>See a sample range first.</h2>';
    echo '<p>Choose the service and the size. The range shows before we ask for your name.</p></div>';

    if ($errors !== []) {
        echo '<div class="form-errors" role="alert"><p>Please fix the following:</p><ul>';
        foreach ($errors as $error) {
            echo '<li>' . e((string) $error) . '</li>';
        }
        echo '</ul></div>';
    }

    echo '<div class="quote-grid">';
    echo '<div class="field"><label for="q-service">Service</label><select id="q-service" name="service" required>';
    foreach ($catalog as $slug => $service) {
        echo '<option value="' . e($slug) . '"' . ($slug === $selected ? ' selected' : '') . '>' . e((string) $service['name']) . '</option>';
    }
    echo '</select></div>';

    echo '<div class="field"><label for="q-size">Size</label><select id="q-size" name="size" required>';
    foreach ($entry['sizes'] as $id => $sizeRow) {
        echo '<option value="' . e((string) $id) . '"' . ($id === $size ? ' selected' : '') . '>' . e($sizeRow['label']) . '</option>';
    }
    echo '</select></div>';

    echo '<div class="field"><label for="q-level">Visit type</label><select id="q-level" name="level" required>';
    foreach ($entry['levels'] as $id => $levelRow) {
        echo '<option value="' . e((string) $id) . '"' . ($id === $level ? ' selected' : '') . '>' . e($levelRow['label']) . '</option>';
    }
    echo '</select></div>';
    echo '</div>';

    echo '<div class="quote-result" data-quote-result aria-live="polite">';
    if ($preview) {
        echo quote_result_html($preview);
    }
    echo '</div>';
    echo '<button type="button" class="btn btn-coral quote-calc" data-quote-calc>Continue to Request Quote →</button>';
    echo '<noscript><p class="fine-print">Without JavaScript, send the form and the sample range is included in the reply.</p></noscript>';

    $contactClass = 'quote-contact' . ($open ? ' is-open' : '');
    echo '<div class="' . $contactClass . '" data-quote-contact>';
    echo '<p class="quote-next">Send this scope if the range fits your budget.</p>';
    echo '<div class="quote-grid">';
    field_text('name', 'Name', old('name'), 'text', 'name', true);
    field_text('phone', 'Phone', old('phone'), 'tel', 'tel', true);
    field_text('email', 'Email', old('email'), 'email', 'email', true);
    echo '<div class="field"><label for="q-property">Property</label><select id="q-property" name="property_type">';
    foreach (config('property_types') as $id => $label) {
        echo '<option value="' . e((string) $id) . '"' . ($property === $id ? ' selected' : '') . '>' . e((string) $label) . '</option>';
    }
    echo '</select></div>';
    echo '<div class="field"><label for="q-frequency">How often</label><select id="q-frequency" name="frequency">';
    foreach (config('frequencies') as $id => $label) {
        echo '<option value="' . e((string) $id) . '"' . ($frequency === $id ? ' selected' : '') . '>' . e((string) $label) . '</option>';
    }
    echo '</select></div>';
    field_text('zip', 'ZIP code', old('zip'), 'text', 'postal-code', true);
    echo '<div class="field"><label for="q-date">Preferred date <span class="optional">optional</span></label>';
    echo '<input id="q-date" name="preferred_date" type="date" value="' . e(old('preferred_date')) . '"></div>';
    echo '</div>';
    echo '<div class="field"><label for="q-notes">Notes <span class="optional">optional</span></label>';
    echo '<textarea id="q-notes" name="notes" rows="3" maxlength="2000">' . e(old('notes')) . '</textarea></div>';
    echo '<label class="consent"><input type="checkbox" name="consent" value="yes"' . (old('consent') === 'yes' ? ' checked' : '') . '> ';
    echo '<span>I agree to be contacted about this cleaning request and I have read the <a href="' . e(url('/privacy-policy/')) . '">privacy policy</a>.</span></label>';
    echo '<button type="submit" class="btn btn-teal">Request This Visit →</button>';
    echo '</div>';

    echo '<p class="hp" aria-hidden="true"><label>Leave this blank<input type="text" name="bs_leave_blank" tabindex="-1" autocomplete="off" value=""></label></p>';
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
    echo '<input type="hidden" name="form_time" value="' . e($time) . '">';
    echo '<input type="hidden" name="form_sig" value="' . e($sig) . '">';
    echo '<input type="hidden" name="return_to" value="' . e($return) . '">';
    echo '</form>';
}

function field_text(string $name, string $label, string $value, string $type, string $autocomplete, bool $required): void
{
    $id = 'q-' . $name;
    echo '<div class="field"><label for="' . e($id) . '">' . e($label) . '</label>';
    echo '<input id="' . e($id) . '" name="' . e($name) . '" type="' . e($type) . '" value="' . e($value) . '" autocomplete="' . e($autocomplete) . '"' . ($required ? ' aria-required="true"' : '') . '></div>';
}

function quote_result_html(array $range): string
{
    $word = $range['sample'] ? 'Sample estimate' : 'Estimated range';
    return '<p class="quote-kicker">' . e($word) . '</p>'
        . '<p class="quote-price">' . e(format_range($range['low'], $range['high'])) . '</p>'
        . '<p class="quote-note">' . e($range['size_label'] . ' · ' . $range['level_label'] . ' · ' . $range['unit']) . '</p>'
        . '<p class="fine-print">' . e(price_disclaimer()) . '</p>';
}

