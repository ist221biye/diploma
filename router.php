<?php
/**
 * Router for PHP built-in dev server.
 * Usage: php -S localhost:8080 -t e:\Course12 router.php
 *
 * Mimics the .htaccess rule:
 *   RewriteRule (.*) index.php?route=$1 [QSA]
 */

$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = __DIR__;

// Serve real files/dirs directly (CSS, JS, images, uploads …)
if ($uri !== '/' && file_exists($root . $uri)) {
    return false;
}

// Everything else → index.php with route= set
$route = ltrim($uri, '/');
if ($route !== '') {
    $_GET['route'] = $route;
    // Merge any existing query string params
    if (!empty($_SERVER['QUERY_STRING'])) {
        parse_str($_SERVER['QUERY_STRING'], $qs);
        $_GET = array_merge($qs, $_GET);
    }
}

require_once $root . '/index.php';
