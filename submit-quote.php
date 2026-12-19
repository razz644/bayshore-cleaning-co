<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect_303('/contact/');
}

$result = handle_quote($_POST);
if (!empty($result['ok'])) {
    redirect_303('/thank-you/');
}

flash_set('errors', $result['errors'] ?? ['The form could not be sent.']);
flash_set('old', $result['old'] ?? []);
$back = safe_return((string) ($_POST['return_to'] ?? '/contact/'));
redirect_303($back . '#quote');
