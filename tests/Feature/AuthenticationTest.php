<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Welcome Back')
            ->assertSee('Please login to continue');
    }

    public function test_user_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_log_in_with_invalid_credentials(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $user = User::factory()->create(['is_suspended' => true]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_register_page_renders(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Welcome to CapitalPath')
            ->assertSee('Please sign up to continue');
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $this->post('/register', [
            'fname' => 'Amina',
            'lname' => 'Rahman',
            'username' => 'amina_rahman',
            'phone' => '1234567890',
            'email' => 'amina@example.com',
            'currency' => 'USD',
            'country' => 'United States',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
        ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status', 'Welcome to CapitalPath, Amina!');

        $user = User::where('email', 'amina@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'email' => 'amina@example.com',
            'username' => 'amina_rahman',
            'currency' => 'USD',
            'country' => 'United States',
            'main_balance' => 0,
            'profit_balance' => 0,
            'total_investment' => 0,
            'current_investment' => 0,
            'pending_investment' => 0,
            'total_withdrawals' => 0,
            'pending_withdraw' => 0,
            'referral_earn' => 0,
        ]);
    }

    public function test_authenticated_user_is_redirected_away_from_login_and_register(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect(route('dashboard'));

        $this->get('/register')
            ->assertRedirect(route('dashboard'));
    }

    public function test_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get('/forgot/password')
            ->assertOk()
            ->assertSee('Reset Password');
    }

    public function test_forgot_password_sends_reset_notification(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot/password', ['email' => $user->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_page_requires_email_in_query_string(): void
    {
        $this->get('/reset/password/test-token')
            ->assertRedirect(route('forgot.password'));

        $this->get('/reset/password/test-token?email=user@example.com')
            ->assertOk()
            ->assertSee('Reset Password');
    }

    public function test_user_can_reset_password_with_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $this->post('/reset/password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ])
            ->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-secret-password', $user->fresh()->password));
    }
}
