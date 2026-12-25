<?php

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

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$query = parse_url($requestUri, PHP_URL_QUERY);
$bases = array_values(array_unique(array_filter([
    $scriptDir,
    preg_replace('#/public$#', '', $scriptDir) ?: null,
])));

foreach ($bases as $base) {
    if ($base !== '' && $base !== '/' && ($path === $base || str_starts_with($path, $base.'/'))) {
        $path = substr($path, strlen($base)) ?: '/';
        break;
    }
}

$_SERVER['REQUEST_URI'] = $path.($query ? '?'.$query : '');

$app->handleRequest(Request::capture());
