<?php
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__) . '/storage/php-errors.log');
error_reporting(E_ALL);

$config = require dirname(__DIR__) . '/config.php';

require __DIR__ . '/helpers.php';
require __DIR__ . '/pricing.php';
require __DIR__ . '/content.php';
require __DIR__ . '/schema.php';
require __DIR__ . '/icons.php';
require __DIR__ . '/comparison.php';
require __DIR__ . '/quote-widget.php';
require __DIR__ . '/mailer.php';
require __DIR__ . '/form.php';

Site::boot($config);
send_base_headers();
