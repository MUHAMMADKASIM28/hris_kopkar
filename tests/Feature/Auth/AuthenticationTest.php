<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_admin_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('password.change'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $key = Str::transliterate(Str::lower($user->email) . '|127.0.0.1');
        RateLimiter::clear($key);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ]);
        }

        $this->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        RateLimiter::clear($key);
    }

    public function test_successful_login_clears_failed_login_attempts(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'must_change_password' => false,
        ]);
        $key = Str::transliterate(Str::lower($user->email) . '|127.0.0.1');
        RateLimiter::clear($key);
        RateLimiter::hit($key, 60);
        RateLimiter::hit($key, 60);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->assertSame(0, RateLimiter::attempts($key));
    }

    public function test_forced_password_change_rejects_password_shorter_than_eight_characters(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'must_change_password' => true,
        ]);

        $this->actingAs($user)
            ->from(route('password.change'))
            ->post(route('password.update'), [
                'password' => 'short7',
                'password_confirmation' => 'short7',
            ])
            ->assertRedirect(route('password.change'))
            ->assertSessionHasErrors('password');

        $this->assertTrue($user->fresh()->must_change_password);
    }

    public function test_forced_password_change_accepts_eight_character_password(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'must_change_password' => true,
        ]);

        $this->actingAs($user)
            ->post(route('password.update'), [
                'password' => 'Strong88',
                'password_confirmation' => 'Strong88',
            ])
            ->assertRedirect('/admin/dashboard');

        $this->assertFalse($user->fresh()->must_change_password);
        $this->assertTrue(Hash::check('Strong88', $user->fresh()->password));
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
