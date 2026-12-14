<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'General Contracting',
                'slug' => 'general-contracting',
                'icon' => 'building',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=1600&auto=format&fit=crop',
                'short_description' => 'End-to-end construction for commercial, residential and industrial buildings — delivered on schedule and on budget.',
                'description' => 'From foundation to handover, our general contracting teams manage every trade, material and milestone under one accountable partner. We coordinate design, permits, procurement and site execution so you get a finished building without the risk of managing dozens of contractors yourself.',
                'features' => ['New commercial & residential builds', 'Design-build delivery', 'Permits & compliance management', 'Dedicated project manager', '10-year structural warranty'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Architectural Design',
                'slug' => 'architectural-design',
                'icon' => 'drafting',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=1600&auto=format&fit=crop',
                'short_description' => 'Concept-to-construction architectural design that blends premium aesthetics with buildable, cost-efficient engineering.',
                'description' => 'Our in-house architects and engineers produce permit-ready drawings, 3D visualisations and value-engineered specifications. Every design is reviewed for buildability before a single brick is laid, protecting your budget and timeline.',
                'features' => ['Concept & schematic design', '3D modelling and visualisation', 'Structural & MEP engineering', 'Permit-ready construction drawings', 'Value engineering reviews'],
                'sort_order' => 2,
            ],
            [
                'name' => 'Renovation & Remodelling',
                'slug' => 'renovation-remodelling',
                'icon' => 'tools',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=1600&auto=format&fit=crop',
                'short_description' => 'Transform existing spaces with structural upgrades, modern finishes and energy-efficient systems — with minimal disruption.',
                'description' => 'We renovate offices, retail spaces, homes and industrial facilities with phased plans that keep your operations running. Structural strengthening, envelope upgrades and complete interior transformations are handled by our own certified crews.',
                'features' => ['Full interior renovations', 'Structural repairs & strengthening', 'Facade and roofing upgrades', 'Phased, low-disruption delivery', 'Energy-efficiency upgrades'],
                'sort_order' => 3,
            ],
            [
                'name' => 'Civil Engineering',
                'slug' => 'civil-engineering',
                'icon' => 'crane',
                'image' => 'https://images.unsplash.com/photo-1581094794329-c8112b1e9e1c?q=80&w=1600&auto=format&fit=crop',
                'short_description' => 'Roads, bridges, drainage and site infrastructure engineered for decades of reliable, safe public use.',
                'description' => 'Our civil division delivers earthworks, utilities, roads and drainage infrastructure to municipal and private clients. We work to national standards with full materials testing, surveying and safety documentation on every package.',
                'features' => ['Roads, bridges & drainage', 'Earthworks & site development', 'Water & utility networks', 'Surveying and materials testing', 'Municipal compliance documentation'],
                'sort_order' => 4,
            ],
            [
                'name' => 'Interior Fit-Out',
                'slug' => 'interior-fit-out',
                'icon' => 'interior',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=1600&auto=format&fit=crop',
                'short_description' => 'Premium office, retail and hospitality interiors crafted with fine materials and flawless finishing detail.',
                'description' => 'From branded workplaces to luxury hospitality spaces, our fit-out teams deliver joinery, MEP, finishes and furniture coordination to millimetre accuracy — ready for opening day.',
                'features' => ['Office & workplace fit-outs', 'Retail & hospitality interiors', 'Custom joinery & millwork', 'MEP and lighting installation', 'Turnkey handover'],
                'sort_order' => 5,
            ],
            [
                'name' => 'Project Management',
                'slug' => 'project-management',
                'icon' => 'clipboard',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=1600&auto=format&fit=crop',
                'short_description' => 'Independent planning, cost control and site supervision that keeps your project transparent and accountable.',
                'description' => 'Engage us as your owner\'s representative: feasibility studies, tendering, cost planning, programme management and quality assurance with weekly reporting you can actually trust.',
                'features' => ['Feasibility & cost planning', 'Tendering & contractor selection', 'Programme & risk management', 'Quality & safety supervision', 'Weekly transparent reporting'],
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
