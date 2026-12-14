<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRbacTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->superAdmin = User::where('email', env('ADMIN_EMAIL', 'admin@mandalaconstruction.com'))->firstOrFail();
        $this->admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->editor = User::factory()->create(['role' => UserRole::Editor]);
    }

    public function test_seeded_admin_is_super_admin(): void
    {
        $this->assertTrue($this->superAdmin->isSuperAdmin());
        $this->assertTrue($this->superAdmin->hasPermission('*'));
        $this->assertTrue($this->superAdmin->role->canManageUsers());
    }

    public function test_editor_can_manage_blog_but_not_services_or_users(): void
    {
        $this->actingAs($this->editor)->get('/admin/blog')->assertOk();
        $this->actingAs($this->editor)->post('/admin/blog', [
            'title' => 'Editor Article',
            'excerpt' => 'Written by the editor role in tests.',
            'content' => str_repeat('Editor content paragraph. ', 10),
            'category' => 'Insights',
            'is_published' => '1',
        ])->assertRedirect(route('admin.blog.index'));

        $this->assertDatabaseHas('blog_posts', ['title' => 'Editor Article', 'user_id' => $this->editor->id]);

        $this->actingAs($this->editor)->get('/admin/services')->assertForbidden();
        $this->actingAs($this->editor)->get('/admin/quotes')->assertForbidden();
        $this->actingAs($this->editor)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_manage_content_and_enquiries_but_not_users(): void
    {
        $this->actingAs($this->admin)->get('/admin/services')->assertOk();
        $this->actingAs($this->admin)->get('/admin/projects')->assertOk();
        $this->actingAs($this->admin)->get('/admin/messages')->assertOk();
        $this->actingAs($this->admin)->get('/admin/quotes')->assertOk();
        $this->actingAs($this->admin)->get('/admin/users')->assertForbidden();
        $this->actingAs($this->admin)->post('/admin/users', [
            'name' => 'Blocked User',
            'email' => 'blocked@example.com',
            'password' => 'Password1234',
            'password_confirmation' => 'Password1234',
            'role' => 'editor',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'blocked@example.com']);
    }

    public function test_super_admin_can_create_and_delete_users(): void
    {
        $this->actingAs($this->superAdmin)->post('/admin/users', [
            'name' => 'New Editor',
            'email' => 'new-editor@example.com',
            'password' => 'Password1234',
            'password_confirmation' => 'Password1234',
            'role' => 'editor',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'new-editor@example.com')->firstOrFail();
        $this->assertSame(UserRole::Editor, $created->role);

        $this->actingAs($this->superAdmin)
            ->delete('/admin/users/'.$created->id)
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['email' => 'new-editor@example.com']);
    }

    public function test_super_admin_cannot_delete_own_account(): void
    {
        $this->actingAs($this->superAdmin)
            ->delete('/admin/users/'.$this->superAdmin->id)
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $this->superAdmin->id]);
    }

    public function test_admin_can_create_service_with_generated_slug_and_features(): void
    {
        $this->actingAs($this->admin)->post('/admin/services', [
            'name' => 'MEP Installation',
            'short_description' => 'Mechanical, electrical and plumbing installation.',
            'description' => 'Full building services installation.',
            'icon' => 'tools',
            'features_text' => "Design coordination\nTesting & commissioning",
            'is_active' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('name', 'MEP Installation')->firstOrFail();
        $this->assertSame('mep-installation', $service->slug);
        $this->assertSame(['Design coordination', 'Testing & commissioning'], $service->features);
        $this->assertTrue($service->is_active);
    }

    public function test_admin_can_create_project_and_creator_relationship_is_set(): void
    {
        $this->actingAs($this->admin)->post('/admin/projects', [
            'title' => 'Riverside Office Park',
            'category' => 'Commercial',
            'location' => 'Austin, TX',
            'status' => 'Ongoing',
            'year' => 2026,
            'is_featured' => '1',
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::where('title', 'Riverside Office Park')->firstOrFail();
        $this->assertSame('riverside-office-park', $project->slug);
        $this->assertTrue($project->creator->is($this->admin));
    }

    public function test_quote_request_links_to_service_relationship(): void
    {
        $this->post('/quote', [
            'name' => 'Relation Tester',
            'email' => 'relation@example.com',
            'phone' => '+1 555 010 1010',
            'service_type' => 'General Contracting',
            'budget_range' => '$150,000 - $500,000',
            'location' => 'Austin, TX',
            'message' => 'Office fit-out project for a leased commercial unit in downtown Austin.',
        ])->assertRedirect(route('quote'));

        $quote = QuoteRequest::where('email', 'relation@example.com')->firstOrFail();
        $this->assertSame('General Contracting', $quote->service->name);
    }

    public function test_viewing_message_sets_handler_relationship(): void
    {
        $message = ContactMessage::create([
            'name' => 'Handler Tester',
            'email' => 'handler@example.com',
            'subject' => 'Relationship check',
            'message' => 'Please confirm the handler relationship is recorded.',
        ]);

        $this->actingAs($this->admin)->get('/admin/messages/'.$message->id)->assertOk();

        $this->assertTrue($message->fresh()->handler->is($this->admin));
        $this->assertTrue($message->fresh()->is_read);
    }

    public function test_blog_post_author_relationship(): void
    {
        $post = BlogPost::where('slug', 'questions-before-hiring-a-general-contractor')->firstOrFail();

        $this->actingAs($this->editor)->patch('/admin/blog/'.$post->slug, [
            'title' => $post->title,
            'excerpt' => $post->excerpt,
            'content' => $post->content,
            'category' => $post->category,
            'user_id' => $this->editor->id,
            'is_published' => '1',
        ])->assertRedirect(route('admin.blog.index'));

        $this->assertTrue($post->fresh()->authorUser->is($this->editor));
    }

    public function test_user_form_request_validation_rejects_weak_password(): void
    {
        $this->actingAs($this->superAdmin)->post('/admin/users', [
            'name' => 'Weak Password',
            'email' => 'weak@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
            'role' => 'admin',
        ])->assertSessionHasErrors('password');
    }
}
