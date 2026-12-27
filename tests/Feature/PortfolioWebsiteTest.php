<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\LatelaProjectsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_resume_pages_are_available(): void
    {
        foreach (['/', '/about', '/experience', '/portfolio', '/skills', '/certificates', '/contact'] as $uri) {
            $this->get($uri)->assertOk();
        }

        $project = $this->project();
        $this->get(route('portfolio.show', $project))->assertOk()->assertSee($project->name);
    }

    public function test_latela_gallery_seed_replaces_old_seed_images_and_keeps_admin_uploads(): void
    {
        $project = Project::query()->where('slug', 'latela-office')->firstOrFail();
        $project->update(['short_description' => 'Edited through the portfolio admin.']);
        $oldImage = $project->images()->create([
            'image_path' => 'projects/gallery/latela-office/old-seed.webp',
            'caption' => 'Old seed image',
        ]);
        $adminImage = $project->images()->create([
            'image_path' => 'projects/gallery/admin-upload.webp',
            'caption' => 'Admin upload',
        ]);

        $this->seed(LatelaProjectsSeeder::class);
        $images = $project->images()->pluck('id')->all();
        $this->seed(LatelaProjectsSeeder::class);

        $this->assertSame($images, $project->images()->pluck('id')->all());
        $this->assertModelMissing($oldImage);
        $this->assertModelExists($adminImage);
        $this->assertSame('Edited through the portfolio admin.', $project->refresh()->short_description);
    }

    public function test_experience_page_clearly_distinguishes_role_types_and_periods(): void
    {
        $response = $this->get(route('experience'));

        $response->assertOk()
            ->assertSee('Career overview')
            ->assertSee('Professional roles')
            ->assertSee('Internships')
            ->assertSee('Professional role')
            ->assertSee('Internship')
            ->assertSee('Key responsibilities')
            ->assertSee('Present');
    }

    public function test_resume_can_be_downloaded(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('resume/test.pdf', '%PDF test');
        Setting::put('resume_pdf_path', 'resume/test.pdf', 'file', 'resume');

        $this->get(route('resume.download'))->assertDownload('CV-Ilham-Ramadhan.pdf');
    }

    public function test_contact_form_validates_and_sends_mail(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Potential Client',
            'email' => 'client@example.com',
            'subject' => 'Project collaboration',
            'message' => 'I would like to discuss a web application project.',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        Mail::assertSent(ContactMessage::class, fn (ContactMessage $mail) => $mail->data['email'] === 'client@example.com');
    }

    public function test_admin_routes_require_authentication_and_admin_role(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_create_a_skill(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.skills.store'), [
            'name' => 'Redis',
            'category' => 'database',
            'level' => 'Intermediate',
            'sort_order' => 99,
            'is_published' => 1,
        ])->assertRedirect(route('admin.skills.index'));

        $this->assertDatabaseHas('skills', ['name' => 'Redis', 'category' => 'database']);
    }

    public function test_non_current_experience_requires_an_end_date_and_supports_internship_type(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $payload = [
            'company' => 'Example Studio',
            'location' => 'Bandung',
            'position' => 'Developer Intern',
            'employment_type' => 'Internship',
            'start_date' => '2025-01-01',
            'description' => "Built internal tools.\nSupported quality assurance.",
            'sort_order' => 10,
            'is_published' => 1,
        ];

        $this->actingAs($admin)->post(route('admin.experiences.store'), $payload)
            ->assertSessionHasErrors('end_date');

        $this->actingAs($admin)->post(route('admin.experiences.store'), $payload + ['end_date' => '2025-06-01'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.experiences.index'));

        $this->assertDatabaseHas('experiences', [
            'company' => 'Example Studio',
            'employment_type' => 'Internship',
            'end_date' => '2025-06-01 00:00:00',
            'is_current' => false,
        ]);
    }

    public function test_admin_can_reorder_experiences(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $experiences = Experience::query()->orderBy('sort_order')->get()->reverse()->values();
        $items = $experiences->map(fn (Experience $experience, int $index) => [
            'id' => $experience->id,
            'sort_order' => $index + 1,
        ])->all();

        $this->actingAs($admin)
            ->putJson(route('admin.sort-order.update', 'experiences'), ['items' => $items])
            ->assertOk()
            ->assertJson(['message' => 'Order saved.']);

        $this->assertSame($experiences->first()->id, Experience::query()->orderBy('sort_order')->value('id'));
    }

    public function test_admin_can_reorder_project_gallery_images(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $project = $this->project();
        $project->images()->delete();
        $images = collect([
            ProjectImage::query()->create(['project_id' => $project->id, 'image_path' => 'projects/gallery/one.webp', 'sort_order' => 1]),
            ProjectImage::query()->create(['project_id' => $project->id, 'image_path' => 'projects/gallery/two.webp', 'sort_order' => 2]),
            ProjectImage::query()->create(['project_id' => $project->id, 'image_path' => 'projects/gallery/three.webp', 'sort_order' => 3]),
        ])->reverse()->values();
        $items = $images->map(fn (ProjectImage $image, int $index) => [
            'id' => $image->id,
            'sort_order' => $index + 1,
        ])->all();

        $this->actingAs($admin)
            ->putJson(route('admin.projects.images.sort-order', $project), ['items' => $items])
            ->assertOk()
            ->assertJson(['message' => 'Gallery order saved.']);

        $this->assertSame($images->first()->id, $project->images()->orderBy('sort_order')->value('id'));
    }

    public function test_project_gallery_renders_accessible_image_preview_controls(): void
    {
        $project = $this->project();
        $project->images()->delete();

        $firstImage = ProjectImage::query()->create([
            'project_id' => $project->id,
            'image_path' => 'projects/gallery/dashboard.webp',
            'caption' => 'Dashboard overview',
            'sort_order' => 1,
        ]);
        ProjectImage::query()->create([
            'project_id' => $project->id,
            'image_path' => 'projects/gallery/report.webp',
            'caption' => 'Operational report',
            'sort_order' => 2,
        ]);

        $response = $this->get(route('portfolio.show', $project));

        $response->assertOk()
            ->assertSee('data-project-gallery', false)
            ->assertSee('data-gallery-src="'.Storage::url($firstImage->image_path).'"', false)
            ->assertSee('aria-label="Preview image 1 of 2: Dashboard overview"', false)
            ->assertSee('data-gallery-preview', false)
            ->assertSee('aria-labelledby="gallery-preview-title"', false)
            ->assertSee('data-gallery-preview-image', false)
            ->assertSee('data-gallery-counter', false)
            ->assertSee('data-gallery-previous', false)
            ->assertSee('data-gallery-next', false)
            ->assertSee('data-gallery-close', false);

        $this->assertSame(2, substr_count($response->getContent(), 'data-gallery-item'));
    }

    public function test_all_admin_image_fields_use_the_crop_workflow(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $project = $this->project();

        $this->actingAs($admin)->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('data-crop-aspect="0.8"', false)
            ->assertSee('data-crop-width="800"', false)
            ->assertSee('data-crop-height="1000"', false);

        $this->actingAs($admin)->get(route('admin.certificates.create'))
            ->assertOk()
            ->assertSee('data-crop-input', false)
            ->assertSee('data-crop-aspect="1.6"', false);

        $this->actingAs($admin)->get(route('admin.projects.edit', $project))
            ->assertOk()
            ->assertSee('data-crop-title="Crop project thumbnail"', false);

        $this->actingAs($admin)->get(route('admin.projects.images.index', $project))
            ->assertOk()
            ->assertSee('data-crop-title="Crop gallery screenshot"', false)
            ->assertSee('data-sortable', false);
    }

    public function test_responsive_navigation_and_admin_mobile_cards_are_rendered(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Skip to content')
            ->assertSee('data-menu-backdrop', false)
            ->assertSee('data-mobile-menu', false);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('data-dirty-form', false)
            ->assertSee('data-form-status', false);

        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.experiences.index'))
            ->assertOk()
            ->assertSee('mobile-admin-card', false)
            ->assertSee('data-drag-handle', false);
    }

    /** Own the fixture rather than depending on whatever the seeder happens to contain. */
    private function project(): Project
    {
        return Project::query()->firstOr(fn () => Project::query()->create([
            'name' => 'Sample Project',
            'slug' => 'sample-project',
            'company' => 'Internal',
            'role' => 'Full-stack developer',
            'short_description' => 'Fixture project used by the admin and portfolio tests.',
            'description' => ['Built the fixture.'],
            'technology_stack' => ['Laravel'],
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 1,
        ]));
    }
}
