<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$path = request_path();
$page = page_by_path($path);
if ($page === null) {
    $page = page_not_found();
}
render_page($page);
