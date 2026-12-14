<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Meridian Tower Facade', 'category' => 'Commercial', 'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Site Team at Work', 'category' => 'Construction', 'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Palm Residences Exterior', 'category' => 'Residential', 'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Architectural Planning', 'category' => 'Design', 'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Steel Structure Erection', 'category' => 'Construction', 'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Luxury Interior Finish', 'category' => 'Interiors', 'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Modern Villa Completed', 'category' => 'Residential', 'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Civic Building Detail', 'category' => 'Commercial', 'image' => 'https://images.unsplash.com/photo-1487958449943-2429e8be8625?q=80&w=1200&auto=format&fit=crop'],
            ['title' => 'Engineers Reviewing Plans', 'category' => 'Design', 'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=1200&auto=format&fit=crop'],
        ];

        foreach ($items as $i => $item) {
            $item['sort_order'] = $i + 1;
            GalleryImage::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
