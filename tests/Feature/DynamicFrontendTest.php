<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicFrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', env('ADMIN_EMAIL', 'admin@mandalaconstruction.com'))->firstOrFail();
    }

    private function settingsPayload(array $overrides = []): array
    {
        return array_merge([
            'company_name' => 'Mandala Construction',
            'tagline' => 'Building Landmarks. Engineering Trust.',
            'description' => 'Premium general contracting delivered on time and on budget.',
            'phone' => '+1 (555) 014-2200',
            'email' => 'info@mandalaconstruction.com',
            'address' => '1200 Builders Avenue, Suite 400, Austin, TX 78701',
            'hours' => 'Mon - Fri: 8:00 AM - 6:00 PM',
            'license' => 'Licensed & Insured - TX GC License #MC-2026-0481',
            'hero_image' => 'https://example.com/hero.jpg',
            'about_image' => 'https://example.com/about.jpg',
            'facebook' => 'https://facebook.com/mandala',
            'instagram' => '',
            'linkedin' => '',
            'twitter' => '',
            'stats' => [
                ['value' => 21, 'suffix' => '+', 'label' => 'Years of Experience'],
                ['value' => 777, 'suffix' => '+', 'label' => 'Projects Completed'],
                ['value' => 320, 'suffix' => '+', 'label' => 'Skilled Professionals'],
                ['value' => 98, 'suffix' => '%', 'label' => 'Client Satisfaction'],
            ],
        ], $overrides);
    }

    public function test_admin_settings_changes_appear_on_public_site(): void
    {
        $this->actingAs($this->admin())
            ->put('/admin/settings', $this->settingsPayload([
                'phone' => '+1 (555) 313-3737',
                'description' => 'Elevation Builders Co — premium contracting, DB-driven description.',
            ]))
            ->assertRedirect(route('admin.settings.edit'));

        $this->get('/')
            ->assertOk()
            ->assertSee('+1 (555) 313-3737')
            ->assertSee('DB-driven description')
            ->assertSee('data-counter="777"', false);
    }

    public function test_new_service_appears_on_services_page_homepage_and_footer(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/services', [
                'name' => 'Historic Restoration',
                'short_description' => 'Faithful restoration of heritage structures.',
                'description' => 'Specialist conservation and restoration works.',
                'icon' => 'building',
                'is_active' => '1',
                'sort_order' => 42,
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->get('/services')->assertOk()->assertSee('Historic Restoration');
        $this->get('/')->assertOk()->assertSee('Historic Restoration');
        $this->get('/services/historic-restoration')->assertOk()->assertSee('Historic Restoration');
    }

    public function test_new_published_project_and_category_appear_publicly(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/categories', ['name' => 'Civic Works', 'type' => 'project', 'sort_order' => 9])
            ->assertRedirect(route('admin.categories.index'));

        $this->actingAs($this->admin())
            ->post('/admin/projects', [
                'title' => 'Riverside Civic Library',
                'category' => 'Civic Works',
                'location' => 'Fort Worth, TX',
                'description' => 'A two-storey public library delivered for the city.',
                'status' => 'Completed',
                'start_date' => '2024-02-01',
                'completion_date' => '2025-10-20',
                'is_published' => '1',
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Riverside Civic Library')
            ->assertSee('Civic Works');

        $this->get('/projects?category=Civic+Works')
            ->assertOk()
            ->assertSee('Riverside Civic Library');

        $this->get('/projects/riverside-civic-library')
            ->assertOk()
            ->assertSee('Feb 1, 2024')
            ->assertSee('Oct 20, 2025');
    }

    public function test_new_team_testimonial_and_blog_post_appear_publicly(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/team', [
                'name' => 'Priya Shah',
                'role' => 'Structural Engineer',
                'is_active' => '1',
            ])->assertRedirect(route('admin.team.index'));

        $this->get('/team')->assertOk()->assertSee('Priya Shah');
        $this->get('/about')->assertOk()->assertSee('Priya Shah');

        $this->actingAs($this->admin())
            ->post('/admin/testimonials', [
                'name' => 'Dana Whitfield',
                'role' => 'Developer, Whitfield Group',
                'content' => 'Mandala handed over our logistics facility three weeks early without compromising a single finish.',
                'rating' => 5,
                'is_active' => '1',
            ])->assertRedirect(route('admin.testimonials.index'));

        $this->get('/')->assertOk()->assertSee('Dana Whitfield');

        $this->actingAs($this->admin())
            ->post('/admin/blog', [
                'title' => 'Spring 2026 Market Outlook',
                'category' => 'Insights',
                'excerpt' => 'What rising material costs mean for commercial builds this year.',
                'content' => "Steel and timber pricing continues to move.\n\nProgrammes locked early are performing best.",
                'is_published' => '1',
            ])->assertRedirect(route('admin.blog.index'));

        $this->get('/blog')->assertOk()->assertSee('Spring 2026 Market Outlook');
        $this->get('/')->assertOk()->assertSee('Spring 2026 Market Outlook');
    }

    public function test_admin_gallery_and_category_changes_appear_on_gallery_page(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/gallery', [
                'title' => 'Atrium Steelwork',
                'category' => 'Construction',
                'image' => 'https://example.com/atrium.jpg',
                'is_active' => '1',
            ])->assertRedirect(route('admin.gallery.index'));

        $this->get('/gallery')->assertOk()->assertSee('Atrium Steelwork');
    }

    public function test_stats_are_stored_in_settings_table(): void
    {
        $this->actingAs($this->admin())
            ->put('/admin/settings', $this->settingsPayload())
            ->assertRedirect(route('admin.settings.edit'));

        $stats = json_decode((string) Setting::getValue('stats'), true);
        $this->assertSame(777, $stats[1]['value']);
        $this->assertSame('Projects Completed', $stats[1]['label']);
    }
}
