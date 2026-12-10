<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible_to_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke portal administrator');
    }

    public function test_administrator_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'username' => 'test-admin',
            'password' => 'rahasia-test-123',
        ]);

        $response = $this->post(route('login.store'), [
            'username' => 'test-admin',
            'password' => 'rahasia-test-123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'username' => 'test-admin',
            'password' => 'rahasia-test-123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => 'test-admin',
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_fails_with_unknown_username(): void
    {
        $this->post(route('login.store'), [
            'username' => 'tidak-ada',
            'password' => 'rahasia-test-123',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'username' => 'test-admin',
            'password' => 'rahasia-test-123',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('login.store'), [
                'username' => 'test-admin',
                'password' => 'password-salah',
            ]);
        }

        $response = $this->post(route('login.store'), [
            'username' => 'test-admin',
            'password' => 'rahasia-test-123',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('username'),
        );
        $this->assertGuest();
    }

    public function test_admin_page_requires_authentication(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect('/admin');
    }

    public function test_administrator_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_password_is_stored_as_a_hash(): void
    {
        $user = User::factory()->create([
            'password' => 'rahasia-test-123',
        ]);

        $this->assertNotSame('rahasia-test-123', $user->password);
        $this->assertTrue(Hash::check('rahasia-test-123', $user->password));
    }
}
