<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    private function editor(): User
    {
        return User::factory()->create(['role' => UserRole::Editor]);
    }

    public function test_admin_can_crud_categories(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/categories')->assertOk()->assertSee('Commercial');

        $this->actingAs($this->admin())
            ->post('/admin/categories', [
                'name' => 'Civic Works',
                'type' => 'project',
                'sort_order' => 9,
            ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'civic-works', 'type' => 'project']);

        $category = Category::where('slug', 'civic-works')->firstOrFail();

        $this->actingAs($this->admin())
            ->put('/admin/categories/'.$category->id, [
                'name' => 'Civic Works Updated',
                'slug' => 'civic-works',
                'type' => 'project',
                'sort_order' => 10,
            ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Civic Works Updated']);

        $this->actingAs($this->admin())
            ->delete('/admin/categories/'.$category->id)
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['slug' => 'civic-works']);
    }

    public function test_editor_cannot_access_new_modules(): void
    {
        foreach (['/admin/categories', '/admin/gallery', '/admin/team', '/admin/testimonials', '/admin/settings'] as $url) {
            $this->actingAs($this->editor())->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_upload_gallery_image(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/gallery', [
                'title' => 'Uploaded Tower Shot',
                'category' => 'Commercial',
                'image_upload' => UploadedFile::fake()->create('tower.jpg', 120, 'image/jpeg'),
                'is_active' => '1',
                'sort_order' => 3,
            ], ['Accept' => 'text/html'])
            ->assertRedirect(route('admin.gallery.index'));

        $image = GalleryImage::where('title', 'Uploaded Tower Shot')->firstOrFail();
        $this->assertStringStartsWith('uploads/gallery/', $image->image);
        Storage::disk('public')->assertExists($image->image);
        $this->assertStringContainsString('/storage/', $image->image_url);
    }

    public function test_admin_can_crud_team_and_testimonials(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/team', [
                'name' => 'Jamie Rivera',
                'role' => 'Site Engineer',
                'image' => 'https://example.com/jamie.jpg',
                'is_active' => '1',
            ])->assertRedirect(route('admin.team.index'));
        $this->assertDatabaseHas('team_members', ['name' => 'Jamie Rivera']);

        $member = TeamMember::where('name', 'Jamie Rivera')->firstOrFail();
        $this->actingAs($this->admin())->delete('/admin/team/'.$member->id)->assertRedirect();
        $this->assertDatabaseMissing('team_members', ['name' => 'Jamie Rivera']);

        $this->actingAs($this->admin())
            ->post('/admin/testimonials', [
                'name' => 'Pat Morgan',
                'role' => 'Client',
                'content' => 'Mandala delivered our headquarters ahead of schedule and on budget, with excellent communication throughout the build.',
                'rating' => 5,
                'is_active' => '1',
            ])->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseHas('testimonials', ['name' => 'Pat Morgan']);
    }

    public function test_admin_can_update_settings_and_profile(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/admin/settings', [
                'company_name' => 'Mandala Construction',
                'tagline' => 'Built on trust.',
                'phone' => '+1 (555) 010-2030',
                'email' => 'hello@mandalaconstruction.com',
                'address' => '100 Builder Way, Suite 4',
                'hours' => 'Mon–Fri 8:00–17:00',
                'license' => 'Licensed & Insured',
                'hero_image' => 'https://example.com/hero.jpg',
                'about_image' => 'https://example.com/about.jpg',
                'facebook' => 'https://facebook.com/mandala',
                'instagram' => '',
                'linkedin' => '',
                'twitter' => '',
            ], ['Accept' => 'text/html'])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('+1 (555) 010-2030', Setting::getValue('phone'));

        $this->actingAs($admin)
            ->put('/admin/profile', [
                'name' => 'Mandala Admin',
                'email' => $admin->email,
            ])->assertRedirect(route('admin.profile.edit'));

        $this->assertSame('Mandala Admin', $admin->fresh()->name);
    }

    public function test_global_search_finds_projects(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/search?q=Mandala')
            ->assertOk()
            ->assertSee('Search');
    }

    public function test_all_admin_module_pages_load(): void
    {
        $admin = $this->admin();
        $category = Category::firstOrFail();
        $image = GalleryImage::firstOrFail();
        $member = TeamMember::firstOrFail();
        $testimonial = Testimonial::firstOrFail();

        foreach ([
            '/admin',
            '/admin/categories',
            '/admin/categories/create',
            '/admin/categories/'.$category->id.'/edit',
            '/admin/gallery',
            '/admin/gallery/create',
            '/admin/gallery/'.$image->id.'/edit',
            '/admin/team',
            '/admin/team/create',
            '/admin/team/'.$member->id.'/edit',
            '/admin/testimonials',
            '/admin/testimonials/create',
            '/admin/testimonials/'.$testimonial->id.'/edit',
            '/admin/settings',
            '/admin/profile',
            '/admin/search?q=Ma',
            '/admin/projects/create',
            '/admin/blog/create',
            '/admin/services/create',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
