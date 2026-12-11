<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_logs_in_with_username_and_password(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $response = $this->post(route('login'), ['username' => $user->username, 'password' => 'secret-pass']);

        $response->assertRedirect('/cms');
        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected_with_auth_error(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->post(route('login'), ['username' => $user->username, 'password' => 'wrong-pass'])
            ->assertSessionHasErrors(['username' => trans('auth.failed')]);

        $this->assertGuest();
    }

    public function test_inactive_user_is_refused_even_with_the_correct_password(): void
    {
        $user = User::factory()->inactive()->create(['password' => 'secret-pass']);

        $this->post(route('login'), ['username' => $user->username, 'password' => 'secret-pass'])
            ->assertSessionHasErrors(['username' => 'This account has been deactivated. Contact an administrator.']);

        $this->assertGuest();
    }

    public function test_login_is_blocked_after_five_failed_attempts(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login'), ['username' => $user->username, 'password' => 'wrong-pass']);
        }

        $this->post(route('login'), ['username' => $user->username, 'password' => 'secret-pass'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_deactivated_session_is_logged_out_on_the_next_request(): void
    {
        Route::middleware(['web', 'auth', 'active'])->get('/probe/active', fn () => 'ok');

        $user = User::factory()->create();
        $this->actingAs($user);
        $user->forceFill(['is_active' => false])->save();

        $this->get('/probe/active')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_active_user_passes_the_active_guard(): void
    {
        Route::middleware(['web', 'auth', 'active'])->get('/probe/active', fn () => 'ok');

        $this->actingAs(User::factory()->create())->get('/probe/active')->assertOk();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'));

        $this->assertGuest();
    }
}
