<?php

namespace Tests\Feature;

use App\Models;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['admin.first_admin' => ['email' => 'owner@example.com', 'password' => 'secret-password-1']]);
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
        Storage::fake('local');
    }

    private function owner(): Models\User
    {
        return Models\User::where('email', 'owner@example.com')->firstOrFail();
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/about', '/services', '/services/soup-station', '/projects', '/gallery', '/videos', '/contact', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->getJson('/api/v1/public/categories')->assertOk()->assertJsonPath('success', true);
    }

    public function test_enquiry_is_saved_with_reference_image(): void
    {
        $this->post('/enquiry', ['name' => 'Asha', 'mobile' => '9876543210', 'reference_image' => UploadedFile::fake()->image('ref.jpg')])
            ->assertSessionHas('enquiry_sent');

        $this->assertDatabaseHas('enquiries', ['name' => 'Asha']);
        $this->assertDatabaseCount('enquiry_attachments', 1);
    }

    public function test_spam_bots_are_rejected(): void
    {
        $this->post('/enquiry', ['name' => 'Bot', 'mobile' => '9876543210', 'website' => 'spam'])->assertSessionHasErrors('website');
    }

    public function test_admin_needs_login_and_every_screen_loads(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->actingAs($this->owner());
        $this->get('/admin')->assertOk();
        $this->get('/admin/enquiries')->assertOk();
        $this->get('/admin/settings')->assertOk();
        foreach (array_keys(config('admin.resources')) as $resource) {
            $this->get("/admin/$resource")->assertOk();
            $this->get("/admin/$resource/create")->assertOk();
        }
    }

    public function test_owner_can_publish_a_project_with_photos(): void
    {
        $this->actingAs($this->owner());
        $this->post('/admin/projects', ['title' => 'Royal Wedding Buffet', 'category_id' => Models\Category::value('id'), 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $project = Models\Project::firstOrFail();

        $this->post("/admin/projects/{$project->id}/images", ['images' => [UploadedFile::fake()->image('a.jpg', 2400, 1600)]])
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists($project->images()->firstOrFail()->image);
        $this->get('/projects/'.$project->slug)->assertOk()->assertSee('Royal Wedding Buffet');
    }

    public function test_editor_cannot_manage_users(): void
    {
        $editor = Models\User::create(['name' => 'Ed', 'email' => 'ed@example.com', 'password' => 'secret-password-2', 'role_id' => Models\Role::where('name', 'Editor')->value('id')]);

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
    }
}
