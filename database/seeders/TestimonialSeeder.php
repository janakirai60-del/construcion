<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Sarah Mitchell', 'role' => 'CEO, Meridian Group', 'rating' => 5, 'sort_order' => 1, 'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop', 'content' => 'Mandala delivered our headquarters six weeks early without compromising a single finish. Their weekly reporting and site discipline are the best we have worked with in twenty years of development.'],
            ['name' => 'James Carter', 'role' => 'Director, Palm Developments', 'rating' => 5, 'sort_order' => 2, 'avatar' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop', 'content' => 'From tender to handover, every promise was kept. Budget variances under 1.5%, zero safety incidents across 18 months, and buyers consistently praise the build quality.'],
            ['name' => 'Priya Nair', 'role' => 'Project Lead, Skyline Health', 'rating' => 5, 'sort_order' => 3, 'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop', 'content' => 'Hospital construction leaves no room for error. Mandala\'s engineers coordinated MEP, structure and medical equipment to the millimetre. A genuinely world-class partner.'],
            ['name' => 'David Okafor', 'role' => 'Founder, Northgate Properties', 'rating' => 5, 'sort_order' => 4, 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop', 'content' => 'We handed over a live retail site and Mandala phased the entire build around trading hours. Tenants opened on time, sales never dipped, and the finishes speak for themselves.'],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
