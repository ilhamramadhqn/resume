<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_security_page_requires_an_authenticated_admin(): void
    {
        $this->get('/admin/account')->assertRedirect(route('login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)->get('/admin/account')->assertForbidden();
    }

    public function test_admin_can_open_the_account_security_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin/account')
            ->assertOk()
            ->assertSee('Account security')
            ->assertSee('name="current_password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_current_password_must_be_valid(): void
    {
        $admin = $this->adminWithKnownPassword();

        $this->actingAs($admin)
            ->from('/admin/account')
            ->put('/admin/account/password', [
                'current_password' => 'IncorrectPassword123!',
                'password' => 'NewSecurePassword123!',
                'password_confirmation' => 'NewSecurePassword123!',
            ])
            ->assertRedirect('/admin/account')
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('CurrentPassword123!', $admin->fresh()->password));
    }

    public function test_new_password_must_be_strong_confirmed_and_different(): void
    {
        $admin = $this->adminWithKnownPassword();

        $this->actingAs($admin)
            ->from('/admin/account')
            ->put('/admin/account/password', [
                'current_password' => 'CurrentPassword123!',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect('/admin/account')
            ->assertSessionHasErrors('password');

        $this->actingAs($admin)
            ->from('/admin/account')
            ->put('/admin/account/password', [
                'current_password' => 'CurrentPassword123!',
                'password' => 'CurrentPassword123!',
                'password_confirmation' => 'CurrentPassword123!',
            ])
            ->assertRedirect('/admin/account')
            ->assertSessionHasErrors('password');
    }

    public function test_admin_can_update_their_password_securely(): void
    {
        $admin = $this->adminWithKnownPassword();

        $this->actingAs($admin)
            ->put('/admin/account/password', [
                'current_password' => 'CurrentPassword123!',
                'password' => 'NewSecurePassword123!',
                'password_confirmation' => 'NewSecurePassword123!',
            ])
            ->assertRedirect('/admin/account')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $admin->refresh();

        $this->assertTrue(Hash::check('NewSecurePassword123!', $admin->password));
        $this->assertFalse(Hash::check('CurrentPassword123!', $admin->password));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_password_update_attempts_are_rate_limited(): void
    {
        $admin = $this->adminWithKnownPassword();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->actingAs($admin)
                ->put('/admin/account/password', [
                    'current_password' => 'IncorrectPassword123!',
                    'password' => 'NewSecurePassword123!',
                    'password_confirmation' => 'NewSecurePassword123!',
                ])
                ->assertRedirect();
        }

        $this->actingAs($admin)
            ->put('/admin/account/password', [
                'current_password' => 'IncorrectPassword123!',
                'password' => 'NewSecurePassword123!',
                'password_confirmation' => 'NewSecurePassword123!',
            ])
            ->assertTooManyRequests();
    }

    private function adminWithKnownPassword(): User
    {
        return User::factory()->create([
            'password' => 'CurrentPassword123!',
            'is_admin' => true,
        ]);
    }
}
