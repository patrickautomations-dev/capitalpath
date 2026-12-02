<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRequest;
use App\Models\WalletAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProtectedPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_pages(): void
    {
        foreach ([
            '/home',
            '/dashboard',
            '/deposit',
            '/withdraw',
            '/ticket',
            '/kyc',
            '/notification',
            '/logs',
            '/history',
            '/traders',
            '/viewtrader/1',
            '/2fa',
            '/reset-password',
        ] as $uri) {
            $this->get($uri)->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_user_can_open_all_app_pages(): void
    {
        $user = User::factory()->create();

        foreach ([
            '/dashboard' => 'Available Deposit Balance',
            '/deposit' => 'Add funds',
            '/withdraw' => 'Withdraw Crypto',
            '/ticket' => 'Open a ticket',
            '/kyc' => 'Submit your identity documents',
            '/notification' => 'Notifications',
            '/logs' => 'Account activity',
            '/history' => 'Transaction history',
            '/traders' => 'Top Traders',
            '/2fa' => 'Secure your account',
            '/reset-password' => 'Change your password',
        ] as $uri => $heading) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk()
                ->assertSee($heading);
        }
    }

    public function test_home_redirects_authenticated_user_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/home')
            ->assertRedirect(route('dashboard'));
    }

    public function test_app_layout_uses_combined_white_logo(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('images/capitalpath-logo-white.svg');
    }

    public function test_admin_sees_admin_panel_link_on_user_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Admin Panel')
            ->assertSee(route('admin.dashboard'), false);
    }

    public function test_regular_user_does_not_see_admin_panel_link_on_user_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Admin Panel')
            ->assertDontSee(route('admin.dashboard'), false);
    }

    public function test_deposit_and_withdrawal_forms_validate_amount(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create();

        $this->actingAs($user)
            ->post('/deposit', [
                'amount' => 5,
                'method' => $wallet->code,
                'proof' => UploadedFile::fake()->image('proof.png'),
            ])
            ->assertSessionHasErrors('amount');

        $this->post('/withdraw', ['amount' => 5, 'method' => 'usdt'])
            ->assertSessionHasErrors('amount');
    }

    public function test_deposit_requires_proof_upload_and_minimum_amount(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create();

        $this->actingAs($user)
            ->post('/deposit', ['amount' => 1000, 'method' => $wallet->code])
            ->assertSessionHasErrors('proof');

        $this->post('/deposit', [
            'amount' => 999,
            'method' => $wallet->code,
            'proof' => UploadedFile::fake()->image('proof.png'),
        ])
            ->assertSessionHasErrors('amount');
    }

    public function test_deposit_and_withdrawal_forms_show_confirmation(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create(['network' => 'USDT (TRC20)']);

        $this->actingAs($user)
            ->post('/deposit', [
                'amount' => 1000,
                'method' => $wallet->code,
                'proof' => UploadedFile::fake()->image('proof.png'),
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Deposit proof uploaded via USDT (TRC20). Awaiting admin approval.');

        $this->assertCount(1, Storage::disk('public')->allFiles('deposit-proofs'));
        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'status' => UserRequest::STATUS_PENDING,
            'amount' => '1000.00',
        ]);

        $this->post('/withdraw', [
            'amount' => 120,
            'method' => 'usdt',
            'wallet_address' => 'TDemoReceivingWallet',
            'transfer_code' => 'ABC123',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Withdrawal request of 120 submitted for admin review.');

        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_WITHDRAWAL,
            'status' => UserRequest::STATUS_PENDING,
            'amount' => '120.00',
        ]);
    }

    public function test_withdraw_page_matches_source_crypto_layout(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->get(route('withdraw'))
            ->assertOk()
            ->assertSee('Withdraw Your Funds')
            ->assertSee('Withdraw Crypto')
            ->assertSee('Choosen withdrawal method should corresspond with deposit method.', false)
            ->assertSee('Ethereum Withdrawal')
            ->assertSee('USDT (TRC20)')
            ->assertSee('Bitcoin Withdrawal')
            ->assertSee('Enter receiving wallet address')
            ->assertSee('Request your transfer code from support')
            ->assertSee('View all Withdraws')
            ->assertSee('Withdraw to Bank')
            ->assertSee('value="ethereum"', false)
            ->assertSee('2,500.00');
    }

    public function test_deposit_page_shows_wallet_confirmation_modal(): void
    {
        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create([
            'network' => 'USDT (TRC20)',
            'address' => 'TDemoWalletAddress',
        ]);

        $this->actingAs($user)
            ->get(route('deposit'))
            ->assertOk()
            ->assertSee('Add funds')
            ->assertDontSee('Deposit wallets')
            ->assertDontSee('Recent deposits')
            ->assertSee('Show Deposit Wallet')
            ->assertSee('I have sent the payment')
            ->assertSee('Choose deposit screenshot')
            ->assertSee('id="proof-step" class="mt-6 hidden"', false)
            ->assertSee('Minimum deposit is $1,000')
            ->assertSee('USDT (TRC20)')
            ->assertSee('TDemoWalletAddress')
            ->assertSee('deposit-modal')
            ->assertSee('Submit deposit proof')
            ->assertSee('Wallet address copied.');
    }

    public function test_history_page_has_toggles_for_each_history_type(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('user.history'))
            ->assertOk()
            ->assertSee('Transaction history')
            ->assertSee('Total money in')
            ->assertSee('>Profit</p>', false)
            ->assertSee('Money deducted')
            ->assertSee('>Loss</p>', false)
            ->assertSee('data-history-toggle="credits"', false)
            ->assertSee('data-history-toggle="profits"', false)
            ->assertSee('data-history-toggle="deductions"', false)
            ->assertSee('data-history-toggle="losses"', false)
            ->assertSee('data-history-panel="profits"', false)
            ->assertSee('data-history-panel="losses"', false);
    }

    public function test_user_can_invest_using_balance(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Investment in BEGINNER PLAN using balance submitted for admin review.');

        $user->refresh();

        $this->assertSame('2500.00', $user->main_balance);
        $this->assertSame('0.00', $user->current_investment);
        $this->assertSame('0.00', $user->total_investment);
        $this->assertSame('1000.00', $user->pending_investment);
        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_INVESTMENT,
            'status' => UserRequest::STATUS_PENDING,
            'amount' => '1000.00',
        ]);
    }

    public function test_user_cannot_invest_more_than_balance(): void
    {
        $user = User::factory()->create(['main_balance' => 500]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance'])
            ->assertSessionHasErrors('balance');

        $this->assertSame('500.00', $user->fresh()->main_balance);
    }

    public function test_ticket_and_kyc_forms_show_confirmation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/ticket', [
                'subject' => 'Deposit question',
                'message' => 'My deposit has not appeared yet.',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Ticket created: Deposit question. Awaiting admin review.');

        $this->post('/kyc', [
            'full_name' => 'Amina Rahman',
            'document_type' => 'passport',
            'document_number' => 'AB123456',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Verification submitted for Amina Rahman. Awaiting admin review.');
    }

    public function test_authenticated_investment_plan_uses_dashboard_layout(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->get(route('investment.plan'))
            ->assertOk()
            ->assertSee('Available balance')
            ->assertSee('$2,500.00')
            ->assertSee('Invest with new deposit')
            ->assertSee('Invest using balance')
            ->assertSee('Account balance')
            ->assertDontSee('All Right Reserved');
    }

    public function test_dashboard_shows_zero_balances_for_new_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Available Deposit Balance')
            ->assertSee('$0')
            ->assertSee('N/A')
            ->assertSee('No recorded profit or loss outcomes yet.');
    }

    public function test_dashboard_sidebar_shows_account_balance_and_quick_actions(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Account balance')
            ->assertSee('$2,500.00')
            ->assertSee('href="'.route('deposit').'"', false)
            ->assertSee('href="'.route('investment.plan').'"', false)
            ->assertSee('>Invest</a>', false);
    }

    public function test_dashboard_live_market_is_a_marquee(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Live Markets')
            ->assertSee('market-marquee', false)
            ->assertSee('market-slide', false);
    }

    public function test_dashboard_renders_tradingview_market_overview(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Market overview')
            ->assertSee('embed-widget-market-overview.js')
            ->assertSee('market-overview-logo')
            ->assertSee('FOREXCOM:SPXUSD');
    }

    public function test_dashboard_performance_chart_uses_recorded_profit_and_loss_outcomes(): void
    {
        $user = User::factory()->create();

        for ($index = 0; $index < 4; $index++) {
            UserRequest::factory()->for($user)->accepted()->create([
                'type' => UserRequest::TYPE_PROFIT,
                'amount' => 250,
                'created_at' => now(),
            ]);
        }

        UserRequest::factory()->for($user)->accepted()->create([
            'type' => UserRequest::TYPE_LOSS,
            'amount' => 250,
            'created_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Performance')
            ->assertSee('Cumulative performance from accepted profit and loss records.')
            ->assertSee('Recorded outcomes')
            ->assertSee('Portfolio performance chart', false)
            ->assertSee('+$250.00')
            ->assertSee('+$750.00')
            ->assertDontSee('Net P&amp;L', false)
            ->assertDontSee('Return')
            ->assertDontSee('Win rate')
            ->assertDontSee('Max drawdown')
            ->assertDontSee('12 weeks')
            ->assertDontSee('Success rate from completed profit and loss outcomes.');
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/reset-password', [
                'current_password' => 'password',
                'password' => 'updated-password',
                'password_confirmation' => 'updated-password',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Password updated successfully.');

        $this->assertTrue(Hash::check('updated-password', $user->fresh()->password));
    }

    public function test_traders_page_matches_source_copy_trader_layout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('traders'))
            ->assertOk()
            ->assertSee('Top Traders')
            ->assertSee('Read Our Copy Trading Agreement')
            ->assertSee('Copy Trading Agreement')
            ->assertSee('Search Trader to Copy...')
            ->assertSee('Ben Crypto')
            ->assertSee('Bitbull')
            ->assertSee('Crypto Crush')
            ->assertSee('Crypto Hulk')
            ->assertSee('Crypto Jack')
            ->assertSee('Crypto Kid')
            ->assertSee('Cryptoes')
            ->assertSee('Cryptosage26_AI')
            ->assertSee('Crypto Daily Trade Signals')
            ->assertSee('Giovanni Santostasi')
            ->assertSee('Return Rate')
            ->assertSee('Followers')
            ->assertSee('Copiers')
            ->assertSee('Accuracy')
            ->assertSee('Trader Overview')
            ->assertSee('Copy This Trader');
    }

    public function test_user_can_search_traders_and_open_overview(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('traders.search'), ['trader_name' => 'Bitbull'])
            ->assertOk()
            ->assertSee('Bitbull')
            ->assertDontSee('Ben Crypto');

        $this->get(route('viewtrader', 2))
            ->assertOk()
            ->assertSee('Trader Overview')
            ->assertSee('1. Trader Information')
            ->assertSee('2. Annual Performance Summary 2026')
            ->assertSee('3. Performance Breakdown by Quarter')
            ->assertSee('4. Monthly Performance')
            ->assertSee('5. Key Insights')
            ->assertSee('6. Risk Management Strategy')
            ->assertSee('Trader Name')
            ->assertSee('Trading Style')
            ->assertSee('Markets Traded')
            ->assertSee('Followers')
            ->assertSee('Copiers')
            ->assertSee('Status')
            ->assertSee('Win Rate')
            ->assertSee('Bitbull')
            ->assertSee('46843')
            ->assertSee('15840')
            ->assertSee('97%', false)
            ->assertSee('Copy This Trader');
    }

    public function test_each_trader_overview_page_renders(): void
    {
        $user = User::factory()->create();

        foreach ([
            1 => 'Ben Crypto',
            2 => 'Bitbull',
            5 => 'Crypto Crush',
            6 => 'Crypto Hulk',
            7 => 'Crypto Jack',
            8 => 'Crypto Kid',
            9 => 'Cryptoes',
            10 => 'Cryptosage26_AI',
            11 => 'Crypto Daily Trade Signals',
            12 => 'Giovanni Santostasi',
        ] as $id => $name) {
            $this->actingAs($user)
                ->get(route('viewtrader', $id))
                ->assertOk()
                ->assertSee('Trader Overview')
                ->assertSee('1. Trader Information')
                ->assertSee('2. Annual Performance Summary 2026')
                ->assertSee($name)
                ->assertSee('Win Rate')
                ->assertSee('Copy This Trader');
        }
    }

    public function test_copy_trader_pages_show_elite_signal_wizard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('traders'))
            ->assertOk()
            ->assertSee('Copy trading control center')
            ->assertSee('Elite + Signals')
            ->assertSee('Mandatory premium signals')
            ->assertSee('AI stop-loss shield')
            ->assertSee('Premium signal engine unlocked')
            ->assertSee('Stop loss');

        $this->get(route('viewtrader', 1))
            ->assertOk()
            ->assertSee('Copy trading control center')
            ->assertSee('Elite + Premium Signals')
            ->assertSee('Premium signal engine unlocked');
    }

    public function test_user_can_request_to_copy_trader(): void
    {
        $user = User::factory()->create(['main_balance' => 3000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 1000,
                'stop_loss' => 1000,
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Copy request for Ben Crypto submitted for admin review.');

        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_COPY_TRADER,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Copy Ben Crypto · Starter',
            'amount' => 1000,
        ]);

        $this->assertSame('1000.00', $user->fresh()->pending_copy);
    }

    public function test_elite_copy_request_includes_mandatory_premium_signals(): void
    {
        $user = User::factory()->create(['main_balance' => 5000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 3000,
                'stop_loss' => 1500,
                'signal_mode' => 'instant',
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Elite copy request for Ben Crypto submitted. Premium trade signals are included and awaiting admin review.');

        $userRequest = UserRequest::query()->latest()->firstOrFail();

        $this->assertSame('Elite + Premium Signals', $userRequest->title ? str_replace('Copy Ben Crypto · ', '', $userRequest->title) : '');
        $this->assertStringContainsString('Tier: Elite + Premium Signals', (string) $userRequest->details);
        $this->assertStringContainsString('Premium signal mode: Instant signals', (string) $userRequest->details);
        $this->assertStringContainsString('mandatory premium trade signals included', (string) $userRequest->details);
        $this->assertSame('3000.00', $user->fresh()->pending_copy);
    }

    public function test_copy_trader_validation_enforces_limits_signals_and_stop_loss(): void
    {
        $user = User::factory()->create(['main_balance' => 10000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 500, 'stop_loss' => 1000, 'agreement' => '1'])
            ->assertSessionHasErrors('amount');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 4000, 'stop_loss' => 1000, 'agreement' => '1'])
            ->assertSessionHasErrors('amount');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 3000, 'stop_loss' => 500, 'signal_mode' => 'instant', 'agreement' => '1'])
            ->assertSessionHasErrors('stop_loss');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 3000, 'stop_loss' => 3500, 'signal_mode' => 'instant', 'agreement' => '1'])
            ->assertSessionHasErrors('stop_loss');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 3000, 'stop_loss' => 1500, 'agreement' => '1'])
            ->assertSessionHasErrors('signal_mode');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 3000, 'stop_loss' => 1500, 'signal_mode' => 'unknown', 'agreement' => '1'])
            ->assertSessionHasErrors('signal_mode');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 1000, 'stop_loss' => 1000])
            ->assertSessionHasErrors('agreement');

        $this->assertDatabaseCount('user_requests', 0);
        $this->assertSame('0.00', $user->fresh()->pending_copy);
    }

    public function test_copy_trader_requires_enough_balance(): void
    {
        $user = User::factory()->create(['main_balance' => 999]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 1000,
                'stop_loss' => 1000,
                'agreement' => '1',
            ])
            ->assertSessionHasErrors('balance');

        $this->assertDatabaseCount('user_requests', 0);
        $this->assertSame('0.00', $user->fresh()->pending_copy);
    }
}
