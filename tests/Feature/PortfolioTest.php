<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function project(array $attrs = []): Project
    {
        static $n = 0;
        $n++;

        return Project::create(array_merge([
            'title' => "Project Uji {$n}",
            'slug' => "project-uji-{$n}",
            'description' => 'Deskripsi project untuk pengujian.',
            'status' => 'published',
        ], $attrs));
    }

    // ---------- Halaman publik ----------

    public function test_all_public_pages_open_and_share_one_navbar(): void
    {
        $project = $this->project();

        foreach (['/', '/about', '/experience', '/education', '/projects', '/contact', "/projects/{$project->slug}"] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee(route('contact'), false)     // link Contact ada di navbar
                ->assertSee(route('education'), false)
                ->assertSee('&copy; '.date('Y').' Devina Aulia Tri Kurnia', false); // footer
        }
    }

    public function test_dashboard_button_is_only_visible_to_logged_in_admin(): void
    {
        $dashboard = route('post.dashboard');

        $this->get('/')->assertOk()->assertDontSee($dashboard, false);

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get('/')->assertOk()->assertDontSee($dashboard, false);

        $this->actingAs($this->admin())
            ->get('/')->assertOk()->assertSee($dashboard, false);
    }

    public function test_draft_project_is_hidden_from_public(): void
    {
        $draft = $this->project(['title' => 'Rahasia Draft', 'status' => 'draft']);

        $this->get('/projects')->assertDontSee('Rahasia Draft');
        $this->get("/projects/{$draft->slug}")->assertNotFound();
        $this->getJson("/api/projects/{$draft->slug}")->assertNotFound();
    }

    public function test_public_detail_shows_demo_and_repository_links(): void
    {
        $project = $this->project([
            'project_url' => 'https://demo.example.com',
            'repository_url' => 'https://github.com/example/repo',
            'project_date' => '2026-10-27',
        ]);

        $this->get("/projects/{$project->slug}")
            ->assertOk()
            ->assertSee('https://demo.example.com', false)
            ->assertSee('https://github.com/example/repo', false)
            ->assertSee('27 Oct 2026');
    }

    public function test_featured_project_on_home_links_to_its_detail_page(): void
    {
        $project = $this->project(['is_featured' => true]);

        $this->get('/')->assertSee(route('projects.public.show', $project->slug), false);
    }

    public function test_api_show_works_with_slug(): void
    {
        $project = $this->project();

        $this->getJson("/api/projects/{$project->slug}")
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);
    }

    // ---------- Contact ----------

    public function test_contact_form_saves_message_and_validates(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'bukan-email', 'message' => 'pendek'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->post('/contact', [
            'name' => 'Budi', 'email' => 'budi@example.com',
            'subject' => 'Halo', 'message' => 'Pesan uji yang cukup panjang.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', ['email' => 'budi@example.com']);
    }

    // ---------- Keamanan admin ----------

    public function test_admin_pages_require_login_and_admin_role(): void
    {
        foreach (['/post/dashboard', '/post/projects', '/post/projects/trash', '/post/skills', '/post/contacts'] as $url) {
            $this->get($url)->assertRedirect('/login');

            $this->actingAs(User::factory()->create(['role' => 'user']))
                ->get($url)->assertForbidden();

            auth()->logout();
        }
    }

    public function test_admin_sidebar_has_skills_and_messages_links(): void
    {
        $this->actingAs($this->admin())
            ->get('/post/skills')
            ->assertOk()
            ->assertSee(route('skills.index'), false)
            ->assertSee(route('post.contacts.index'), false);
    }

    // ---------- CRUD project ----------

    public function test_admin_can_create_project_with_status_featured_and_links(): void
    {
        $category = Category::create(['name' => 'Web', 'slug' => 'web']);

        $this->actingAs($this->admin())->post('/post/projects', [
            'title' => 'Project Baru Admin',
            'description' => 'Deskripsi project baru yang cukup panjang.',
            'short_description' => 'Ringkas',
            'status' => 'draft',
            'is_featured' => '1',
            'project_url' => 'https://demo.example.com',
            'repository_url' => 'https://github.com/example/repo',
            'category_id' => $category->id,
        ])->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'Project Baru Admin',
            'status' => 'draft',
            'is_featured' => 1,
            'project_url' => 'https://demo.example.com',
        ]);
    }

    public function test_unchecking_featured_on_update_really_turns_it_off(): void
    {
        $project = $this->project(['is_featured' => true]);

        $this->actingAs($this->admin())->put("/post/projects/{$project->id}", [
            'title' => $project->title,
            'description' => 'Deskripsi project yang diperbarui.',
            'status' => 'published',
            // is_featured sengaja tidak dikirim (checkbox tidak dicentang)
        ])->assertRedirect();

        $this->assertFalse($project->fresh()->is_featured);
    }

    public function test_soft_delete_keeps_files_restore_works_and_force_delete_removes_files(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $project = $this->project(['thumbnail' => 'projects/thumbnails/a.jpg']);
        Storage::disk('public')->put('projects/thumbnails/a.jpg', 'x');
        Storage::disk('public')->put('projects/gallery/g.jpg', 'x');
        ProjectImage::create(['project_id' => $project->id, 'image' => 'projects/gallery/g.jpg']);

        // Soft delete: file TIDAK dihapus
        $this->actingAs($admin)->delete("/post/projects/{$project->id}")->assertRedirect();
        $this->assertSoftDeleted('projects', ['id' => $project->id]);
        Storage::disk('public')->assertExists('projects/thumbnails/a.jpg');
        Storage::disk('public')->assertExists('projects/gallery/g.jpg');

        // Restore (route PATCH) berhasil
        $this->actingAs($admin)->patch("/post/projects/{$project->id}/restore")
            ->assertRedirect(route('projects.trash'));
        $this->assertNull($project->fresh()->deleted_at);

        // Force delete: file ikut terhapus
        $project->delete();
        $this->actingAs($admin)->delete("/post/projects/{$project->id}/force-delete")->assertRedirect();
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing('projects/thumbnails/a.jpg');
        Storage::disk('public')->assertMissing('projects/gallery/g.jpg');
    }

    public function test_trash_page_restore_form_uses_patch_method(): void
    {
        $project = $this->project();
        $project->delete();

        $this->actingAs($this->admin())->get('/post/projects/trash')
            ->assertOk()
            ->assertSee('name="_method" value="PATCH"', false);
    }

    // ---------- Dashboard & upload ----------

    public function test_admin_dashboard_loads(): void
    {
        $this->project();

        $this->actingAs($this->admin())->get('/post/dashboard')->assertOk();
    }

    public function test_thumbnail_upload_rejects_non_image(): void
    {
        $this->actingAs($this->admin())->post('/post/projects', [
            'title' => 'Project Upload Jahat',
            'description' => 'Deskripsi cukup panjang untuk lolos validasi.',
            'status' => 'published',
            'thumbnail' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('thumbnail');
    }

    public function test_every_admin_page_renders(): void
    {
        $admin = $this->admin();
        $project = $this->project();
        $skill = \App\Models\Skill::create(['name' => 'Laravel', 'category' => 'Backend']);
        $contact = \App\Models\Contact::create([
            'name' => 'Budi', 'email' => 'budi@example.com', 'subject' => 'Halo', 'message' => 'Pesan uji yang cukup panjang.',
        ]);

        foreach ([
            '/post/dashboard', '/post/projects', '/post/projects/create', "/post/projects/{$project->id}",
            "/post/projects/{$project->id}/edit", '/post/projects/trash', '/post/skills', '/post/skills/create',
            "/post/skills/{$skill->id}/edit", '/post/contacts', "/post/contacts/{$contact->id}", '/post/profile-saya', '/dashboard', '/profile',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_pages_share_the_sidebar_layout(): void
    {
        $this->actingAs($this->admin());

        foreach (['/post/projects', '/post/skills', '/post/contacts', '/post/profile-saya', '/post/projects/trash'] as $url) {
            $this->get($url)->assertSee('Portfolio Admin');
        }
    }
}
