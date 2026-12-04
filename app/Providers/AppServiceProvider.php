<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Share site settings & resolved branding URLs globally across all views (per-request cached)
        View::composer('*', function ($view) {
            $request = request();
            $settings = $request->attributes->get('_site_settings');

            if ($settings === null) {
                try {
                    $settings = SiteSetting::pluck('value', 'key')->toArray();
                } catch (\Throwable $e) {
                    $settings = [];
                }
                $request->attributes->set('_site_settings', $settings);
            }

            $resolveAsset = static function (?string $value, string $fallback): string {
                if (! $value) {
                    return asset($fallback);
                }
                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    return $value;
                }
                if (str_starts_with($value, 'images/')) {
                    return asset($value);
                }

                return asset('storage/' . ltrim($value, '/'));
            };

            $siteLogoUrl = $resolveAsset($settings['site_logo'] ?? null, 'images/logo.svg');
            $siteFooterLogoUrl = ! empty($settings['site_footer_logo'])
                ? $resolveAsset($settings['site_footer_logo'], 'images/logo-white.svg')
                : (! empty($settings['site_logo']) ? $siteLogoUrl : asset('images/logo-white.svg'));
            $siteFaviconUrl = ! empty($settings['site_favicon'])
                ? $resolveAsset($settings['site_favicon'], 'images/favicon.png')
                : (! empty($settings['site_logo']) ? $siteLogoUrl : asset('images/favicon.png'));

            $rawWa = (string) ($settings['whatsapp_number'] ?? '919382559266');
            $whatsappNumber = preg_replace('/[^0-9]/', '', $rawWa) ?: '919382559266';

            $view->with([
                'siteSettings' => $settings,
                'siteLogoUrl' => $siteLogoUrl,
                'siteFooterLogoUrl' => $siteFooterLogoUrl,
                'siteFaviconUrl' => $siteFaviconUrl,
                'whatsappNumber' => $whatsappNumber,
            ]);
        });
    }
}
