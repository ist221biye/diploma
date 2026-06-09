<?php
define('DATABASE_HOST', '127.0.0.1');
define('DATABASE_LOGIN', 'root');
define('DATABASE_PASSWORD', '');
define('DATABASE_BASENAME', 'internetstore');
define('GA_MEASUREMENT_ID', 'G-XFN909JCJJ');
define('MAIL_FROM', 'noreply@autoparts.local');

require_once 'core/DB.php';

$db = new \core\DB(DATABASE_HOST, DATABASE_LOGIN, DATABASE_PASSWORD, DATABASE_BASENAME);
?>