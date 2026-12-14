<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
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

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Cedar Point School',
            'category' => 'Public',
            'location' => 'Denver, CO',
            'client' => 'Denver Schools',
            'description' => 'A new two-storey primary school with classrooms, a library and sports hall for 600 pupils.',
            'status' => 'Planned',
            'start_date' => '2027-03-01',
            'completion_date' => '2028-06-15',
            'budget_display' => '$21M',
            'area_display' => '74,000 sq ft',
            'sort_order' => 20,
        ], $overrides);
    }

    public function test_admin_can_create_draft_project_hidden_from_public(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/projects', $this->payload())
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::where('slug', 'cedar-point-school')->firstOrFail();
        $this->assertFalse($project->is_published);
        $this->assertSame('2027-03-01', $project->start_date->format('Y-m-d'));
        $this->assertSame(2028, $project->year);

        $this->get('/projects/cedar-point-school')->assertNotFound();
        $this->get('/projects')->assertDontSee('Cedar Point School');
    }

    public function test_admin_can_publish_and_unpublish_project(): void
    {
        $this->actingAs($this->admin())->post('/admin/projects', $this->payload())->assertRedirect();
        $project = Project::where('slug', 'cedar-point-school')->firstOrFail();

        $this->actingAs($this->admin())
            ->patch(route('admin.projects.publish', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertTrue($project->fresh()->is_published);
        $this->assertNotNull($project->fresh()->published_at);

        $this->get('/projects/cedar-point-school')
            ->assertOk()
            ->assertSee('Cedar Point School')
            ->assertSee('Mar 1, 2027')
            ->assertSee('Jun 15, 2028');

        $this->actingAs($this->admin())
            ->patch(route('admin.projects.publish', $project))
            ->assertRedirect();

        $this->assertFalse($project->fresh()->is_published);
        $this->get('/projects/cedar-point-school')->assertNotFound();
    }

    public function test_completion_date_must_be_after_start_date(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/projects', $this->payload([
                'start_date' => '2028-06-15',
                'completion_date' => '2027-03-01',
            ]))
            ->assertSessionHasErrors('completion_date');
    }

    public function test_admin_can_upload_featured_and_multiple_gallery_images(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/projects', $this->payload([
                'is_published' => '1',
                'image_upload' => UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg'),
                'gallery_uploads' => [
                    UploadedFile::fake()->create('one.jpg', 100, 'image/jpeg'),
                    UploadedFile::fake()->create('two.jpg', 100, 'image/jpeg'),
                ],
            ]))
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::where('slug', 'cedar-point-school')->firstOrFail();
        $this->assertStringStartsWith('uploads/projects/', $project->image);
        Storage::disk('public')->assertExists($project->image);
        $this->assertCount(2, $project->gallery);

        foreach ($project->gallery as $path) {
            $this->assertStringStartsWith('uploads/projects/gallery/', $path);
            Storage::disk('public')->assertExists($path);
        }

        $this->get('/projects/cedar-point-school')
            ->assertOk()
            ->assertSee('/storage/'.$project->image, false);
    }

    public function test_public_category_and_status_filters(): void
    {
        $seeded = Project::where('slug', 'meridian-business-tower')->firstOrFail();
        $this->assertTrue($seeded->is_published);

        $this->get('/projects?category=Commercial')
            ->assertOk()
            ->assertSee('Meridian Business Tower')
            ->assertDontSee('The Palm Residences');

        $this->get('/projects?status=Ongoing')
            ->assertOk()
            ->assertSee('Union Station Redevelopment')
            ->assertDontSee('Meridian Business Tower');
    }

    public function test_unpublished_featured_project_not_on_homepage(): void
    {
        $project = Project::where('slug', 'meridian-business-tower')->firstOrFail();
        $project->update(['is_published' => false]);

        $this->get('/')->assertDontSee('Meridian Business Tower');
        $this->get('/projects/meridian-business-tower')->assertNotFound();
    }

    public function test_admin_can_edit_and_delete_project(): void
    {
        $this->actingAs($this->admin())->post('/admin/projects', $this->payload(['is_published' => '1']))->assertRedirect();
        $project = Project::where('slug', 'cedar-point-school')->firstOrFail();

        $this->actingAs($this->admin())
            ->put('/admin/projects/'.$project->slug, $this->payload([
                'title' => 'Cedar Point Academy',
                'slug' => 'cedar-point-school',
                'status' => 'Ongoing',
                'completion_date' => null,
                'is_published' => '1',
            ]))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertSame('Cedar Point Academy', $project->fresh()->title);
        $this->assertSame('Ongoing', $project->fresh()->status);

        $this->actingAs($this->admin())
            ->delete('/admin/projects/'.$project->slug)
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('projects', ['slug' => 'cedar-point-school']);
    }
}
