<?php
// Redirect web requests to the `public/` folder.
// This is a simple, robust fallback when the server's DocumentRoot
// is the project folder (e.g. http://localhost/Memory/).

if (php_sapi_name() === 'cli') {
    // When run from CLI, do nothing special.
    echo "This file redirects web requests to the public/ folder.\n";
    exit;
}

$uri = $_SERVER['REQUEST_URI'] ?? '/';

// If the request already targets /public/, include the public index.
if (strpos($uri, '/public/') !== false) {
    require __DIR__ . '/public/index.php';
    exit;
}

// Otherwise redirect to the `public/` folder (preserve query string).
$qs = $_SERVER['QUERY_STRING'] ?? '';
$location = './public/';
if ($qs !== '') {
    $location .= '?' . $qs;
}
header('Location: ' . $location, true, 302);
exit;
