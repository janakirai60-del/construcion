<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_team_and_blog_pages_load(): void
    {
        $this->get('/team')
            ->assertOk()
            ->assertSee('Meet Our Team')
            ->assertSee('Arjun Mandala')
            ->assertSee('Rachel Novak');

        $this->get('/about')
            ->assertOk()
            ->assertSee('Meet the Full Team');

        $this->get('/blog')
            ->assertOk()
            ->assertSee('The Mandala Blog')
            ->assertSee('5 Questions to Ask Before Hiring a General Contractor');
    }

    public function test_blog_detail_page_loads_by_slug(): void
    {
        $post = BlogPost::where('slug', 'sustainable-building-materials-guide-2026')->firstOrFail();

        $this->get('/blog/'.$post->slug)
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('Written by');
    }

    public function test_blog_category_filter_works(): void
    {
        $this->get('/blog?category=Guides')
            ->assertOk()
            ->assertSee('Renovation or Rebuild?')
            ->assertDontSee('Sustainable Building Materials');

        $this->get('/blog?category=Sustainability')
            ->assertOk()
            ->assertSee('Sustainable Building Materials')
            ->assertDontSee('Renovation or Rebuild?');
    }

    public function test_unpublished_blog_post_returns_404(): void
    {
        BlogPost::create([
            'title' => 'Secret Draft Post',
            'slug' => 'secret-draft-post',
            'excerpt' => 'Draft excerpt.',
            'content' => 'Draft content that must never be visible to visitors.',
            'category' => 'Insights',
            'is_published' => false,
        ]);

        $this->get('/blog/secret-draft-post')->assertNotFound();
        $this->get('/blog')->assertDontSee('Secret Draft Post');
    }

    public function test_home_page_loads_with_seeded_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Building')
            ->assertSee('General Contracting')
            ->assertSee('Meridian Business Tower')
            ->assertSee('testimonialCarousel')
            ->assertSee('Latest Insights')
            ->assertSee('data-counter');
    }

    public function test_about_services_projects_and_gallery_pages_load(): void
    {
        $this->get('/about')->assertOk()->assertSee('Our Story');
        $this->get('/services')->assertOk()->assertSee('General Contracting');
        $this->get('/projects')->assertOk()->assertSee('Meridian Business Tower');
        $this->get('/gallery')->assertOk()->assertSee('Project Gallery');
        $this->get('/contact')->assertOk()->assertSee('Send Us a Message');
        $this->get('/quote')->assertOk()->assertSee('Project Details');
    }

    public function test_service_detail_page_loads_by_slug(): void
    {
        $service = Service::where('slug', 'general-contracting')->firstOrFail();

        $this->get('/services/'.$service->slug)
            ->assertOk()
            ->assertSee($service->name)
            ->assertSee('What Is Included');
    }

    public function test_project_detail_page_loads_by_slug(): void
    {
        $project = Project::where('slug', 'meridian-business-tower')->firstOrFail();

        $this->get('/projects/'.$project->slug)
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee('Project Facts');
    }

    public function test_project_category_filter_works(): void
    {
        $this->get('/projects?category=Residential')
            ->assertOk()
            ->assertSee('The Palm Residences')
            ->assertDontSee('Meridian Business Tower');
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/contact', [
            'name' => 'Jane Citizen',
            'email' => 'jane@example.com',
            'phone' => '+1 555 010 2030',
            'subject' => 'New build enquiry',
            'message' => 'I would like to discuss a new residential build on my land.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Citizen',
            'email' => 'jane@example.com',
            'subject' => 'New build enquiry',
        ]);
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_contact_form_validates_input(): void
    {
        $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_quote_form_stores_request(): void
    {
        $this->post('/quote', [
            'name' => 'John Builder',
            'email' => 'john@example.com',
            'phone' => '+1 555 999 8888',
            'service_type' => 'General Contracting',
            'budget_range' => '$150,000 - $500,000',
            'location' => 'Austin, TX',
            'preferred_date' => now()->addMonth()->toDateString(),
            'message' => 'Warehouse conversion project.',
        ])->assertRedirect(route('quote'));

        $this->assertDatabaseHas('quote_requests', [
            'name' => 'John Builder',
            'service_type' => 'General Contracting',
            'status' => 'New',
        ]);
        $this->assertSame(1, QuoteRequest::count());
    }

    public function test_admin_pages_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/messages')->assertRedirect(route('admin.login'));
        $this->get('/admin/quotes')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $admin = User::where('email', env('ADMIN_EMAIL', 'admin@mandalaconstruction.com'))->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard');

        $this->post('/admin/logout')->assertRedirect(route('home'));
    }

    public function test_admin_can_update_quote_status(): void
    {
        $admin = User::firstOrFail();
        $quote = QuoteRequest::create([
            'name' => 'Status Tester',
            'email' => 'status@example.com',
            'phone' => '5550100',
            'service_type' => 'General Contracting',
            'status' => 'New',
        ]);

        $this->actingAs($admin)
            ->patch('/admin/quotes/'.$quote->id, ['status' => 'Under Review'])
            ->assertRedirect();

        $this->assertSame('Under Review', $quote->fresh()->status);
    }
}
