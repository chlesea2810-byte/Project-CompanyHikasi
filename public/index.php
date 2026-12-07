<?php

// Salin database SQLite ke folder /tmp yang writable jika berjalan di server Linux/Wasmer
if (PHP_OS_FAMILY !== 'Windows' && file_exists(__DIR__.'/../database/database.sqlite')) {
    $tmpDb = '/tmp/database.sqlite';
    if (!file_exists($tmpDb)) {
        copy(__DIR__.'/../database/database.sqlite', $tmpDb);
    }
}

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
