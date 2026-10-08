<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$remoteAppPath = __DIR__.'/app';
$hostingAppPath = __DIR__.'/../tekstiltestcihazlari-app';
if (is_file($remoteAppPath.'/vendor/autoload.php')) {
    $appPath = $remoteAppPath;
} elseif (is_file($hostingAppPath.'/vendor/autoload.php')) {
    $appPath = $hostingAppPath;
} else {
    $appPath = __DIR__.'/..';
}

if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
