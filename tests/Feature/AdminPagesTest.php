<?php

namespace Tests\Feature;

use App\Models\CopyTrader;
use App\Models\User;
use App\Models\UserRequest;
use App\Models\WalletAddress;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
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
            '/admin/copy-traders',
            '/admin/reports/investments',
            '/admin/reports/withdrawals',
            '/admin/pages',
            '/admin/pages/create',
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

    public function test_admin_ticket_page_shows_full_message_and_reply_form(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Ticket Sender']);
        $ticket = $user->requests()->create([
            'type' => UserRequest::TYPE_TICKET,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Deposit question',
            'details' => 'Please help with my deposit.',
            'method' => 'Support',
            'meta' => [
                'ticket_messages' => [
                    ['from' => 'user', 'message' => 'Please help with my deposit.', 'at' => now()->toIso8601String()],
                ],
            ],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tickets'))
            ->assertOk()
            ->assertSee('Deposit question')
            ->assertSee('Please help with my deposit.')
            ->assertSee('Send reply')
            ->assertSee(route('admin.tickets.reply', $ticket), false);
    }

    public function test_admin_can_reply_ticket_and_user_sees_reply(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Ticket Sender']);
        $ticket = $user->requests()->create([
            'type' => UserRequest::TYPE_TICKET,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Deposit question',
            'details' => 'My deposit has not appeared yet.',
            'method' => 'Support',
            'meta' => [
                'ticket_messages' => [
                    ['from' => 'user', 'message' => 'My deposit has not appeared yet.', 'at' => now()->toIso8601String()],
                ],
            ],
        ]);
        $reply = 'We have credited your deposit.';

        $this->actingAs($admin)
            ->post(route('admin.tickets.reply', $ticket), ['reply' => $reply])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Ticket reply sent to '.$user->name.'.');

        $ticket->refresh();

        $this->assertSame(UserRequest::STATUS_ACCEPTED, $ticket->status);
        $this->assertSame($reply, $ticket->admin_note);
        $this->assertSame($reply, $ticket->ticketReply());
        $this->assertSame($admin->id, $ticket->reviewed_by);
        $this->assertNotNull($ticket->reviewed_at);

        $this->actingAs($admin)
            ->get(route('admin.tickets'))
            ->assertOk()
            ->assertSee('Deposit question')
            ->assertSee($user->name)
            ->assertSee($reply)
            ->assertSee('Replied');

        $this->actingAs($user)
            ->get(route('ticket'))
            ->assertOk()
            ->assertSee($reply);
    }

    public function test_admin_ticket_reply_validates_input_and_blocks_invalid_requests(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $ticket = $user->requests()->create([
            'type' => UserRequest::TYPE_TICKET,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Deposit question',
            'details' => 'My deposit has not appeared yet.',
            'method' => 'Support',
            'meta' => [
                'ticket_messages' => [
                    ['from' => 'user', 'message' => 'My deposit has not appeared yet.', 'at' => now()->toIso8601String()],
                ],
            ],
        ]);
        $deposit = $user->requests()->create([
            'type' => UserRequest::TYPE_DEPOSIT,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Deposit',
            'amount' => 100,
            'method' => 'Bank transfer',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tickets.reply', $ticket), ['reply' => ''])
            ->assertSessionHasErrors('reply');

        $this->actingAs($admin)
            ->post(route('admin.tickets.reply', $deposit), ['reply' => 'Nope'])
            ->assertNotFound();

        $ticket->update(['status' => UserRequest::STATUS_REJECTED]);

        $this->actingAs($admin)
            ->post(route('admin.tickets.reply', $ticket), ['reply' => 'Nope'])
            ->assertSessionHasErrors('reply');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.tickets.reply', $ticket), ['reply' => 'Nope'])
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_shows_real_user_and_money_totals(): void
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
            ->assertSee('Total users')
            ->assertSee('Total active users')
            ->assertSee('Total deactivated users')
            ->assertSee('300.00')
            ->assertSee('Dashboard User')
            ->assertDontSee('Recent user activity')
            ->assertDontSee('Quick links')
            ->assertDontSee('Pending money requests')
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
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance', 'amount' => 1000])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Your investment in BEGINNER PLAN has been received and is pending review.');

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
            ->assertSee('Made profit of $200.00.')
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
            ->assertDontSee('Admin processed')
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
            ->assertSee('Deposit Requests')
            ->assertSee('Verification for Request User')
            ->assertSee('Accept')
            ->assertSee('Reject');
    }

    public function test_admin_can_approve_kyc_request_and_mark_user_verified(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'name' => 'KYC User',
            'kyc_status' => 'pending',
            'kyc_legal_name' => 'Amina Rahman',
            'kyc_submitted_at' => now()->subDay(),
        ]);

        $userRequest = UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_KYC,
            'title' => 'KYC verification for Amina Rahman',
            'method' => 'passport',
            'details' => 'Document number: AB123456 | Nationality: Nigerian | Occupation: Engineer',
            'status' => UserRequest::STATUS_PENDING,
            'meta' => [
                'legal_name' => 'Amina Rahman',
                'date_of_birth' => '1992-05-14',
                'nationality' => 'Nigerian',
                'occupation' => 'Engineer',
                'source_of_funds' => 'Salary',
                'address' => '14 Victoria Island, Lagos',
                'document_type' => 'passport',
                'document_number' => 'AB123456',
                'document_expiry' => '2030-12-31',
            ],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.requests'))
            ->assertOk()
            ->assertSee('KYC details')
            ->assertSee('Amina Rahman')
            ->assertSee('Source of funds')
            ->assertSee('Salary')
            ->assertSee('Accept')
            ->assertSee('Reject')
            ->assertSee('bg-emerald-600')
            ->assertSee('border-red-200')
            ->assertSee('bg-red-50')
            ->assertSee('text-red-700');

        $this->post(route('admin.requests.update', [$userRequest, 'accept']), ['admin_note' => 'Documents verified.'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Accepted KYC request for KYC User.');

        $user->refresh();

        $this->assertSame('approved', $user->kyc_status);
        $this->assertNotNull($user->kyc_approved_at);
        $this->assertDatabaseHas('user_requests', [
            'id' => $userRequest->id,
            'status' => UserRequest::STATUS_ACCEPTED,
            'admin_note' => 'Documents verified.',
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_admin_can_reapprove_rejected_kyc_request_from_edit_control(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'name' => 'Rejected KYC User',
            'kyc_status' => 'rejected',
            'kyc_legal_name' => 'Nadia Rahman',
            'kyc_submitted_at' => now()->subDay(),
        ]);

        $userRequest = UserRequest::factory()->for($user)->rejected()->create([
            'type' => UserRequest::TYPE_KYC,
            'title' => 'KYC verification for Nadia Rahman',
            'method' => 'passport',
            'details' => 'Document number: CD789012 | Nationality: Nigerian | Occupation: Doctor',
            'admin_note' => 'Document was blurry.',
            'meta' => [
                'legal_name' => 'Nadia Rahman',
                'date_of_birth' => '1990-08-12',
                'nationality' => 'Nigerian',
                'occupation' => 'Doctor',
                'source_of_funds' => 'Salary',
                'address' => '12 Lekki, Lagos',
                'document_type' => 'passport',
                'document_number' => 'CD789012',
                'document_expiry' => '2031-05-20',
            ],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.requests', ['type' => UserRequest::TYPE_KYC, 'status' => UserRequest::STATUS_REJECTED]))
            ->assertOk()
            ->assertSee('Approve')
            ->assertSee('Reject')
            ->assertSee('bg-[#FF1493]')
            ->assertSee('border-red-200')
            ->assertSee('bg-red-50')
            ->assertSee('text-red-700')
            ->assertSee('grid grid-cols-2 gap-3')
            ->assertSee('grid grid-cols-1 gap-2')
            ->assertSee('formaction="'.route('admin.requests.update', [$userRequest, 'reject']).'"', false)
            ->assertSee('Document was blurry.')
            ->assertDontSee('>Edit</summary>', false)
            ->assertDontSee('Approve KYC')
            ->assertDontSee('Keep Rejected');

        $this->post(route('admin.requests.update', [$userRequest, 'accept']), ['admin_note' => 'Updated documents verified.'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Accepted KYC request for Rejected KYC User.');

        $user->refresh();

        $this->assertSame('approved', $user->kyc_status);
        $this->assertNotNull($user->kyc_approved_at);
        $this->assertDatabaseHas('user_requests', [
            'id' => $userRequest->id,
            'status' => UserRequest::STATUS_ACCEPTED,
            'admin_note' => 'Updated documents verified.',
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_admin_cannot_reopen_rejected_non_kyc_request(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Rejected User']);

        $userRequest = UserRequest::factory()->for($user)->rejected()->create([
            'type' => UserRequest::TYPE_WITHDRAWAL,
            'title' => 'Withdrawal via Bitcoin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']), ['admin_note' => ''])
            ->assertSessionHas('status', 'This request has already been reviewed.');

        $this->assertSame(UserRequest::STATUS_REJECTED, $userRequest->fresh()->status);
    }

    public function test_admin_can_see_deposit_proof_on_requests_page(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Proof User']);
        $proofPath = UploadedFile::fake()->image('proof.png')->store('deposit-proofs', 'public');

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'title' => 'Deposit via Ethereum (ETH)',
            'amount' => 50,
            'proof_path' => $proofPath,
            'status' => UserRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.requests'))
            ->assertOk()
            ->assertSee('Proof User')
            ->assertSee('View proof')
            ->assertSee(Storage::disk('public')->url($proofPath), false);
    }

    public function test_sidebar_shows_bells_for_pending_activities(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'status' => UserRequest::STATUS_PENDING,
        ]);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_TICKET,
            'status' => UserRequest::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Deposit Requests')
            ->assertSee('Support Tickets');

        $this->assertGreaterThanOrEqual(2, substr_count($response->getContent(), 'sidebar-bell-ring'));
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
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Withdraw User', 'main_balance' => 2000]);

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post(route('withdraw.submit'), [
                'amount' => 500,
                'method' => 'usdt',
                'wallet_address' => 'TDemoReceivingWallet',
                'transfer_code' => 'ABC123',
                'fee_proof' => UploadedFile::fake()->image('fee.png'),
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
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance', 'amount' => 1000])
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

    public function test_admin_can_reject_pending_investment_and_release_pending_amount(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Reject Invest User', 'main_balance' => 2500]);

        $this->actingAs($user)
            ->post(route('invest.submit'), ['plan' => 'beginner', 'funding' => 'balance', 'amount' => 1000])
            ->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_INVESTMENT)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'reject']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Rejected Investment request for Reject Invest User.');

        $user->refresh();
        $this->assertSame('2500.00', $user->main_balance);
        $this->assertSame('0.00', $user->pending_investment);
        $this->assertSame('0.00', $user->total_investment);
        $this->assertSame('0.00', $user->current_investment);
        $this->assertSame(UserRequest::STATUS_REJECTED, $userRequest->fresh()->status);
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

    public function test_admin_cannot_accept_withdrawal_when_balance_only_covers_amount(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['main_balance' => 100]);

        $userRequest = UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_WITHDRAWAL,
            'title' => 'Withdrawal via USDT (TRC20)',
            'amount' => 100,
            'meta' => [
                'withdrawal_fee' => 5,
                'withdrawal_total' => 105,
            ],
        ]);

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']))
            ->assertSessionHasErrors('amount');

        $this->assertSame(UserRequest::STATUS_PENDING, $userRequest->fresh()->status);
        $this->assertSame('100.00', $user->fresh()->main_balance);
    }

    public function test_admin_deducts_five_percent_fee_when_accepting_withdrawal(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Fee User', 'main_balance' => 1000]);

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => now()->unix()])
            ->post(route('withdraw.submit'), [
                'amount' => 200,
                'method' => 'bitcoin',
                'wallet_address' => 'BCryptoReceivingWallet',
                'transfer_code' => 'ABC123',
                'fee_proof' => UploadedFile::fake()->image('fee.png'),
            ])
            ->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()
            ->where('user_id', $user->id)
            ->where('type', UserRequest::TYPE_WITHDRAWAL)
            ->firstOrFail();

        $this->assertSame(10.0, $userRequest->withdrawalFee());
        $this->assertSame(210.0, $userRequest->withdrawalTotal());
        Storage::disk('public')->assertExists($userRequest->proof_path);

        $this->actingAs($admin)
            ->get(route('admin.requests'))
            ->assertOk()
            ->assertSee('View fee deposit proof');

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Accepted Withdrawal request for Fee User.');

        $user->refresh();

        $this->assertSame('790.00', $user->main_balance);
        $this->assertSame('0.00', $user->pending_withdraw);
        $this->assertSame('200.00', $user->total_withdrawals);
        $this->assertSame(UserRequest::STATUS_ACCEPTED, $userRequest->fresh()->status);
    }

    public function test_admin_can_accept_copy_request(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Copy User', 'main_balance' => 3000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 1,
                'amount' => 3000,
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors();

        $userRequest = UserRequest::query()->where('user_id', $user->id)->where('type', UserRequest::TYPE_COPY_TRADER)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.requests.update', [$userRequest, 'accept']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Accepted Copy Trader request for Copy User.');

        $user->refresh();
        $this->assertSame('0.00', $user->main_balance);
        $this->assertSame('0.00', $user->pending_copy);
        $this->assertSame('3000.00', $user->total_copy);
        $this->assertSame('3000.00', $user->active_copy);
        $this->assertSame(UserRequest::STATUS_ACCEPTED, $userRequest->fresh()->status);
    }

    public function test_admin_copy_request_shows_copied_trader_details(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Copy Detail User', 'main_balance' => 1000]);
        $trader = CopyTrader::factory()->create([
            'name' => 'Detail Trader',
            'handle' => '@DetailTrader',
            'trading_style' => 'Swing trading',
            'markets' => 'Crypto',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => $trader->id,
                'amount' => 500,
                'agreement' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->get(route('admin.requests', ['type' => 'copy_trader']))
            ->assertOk()
            ->assertSee('Copy Detail Trader')
            ->assertSee('Copied trader')
            ->assertSee('@DetailTrader')
            ->assertSee('Swing trading');

        $this->actingAs($admin)
            ->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSee('Copied trader')
            ->assertSee('@DetailTrader');

        $this->actingAs($admin)
            ->get(route('admin.copy-traders'))
            ->assertOk()
            ->assertSee('Copy trading requests')
            ->assertSee('Copy Detail User')
            ->assertSee('Detail Trader')
            ->assertSee('Accept')
            ->assertSee('Reject');
    }

    public function test_admin_rejection_releases_pending_copy_funds(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Copy User', 'main_balance' => 5000]);

        $this->actingAs($user)
            ->post(route('traders.copy'), [
                'trader_id' => 2,
                'amount' => 2000,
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

    public function test_admin_can_create_update_and_delete_copy_traders(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.copy-traders.store'), [
                'name' => 'Test Trader',
                'handle' => '@TestTrader',
                'return_rate' => '99%',
                'accuracy' => '98.5%',
                'followers' => 1200,
                'copiers' => 640,
                'trading_style' => 'Swing trading',
                'markets' => 'Crypto',
                'sort_order' => 3,
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Copy trader Test Trader added successfully.');

        $trader = CopyTrader::query()->where('name', 'Test Trader')->firstOrFail();

        $this->assertDatabaseHas('user_requests', [
            'type' => UserRequest::TYPE_ADMIN_ACTIVITY,
            'title' => 'Added copy trader: Test Trader',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.copy-traders.edit', $trader))
            ->assertOk()
            ->assertSee('Edit copy trader');

        $this->actingAs($user)
            ->get(route('traders'))
            ->assertOk()
            ->assertSee('Test Trader')
            ->assertSee('@TestTrader');

        $this->actingAs($admin)
            ->put(route('admin.copy-traders.update', $trader), [
                'name' => 'Test Trader Updated',
                'handle' => '@TestTraderUpdated',
                'return_rate' => '97%',
                'accuracy' => '96%',
                'followers' => 1500,
                'copiers' => 700,
                'sort_order' => 4,
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Copy trader Test Trader Updated updated successfully.');

        $this->assertDatabaseHas('copy_traders', [
            'id' => $trader->id,
            'name' => 'Test Trader Updated',
            'followers' => 1500,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.copy-traders.destroy', $trader))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Copy trader Test Trader Updated removed.');

        $this->assertDatabaseMissing('copy_traders', ['id' => $trader->id]);
    }

    public function test_admin_can_toggle_copy_trader_visibility(): void
    {
        $admin = User::factory()->admin()->create();
        $trader = CopyTrader::factory()->create(['name' => 'Toggle Trader', 'is_active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.copy-traders.toggle', $trader))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Copy trader Toggle Trader is now paused.');

        $this->assertFalse($trader->fresh()->is_active);
    }

    public function test_admin_can_update_user_profile_details(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Profile User']);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Updated Profile User',
                'username' => 'updated_profile',
                'email' => $user->email,
                'phone' => '+15550001111',
                'country' => 'Canada',
                'currency' => 'CAD',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Profile updated for Updated Profile User.');

        $user->refresh();
        $this->assertSame('Updated Profile User', $user->name);
        $this->assertSame('updated_profile', $user->username);
        $this->assertSame('+15550001111', $user->phone);
        $this->assertSame('Canada', $user->country);
        $this->assertSame('CAD', $user->currency);
    }

    public function test_admin_can_process_a_withdrawal_from_user_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'name' => 'Withdrawal Target',
            'main_balance' => 1000,
            'total_withdrawals' => 0,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.balance', $user), ['action' => 'withdraw_balance', 'amount' => 250])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Processed $250.00 withdrawal for Withdrawal Target.');

        $user->refresh();
        $this->assertSame('750.00', $user->main_balance);
        $this->assertSame('250.00', $user->total_withdrawals);

        $this->assertDatabaseHas('user_requests', [
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_WITHDRAWAL,
            'title' => 'Withdrawal processed',
            'amount' => 250,
        ]);
    }

    public function test_admin_can_impersonate_a_user_and_return_to_admin(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Impersonating Admin']);
        $user = User::factory()->create(['name' => 'Impersonated User']);

        $this->actingAs($admin)
            ->post(route('admin.users.impersonate', $user))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user->fresh());
        $this->assertSame($admin->id, session('impersonator_id'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Admin impersonation active')
            ->assertSee('Return to admin');

        $this->assertDatabaseMissing('user_requests', [
            'type' => UserRequest::TYPE_ADMIN_ACTIVITY,
            'title' => 'Started impersonating Impersonated User',
        ]);

        $this->post(route('impersonate.leave'))
            ->assertRedirect(route('admin.users'))
            ->assertSessionMissing('status');

        $this->assertDatabaseMissing('user_requests', [
            'type' => UserRequest::TYPE_ADMIN_ACTIVITY,
            'title' => 'Returned to admin from impersonation',
        ]);

        $this->assertAuthenticatedAs($admin->fresh());
        $this->assertNull(session('impersonator_id'));
    }

    public function test_admin_cannot_impersonate_admins_or_suspended_users(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $suspended = User::factory()->create(['is_suspended' => true]);

        $this->actingAs($admin)
            ->post(route('admin.users.impersonate', $otherAdmin))
            ->assertSessionHas('status', 'Administrator accounts cannot be impersonated.');

        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.users.impersonate', $suspended))
            ->assertSessionHas('status', 'Suspended accounts cannot be impersonated.');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_user_detail_page_shows_profile_and_management_sections(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'name' => 'Detail User',
            'phone' => '+15551234567',
            'country' => 'Nigeria',
        ]);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'title' => 'Detail deposit request',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSee('Detail User')
            ->assertSee('+15551234567')
            ->assertSee('Nigeria')
            ->assertSee('Manage funds')
            ->assertSee('contact details')
            ->assertSee('Manage User');
    }

    public function test_admin_requests_page_filters_by_user_from_user_details(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Scoped User']);
        $otherUser = User::factory()->create(['name' => 'Other User']);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'title' => 'Scoped deposit log',
            'status' => UserRequest::STATUS_PENDING,
        ]);
        UserRequest::factory()->create([
            'user_id' => $otherUser->id,
            'type' => UserRequest::TYPE_DEPOSIT,
            'title' => 'Other deposit log',
            'status' => UserRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.requests', ['type' => UserRequest::TYPE_DEPOSIT, 'user_id' => $user->id]))
            ->assertOk()
            ->assertSee('Scoped User')
            ->assertSee('Scoped deposit log')
            ->assertDontSee('Other User')
            ->assertDontSee('Other deposit log');
    }

    public function test_admin_investment_report_filters_by_user_from_user_details(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Report User']);
        $otherUser = User::factory()->create(['name' => 'Excluded User']);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_INVESTMENT,
            'title' => 'Scoped investment log',
            'amount' => 500,
            'status' => UserRequest::STATUS_ACCEPTED,
        ]);
        UserRequest::factory()->create([
            'user_id' => $otherUser->id,
            'type' => UserRequest::TYPE_INVESTMENT,
            'title' => 'Excluded investment log',
            'amount' => 9000,
            'status' => UserRequest::STATUS_ACCEPTED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.investments', ['user_id' => $user->id]))
            ->assertOk()
            ->assertSee('Report User')
            ->assertSee('Scoped investment log')
            ->assertSee('$500.00')
            ->assertDontSee('Excluded User')
            ->assertDontSee('Excluded investment log')
            ->assertDontSee('$9,000.00');
    }

    public function test_investment_log_renders_cloned_table_with_pause_and_delete_actions(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Log User']);
        $investment = UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_INVESTMENT,
            'status' => UserRequest::STATUS_ACCEPTED,
            'title' => 'BEGINNER PLAN',
            'amount' => 1000,
            'details' => 'Investment plan: BEGINNER PLAN. Duration: 7 Days.',
            'meta' => ['next_payment_date' => '2026-03-09 03:54:15'],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.investments'))
            ->assertOk()
            ->assertSee('Investment Log')
            ->assertSee('show')
            ->assertSee('entries')
            ->assertSee('Search:')
            ->assertSee('user Name')
            ->assertSee('Plan Name')
            ->assertSee('Amount')
            ->assertSee('Next Payment Date')
            ->assertSee('Date')
            ->assertSee('Action')
            ->assertSee('Log User')
            ->assertSee('BEGINNER PLAN')
            ->assertSee('$1,000.00')
            ->assertSee('2026-03-09 03:54:15')
            ->assertSee('Pause')
            ->assertSee('Delete')
            ->assertSee(route('admin.investments.toggle', $investment));
    }

    public function test_pending_investment_log_shows_pause_accept_reject_and_delete_actions(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Pending Log User']);
        $investment = UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_INVESTMENT,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'BEGINNER PLAN',
            'amount' => 1000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.investments'))
            ->assertOk()
            ->assertSee('Pause')
            ->assertSee('Accept')
            ->assertSee('Reject')
            ->assertSee('Delete')
            ->assertSee(route('admin.investments.toggle', $investment))
            ->assertSee(route('admin.requests.update', [$investment, 'accept']))
            ->assertSee(route('admin.requests.update', [$investment, 'reject']))
            ->assertSee(route('admin.requests.destroy', $investment));
    }

    public function test_admin_can_pause_pending_investment(): void
    {
        $admin = User::factory()->admin()->create();
        $investment = UserRequest::factory()->create([
            'type' => UserRequest::TYPE_INVESTMENT,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'BEGINNER PLAN',
            'amount' => 1000,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.investments.toggle', $investment))
            ->assertRedirect();

        $this->assertTrue((bool) data_get($investment->fresh()->meta, 'paused'));
        $this->assertSame(UserRequest::STATUS_PENDING, $investment->fresh()->status);
    }

    public function test_admin_can_pause_and_resume_investment(): void
    {
        $admin = User::factory()->admin()->create();
        $investment = UserRequest::factory()->create([
            'type' => UserRequest::TYPE_INVESTMENT,
            'status' => UserRequest::STATUS_ACCEPTED,
            'title' => 'BEGINNER PLAN',
            'amount' => 1000,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.investments.toggle', $investment))
            ->assertRedirect();

        $this->assertTrue((bool) data_get($investment->fresh()->meta, 'paused'));

        $this->actingAs($admin)
            ->post(route('admin.investments.toggle', $investment))
            ->assertRedirect();

        $this->assertFalse((bool) data_get($investment->fresh()->meta, 'paused'));
    }

    public function test_admin_cannot_pause_non_investment_request(): void
    {
        $admin = User::factory()->admin()->create();
        $deposit = UserRequest::factory()->create([
            'type' => UserRequest::TYPE_DEPOSIT,
            'status' => UserRequest::STATUS_ACCEPTED,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.investments.toggle', $deposit))
            ->assertRedirect()
            ->assertSessionHas('status', 'Only pending or active investments can be paused or resumed.');

        $this->assertNull($deposit->fresh()->meta);
    }

    public function test_sidebar_shows_bell_for_pending_investment_log(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_INVESTMENT,
            'status' => UserRequest::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee(route('admin.reports.investments'), false)
            ->assertSee('Investment Log');

        $this->assertMatchesRegularExpression('/title="Investment Log"[\s\S]{0,900}sidebar-bell-ring/', (string) $response->getContent());
    }

    public function test_user_interest_log_matches_cloned_table(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Interest User']);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_INTEREST,
            'status' => UserRequest::STATUS_ACCEPTED,
            'title' => 'BEGINNER PLAN',
            'amount' => 5689,
            'meta' => ['times_paid' => 2, 'total_times' => 7],
            'created_at' => now()->setDate(2026, 12, 16)->setTime(10, 22, 0),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.user-interest'))
            ->assertOk()
            ->assertSee('User Interest Log')
            ->assertSee('show')
            ->assertSee('entries')
            ->assertSee('Search:')
            ->assertSee('Name')
            ->assertSee('Plan Name')
            ->assertSee('Interest Amount')
            ->assertSee('How Many Time get paid')
            ->assertSee('Date')
            ->assertSee('Interest User')
            ->assertSee('BEGINNER PLAN')
            ->assertSee('$5,689.00')
            ->assertSee('2 Out of 7 Times')
            ->assertSee('2026-12-16 10:22:00');
    }

    public function test_commission_log_matches_cloned_table(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Commission User']);

        UserRequest::factory()->create([
            'user_id' => $user->id,
            'type' => UserRequest::TYPE_COMMISSION,
            'status' => UserRequest::STATUS_ACCEPTED,
            'title' => 'Commission to sammtre',
            'details' => 'Commission from Pecho',
            'amount' => -25000000,
            'meta' => ['commission_from' => 'Pecho', 'commission_to' => 'sammtre'],
            'created_at' => now()->setDate(2026, 1, 15)->setTime(10, 24, 0),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.commissions'))
            ->assertOk()
            ->assertSee('Commission Log')
            ->assertSee('show')
            ->assertSee('entries')
            ->assertSee('Search:')
            ->assertSee('Commison From')
            ->assertSee('Commison To')
            ->assertSee('Amount')
            ->assertSee('Commison Date')
            ->assertSee('Pecho')
            ->assertSee('sammtre')
            ->assertSee('-$25,000,000.00')
            ->assertSee('26-01-15');
    }
}
