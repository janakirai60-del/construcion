<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'project' => ['Commercial', 'Residential', 'Industrial', 'Public'],
            'blog' => ['Guides', 'Insights', 'Sustainability', 'Company News'],
            'gallery' => ['Commercial', 'Residential', 'Construction', 'Design', 'Interiors'],
        ];

        foreach ($groups as $type => $names) {
            foreach ($names as $i => $name) {
                Category::updateOrCreate(
                    ['type' => $type, 'slug' => Str::slug($name)],
                    ['name' => $name, 'sort_order' => $i + 1]
                );
            }
        }
    }
}
