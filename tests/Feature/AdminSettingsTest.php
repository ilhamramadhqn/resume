<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_page_requires_an_authenticated_admin(): void
    {
        $this->get('/admin/settings')->assertRedirect(route('login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)->get('/admin/settings')->assertForbidden();
    }

    public function test_admin_can_open_the_settings_page_with_current_values(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('Application settings')
            ->assertSee('name="site_name"', false)
            ->assertSee('name="contact_recipient_email"', false)
            ->assertSee(Setting::DEFAULTS['site_name']);
    }

    public function test_settings_are_validated(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from('/admin/settings')
            ->put('/admin/settings', [
                'site_name' => '',
                'site_initials' => 'TOOLONG',
                'contact_recipient_email' => 'not-an-email',
            ])
            ->assertRedirect('/admin/settings')
            ->assertSessionHasErrors(['site_name', 'site_initials', 'contact_recipient_email']);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_admin_can_save_settings_and_they_reach_the_public_site(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put('/admin/settings', [
                'site_name' => 'Studio Nusantara',
                'site_initials' => 'SN',
                'site_tagline' => 'We build calm software.',
                'footer_note' => 'Crafted in Bandung.',
                'contact_recipient_email' => 'halo@example.com',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'Studio Nusantara', 'group' => 'general']);
        $this->assertSame('SN', Setting::value('site_initials'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Studio Nusantara')
            ->assertSee('We build calm software.')
            ->assertSee('Crafted in Bandung.');
    }

    public function test_dashboard_renders_and_links_to_the_settings_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.settings.edit'), false);
    }

    public function test_favicon_is_served_and_follows_the_logo_initials(): void
    {
        $this->get('/favicon.svg')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertSee('<svg', false)
            ->assertSee('>'.Setting::DEFAULTS['site_initials'].'<', false);

        Setting::put('site_initials', 'sn');

        $this->get('/favicon.svg')->assertOk()->assertSee('>SN<', false);
        $this->get(route('home'))->assertOk()->assertSee('rel="icon"', false);
    }

    public function test_unset_settings_fall_back_to_defaults(): void
    {
        $this->assertSame(Setting::DEFAULTS['site_name'], Setting::value('site_name'));
        $this->assertSame(Setting::DEFAULTS['footer_note'], Setting::value('footer_note'));
        $this->assertNull(Setting::value('resume_pdf_path'));
    }
}
