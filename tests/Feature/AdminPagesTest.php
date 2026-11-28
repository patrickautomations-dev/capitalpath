<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WalletAddress;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Sign in to Admin');
    }

    public function test_admin_login_rejects_regular_user(): void
    {
        $user = User::factory()->create();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_log_in_and_open_all_admin_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        foreach ([
            '/admin',
            '/admin/dashboard',
            '/admin/plan',
            '/admin/plan/create',
            '/admin/users',
            '/admin/pages',
            '/admin/pages/create',
            '/admin/gateway',
            '/admin/ticket',
            '/admin/withdraw/pending',
            '/admin/profile',
            '/admin/language',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get('/admin')
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_is_redirected_to_admin_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_update_demo_wallet_addresses(): void
    {
        $admin = User::factory()->admin()->create();
        $wallet = WalletAddress::factory()->create([
            'network' => 'Old network',
            'address' => 'old-address',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Demo wallet addresses');

        $this->put(route('admin.wallets.update'), [
            'wallets' => [
                [
                    'id' => $wallet->id,
                    'network' => 'USDT (TRC20)',
                    'address' => 'TUpdatedWalletAddress',
                ],
            ],
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Wallet addresses updated successfully.');

        $this->assertDatabaseHas('wallet_addresses', [
            'id' => $wallet->id,
            'network' => 'USDT (TRC20)',
            'address' => 'TUpdatedWalletAddress',
        ]);
    }

    public function test_admin_can_adjust_user_balance_and_profit(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'name' => 'Test User',
            'main_balance' => 1000,
            'profit_balance' => 200,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.balance', $user), ['action' => 'credit_balance', 'amount' => 500])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Credited $500.00 to Test User.');

        $this->assertSame('1500.00', $user->fresh()->main_balance);

        $this->post(route('admin.users.balance', $user), ['action' => 'debit_balance', 'amount' => 250])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Debited $250.00 from Test User.');

        $this->assertSame('1250.00', $user->fresh()->main_balance);

        $this->post(route('admin.users.balance', $user), ['action' => 'add_profit', 'amount' => 100])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Added $100.00 profit to Test User.');

        $this->assertSame('300.00', $user->fresh()->profit_balance);

        $this->post(route('admin.users.balance', $user), ['action' => 'deduct_profit', 'amount' => 75])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Deducted $75.00 profit from Test User.');

        $this->assertSame('225.00', $user->fresh()->profit_balance);
    }

    public function test_admin_cannot_debit_more_than_the_user_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['main_balance' => 100]);

        $this->actingAs($admin)
            ->post(route('admin.users.balance', $user), ['action' => 'debit_balance', 'amount' => 500])
            ->assertSessionHasErrors('amount');

        $this->assertSame('100.00', $user->fresh()->main_balance);
    }

    public function test_admin_can_suspend_reactivate_and_delete_users(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Suspend Me']);

        $this->actingAs($admin)
            ->post(route('admin.users.suspend', $user))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Suspended account for Suspend Me.');

        $this->assertTrue($user->fresh()->is_suspended);

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->actingAs($admin)
            ->post(route('admin.users.suspend', $user))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Reactivated account for Suspend Me.');

        $this->assertFalse($user->fresh()->is_suspended);

        $this->delete(route('admin.users.destroy', $user))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Deleted account for Suspend Me.');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_password_reset_sends_reset_notification(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();

        $this->get('/admin/password/reset')->assertOk();

        $this->post('/admin/password/reset', ['email' => $admin->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        Notification::assertSentTo($admin, ResetPassword::class);
    }
}
