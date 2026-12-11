<?php

date_default_timezone_set('Europe/Bucharest');

define('MYSQL_HOST', getenv('MYSQL_HOST') ?: 'localhost');
define('MYSQL_DB', getenv('MYSQL_DB')   ?: 'edzesnaplo');
define('MYSQL_USER', getenv('MYSQL_USER') ?: 'root');
define('MYSQL_PASS', getenv('MYSQL_PASS') ?: '');

define('MONGO_URI', getenv('MONGO_URI')  ?: 'mongodb://localhost:27017');
define('MONGO_DB', getenv('MONGO_DB')   ?: 'edzesnaplo');

// Composer autoload
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// HTML-escape segédfüggvény
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
