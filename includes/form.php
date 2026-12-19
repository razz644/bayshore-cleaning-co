<?php
declare(strict_types=1);

function handle_quote(array $post): array
{
    $old = quote_old($post);
    if (trim((string) ($post['bs_leave_blank'] ?? '')) !== '') {
        return ['ok' => true, 'errors' => [], 'old' => []];
    }
    if (!quote_time_ok($post)) {
        return ['ok' => false, 'errors' => ['Please wait a moment and send the form again.'], 'old' => $old];
    }
    if (!hash_equals(csrf_token(), (string) ($post['csrf'] ?? ''))) {
        return ['ok' => false, 'errors' => ['The form expired. Please send it again.'], 'old' => $old];
    }

    $errors = [];
    $name = trim((string) ($post['name'] ?? ''));
    if (preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\'’-]{1,79}$/u', $name) !== 1) {
        $errors[] = 'Enter the name we should use when we reply.';
    }
    $email = trim((string) ($post['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $errors[] = 'Enter a valid email address.';
    }
    $phone = trim((string) ($post['phone'] ?? ''));
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if (strlen($digits) < 10 || strlen($digits) > 15) {
        $errors[] = 'Enter a phone number with at least 10 digits.';
    }
    $slug = (string) ($post['service'] ?? '');
    $size = (string) ($post['size'] ?? '');
    $level = (string) ($post['level'] ?? '');
    $range = quote_range($slug, $size, $level);
    if ($range === null) {
        $errors[] = 'Choose a service, a size, and a visit type.';
    }
    $zip = trim((string) ($post['zip'] ?? ''));
    if (preg_match('/^\d{5}(?:-\d{4})?$/', $zip) !== 1) {
        $errors[] = 'Enter a 5-digit ZIP code.';
    }
    $property = (string) ($post['property_type'] ?? '');
    $properties = config('property_types') ?? [];
    if (!isset($properties[$property])) {
        $errors[] = 'Choose a property type.';
    }
    $frequency = (string) ($post['frequency'] ?? '');
    $frequencies = config('frequencies') ?? [];
    if (!isset($frequencies[$frequency])) {
        $errors[] = 'Choose how often you need the visit.';
    }
    $date = trim((string) ($post['preferred_date'] ?? ''));
    if ($date !== '' && !quote_date_ok($date)) {
        $errors[] = 'Choose a preferred date from today through the next year, or leave it blank.';
    }
    $notes = trim((string) ($post['notes'] ?? ''));
    if (strlen($notes) > 2000) {
        $errors[] = 'Keep the note under 2,000 characters.';
    }
    if (($post['consent'] ?? '') !== 'yes') {
        $errors[] = 'Consent is required so we can reply about this request.';
    }
    if ($errors !== []) {
        return ['ok' => false, 'errors' => $errors, 'old' => $old];
    }
    if (!rate_limit_ok(client_ip())) {
        return ['ok' => false, 'errors' => ['Too many requests from this network. Please call, or try again in an hour.'], 'old' => $old];
    }

    $svc = service($slug);
    $zipNote = '';
    if (!preg_match('/^33[0-2]/', $zip)) {
        $zipNote = 'ZIP is outside the usual Miami-Dade 330–332 range. Confirm travel before booking.';
    }
    $lead = [
        'sent_at' => gmdate('c'),
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'service' => $slug,
        'service_label' => (string) ($svc['name'] ?? $slug),
        'size' => $size,
        'size_label' => $range['size_label'],
        'level' => $level,
        'level_label' => $range['level_label'],
        'range' => format_range($range['low'], $range['high']) . ($range['sample'] ? ' (sample)' : ''),
        'frequency' => $frequency,
        'frequency_label' => (string) $frequencies[$frequency],
        'date' => $date,
        'zip' => $zip,
        'zip_note' => $zipNote,
        'property_type' => $property,
        'property_label' => (string) $properties[$property],
        'notes' => strip_tags($notes),
        'page' => safe_return((string) ($post['return_to'] ?? '/contact/')),
        'mail_ok' => 'pending',
    ];
    $mailed = send_lead_mail($lead);
    $lead['mail_ok'] = $mailed ? 'yes' : 'no';
    $logged = log_lead($lead);
    if (!$mailed && !$logged) {
        return ['ok' => false, 'errors' => ['We could not store the request. Please call ' . config('phone_display') . ' or email ' . config('email') . '.'], 'old' => $old];
    }
    return ['ok' => true, 'errors' => [], 'old' => []];
}

function quote_old(array $post): array
{
    $keys = ['name', 'email', 'phone', 'service', 'size', 'level', 'zip', 'property_type', 'frequency', 'preferred_date', 'notes', 'return_to', 'consent'];
    $old = [];
    foreach ($keys as $key) {
        $value = $post[$key] ?? '';
        $old[$key] = is_string($value) ? mb_substr($value, 0, 2000) : '';
    }
    return $old;
}

function quote_time_ok(array $post): bool
{
    $time = (string) ($post['form_time'] ?? '');
    $sig = (string) ($post['form_sig'] ?? '');
    if ($time === '' || $sig === '' || !ctype_digit($time)) {
        return false;
    }
    if (!hash_equals(hash_hmac('sha256', $time, csrf_token()), $sig)) {
        return false;
    }
    $age = time() - (int) $time;
    return $age >= 2 && $age <= 60 * 60 * 6;
}

function quote_date_ok(string $date): bool
{
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    if (!$dt || $dt->format('Y-m-d') !== $date) {
        return false;
    }
    $today = new DateTime('today');
    $limit = (new DateTime('today'))->modify('+1 year');
    return $dt >= $today && $dt <= $limit;
}

function safe_return(string $path): string
{
    $path = parse_url($path, PHP_URL_PATH) ?? '/contact/';
    if (!is_string($path) || !str_starts_with($path, '/') || str_starts_with($path, '//')) {
        return '/contact/';
    }
    if (!str_ends_with($path, '/')) {
        $path .= '/';
    }
    if ($path !== '/' && !isset(pages()[$path])) {
        return '/contact/';
    }
    return $path;
}

function client_ip(): string
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function rate_limit_ok(string $ip): bool
{
    $dir = dirname(__DIR__) . '/storage/ratelimit';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return true;
    }
    $file = $dir . '/' . hash('sha256', $ip) . '.json';
    $now = time();
    $hits = [];
    if (is_file($file)) {
        $decoded = json_decode((string) file_get_contents($file), true);
        if (is_array($decoded)) {
            $hits = $decoded;
        }
    }
    $hits = array_values(array_filter($hits, static fn ($stamp): bool => is_int($stamp) && $stamp > $now - 3600));
    if (count($hits) >= 5) {
        file_put_contents($file, json_encode($hits), LOCK_EX);
        return false;
    }
    $hits[] = $now;
    file_put_contents($file, json_encode($hits), LOCK_EX);
    return true;
}
