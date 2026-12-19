<?php
declare(strict_types=1);

function log_lead(array $lead): bool
{
    if (empty(config('log_quotes'))) {
        return false;
    }
    $dir = dirname(__DIR__) . '/logs';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return false;
    }
    $file = $dir . '/quotes.csv';
    $isNew = !is_file($file);
    $handle = fopen($file, 'ab');
    if ($handle === false) {
        return false;
    }
    try {
        if (!flock($handle, LOCK_EX)) {
            return false;
        }
        if ($isNew) {
            fputcsv($handle, array_keys($lead));
        }
        fputcsv($handle, array_map(static fn ($value): string => str_replace(["\r", "\n"], ' ', (string) $value), $lead));
        fflush($handle);
        flock($handle, LOCK_UN);
    } finally {
        fclose($handle);
    }
    return true;
}

function send_lead_mail(array $lead): bool
{
    $to = header_safe((string) config('email'));
    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $subject = header_safe('New cleaning request from ' . $lead['name']);
    $body = lead_message($lead);
    $reply = header_safe((string) $lead['email']);
    $smtp = config('smtp') ?? [];
    if (!empty($smtp['enabled']) && !empty($smtp['host']) && !empty($smtp['username']) && !empty($smtp['password'])) {
        $sent = smtp_send($smtp, $to, $subject, $body, $reply);
        if ($sent) {
            return true;
        }
    }
    return mail_send($to, $subject, $body, $reply);
}

function lead_message(array $lead): string
{
    $lines = [
        brand() . ' quote request',
        '',
        'Name: ' . $lead['name'],
        'Phone: ' . $lead['phone'],
        'Email: ' . $lead['email'],
        'Service: ' . $lead['service_label'],
        'Size: ' . $lead['size_label'],
        'Visit type: ' . $lead['level_label'],
        'Sample range: ' . $lead['range'],
        'Frequency: ' . $lead['frequency_label'],
        'Preferred date: ' . ($lead['date'] !== '' ? $lead['date'] : 'Not given'),
        'ZIP: ' . $lead['zip'],
        'Property: ' . $lead['property_label'],
        'Page: ' . $lead['page'],
        '',
        'Notes:',
        $lead['notes'] !== '' ? $lead['notes'] : '(none)',
        '',
        'Consent: yes',
        'Sent: ' . $lead['sent_at'],
    ];
    if (!empty($lead['zip_note'])) {
        $lines[] = $lead['zip_note'];
    }
    if (!empty(config('prices_are_sample'))) {
        $lines[] = 'Price flag: sample ranges (prices_are_sample is true).';
    }
    return implode("\n", $lines);
}

function header_safe(string $value): string
{
    return trim(str_replace(["\r", "\n", "\0"], '', $value));
}

function mail_send(string $to, string $subject, string $body, string $replyTo): bool
{
    $smtp = config('smtp') ?? [];
    $fromEmail = header_safe((string) ($smtp['from_email'] ?? config('email')));
    $fromName = header_safe((string) ($smtp['from_name'] ?? brand()));
    if ($fromEmail === '') {
        return false;
    }
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . encode_name($fromName) . ' <' . $fromEmail . '>',
        'Reply-To: ' . $replyTo,
        'Date: ' . gmdate('D, d M Y H:i:s') . ' +0000',
    ];
    return @mail($to, encode_subject($subject), $body, implode("\r\n", $headers));
}

function encode_subject(string $subject): string
{
    return '=?UTF-8?B?' . base64_encode($subject) . '?=';
}

function encode_name(string $name): string
{
    if (preg_match('/[^\x20-\x7E]/', $name) === 1) {
        return '=?UTF-8?B?' . base64_encode($name) . '?=';
    }
    return '"' . addcslashes($name, '"\\') . '"';
}

function smtp_send(array $smtp, string $to, string $subject, string $body, string $replyTo): bool
{
    $host = (string) $smtp['host'];
    $port = (int) ($smtp['port'] ?? 465);
    $encryption = strtolower((string) ($smtp['encryption'] ?? 'ssl'));
    $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $socket = @stream_socket_client($remote, $errno, $error, 15, STREAM_CLIENT_CONNECT);
    if ($socket === false) {
        return false;
    }
    stream_set_timeout($socket, 15);
    $ok = smtp_expect($socket, [220])
        && smtp_cmd($socket, 'EHLO bayshorecleaningco.com', [250])
        && ($encryption !== 'tls' || (smtp_cmd($socket, 'STARTTLS', [220]) && stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) && smtp_cmd($socket, 'EHLO bayshorecleaningco.com', [250])))
        && smtp_cmd($socket, 'AUTH LOGIN', [334])
        && smtp_cmd($socket, base64_encode((string) $smtp['username']), [334])
        && smtp_cmd($socket, base64_encode((string) $smtp['password']), [235]);
    if (!$ok) {
        fclose($socket);
        return false;
    }
    $from = header_safe((string) ($smtp['from_email'] ?? config('email')));
    $fromName = header_safe((string) ($smtp['from_name'] ?? brand()));
    $message = 'From: ' . encode_name($fromName) . " <{$from}>\r\n"
        . "To: <{$to}>\r\n"
        . 'Subject: ' . encode_subject($subject) . "\r\n"
        . 'Reply-To: ' . $replyTo . "\r\n"
        . "MIME-Version: 1.0\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . 'Date: ' . gmdate('D, d M Y H:i:s') . " +0000\r\n"
        . "\r\n"
        . str_replace(["\r\n", "\r"], "\n", $body);
    $message = str_replace("\n", "\r\n", $message);
    $message = preg_replace('/^\./m', '..', $message) ?? $message;
    $sent = smtp_cmd($socket, 'MAIL FROM:<' . $from . '>', [250])
        && smtp_cmd($socket, 'RCPT TO:<' . $to . '>', [250, 251])
        && smtp_cmd($socket, 'DATA', [354])
        && smtp_cmd($socket, $message . "\r\n.", [250]);
    smtp_cmd($socket, 'QUIT', [221]);
    fclose($socket);
    return $sent;
}

function smtp_cmd($socket, string $command, array $okCodes): bool
{
    fwrite($socket, $command . "\r\n");
    return smtp_expect($socket, $okCodes);
}

function smtp_expect($socket, array $okCodes): bool
{
    $response = '';
    while (!feof($socket)) {
        $line = fgets($socket, 515);
        if ($line === false) {
            break;
        }
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    $code = (int) substr($response, 0, 3);
    return in_array($code, $okCodes, true);
}
