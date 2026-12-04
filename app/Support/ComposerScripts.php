<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\ComposerScripts as LaravelComposerScripts;
use Illuminate\Foundation\PackageManifest;
use Throwable;

class ComposerScripts
{
    /**
     * Run Laravel post-autoload-dump and package discovery completely in-process
     * without spawning child processes (prevents proc_open errors on Hostinger).
     */
    public static function postAutoloadDump(Event $event): void
    {
        try {
            $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
            $autoloadFile = $vendorDir.'/autoload.php';

            if (is_file($autoloadFile)) {
                require_once $autoloadFile;
            }
        } catch (Throwable $e) {
            $event->getIO()->write('<comment>Skipping autoload preload: '.$e->getMessage().'</comment>');
        }

        try {
            LaravelComposerScripts::postAutoloadDump($event);
        } catch (Throwable $e) {
            $event->getIO()->write('<comment>Skipping compiled clear: '.$e->getMessage().'</comment>');
        }

        static::ensureDirectories();
        static::ensureEnv($event);
        static::ensureSqliteDatabase();
        static::discoverPackagesInProcess($event);
    }

    /**
     * Ensure .env exists and has a valid APP_KEY without calling proc_open.
     */
    public static function ensureEnv(Event $event): void
    {
        try {
            $basePath = getcwd();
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
        } catch (Throwable $e) {
            $event->getIO()->write('<comment>Skipping .env setup: '.$e->getMessage().'</comment>');
        }
    }

    /**
     * Ensure required Laravel storage and cache directories exist with writable permissions.
     */
    protected static function ensureDirectories(): void
    {
        try {
            $basePath = getcwd();
            $dirs = [
                $basePath.'/bootstrap/cache',
                $basePath.'/database',
                $basePath.'/storage/app/private',
                $basePath.'/storage/app/public/portfolios',
                $basePath.'/storage/app/public/branding',
                $basePath.'/storage/app/public/blogs',
                $basePath.'/storage/app/public/sections',
                $basePath.'/storage/framework/cache/data',
                $basePath.'/storage/framework/cache/locks',
                $basePath.'/storage/framework/sessions',
                $basePath.'/storage/framework/testing',
                $basePath.'/storage/framework/views',
                $basePath.'/storage/logs',
            ];

            foreach ($dirs as $dir) {
                if (! is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
                @chmod($dir, 0775);
            }
        } catch (Throwable) {
            // Never fail Composer installation due to directory chmod restrictions
        }
    }

    /**
     * Ensure SQLite database file exists and is writable when SQLite is configured.
     */
    protected static function ensureSqliteDatabase(): void
    {
        try {
            $sqlitePath = getcwd().'/database/database.sqlite';
            if (! is_file($sqlitePath)) {
                @touch($sqlitePath);
            }
            @chmod($sqlitePath, 0664);
        } catch (Throwable) {
            // Ignore on hosts using external MySQL
        }
    }

    /**
     * Build bootstrap/cache/packages.php in-process (replaces `php artisan package:discover`).
     */
    protected static function discoverPackagesInProcess(Event $event): void
    {
        try {
            $basePath = getcwd();
            $laravel = new Application($basePath);
            $manifestPath = $laravel->getCachedPackagesPath();
            $servicesPath = $laravel->getCachedServicesPath();
            $cacheDir = dirname($manifestPath);

            // Clear stale cached service manifests from previous dev/prod builds
            if (is_file($servicesPath)) {
                @unlink($servicesPath);
            }

            if (is_dir($cacheDir) && is_writable($cacheDir)) {
                $manifest = new PackageManifest(
                    new Filesystem(),
                    $basePath,
                    $manifestPath
                );
                $manifest->build();
                $event->getIO()->write('<info>Package manifest generated successfully (in-process).</info>');
            }
        } catch (Throwable $e) {
            $event->getIO()->write('<comment>Package discovery deferred to runtime: '.$e->getMessage().'</comment>');
        }
    }
}
