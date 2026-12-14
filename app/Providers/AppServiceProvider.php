<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['partials.footer', 'partials.bootstrap-footer'], function (ViewContract $view) {
            $view->with('footerServices', Service::active()->take(6)->get());
        });

        View::composer('layouts.admin', function (ViewContract $view) {
            $view->with([
                'adminUnreadMessages' => auth()->check() ? ContactMessage::unread()->count() : 0,
                'adminNewQuotes' => auth()->check() ? QuoteRequest::where('status', 'New')->count() : 0,
            ]);
        });

        $this->applyDatabaseSettings();
    }

    private function applyDatabaseSettings(): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }

            $values = Cache::rememberForever(
                'mandala_settings',
                fn () => Setting::pluck('value', 'key')->toArray()
            );

            if (! $values) {
                return;
            }

            $map = [
                'company_name' => 'name',
                'tagline' => 'tagline',
                'description' => 'description',
                'phone' => 'phone',
                'email' => 'email',
                'address' => 'address',
                'hours' => 'hours',
                'license' => 'license',
                'hero_image' => 'hero_image',
                'about_image' => 'about_image',
            ];

            foreach ($map as $key => $configKey) {
                if (array_key_exists($key, $values) && $values[$key] !== null && $values[$key] !== '') {
                    Config::set('mandala.'.$configKey, $values[$key]);
                }
            }

            foreach (['facebook', 'instagram', 'linkedin', 'twitter'] as $network) {
                if (! empty($values[$network])) {
                    Config::set('mandala.socials.'.$network, $values[$network]);
                }
            }

            if (! empty($values['stats'])) {
                $stats = json_decode((string) $values['stats'], true);
                if (is_array($stats) && $stats !== []) {
                    Config::set('mandala.stats', $stats);
                }
            }

            if (! empty($values['phone'])) {
                Config::set('mandala.phone_href', 'tel:'.preg_replace('/[^0-9+]/', '', $values['phone']));
            }

            if (! empty($values['email'])) {
                Config::set('mandala.email_href', 'mailto:'.$values['email']);
            }
        } catch (Throwable) {
            //
        }
    }
}
