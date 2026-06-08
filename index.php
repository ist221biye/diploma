<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
// Composer autoload (PSR-4)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    // Fallback: manual autoloader when Composer is not installed
    spl_autoload_register(function ($className) {
        $classPath = __DIR__ . '/' . str_replace('\\', DIRECTORY_SEPARATOR, $className) . '.php';
        if (file_exists($classPath)) {
            require_once $classPath;
        }
    });
}

require_once 'config/database.php';

// Secure session cookie settings (must be before session_start)
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode',  '1');
ini_set('session.cookie_samesite',  'Lax');
// Enable the line below when the site is served over HTTPS:
// ini_set('session.cookie_secure', '1');

session_start();

// Session timeout: destroy idle sessions after 30 minutes
define('SESSION_TIMEOUT', 1800);
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$core = \core\Core::getInstance();
$core->Initialize();
$core->Run();
$core->Done();
