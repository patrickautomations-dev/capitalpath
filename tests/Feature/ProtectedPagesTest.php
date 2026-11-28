<?php

namespace Tests\Feature;

use App\Models\User;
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
            ->assertSessionHas('status', 'Deposit proof uploaded via USDT (TRC20). Awaiting blockchain confirmation.');

        $this->assertCount(1, Storage::disk('public')->allFiles('deposit-proofs'));

        $this->post('/withdraw', [
            'amount' => 120,
            'method' => 'usdt',
            'wallet_address' => 'TDemoReceivingWallet',
            'transfer_code' => 'ABC123',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Withdrawal request of 120 submitted.');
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
            ->assertSee('data-history-toggle="deposits"', false)
            ->assertSee('data-history-toggle="investments"', false)
            ->assertSee('data-history-toggle="withdrawals"', false)
            ->assertSee('data-history-panel="investments"', false);
    }

    public function test_user_can_invest_using_balance(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Investment in BEGINNER PLAN using balance submitted.');

        $user->refresh();

        $this->assertSame('1500.00', $user->main_balance);
        $this->assertSame('1000.00', $user->current_investment);
        $this->assertSame('1000.00', $user->total_investment);
        $this->assertSame('BEGINNER PLAN', $user->current_plan);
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
            ->assertSessionHas('status', 'Ticket created: Deposit question');

        $this->post('/kyc', [
            'full_name' => 'Amina Rahman',
            'document_type' => 'passport',
            'document_number' => 'AB123456',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Verification submitted for Amina Rahman.');
    }

    public function test_dashboard_shows_zero_balances_for_new_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Available Deposit Balance')
            ->assertSee('$0')
            ->assertSee('N/A');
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
}
