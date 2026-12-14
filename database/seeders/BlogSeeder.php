<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => '5 Questions to Ask Before Hiring a General Contractor',
                'slug' => 'questions-before-hiring-a-general-contractor',
                'category' => 'Guides',
                'author' => 'Sarah Thompson',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=1600&auto=format&fit=crop',
                'excerpt' => 'Choosing the right contractor decides whether your project feels exciting or exhausting. These five questions expose quality, honesty and capability before you sign.',
                'content' => "Choosing the right general contractor decides whether your project feels exciting or exhausting. Before you sign anything, ask how many similar projects the firm has delivered in the last three years — and then actually call the references.\n\nNext, insist on a fully itemised estimate. A single lump-sum number tells you nothing about where your money goes. A credible contractor will break down structure, finishes, allowances and contingencies line by line, and will put variations in writing before approving extra work.\n\nThird, ask who will personally manage your site. You are not hiring a logo; you are hiring a project manager and a site engineer. Their names, qualifications and availability should be in the contract, not decided after mobilisation.\n\nFourth, confirm licensing, insurance and safety record in writing — including workers' compensation and builder's risk cover with you named as an interested party. Finally, ask for the programme: milestones, not just a completion date, plus exactly how often you will receive written progress, cost and safety reporting.\n\nAt Mandala Construction we welcome every one of these questions. They are the same standards we hold our own subcontractors to, and they are why 94% of our work comes from repeat clients and referrals.",
                'days_ago' => 4,
            ],
            [
                'title' => 'How to Budget a Commercial Construction Project Without Surprises',
                'slug' => 'how-to-budget-commercial-construction',
                'category' => 'Insights',
                'author' => 'Michael Chen',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1600&auto=format&fit=crop',
                'excerpt' => 'Most budget overruns are decided long before site work begins. Here is how experienced developers structure contingency, escalation and allowances from day one.',
                'content' => "Most commercial budget overruns are decided long before the first shovel hits the ground. The developers who finish on budget share one habit: they budget for the project they might actually build, not the optimistic version in the feasibility brochure.\n\nStart with three layers. First, the base build cost from an elemental cost plan — substructure, superstructure, envelope, services and finishes measured separately. Second, allowances for the things clients always change: tenant fit-out standards, IT infrastructure, and joinery upgrades. Third, a genuine contingency of 7.5 to 10 percent held by you, not hidden inside the contractor's price.\n\nEscalation deserves its own line. On an 18-month programme, labour and materials movement of 3 to 5 percent per year is normal, and locking it into the tender validity period protects both sides from mid-project renegotiation.\n\nFinally, reconcile monthly. Compare committed cost against the budget at every valuation, and forecast the final account as incurred cost plus remaining work at current rates. When our clients see that single page every month, there are no surprises at handover — only buildings.",
                'days_ago' => 11,
            ],
            [
                'title' => 'Sustainable Building Materials: A Practical Guide for 2026',
                'slug' => 'sustainable-building-materials-guide-2026',
                'category' => 'Sustainability',
                'author' => 'Elena Rodriguez',
                'image' => 'https://images.unsplash.com/photo-1487958449943-2429e8be8625?q=80&w=1600&auto=format&fit=crop',
                'excerpt' => 'Mass timber, low-carbon concrete and recycled steel are no longer niche. We break down what actually performs, what it costs, and where it saves money over the building life.',
                'content' => "Sustainable materials have crossed the line from conscience purchase to commercial advantage. Tenants pay premiums for certified buildings, lenders price green loans keenly, and regulators keep tightening operational energy codes. The question is no longer whether to build sustainably, but where the performance actually lies.\n\nMass timber now spans office floors and mid-rise residential with better fire engineering than its reputation suggests, while storing carbon for the life of the building. Low-carbon concrete mixes, using supplementary cementitious materials, can cut embodied emissions by 30 to 50 percent with no strength penalty at 56 days. Recycled-content steel is mature, infinitely recyclable and available from every major fabricator.\n\nThe trap is specifying labels instead of outcomes. Ask for environmental product declarations, whole-life carbon numbers, and a maintenance plan: a 'green' facade coating that needs replacement in six years is worse than a conventional one that lasts twenty.\n\nOur studio designs to whole-life value on every project, and we publish the embodied carbon of structure on our civic and commercial completions. Sustainability that survives contact with a budget meeting is simply good engineering.",
                'days_ago' => 18,
            ],
            [
                'title' => 'Behind the Scenes: Delivering the Meridian Business Tower Six Weeks Early',
                'slug' => 'behind-the-scenes-meridian-business-tower',
                'category' => 'Company News',
                'author' => 'Arjun Mandala',
                'image' => 'https://images.unsplash.com/photo-1449157291145-7efd050a4d0e?q=80&w=1600&auto=format&fit=crop',
                'excerpt' => 'A 14-storey tower, 145,000 square feet and an immovable tenant deadline. Our project director shares the three decisions that bought back six weeks.',
                'content' => "Every large project has a moment where the programme either slips quietly or gets defended loudly. On the Meridian Business Tower — 14 storeys, three basement levels and a tenant whose lease start date could not move — we decided to defend it loudly, starting with the facade.\n\nFirst, we fabricated the unitised curtain wall off-site in parallel with the structure, in factory conditions, and sequenced installation floor-by-floor directly behind the concrete crew. That single decision removed eleven weeks of weather exposure from the critical path.\n\nSecond, we ran the services risers as prefabricated modules. Plumbing, electrical containment and ductwork arrived tested and labelled, cutting on-floor MEP duration by a third and, just as importantly, removing the rework that usually hides above ceilings.\n\nThird, we froze finishes at week twenty. No upgrade survived unless it was programme-neutral, and the client still got the stone and timber specification they had sold internally — because we had value-engineered the alternatives in month two, not month twelve.\n\nThe result: handover six weeks early, a LEED Gold rating, and a tenant who opened on day one. Speed, done properly, is not rushing. It is removing everything that was never adding value.",
                'days_ago' => 25,
            ],
            [
                'title' => 'Renovation or Rebuild? A Decision Framework for Existing Buildings',
                'slug' => 'renovation-vs-rebuild-decision-guide',
                'category' => 'Guides',
                'author' => 'Sarah Thompson',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=1600&auto=format&fit=crop',
                'excerpt' => 'Older buildings hold embodied carbon, planning consent and location value that demolition throws away. Use this framework to decide — with numbers — whether to renovate or rebuild.',
                'content' => "When a building reaches the end of its first life, the renovation-versus-rebuild decision is usually argued on sentiment. It should be argued on four numbers: structural remaining life, code compliance cost, operational energy, and whole-life carbon.\n\nStart with a condition survey. If the frame and foundations have 40-plus years of residual life — common in well-built post-war structures — renovation usually wins on carbon immediately, because the existing frame is the largest embodied-carbon saving available to any project.\n\nThen price the code gap honestly. Fire egress, accessibility, seismic strengthening and energy upgrades can consume 60 percent of a rebuild budget on older assets. If compliance works exceed roughly 55 to 65 percent of equivalent new-build cost, the economic case flips.\n\nOperational energy is the third test. A renovated building that cannot meet modern thermal standards will pay its penalty every month for decades. Model it: sometimes a deep retrofit with new envelope and systems beats demolition on both cost and carbon; sometimes it cannot, and replacement is the responsible answer.\n\nBring us the building and we will run all four numbers before recommending either path. About half our advisory work concludes 'renovate' — which is exactly why clients trust the other half when we say 'rebuild'.",
                'days_ago' => 34,
            ],
            [
                'title' => 'Zero Lost-Time Injuries: How Mandala Runs a Safe Site',
                'slug' => 'zero-lost-time-injuries-site-safety',
                'category' => 'Company News',
                'author' => 'Michael Chen',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=1600&auto=format&fit=crop',
                'excerpt' => '2.4 million man-hours without a lost-time injury is not luck. Our operations director explains the daily systems behind the statistic.',
                'content' => "2.4 million man-hours without a lost-time injury is not luck, and it is not a poster in the site cabin. It is a set of boring, daily systems executed by people who are empowered to stop work.\n\nEvery shift begins with a toolbox talk specific to that day's tasks — not a generic safety lecture. Lifting plans are engineered, not improvised. Edge protection goes in before the work that needs it, screens are closed before concrete is poured, and plant movements are segregated from pedestrians by physical barriers, not paint lines.\n\nSupervisors carry stop-work authority and are measured on near-miss reporting, because a site reporting many near-misses is a site learning fast. We audit internal work weekly, invite client and third-party audits monthly, and publish leading indicators — inspections completed, training hours, corrective actions closed — alongside programme reporting.\n\nThe commercial truth is that safe sites are also productive sites. Crews who trust the system plan better, coordinate earlier and hand over cleaner projects. Safety at Mandala is not a department. It is the way the work gets done.",
                'days_ago' => 42,
            ],
        ];

        foreach ($posts as $post) {
            $daysAgo = $post['days_ago'];
            unset($post['days_ago']);
            $post['published_at'] = Carbon::now()->subDays($daysAgo);
            $post['is_published'] = true;
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
