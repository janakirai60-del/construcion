<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $config = config('mandala');

        Setting::setValues([
            'company_name' => $config['name'] ?? 'Mandala Construction',
            'tagline' => $config['tagline'] ?? '',
            'description' => $config['description'] ?? '',
            'stats' => json_encode($config['stats'] ?? []),
            'phone' => $config['phone'] ?? '',
            'email' => $config['email'] ?? '',
            'address' => $config['address'] ?? '',
            'hours' => $config['hours'] ?? '',
            'license' => $config['license'] ?? '',
            'hero_image' => $config['hero_image'] ?? '',
            'about_image' => $config['about_image'] ?? '',
            'facebook' => $config['socials']['facebook'] ?? '',
            'instagram' => $config['socials']['instagram'] ?? '',
            'linkedin' => $config['socials']['linkedin'] ?? '',
            'twitter' => $config['socials']['twitter'] ?? '',
        ]);
    }
}
