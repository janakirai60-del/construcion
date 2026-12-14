<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompleteSmokeTest extends TestCase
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

    public function test_every_frontend_page_loads(): void
    {
        $service = Service::active()->firstOrFail();
        $project = Project::published()->firstOrFail();
        $post = BlogPost::published()->firstOrFail();

        foreach ([
            '/', '/about', '/services', '/services/'.$service->slug,
            '/projects', '/projects/'.$project->slug, '/gallery', '/team',
            '/blog', '/blog/'.$post->slug, '/contact', '/quote',
            '/sitemap.xml', '/robots.txt',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_every_admin_page_loads_for_admin(): void
    {
        $admin = $this->actingAs($this->admin());

        foreach ([
            '/admin', '/admin/services', '/admin/services/create',
            '/admin/projects', '/admin/projects/create',
            '/admin/blog', '/admin/blog/create',
            '/admin/categories', '/admin/gallery', '/admin/team',
            '/admin/testimonials', '/admin/messages', '/admin/quotes',
            '/admin/users', '/admin/settings', '/admin/profile',
            '/admin/search?q=Ma',
        ] as $url) {
            $admin->get($url)->assertOk();
        }

        $service = Service::firstOrFail();
        $project = Project::firstOrFail();
        $post = BlogPost::firstOrFail();
        $image = GalleryImage::firstOrFail();
        $member = TeamMember::firstOrFail();
        $testimonial = Testimonial::firstOrFail();
        $message = ContactMessage::create([
            'name' => 'Smoke Tester', 'email' => 'smoke@example.com', 'phone' => '+1 555 000 1111',
            'subject' => 'Smoke check', 'message' => 'Please confirm this rendered correctly.',
        ]);
        $quote = QuoteRequest::create([
            'name' => 'Smoke Tester', 'email' => 'smoke2@example.com', 'phone' => '+1 555 000 2222',
            'service_type' => 'General Contracting', 'message' => 'Smoke test quote message here.',
        ]);

        foreach ([
            '/admin/services/'.$service->slug.'/edit',
            '/admin/projects/'.$project->slug.'/edit',
            '/admin/blog/'.$post->slug.'/edit',
            '/admin/gallery/'.$image->id.'/edit',
            '/admin/team/'.$member->id.'/edit',
            '/admin/testimonials/'.$testimonial->id.'/edit',
            '/admin/messages/'.$message->id,
            '/admin/quotes/'.$quote->id,
            '/admin/users/'.$this->admin()->id.'/edit',
        ] as $url) {
            $admin->get($url)->assertOk();
        }
    }

    public function test_authentication_flow(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk()->assertSee('name="_token"', false);

        $this->post('/admin/login', [
            'email' => $this->admin()->email,
            'password' => 'definitely-wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => $this->admin()->email,
            'password' => env('ADMIN_PASSWORD', 'change-me-in-production'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_database_relationships(): void
    {
        $admin = $this->admin();
        $project = Project::published()->firstOrFail();
        $this->assertTrue($project->creator?->is($admin));

        $quote = QuoteRequest::create([
            'name' => 'Relation Check', 'email' => 'rel@example.com', 'phone' => '+1 555 010 1010',
            'service_type' => 'General Contracting',
            'service_id' => Service::where('name', 'General Contracting')->value('id'),
            'message' => 'Relationship verification quote request.',
        ]);
        $this->assertSame('General Contracting', $quote->service->name);

        $this->actingAs($admin)->patch('/admin/quotes/'.$quote->id, ['status' => 'Contacted'])->assertRedirect();
        $this->assertSame($admin->id, $quote->fresh()->handled_by);
        $this->assertTrue($quote->fresh()->handler->is($admin));

        $post = BlogPost::published()->firstOrFail();
        if ($post->user_id) {
            $this->assertNotNull($post->authorUser);
        }

        $this->actingAs($admin)->get('/')->assertOk();
    }

    public function test_service_and_blog_crud_matrix(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', [
            'name' => 'Temporary Service', 'short_description' => 'Short.', 'description' => 'Long description here.',
            'icon' => 'building', 'is_active' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('slug', 'temporary-service')->firstOrFail();

        $this->actingAs($this->admin())->put('/admin/services/'.$service->slug, [
            'name' => 'Temporary Service Updated', 'slug' => 'temporary-service',
            'short_description' => 'Short.', 'description' => 'Updated long description here.',
            'icon' => 'building', 'is_active' => '1',
        ])->assertRedirect(route('admin.services.index'));
        $this->assertSame('Temporary Service Updated', $service->fresh()->name);

        $this->actingAs($this->admin())->delete('/admin/services/'.$service->slug)->assertRedirect();
        $this->assertDatabaseMissing('services', ['slug' => 'temporary-service']);

        $this->actingAs($this->admin())->post('/admin/blog', [
            'title' => 'Temporary Post', 'category' => 'Insights', 'excerpt' => 'Temporary excerpt.',
            'content' => 'Temporary content long enough to publish and then remove.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.blog.index'));

        $post = BlogPost::where('slug', 'temporary-post')->firstOrFail();
        $this->get('/blog/temporary-post')->assertOk();

        $this->actingAs($this->admin())->put('/admin/blog/'.$post->slug, [
            'title' => 'Temporary Post', 'slug' => 'temporary-post', 'category' => 'Insights',
            'excerpt' => 'Temporary excerpt.', 'content' => 'Temporary content long enough to publish and then remove.',
        ])->assertRedirect(route('admin.blog.index'));

        $this->assertFalse($post->fresh()->is_published);
        $this->get('/blog/temporary-post')->assertNotFound();

        $this->actingAs($this->admin())->delete('/admin/blog/'.$post->slug)->assertRedirect();
        $this->assertDatabaseMissing('blog_posts', ['slug' => 'temporary-post']);
    }

    public function test_gallery_and_testimonial_delete(): void
    {
        $this->actingAs($this->admin())->post('/admin/gallery', [
            'title' => 'Delete Me Image', 'category' => 'Commercial',
            'image' => 'https://example.com/delete-me.jpg', 'is_active' => '1',
        ])->assertRedirect(route('admin.gallery.index'));
        $image = GalleryImage::where('title', 'Delete Me Image')->firstOrFail();
        $this->actingAs($this->admin())->delete('/admin/gallery/'.$image->id)->assertRedirect();
        $this->assertDatabaseMissing('gallery_images', ['title' => 'Delete Me Image']);

        $this->actingAs($this->admin())->post('/admin/testimonials', [
            'name' => 'Temp Client', 'role' => 'Tester',
            'content' => 'A testimonial that exists only to verify deletion works correctly.',
            'rating' => 4, 'is_active' => '1',
        ])->assertRedirect(route('admin.testimonials.index'));
        $testimonial = Testimonial::where('name', 'Temp Client')->firstOrFail();
        $this->actingAs($this->admin())->delete('/admin/testimonials/'.$testimonial->id)->assertRedirect();
        $this->assertDatabaseMissing('testimonials', ['name' => 'Temp Client']);
    }

    public function test_profile_avatar_upload(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->put('/admin/profile', [
            'name' => $this->admin()->name,
            'email' => $this->admin()->email,
            'avatar_upload' => UploadedFile::fake()->create('me.jpg', 64, 'image/jpeg'),
        ])->assertRedirect(route('admin.profile.edit'));

        $avatar = $this->admin()->fresh()->avatar;
        $this->assertStringStartsWith('uploads/avatars/', $avatar);
        Storage::disk('public')->assertExists($avatar);

        $this->actingAs($this->admin())->get('/admin/profile')->assertOk()->assertSee('/storage/'.$avatar, false);
    }

    public function test_responsive_design_markers(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('name="viewport"', false)
            ->assertSee('navbar-toggler', false)
            ->assertSee('col-lg-6', false);

        $this->get('/projects')->assertOk()->assertSee('sm:grid-cols-2', false)->assertSee('data-menu-btn', false);
        $this->get('/admin/login')->assertOk()->assertSee('name="viewport"', false);
    }

    public function test_contact_and_quote_forms_render_with_csrf_tokens(): void
    {
        $this->get('/contact')->assertOk()->assertSee('name="_token"', false)->assertSee('name="company_website"', false);
        $this->get('/quote')->assertOk()->assertSee('name="_token"', false)->assertSee('name="form_started_at"', false);
        $this->get('/')->assertOk()->assertSee('name="_token"', false);
    }

    public function test_database_backup_command_creates_backup(): void
    {
        Storage::fake('local');

        $tmp = tempnam(sys_get_temp_dir(), 'mandala-backup-');
        file_put_contents($tmp, 'sqlite-backup-fixture');
        Config::set('database.connections.sqlite.database', $tmp);

        try {
            $exitCode = Artisan::call('mandala:backup', ['--keep' => 14]);
        } finally {
            @unlink($tmp);
        }

        $this->assertSame(0, $exitCode);
        $manifests = collect(Storage::disk('local')->allFiles('backups'))
            ->filter(fn ($file) => str_ends_with($file, 'manifest.json'));
        $this->assertNotEmpty($manifests);
    }
}
