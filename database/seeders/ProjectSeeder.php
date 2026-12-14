<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Meridian Business Tower',
                'slug' => 'meridian-business-tower',
                'category' => 'Commercial',
                'location' => 'Austin, TX',
                'client' => 'Meridian Group',
                'status' => 'Completed',
                'year' => 2025,
                'budget_display' => '$18.4M',
                'area_display' => '145,000 sq ft',
                'is_featured' => true,
                'sort_order' => 1,
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1600&auto=format&fit=crop',
                'description' => 'A 14-storey Grade-A office tower with a double-skin facade, three basement levels and LEED Gold certification. Delivered six weeks ahead of programme through design-build integration and off-site facade fabrication.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1449157291145-7efd050a4d0e?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
            [
                'title' => 'The Palm Residences',
                'slug' => 'the-palm-residences',
                'category' => 'Residential',
                'location' => 'Dallas, TX',
                'client' => 'Palm Developments',
                'status' => 'Completed',
                'year' => 2024,
                'budget_display' => '$12.8M',
                'area_display' => '86,400 sq ft',
                'is_featured' => true,
                'sort_order' => 2,
                'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=1600&auto=format&fit=crop',
                'description' => 'Eighty-six luxury residences across four low-rise pavilions with private terraces, a residents\' club and landscaped courtyards. Premium stone, timber and glass finishes throughout.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
            [
                'title' => 'Harbour Logistics Hub',
                'slug' => 'harbour-logistics-hub',
                'category' => 'Industrial',
                'location' => 'Houston, TX',
                'client' => 'Harbour Freight Lines',
                'status' => 'Completed',
                'year' => 2025,
                'budget_display' => '$24.0M',
                'area_display' => '210,000 sq ft',
                'is_featured' => true,
                'sort_order' => 3,
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=1600&auto=format&fit=crop',
                'description' => 'A 210,000 sq ft distribution hub with 36 dock doors, 32-ft clear heights and full fire compartmentation — built in 11 months while port operations continued adjacent to the site.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1553413077-190dd305871c?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
            [
                'title' => 'Grand Central Library',
                'slug' => 'grand-central-library',
                'category' => 'Public',
                'location' => 'Fort Worth, TX',
                'client' => 'City of Fort Worth',
                'status' => 'Completed',
                'year' => 2023,
                'budget_display' => '$31.5M',
                'area_display' => '118,000 sq ft',
                'is_featured' => false,
                'sort_order' => 4,
                'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1600&auto=format&fit=crop',
                'description' => 'A civic landmark combining a reading atrium, media labs and community halls under a long-span timber roof — delivered under a public-sector framework with zero lost-time incidents.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
            [
                'title' => 'Skyline Medical Center',
                'slug' => 'skyline-medical-center',
                'category' => 'Commercial',
                'location' => 'Austin, TX',
                'client' => 'Skyline Health',
                'status' => 'Ongoing',
                'year' => 2026,
                'budget_display' => '$42.0M',
                'area_display' => '168,000 sq ft',
                'is_featured' => true,
                'sort_order' => 5,
                'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?q=80&w=1600&auto=format&fit=crop',
                'description' => 'A 168,000 sq ft specialist hospital with operating theatres, imaging suites and a helipad. Currently in structural completion phase with interiors scheduled for Q3 2026.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
            [
                'title' => 'Lakeview Private Villas',
                'slug' => 'lakeview-private-villas',
                'category' => 'Residential',
                'location' => 'Lake Travis, TX',
                'client' => 'Private',
                'status' => 'Completed',
                'year' => 2024,
                'budget_display' => '$9.6M',
                'area_display' => '38,000 sq ft',
                'is_featured' => false,
                'sort_order' => 6,
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600&auto=format&fit=crop',
                'description' => 'Six bespoke waterfront villas with infinity pools, private jetties and full smart-home systems, built to exacting architectural detail.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
            [
                'title' => 'Union Station Redevelopment',
                'slug' => 'union-station-redevelopment',
                'category' => 'Public',
                'location' => 'San Antonio, TX',
                'client' => 'SA Transit Authority',
                'status' => 'Ongoing',
                'year' => 2026,
                'budget_display' => '$27.3M',
                'area_display' => '95,000 sq ft',
                'is_featured' => false,
                'sort_order' => 7,
                'image' => 'https://images.unsplash.com/photo-1474487548417-781cb71495f3?q=80&w=1600&auto=format&fit=crop',
                'description' => 'Heritage-sensitive redevelopment of a historic transit station into a mixed-use hub with retail, offices and public realm works.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1474487548417-781cb71495f3?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
            [
                'title' => 'Northgate Retail Park',
                'slug' => 'northgate-retail-park',
                'category' => 'Commercial',
                'location' => 'Plano, TX',
                'client' => 'Northgate Properties',
                'status' => 'Completed',
                'year' => 2023,
                'budget_display' => '$15.2M',
                'area_display' => '132,000 sq ft',
                'is_featured' => false,
                'sort_order' => 8,
                'image' => 'https://images.unsplash.com/photo-1481437156560-3205f6a55735?q=80&w=1600&auto=format&fit=crop',
                'description' => 'Open-air retail park for 24 national tenants including anchor grocery and cinema, with structured parking for 900 vehicles.',
                'gallery' => [
                    'https://images.unsplash.com/photo-1481437156560-3205f6a55735?q=80&w=1600&auto=format&fit=crop',
                ],
            ],
        ];

        foreach ($projects as $project) {
            $year = $project['year'] ?? now()->year;

            $project['created_by'] ??= User::where('email', env('ADMIN_EMAIL', 'admin@mandalaconstruction.com'))->value('id');
            $project['is_published'] = true;
            $project['published_at'] = now();
            $project['start_date'] ??= ($project['status'] ?? '') === 'Ongoing'
                ? "{$year}-01-15"
                : ($year - 1).'-02-01';
            $project['completion_date'] ??= ($project['status'] ?? '') === 'Ongoing'
                ? null
                : "{$year}-11-20";

            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
