<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Arjun Mandala', 'role' => 'Founder & Managing Director', 'sort_order' => 1, 'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=800&auto=format&fit=crop', 'bio' => 'Civil engineer with 22 years delivering landmark commercial and public projects across three countries.'],
            ['name' => 'Elena Rodriguez', 'role' => 'Chief Architect', 'sort_order' => 2, 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800&auto=format&fit=crop', 'bio' => 'Award-winning architect specialising in workplace and civic buildings that balance beauty with buildability.'],
            ['name' => 'Michael Chen', 'role' => 'Head of Civil Engineering', 'sort_order' => 3, 'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=800&auto=format&fit=crop', 'bio' => 'Chartered engineer leading infrastructure delivery — roads, drainage and large-span structures.'],
            ['name' => 'Sarah Thompson', 'role' => 'Director of Operations', 'sort_order' => 4, 'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=800&auto=format&fit=crop', 'bio' => 'Drives programme, safety and quality systems across every Mandala site, with a 98% on-time record.'],
            ['name' => 'James Whitaker', 'role' => 'Senior Site Manager', 'sort_order' => 5, 'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=800&auto=format&fit=crop', 'bio' => 'Runs daily site delivery for our largest commercial builds — programme, trades and logistics under one plan.'],
            ['name' => 'Amara Osei', 'role' => 'Structural Engineer', 'sort_order' => 6, 'image' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?q=80&w=800&auto=format&fit=crop', 'bio' => 'Designs and certifies structural systems from deep foundations to long-span roofs, with a safety-first mindset.'],
            ['name' => 'Daniel Kim', 'role' => 'Interior Design Lead', 'sort_order' => 7, 'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=800&auto=format&fit=crop', 'bio' => 'Turns workplace and hospitality concepts into flawlessly finished interiors, on brand and on budget.'],
            ['name' => 'Rachel Novak', 'role' => 'Commercial Manager', 'sort_order' => 8, 'image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=800&auto=format&fit=crop', 'bio' => 'Owns cost planning and commercial reporting, keeping every project transparent from tender to final account.'],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], $member);
        }
    }
}
