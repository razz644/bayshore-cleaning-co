<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: public, max-age=3600');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /thank-you/\n";
echo "Disallow: /submit-quote.php\n";
echo "Disallow: /config.php\n";
echo "Disallow: /includes/\n";
echo "Disallow: /data/\n";
echo "Disallow: /logs/\n";
echo "Disallow: /storage/\n";
echo "\n";
echo 'Sitemap: ' . base_url() . "/sitemap.xml\n";
