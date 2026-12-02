<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRequest;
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

    public function test_first_user_to_log_in_becomes_admin_when_no_admin_exists(): void
    {
        $user = User::factory()->create();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->fresh()->is_admin);
    }

    public function test_admin_login_rejects_regular_user_when_admin_exists(): void
    {
        User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertFalse($user->fresh()->is_admin);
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
            '/admin/requests',
            '/admin/ticket',
            '/admin/withdraw/pending',
            '/admin/wallets',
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

    public function test_admin_can_log_out_with_post(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_dashboard_shows_real_user_activity(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Dashboard User']);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'status' => UserRequest::STATUS_ACCEPTED,
            'amount' => 1250,
        ]);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_WITHDRAWAL,
            'status' => UserRequest::STATUS_PENDING,
            'amount' => 300,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Registered users')
            ->assertSee('1,250.00')
            ->assertSee('300.00')
            ->assertSee('Dashboard User')
            ->assertSee('Deposit')
            ->assertSee('Withdrawal')
            ->assertSee('New registration')
            ->assertDontSee('1,284')
            ->assertDontSee('$248,600')
            ->assertDontSee('$8,420');
    }

    public function test_admin_can_manage_wallet_addresses_on_their_own_page(): void
    {
        $admin = User::factory()->admin()->create();
        $wallet = WalletAddress::factory()->create([
            'network' => 'Old network',
            'address' => 'old-address',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.wallets'))
            ->assertOk()
            ->assertSee('Add wallet address')
            ->assertSee('Existing wallet addresses')
            ->assertDontSee('Recent user activity');

        $this->put(route('admin.wallets.update'), [
            'wallets' => [
                [
                    'id' => $wallet->id,
                    'network' => 'USDT (TRC20)',
                    'currency' => 'USDT',
                    'address' => 'TUpdatedWalletAddress',
                    'sort_order' => 7,
                    'is_active' => 1,
                ],
            ],
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Wallet addresses updated successfully.');

        $this->assertDatabaseHas('wallet_addresses', [
            'id' => $wallet->id,
            'network' => 'USDT (TRC20)',
            'currency' => 'USDT',
            'address' => 'TUpdatedWalletAddress',
            'sort_order' => 7,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_add_more_wallet_addresses(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.wallets.store'), [
                'code' => 'usdc-erc20',
                'network' => 'USDC (ERC20)',
                'currency' => 'USDC',
                'address' => '0xNewUsdcWalletAddress',
                'sort_order' => 9,
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Wallet address added successfully.');

        $this->assertDatabaseHas('wallet_addresses', [
            'code' => 'usdc-erc20',
            'network' => 'USDC (ERC20)',
            'currency' => 'USDC',
            'address' => '0xNewUsdcWalletAddress',
            'sort_order' => 9,
            'is_active' => true,
        ]);
    }

    public function test_admin_cannot_add_duplicate_wallet_code(): void
    {
        $admin = User::factory()->admin()->create();
        WalletAddress::factory()->create(['code' => 'usdt-trc20']);

        $this->actingAs($admin)
            ->post(route('admin.wallets.store'), [
                'code' => 'usdt-trc20',
                'network' => 'USDT (TRC20)',
                'currency' => 'USDT',
                'address' => 'TDuplicateWalletAddress',
            ])
            ->assertSessionHasErrors('code');
    }

    public function test_admin_can_delete_a_wallet_address(): void
    {
        $admin = User::factory()->admin()->create();
        $wallet = WalletAddress::factory()->create(['code' => 'usdt-trc20']);

        $this->actingAs($admin)
            ->delete(route('admin.wallets.destroy', $wallet))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Wallet address deleted successfully.');

        $this->assertDatabaseMissing('wallet_addresses', ['id' => $wallet->id]);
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
        $this->assertSame('1350.00', $user->fresh()->main_balance);

        $this->post(route('admin.users.balance', $user), ['action' => 'deduct_profit', 'amount' => 75])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Deducted $75.00 profit from Test User.');

        $this->assertSame('225.00', $user->fresh()->profit_balance);
        $this->assertSame('1350.00', $user->fresh()->main_balance);
    }

    public function test_profit_is_added_to_available_balance_and_can_fund_investment(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['main_balance' => 900]);

        $this->actingAs($admin)
            ->post(route('admin.users.balance', $user), ['action' => 'add_profit', 'amount' => 200])
            ->assertSessionHasNoErrors();

        $this->assertSame('200.00', $user->fresh()->profit_balance);
        $this->assertSame('1100.00', $user->fresh()->main_balance);

        $this->actingAs($user->fresh())
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Investment in BEGINNER PLAN using balance submitted for admin review.');

        $this->assertSame('1000.00', $user->fresh()->pending_investment);
    }

    public function test_admin_balance_adjustments_appear_in_user_history(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Ledger User', 'main_balance' => 1000, 'profit_balance' => 500]);

        $this->actingAs($admin);

        $this->post(route('admin.users.balance', $user), ['action' => 'credit_balance', 'amount' => 500]);
        $this->post(route('admin.users.balance', $user), ['action' => 'add_profit', 'amount' => 200]);
        $this->post(route('admin.users.balance', $user), ['action' => 'debit_balance', 'amount' => 100]);
        $this->post(route('admin.users.balance', $user), ['action' => 'deduct_profit', 'amount' => 50]);

        $this->actingAs($user->fresh())
            ->get(route('user.history'))
            ->assertOk()
            ->assertSee('Balance credited')
            ->assertSee('Encountered a profit of $200.00.')
            ->assertSee('Balance debited')
            ->assertSee('Encountered a loss of $50.00.')
            ->assertSee('+$500.00')
            ->assertSee('+$200.00')
            ->assertSee('−$100.00')
            ->assertSee('−$50.00')
            ->assertSee('Total money in')
            ->assertDontSee('Admin adjustment')
            ->assertDontSee('Profit added')
            ->assertDontSee('Profit deducted')
            ->assertSee('data-history-toggle="losses"', false);

        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_CREDIT,
            'status' => UserRequest::STATUS_ACCEPTED,
            'amount' => 500,
            'title' => 'Balance credited',
        ]);
        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_LOSS,
            'status' => UserRequest::STATUS_ACCEPTED,
            'amount' => 50,
            'title' => 'Loss',
        ]);

        $creditRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_CREDIT)->firstOrFail();
        $this->assertNull($creditRequest->method);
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

    public function test_admin_requests_page_lists_pending_requests_with_actions(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Request User']);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_KYC,
            'title' => 'Verification for Request User',
            'status' => UserRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.requests'))
            ->assertOk()
            ->assertSee('User requests')
            ->assertSee('Verification for Request User')
            ->assertSee('Accept')
            ->assertSee('Reject');
    }

    public function test_admin_can_accept_deposit_request_and_credit_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Deposit User', 'main_balance' => 500]);

        $userRequest = UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'title' => 'Deposit via USDT (TRC20)',
            'amount' => 1000,
            'method' => 'USDT (TRC20)',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']), ['admin_note' => 'Verified on chain.'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Accepted Deposit request for Deposit User.');

        $this->assertSame('1500.00', $user->fresh()->main_balance);
        $this->assertDatabaseHas('user_requests', [
            'id' => $userRequest->id,
            'status' => UserRequest::STATUS_ACCEPTED,
            'reviewed_by' => $admin->id,
            'admin_note' => 'Verified on chain.',
        ]);

        $this->post(route('admin.requests.update', [$userRequest, 'reject']))
            ->assertSessionHas('status', 'This request has already been reviewed.');
    }

    public function test_admin_can_reject_withdrawal_request_without_debiting_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Withdraw User', 'main_balance' => 2000]);

        $this->actingAs($user)->post(route('withdraw.submit'), [
            'amount' => 500,
            'method' => 'usdt',
            'wallet_address' => 'TDemoReceivingWallet',
            'transfer_code' => 'ABC123',
        ])->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_WITHDRAWAL)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'reject']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Rejected Withdrawal request for Withdraw User.');

        $this->assertSame('2000.00', $user->fresh()->main_balance);
        $this->assertSame('0.00', $user->fresh()->pending_withdraw);
        $this->assertSame(UserRequest::STATUS_REJECTED, $userRequest->fresh()->status);
    }

    public function test_admin_can_accept_investment_request_and_activate_plan(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Invest User', 'main_balance' => 2500]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance'])
            ->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_INVESTMENT)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Accepted Investment request for Invest User.');

        $user->refresh();
        $this->assertSame('1500.00', $user->main_balance);
        $this->assertSame('0.00', $user->pending_investment);
        $this->assertSame('1000.00', $user->total_investment);
        $this->assertSame('1000.00', $user->current_investment);
        $this->assertSame('BEGINNER PLAN', $user->current_plan);
    }

    public function test_admin_cannot_accept_withdrawal_above_user_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['main_balance' => 100]);

        $userRequest = UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_WITHDRAWAL,
            'title' => 'Withdrawal via USDT (TRC20)',
            'amount' => 500,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']))
            ->assertSessionHasErrors('amount');

        $this->assertSame(UserRequest::STATUS_PENDING, $userRequest->fresh()->status);
        $this->assertSame('100.00', $user->fresh()->main_balance);
    }

    public function test_admin_can_accept_copy_request_and_activate_elite_signals(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Elite User', 'main_balance' => 3000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 3000,
                'stop_loss' => 1500,
                'signal_mode' => 'priority',
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_COPY_TRADER)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Accepted Copy Trader request for Elite User.');

        $user->refresh();
        $this->assertSame('0.00', $user->main_balance);
        $this->assertSame('0.00', $user->pending_copy);
        $this->assertSame('3000.00', $user->total_copy);
        $this->assertSame('3000.00', $user->active_copy);
        $this->assertSame(UserRequest::STATUS_ACCEPTED, $userRequest->fresh()->status);
    }

    public function test_admin_rejection_releases_pending_copy_funds(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Copy User', 'main_balance' => 5000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 2,
                'amount' => 2000,
                'stop_loss' => 1000,
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_COPY_TRADER)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'reject']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Rejected Copy Trader request for Copy User.');

        $user->refresh();
        $this->assertSame('5000.00', $user->main_balance);
        $this->assertSame('0.00', $user->pending_copy);
        $this->assertSame('0.00', $user->total_copy);
        $this->assertSame('0.00', $user->active_copy);
        $this->assertSame(UserRequest::STATUS_REJECTED, $userRequest->fresh()->status);
    }
}
