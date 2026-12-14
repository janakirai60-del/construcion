<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.form', [
            'settings' => config('mandala'),
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $values = $request->validated();
        $stats = array_values(array_filter(array_map(
            fn ($stat) => [
                'value' => (int) $stat['value'],
                'suffix' => $stat['suffix'] ?? '',
                'label' => $stat['label'],
            ],
            $values['stats'] ?? []
        ), fn ($stat) => $stat['label'] !== ''));

        $stored = $values;
        $stored['stats'] = json_encode($stats);
        Setting::setValues($stored);

        Cache::forget('mandala_settings');

        Config::set('mandala.name', $values['company_name']);
        Config::set('mandala.tagline', $values['tagline']);
        Config::set('mandala.description', $values['description'] ?? null);
        Config::set('mandala.stats', $stats);
        Config::set('mandala.phone', $values['phone']);
        Config::set('mandala.email', $values['email']);
        Config::set('mandala.address', $values['address']);
        Config::set('mandala.hours', $values['hours']);
        Config::set('mandala.license', $values['license']);
        Config::set('mandala.hero_image', $values['hero_image']);
        Config::set('mandala.about_image', $values['about_image']);
        Config::set('mandala.phone_href', 'tel:'.preg_replace('/[^0-9+]/', '', $values['phone']));
        Config::set('mandala.email_href', 'mailto:'.$values['email']);

        foreach (['facebook', 'instagram', 'linkedin', 'twitter'] as $network) {
            Config::set('mandala.socials.'.$network, $values[$network]);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Website settings updated. Changes are now live across the site.');
    }
}
