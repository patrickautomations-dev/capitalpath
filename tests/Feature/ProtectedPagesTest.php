<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRequest;
use App\Models\WalletAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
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
            '/dashboard/crypto-prices',
            '/deposit',
            '/deposit/payment',
            '/confirm-password',
            '/withdraw',
            '/ticket',
            '/kyc',
            '/notification',
            '/logs',
            '/history',
            '/traders',
            '/viewtrader/1',
            '/2fa',
            '/settings',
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
            '/deposit' => 'Fund Your Account',
            '/ticket' => 'Open a ticket',
            '/kyc' => 'Submit your identity documents',
            '/notification' => 'Notifications',
            '/logs' => 'Account activity',
            '/history' => 'Transaction history',
            '/traders' => 'All Strategies',
            '/2fa' => 'Secure your account',
            '/settings' => 'Profile Settings',
        ] as $uri => $heading) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk()
                ->assertSee($heading);
        }
    }

    public function test_withdraw_requires_password_confirmation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/withdraw')
            ->assertRedirect(route('password.confirm'));

        $this->post('/withdraw', [
            'amount' => 120,
            'method' => 'usdt',
            'wallet_address' => 'TDemoReceivingWallet',
            'transfer_code' => 'ABC123',
        ])->assertRedirect(route('password.confirm'));

        $this->assertDatabaseCount('user_requests', 0);
    }

    public function test_user_can_confirm_password_and_access_withdrawals(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/withdraw')
            ->assertRedirect(route('password.confirm'));

        $this->get('/confirm-password')
            ->assertOk()
            ->assertSee('Confirm Password')
            ->assertSee('Enter your login password to continue to withdrawals.');

        $this->post('/confirm-password', ['password' => 'password'])
            ->assertRedirect(route('withdraw'));

        $this->get('/withdraw')
            ->assertOk()
            ->assertSee('Withdraw Crypto');
    }

    public function test_withdraw_password_confirmation_rejects_incorrect_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/confirm-password', ['password' => 'incorrect-password'])
            ->assertSessionHasErrors('password');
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
                'amount' => 0,
                'method' => $wallet->code,
                'proof' => UploadedFile::fake()->image('proof.png'),
            ])
            ->assertSessionHasErrors('amount');

        $this->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/withdraw', ['amount' => 5, 'method' => 'usdt'])
            ->assertSessionHasErrors('amount');

        $this->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post(route('withdraw.submit'), [
                'amount' => 20,
                'method' => 'usdt',
                'wallet_address' => 'TDemoReceivingWallet',
                'transfer_code' => 'ABC123',
            ])
            ->assertSessionHasErrors('fee_proof');
    }

    public function test_withdrawal_requires_balance_to_cover_amount_and_fee(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['main_balance' => 0]);
        $payload = [
            'amount' => 10,
            'method' => 'usdt',
            'wallet_address' => 'TDemoReceivingWallet',
            'transfer_code' => 'ABC123',
            'fee_proof' => UploadedFile::fake()->image('fee.png'),
        ];

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post(route('withdraw.submit'), $payload)
            ->assertSessionHasErrors(['amount' => 'Deposit at least $10.50 to cover this withdrawal and the 5% withdrawal fee.']);

        $this->assertDatabaseCount('user_requests', 0);

        $user->update(['main_balance' => 100]);

        $this->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post(route('withdraw.submit'), array_merge($payload, [
                'amount' => 100,
                'fee_proof' => UploadedFile::fake()->image('fee.png'),
            ]))
            ->assertSessionHasErrors(['amount' => 'Deposit at least $5.00 to cover this withdrawal and the 5% withdrawal fee.']);

        $this->assertDatabaseCount('user_requests', 0);
    }

    public function test_withdrawal_fee_applies_to_every_network(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['main_balance' => 1000]);

        foreach (['ethereum', 'usdt', 'bitcoin'] as $method) {
            $this->actingAs($user)
                ->withSession(['auth.password_confirmed_at' => now()->unix()])
                ->post(route('withdraw.submit'), [
                    'amount' => 100,
                    'method' => $method,
                    'wallet_address' => 'TDemoReceivingWallet',
                    'transfer_code' => 'ABC123',
                    'fee_proof' => UploadedFile::fake()->image('fee.png'),
                ])
                ->assertSessionHasNoErrors();
        }

        $withdrawalRequests = UserRequest::query()
            ->where('user_id', $user->id)
            ->where('type', UserRequest::TYPE_WITHDRAWAL)
            ->get();

        $this->assertCount(3, $withdrawalRequests);

        foreach ($withdrawalRequests as $withdrawalRequest) {
            $this->assertSame(5.0, $withdrawalRequest->withdrawalFee());
            $this->assertSame(105.0, $withdrawalRequest->withdrawalTotal());
        }
    }

    public function test_deposit_requires_proof_upload_and_positive_amount(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create();

        $this->actingAs($user)
            ->post('/deposit', ['amount' => 5, 'method' => $wallet->code])
            ->assertSessionHasErrors('proof');

        $this->post('/deposit', [
            'amount' => 0,
            'method' => $wallet->code,
            'proof' => UploadedFile::fake()->image('proof.png'),
        ])
            ->assertSessionHasErrors('amount');
    }

    public function test_deposit_and_withdrawal_forms_show_confirmation(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['main_balance' => 200]);
        $wallet = WalletAddress::factory()->create(['network' => 'USDT (TRC20)']);

        $this->actingAs($user)
            ->post('/deposit', [
                'amount' => 5,
                'method' => $wallet->code,
                'proof' => UploadedFile::fake()->image('proof.png'),
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your deposit via USDT (TRC20) has been submitted and is pending verification.');

        $this->assertCount(1, Storage::disk('public')->allFiles('deposit-proofs'));
        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'status' => UserRequest::STATUS_PENDING,
            'amount' => '5.00',
        ]);

        $this->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post('/withdraw', [
                'amount' => 120,
                'method' => 'usdt',
                'wallet_address' => 'TDemoReceivingWallet',
                'transfer_code' => 'ABC123',
                'fee_proof' => UploadedFile::fake()->image('fee.png'),
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your withdrawal request of $120.00 with a $6.00 fee has been submitted and is pending review.');

        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_WITHDRAWAL,
            'status' => UserRequest::STATUS_PENDING,
            'amount' => '120.00',
        ]);

        $withdrawalRequest = UserRequest::query()
            ->where('user_id', $user->id)
            ->where('type', UserRequest::TYPE_WITHDRAWAL)
            ->firstOrFail();

        $this->assertSame(6.0, $withdrawalRequest->withdrawalFee());
        $this->assertSame(126.0, $withdrawalRequest->withdrawalTotal());
        $this->assertNotNull($withdrawalRequest->proof_path);
        Storage::disk('public')->assertExists($withdrawalRequest->proof_path);
        $this->assertSame($withdrawalRequest->proof_path, $withdrawalRequest->meta['fee_proof_path']);
        $this->assertStringStartsWith('withdrawal-fee-proofs/', $withdrawalRequest->proof_path);
    }

    public function test_withdraw_page_matches_source_crypto_layout(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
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
            ->assertSee('2,500.00')
            ->assertSee('5% withdrawal fee must be deposited before your withdrawal can be processed on any network')
            ->assertSee('Withdrawal fee to deposit (5%)')
            ->assertSee('Upload withdrawal fee deposit proof')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertDontSee('Total balance needed')
            ->assertDontSee('Additional deposit needed')
            ->assertSee('2,380.95');
    }

    public function test_deposit_page_matches_source_fund_wallet_layout(): void
    {
        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create([
            'network' => 'USDT (TRC20)',
            'address' => 'TDemoWalletAddress',
            'currency' => 'USDT',
        ]);

        $this->actingAs($user)
            ->get(route('deposit'))
            ->assertOk()
            ->assertSee('Fund Your Account')
            ->assertSee('Enter Amount')
            ->assertSee('Choose payment method from the list below')
            ->assertSee('Proceed to Payment')
            ->assertSee('TOTAL DEPOSIT')
            ->assertSee('View deposit history')
            ->assertSee('USDT (TRC20)')
            ->assertSee('images/coins/usdt.png')
            ->assertSee('You can deposit any amount you want.')
            ->assertDontSee('Minimum deposit')
            ->assertDontSee('deposit-modal')
            ->assertDontSee('Add funds')
            ->assertDontSee('Show Deposit Wallet');
    }

    public function test_deposit_page_prefills_plan_minimum_when_investing_with_new_deposit(): void
    {
        $user = User::factory()->create();
        WalletAddress::factory()->create();

        $this->actingAs($user)
            ->get(route('deposit', ['plan' => 'beginner']))
            ->assertOk()
            ->assertSee('value="1000"', false)
            ->assertSee('BEGINNER PLAN')
            ->assertSee('Minimum deposit for this plan is $1,000.00.');

        $this->get(route('deposit', ['plan' => 'platinum']))
            ->assertOk()
            ->assertSee('value="3000"', false)
            ->assertSee('PLATINUM PLAN');
    }

    public function test_deposit_payment_enforces_plan_minimum(): void
    {
        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create();

        $this->actingAs($user)
            ->get(route('deposit.payment', ['amount' => 999, 'method' => $wallet->code, 'plan' => 'beginner']))
            ->assertRedirect(route('deposit', ['plan' => 'beginner']))
            ->assertSessionHasErrors('amount');
    }

    public function test_deposit_payment_page_shows_payment_details(): void
    {
        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create([
            'network' => 'USDT (TRC20)',
            'address' => 'TPeaPMfVaANgkHun5McJVHaKqprYozzhgn',
            'currency' => 'USDT',
        ]);

        $this->actingAs($user)
            ->get(route('deposit.payment', ['amount' => 100, 'method' => $wallet->code]))
            ->assertOk()
            ->assertSee('Make Payment')
            ->assertSee('PAYMENT INFO')
            ->assertSee('You are depositing')
            ->assertSee('$100')
            ->assertSee('Date/Time')
            ->assertSee(now()->format('D, j M Y'))
            ->assertSee('Mode')
            ->assertSee('Amount')
            ->assertSee('Payment method')
            ->assertSee('USDT')
            ->assertSee('TPeaPMfVaANgkHun5McJVHaKqprYozzhgn')
            ->assertSee('Network Type:')
            ->assertSee('Trc20')
            ->assertSee('Copy Address')
            ->assertSee('Upload Proof of Payment')
            ->assertSee('>Submit</button>', false);

        $this->get(route('dashboard.payment', ['amount' => 100, 'method' => $wallet->code]))
            ->assertOk()
            ->assertSee('Make Payment');
    }

    public function test_deposit_payment_page_requires_valid_amount_and_method(): void
    {
        $user = User::factory()->create();
        $wallet = WalletAddress::factory()->create();

        $this->actingAs($user)
            ->get(route('deposit.payment', ['amount' => 0, 'method' => $wallet->code]))
            ->assertRedirect(route('deposit'))
            ->assertSessionHasErrors('amount');

        $this->get(route('deposit.payment', ['amount' => 100, 'method' => 'missing']))
            ->assertRedirect(route('deposit'))
            ->assertSessionHasErrors('method');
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
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance', 'amount' => 1500])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your investment in BEGINNER PLAN has been received and is pending review.');

        $user->refresh();

        $this->assertSame('2500.00', $user->main_balance);
        $this->assertSame('0.00', $user->current_investment);
        $this->assertSame('0.00', $user->total_investment);
        $this->assertSame('1500.00', $user->pending_investment);
        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_INVESTMENT,
            'status' => UserRequest::STATUS_PENDING,
            'amount' => '1500.00',
        ]);
    }

    public function test_user_cannot_invest_more_than_balance(): void
    {
        $user = User::factory()->create(['main_balance' => 500]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance', 'amount' => 1000])
            ->assertSessionHasErrors('amount');

        $this->assertSame('500.00', $user->fresh()->main_balance);
        $this->assertSame('0.00', $user->fresh()->pending_investment);
    }

    public function test_user_cannot_invest_below_plan_minimum(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance', 'amount' => 500])
            ->assertSessionHasErrors('amount');

        $this->assertSame('0.00', $user->fresh()->pending_investment);
    }

    public function test_user_cannot_invest_above_plan_maximum(): void
    {
        $user = User::factory()->create(['main_balance' => 10000]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance', 'amount' => 2500])
            ->assertSessionHasErrors('amount');

        $this->assertSame('0.00', $user->fresh()->pending_investment);
    }

    public function test_ticket_and_kyc_forms_show_confirmation(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/ticket', [
                'subject' => 'Deposit question',
                'message' => 'My deposit has not appeared yet.',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your support ticket "Deposit question" has been created and is pending review.');

        $this->post('/kyc', [
            'legal_name' => 'Amina Rahman',
            'date_of_birth' => '1992-05-14',
            'nationality' => 'Nigerian',
            'occupation' => 'Engineer',
            'source_of_funds' => 'Salary',
            'address' => '14 Victoria Island, Lagos',
            'document_type' => 'passport',
            'document_number' => 'AB123456',
            'document_expiry' => '2030-12-31',
            'document_front' => UploadedFile::fake()->image('front.png'),
            'document_back' => UploadedFile::fake()->image('back.png'),
            'selfie' => UploadedFile::fake()->image('selfie.png'),
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your KYC documents have been submitted and are pending review.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'kyc_status' => 'pending',
            'kyc_legal_name' => 'Amina Rahman',
            'kyc_nationality' => 'Nigerian',
            'kyc_occupation' => 'Engineer',
            'kyc_source_of_funds' => 'Salary',
        ]);

        $userRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_KYC)->firstOrFail();

        $this->assertSame('Amina Rahman', $userRequest->meta['legal_name']);
        $this->assertSame('1992-05-14', $userRequest->meta['date_of_birth']);
        Storage::disk('public')->assertExists($userRequest->proof_path);
    }

    public function test_ticket_submission_stores_user_message_and_shows_interactive_ticket(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('ticket.submit'), [
                'subject' => 'Deposit question',
                'message' => 'My deposit has not appeared yet.',
            ])
            ->assertSessionHasNoErrors();

        $ticket = $user->requests()->ofType(UserRequest::TYPE_TICKET)->firstOrFail();

        $this->assertSame([
            [
                'from' => 'user',
                'message' => 'My deposit has not appeared yet.',
                'at' => $ticket->ticketMessages()[0]['at'],
            ],
        ], $ticket->ticketMessages());
        $this->assertSame('Open', $ticket->ticketStatusLabel());

        $this->actingAs($user)
            ->get(route('ticket'))
            ->assertOk()
            ->assertSee('Deposit question')
            ->assertSee('My deposit has not appeared yet.')
            ->assertSee('Your message')
            ->assertSee('text-slate-900', false)
            ->assertSee('<details', false);
    }

    public function test_ticket_page_escapes_user_and_admin_messages(): void
    {
        $user = User::factory()->create();
        $message = '<script>alert(1)</script>';
        $reply = '<img src=x onerror=alert(2)>';

        $user->requests()->create([
            'type' => UserRequest::TYPE_TICKET,
            'status' => UserRequest::STATUS_ACCEPTED,
            'title' => 'Escaping check',
            'details' => $message,
            'method' => 'Support',
            'admin_note' => $reply,
            'meta' => [
                'ticket_messages' => [
                    ['from' => 'user', 'message' => $message, 'at' => now()->toIso8601String()],
                    ['from' => 'admin', 'message' => $reply, 'at' => now()->toIso8601String()],
                ],
            ],
        ]);

        $this->actingAs($user)
            ->get(route('ticket'))
            ->assertOk()
            ->assertDontSee($message, false)
            ->assertSee(e($message), false)
            ->assertDontSee($reply, false)
            ->assertSee(e($reply), false);
    }

    public function test_dashboard_mobile_support_tickets_show_ticket_subject_status_and_reply(): void
    {
        $user = User::factory()->create();
        $reply = 'We have credited your deposit.';

        $user->requests()->create([
            'type' => UserRequest::TYPE_TICKET,
            'status' => UserRequest::STATUS_ACCEPTED,
            'title' => 'Deposit question',
            'details' => 'My deposit has not appeared yet.',
            'method' => 'Support',
            'admin_note' => $reply,
            'meta' => [
                'ticket_messages' => [
                    ['from' => 'user', 'message' => 'My deposit has not appeared yet.', 'at' => now()->toIso8601String()],
                    ['from' => 'admin', 'message' => $reply, 'at' => now()->toIso8601String()],
                ],
            ],
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Support tickets')
            ->assertSee('Subject')
            ->assertSee('Admin reply')
            ->assertSee('Deposit question')
            ->assertSee('Replied')
            ->assertSee($reply);
    }

    public function test_verified_kyc_page_shows_confetti_celebration(): void
    {
        $user = User::factory()->create([
            'kyc_status' => 'approved',
            'kyc_legal_name' => 'Amina Rahman',
            'kyc_nationality' => 'Nigerian',
            'kyc_approved_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('kyc'))
            ->assertOk()
            ->assertSee('Your KYC is verified')
            ->assertSee('Submitted identity details')
            ->assertSee('Amina Rahman')
            ->assertSee('Nigerian')
            ->assertSee('Verified')
            ->assertSee('kyc-confetti', false)
            ->assertDontSee('Verification details')
            ->assertDontSee('Submit Verification');
    }

    public function test_rejected_kyc_page_shows_rejection_banner(): void
    {
        $user = User::factory()->create([
            'kyc_status' => 'rejected',
            'kyc_legal_name' => 'Amina Rahman',
            'kyc_nationality' => 'Nigerian',
        ]);

        UserRequest::factory()->for($user)->rejected()->create([
            'type' => UserRequest::TYPE_KYC,
            'title' => 'KYC verification for Amina Rahman',
            'admin_note' => 'Document was blurry.',
        ]);

        $this->actingAs($user)
            ->get(route('kyc'))
            ->assertOk()
            ->assertSee('Your KYC was rejected')
            ->assertSee('😞', false)
            ->assertSee('Document was blurry.')
            ->assertSee('Submit updated identity documents')
            ->assertDontSee('kyc-confetti', false);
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
            ->assertSee('data-invest-balance="investment-amount-beginner"', false)
            ->assertSee('data-invest-panel', false)
            ->assertSee('-translate-y-full', false)
            ->assertSee('Investment amount')
            ->assertSee('name="amount"', false)
            ->assertSee('Submit investment')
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
            ->assertSee('Investment overview')
            ->assertSee('Referral Earn')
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
            ->assertSee('href="'.route('kyc').'"', false)
            ->assertSee('>KYC</a>', false)
            ->assertSee('>Invest</a>', false);
    }

    public function test_dashboard_live_market_is_a_marquee_with_live_crypto_prices(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Live Crypto Markets')
            ->assertSee('market-marquee', false)
            ->assertSee('market-slide', false)
            ->assertSee('data-crypto-ticker', false)
            ->assertSee('data-crypto-price', false)
            ->assertSee('crypto-prices');
    }

    public function test_dashboard_crypto_prices_endpoint_returns_live_market_prices(): void
    {
        Cache::forget('dashboard.crypto.prices');

        Http::fake([
            'api.coingecko.com/*' => Http::response([
                'bitcoin' => ['usd' => 51059, 'usd_24h_change' => -1.35],
                'ethereum' => ['usd' => 1566, 'usd_24h_change' => 4.65],
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('dashboard.crypto.prices'))
            ->assertOk()
            ->assertJsonPath('prices.bitcoin.usd', 51059)
            ->assertJsonPath('prices.ethereum.usd', 1566);

        Http::assertSentCount(1);
    }

    public function test_dashboard_renders_tradingview_market_overview_as_the_last_section(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'Live Crypto Markets',
                'Investment overview',
                'Performance',
                'MetaTrader',
                'Forex Live Market',
                'Crypto Live Market',
                'Market overview',
            ])
            ->assertSee('max-xl:order-last overflow-hidden rounded-2xl border border-white/10 p-6 xl:order-none', false)
            ->assertSee('xl:grid-cols-[minmax(0,0.95fr)_minmax(0,2.1fr)]', false)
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
            ->put(route('user.password.update'), [
                'current_password' => 'password',
                'password' => 'updated-password',
                'password_confirmation' => 'updated-password',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Password updated successfully.');

        $this->assertTrue(Hash::check('updated-password', $user->fresh()->password));
    }

    public function test_user_can_update_profile_from_settings(): void
    {
        Storage::fake('public');
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'currency' => 'USD',
        ]);

        $this->actingAs($user)
            ->get(route('user.settings'))
            ->assertOk()
            ->assertSee('Profile Settings')
            ->assertSee('Full name')
            ->assertSee('Phone number')
            ->assertSee('Country')
            ->assertSee('Currency')
            ->assertSee('Reset password')
            ->assertSee('Support Tickets');

        $this->put(route('user.profile.update'), [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'phone' => '+2348012345678',
            'country' => 'Nigeria',
            'currency' => 'EUR',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'zip_code' => '100001',
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Profile updated successfully.');

        $user->refresh();

        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertSame('+2348012345678', $user->phone);
        $this->assertSame('Nigeria', $user->country);
        $this->assertSame('EUR', $user->currency);
        $this->assertSame('Lagos', $user->city);
        $this->assertSame('100001', $user->zip_code);
        Storage::disk('public')->assertExists($user->avatar_path);
    }

    public function test_traders_page_matches_source_copy_trader_layout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('traders'))
            ->assertOk()
            ->assertSee('All Strategies')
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
            ->assertSee('1M Return')
            ->assertSee('Investors')
            ->assertSee('Leverage')
            ->assertSee('Trading Fees')
            ->assertSee('Min. Investment')
            ->assertSee('Total Investments')
            ->assertSee('Min. $1,000')
            ->assertSee('Trade Amount')
            ->assertSee('Minimum trade amount is $1,000 and maximum is $3,000.')
            ->assertSee('Start Investment')
            ->assertSee('Trader Overview')
            ->assertDontSee('Stop loss')
            ->assertDontSee('stop_loss')
            ->assertDontSee('Premium signal')
            ->assertDontSee('signal_mode');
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

    public function test_copy_trader_pages_show_amount_form_without_stop_loss_or_signals(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('traders'))
            ->assertOk()
            ->assertSee('All Strategies')
            ->assertSee('Trade Amount')
            ->assertSee('Minimum trade amount is $1,000 and maximum is $3,000.')
            ->assertSee('Start Investment')
            ->assertDontSee('Stop loss')
            ->assertDontSee('stop_loss')
            ->assertDontSee('Premium signal')
            ->assertDontSee('signal_mode');

        $this->get(route('viewtrader', 1))
            ->assertOk()
            ->assertSee('Copy This Trader')
            ->assertSee('between $1,000 and $3,000')
            ->assertSee('Start Investment')
            ->assertDontSee('Stop loss')
            ->assertDontSee('Premium signal');
    }

    public function test_user_can_request_to_copy_trader(): void
    {
        $user = User::factory()->create(['main_balance' => 1000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 1000,
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your copy trading request for Ben Crypto has been received and is pending review.');

        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_COPY_TRADER,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Copy Ben Crypto',
            'amount' => 1000,
        ]);

        $this->assertSame('1000.00', $user->fresh()->pending_copy);
    }

    public function test_copy_request_records_strategy_and_amount(): void
    {
        $user = User::factory()->create(['main_balance' => 2500]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 1500,
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()->latest()->firstOrFail();

        $this->assertSame('Copy Ben Crypto', $userRequest->title);
        $this->assertSame('Copy Trader', $userRequest->method);
        $this->assertSame('Copy amount: $1,500.00', $userRequest->details);
        $this->assertSame('Ben Crypto', $userRequest->meta['copy_trader']['name']);
        $this->assertSame('@BenCrypto', $userRequest->meta['copy_trader']['handle']);
        $this->assertSame('1500.00', $user->fresh()->pending_copy);
    }

    public function test_copy_trader_validation_enforces_minimum_and_agreement(): void
    {
        $user = User::factory()->create(['main_balance' => 5000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 999, 'agreement' => '1'])
            ->assertSessionHasErrors('amount');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 3001, 'agreement' => '1'])
            ->assertSessionHasErrors('amount');

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 1000])
            ->assertSessionHasErrors('agreement');

        $this->assertDatabaseCount('user_requests', 0);
        $this->assertSame('0.00', $user->fresh()->pending_copy);

        $this->post(route('traders.copy'), ['trader_id' => 1, 'amount' => 1000, 'agreement' => '1'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your copy trading request for Ben Crypto has been received and is pending review.');

        $this->assertSame('1000.00', $user->fresh()->pending_copy);
    }

    public function test_copy_trader_requires_enough_balance(): void
    {
        $user = User::factory()->create(['main_balance' => 999]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 1000,
                'agreement' => '1',
            ])
            ->assertSessionHasErrors('balance');

        $this->assertDatabaseCount('user_requests', 0);
        $this->assertSame('0.00', $user->fresh()->pending_copy);
    }
}
