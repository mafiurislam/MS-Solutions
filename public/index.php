<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Hostinger / shared-hosting self-healing bootstrap guard:
// Ensures storage directories, .env + APP_KEY, and valid package cache exist before booting Laravel.
(static function (): void {
    $basePath = dirname(__DIR__);

    $requiredDirs = [
        $basePath.'/bootstrap/cache',
        $basePath.'/storage/app/public/portfolios',
        $basePath.'/storage/app/public/branding',
        $basePath.'/storage/app/public/blogs',
        $basePath.'/storage/app/public/sections',
        $basePath.'/storage/framework/cache/data',
        $basePath.'/storage/framework/cache/locks',
        $basePath.'/storage/framework/sessions',
        $basePath.'/storage/framework/views',
        $basePath.'/storage/logs',
    ];

    foreach ($requiredDirs as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    $envPath = $basePath.'/.env';
    $examplePath = $basePath.'/.env.example';
    if (! is_file($envPath) && is_file($examplePath)) {
        @copy($examplePath, $envPath);
    }

    if (is_file($envPath) && is_writable($envPath)) {
        $content = @file_get_contents($envPath);
        if (is_string($content) && preg_match('/^APP_KEY=\s*$/m', $content)) {
            $key = 'base64:'.base64_encode(random_bytes(32));
            $updated = preg_replace('/^APP_KEY=\s*$/m', 'APP_KEY='.$key, $content, 1);
            if (is_string($updated)) {
                @file_put_contents($envPath, $updated);
            }
        }
    }
})();

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Remove stale cached packages/services if a cached dev provider no longer exists (e.g. after --no-dev install)
(static function (): void {
    $packagesCache = __DIR__.'/../bootstrap/cache/packages.php';
    if (is_file($packagesCache)) {
        $cached = @require $packagesCache;
        if (is_array($cached)) {
            foreach ($cached as $meta) {
                foreach (($meta['providers'] ?? []) as $providerClass) {
                    if (is_string($providerClass) && ! class_exists($providerClass)) {
                        @unlink($packagesCache);
                        $servicesCache = __DIR__.'/../bootstrap/cache/services.php';
                        if (is_file($servicesCache)) {
                            @unlink($servicesCache);
                        }
                        break 2;
                    }
                }
            }
        }
    }
})();

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
