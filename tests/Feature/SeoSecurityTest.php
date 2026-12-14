<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeoSecurityTest extends TestCase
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

    public function test_sitemap_contains_all_public_pages_and_models(): void
    {
        $project = Project::published()->firstOrFail();
        $post = BlogPost::published()->firstOrFail();

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');

        $response->assertSee(url('/'), false);
        $response->assertSee(route('projects.show', $project, false), false);
        $response->assertSee(route('blog.show', $post, false), false);
        $response->assertSee('/services/', false);
    }

    public function test_robots_txt_disallows_admin_and_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin/')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_homepage_has_dynamic_meta_og_canonical_and_schema(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('GeneralContractor', false);
    }

    public function test_project_detail_uses_project_image_for_og(): void
    {
        $project = Project::published()->firstOrFail();

        $this->get('/projects/'.$project->slug)
            ->assertOk()
            ->assertSee('og:image', false)
            ->assertSee(e($project->image_url), false);
    }

    public function test_admin_pages_are_noindex(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('noindex, nofollow');
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/gallery', [
                'title' => 'Malicious Upload',
                'category' => 'Commercial',
                'image_upload' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('image_upload');
    }

    public function test_weak_password_is_rejected_on_profile_update(): void
    {
        $this->actingAs($this->admin())
            ->put('/admin/profile', [
                'name' => $this->admin()->name,
                'email' => $this->admin()->email,
                'password' => 'weakpass',
                'password_confirmation' => 'weakpass',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_lazy_loading_on_listing_images(): void
    {
        $this->get('/projects')->assertOk()->assertSee('loading="lazy"', false);
        $this->get('/blog')->assertOk()->assertSee('loading="lazy"', false);
    }
}
