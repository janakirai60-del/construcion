<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@mandalaconstruction.com')],
            [
                'name' => env('ADMIN_NAME', 'Mandala Admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'change-me-in-production')),
                'role' => UserRole::SuperAdmin,
            ]
        );

        $this->call([
            ServiceSeeder::class,
            ProjectSeeder::class,
            TestimonialSeeder::class,
            TeamSeeder::class,
            GallerySeeder::class,
            BlogSeeder::class,
            CategorySeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
