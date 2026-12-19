<?php

namespace App\Http\Controllers;

use App\Models\CopyTrader;
use App\Models\User;
use App\Models\UserRequest;
use App\Models\WalletAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user?->is_suspended) {
            return back()->withErrors([
                'email' => 'Your account has been suspended. Please contact support.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->is_admin) {
                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'));
            }
        }

        Auth::logout();

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showPasswordReset(): View
    {
        return view('admin.password-reset');
    }

    public function passwordReset(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::query()->where('is_admin', false)->count(),
            'activeUsers' => User::query()->where('is_admin', false)->where('is_suspended', false)->count(),
            'deactivatedUsers' => User::query()->where('is_admin', false)->where('is_suspended', true)->count(),
            'totalInvested' => (float) UserRequest::query()->where('type', UserRequest::TYPE_INVESTMENT)->where('status', UserRequest::STATUS_ACCEPTED)->sum('amount'),
            'pendingInvestments' => (float) UserRequest::query()->where('type', UserRequest::TYPE_INVESTMENT)->where('status', UserRequest::STATUS_PENDING)->sum('amount'),
            'totalProfit' => (float) User::query()->where('is_admin', false)->sum('profit_balance'),
            'totalWithdrawn' => (float) UserRequest::query()->where('type', UserRequest::TYPE_WITHDRAWAL)->where('status', UserRequest::STATUS_ACCEPTED)->sum('amount'),
            'pendingWithdrawals' => (float) UserRequest::query()->where('type', UserRequest::TYPE_WITHDRAWAL)->where('status', UserRequest::STATUS_PENDING)->sum('amount'),
            'users' => User::query()->where('is_admin', false)->latest()->paginate(10, ['*'], 'users_page'),
        ]);
    }

    public function wallets(): View
    {
        return view('admin.wallets', [
            'wallets' => WalletAddress::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeWallet(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:wallet_addresses,code'],
            'network' => ['required', 'string', 'max:100'],
            'currency' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        WalletAddress::query()->create([
            'code' => $validated['code'],
            'network' => $validated['network'],
            'currency' => $validated['currency'],
            'address' => $validated['address'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('status', 'Wallet address added successfully.');
    }

    public function destroyWallet(WalletAddress $wallet): RedirectResponse
    {
        $wallet->delete();

        return back()->with('status', 'Wallet address deleted successfully.');
    }

    public function updateWallets(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'wallets' => ['required', 'array'],
            'wallets.*.id' => ['required', 'integer', 'exists:wallet_addresses,id'],
            'wallets.*.network' => ['required', 'string', 'max:100'],
            'wallets.*.currency' => ['required', 'string', 'max:20'],
            'wallets.*.address' => ['required', 'string', 'max:255'],
            'wallets.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'wallets.*.is_active' => ['nullable', 'boolean'],
        ]);

        foreach ($validated['wallets'] as $wallet) {
            WalletAddress::query()->whereKey($wallet['id'])->update([
                'network' => $wallet['network'],
                'currency' => $wallet['currency'],
                'address' => $wallet['address'],
                'sort_order' => $wallet['sort_order'] ?? 0,
                'is_active' => (bool) ($wallet['is_active'] ?? false),
            ]);
        }

        return back()->with('status', 'Wallet addresses updated successfully.');
    }

    public function users(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = User::query()->where('is_admin', false)->latest();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('username', 'like', '%'.$search.'%');
            });
        }

        if ($status === 'suspended') {
            $query->where('is_suspended', true);
        } elseif ($status === 'active') {
            $query->where('is_suspended', false);
        }

        return view('admin.users', [
            'users' => $query->paginate(15)->withQueryString(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function showUser(User $user): View
    {
        return view('admin.user-detail', [
            'user' => $user,
            'requests' => $user->requests()->with('reviewer')->latest()->limit(30)->get(),
        ]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['nullable', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:100'],
            'currency' => ['nullable', 'string', 'max:10'],
        ]);

        $user->update($validated);

        if (! $request->user()->is($user)) {
            $this->logActivity('Updated profile for '.$user->name, 'Admin edited contact and profile details.', $user->id);
        }

        return back()->with('status', 'Profile updated for '.$user->name.'.');
    }

    public function impersonate(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();

        if ($user->is($admin)) {
            return back()->with('status', 'You are already signed in as this account.');
        }

        if ($user->is_admin) {
            return back()->with('status', 'Administrator accounts cannot be impersonated.');
        }

        if ($user->is_suspended) {
            return back()->with('status', 'Suspended accounts cannot be impersonated.');
        }

        $request->session()->put('impersonator_id', $admin->id);
        $request->session()->put('impersonator_name', $admin->name);
        $request->session()->regenerate();

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function leaveImpersonation(Request $request): RedirectResponse
    {
        $adminId = (int) $request->session()->pull('impersonator_id', 0);
        $request->session()->forget('impersonator_name');

        if ($adminId === 0) {
            return redirect()->route('dashboard');
        }

        $admin = User::query()->find($adminId);

        if ($admin === null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.users');
    }

    public function adjustBalance(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot modify your own admin account.');
        }

        $validated = $request->validate([
            'action' => ['required', Rule::in(['credit_balance', 'debit_balance', 'add_profit', 'deduct_profit', 'withdraw_balance'])],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000000'],
        ]);

        $action = $validated['action'];
        $amount = (float) $validated['amount'];
        $adminId = (int) $request->user()->id;

        return DB::transaction(function () use ($action, $amount, $user, $adminId): RedirectResponse {
            $account = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if (in_array($action, ['debit_balance', 'withdraw_balance'], true) && $amount > (float) $account->main_balance) {
                return back()->withErrors(['amount' => 'The amount exceeds the user balance.']);
            }

            if ($action === 'deduct_profit' && $amount > (float) $account->profit_balance) {
                return back()->withErrors(['amount' => 'The amount exceeds the user profit.']);
            }

            match ($action) {
                'credit_balance' => $account->increment('main_balance', $amount),
                'debit_balance' => $account->decrement('main_balance', $amount),
                'add_profit' => $this->creditProfit($account, $amount),
                'deduct_profit' => $account->decrement('profit_balance', $amount),
                'withdraw_balance' => $this->debitWithdrawal($account, $amount),
            };

            $ledger = [
                'credit_balance' => ['type' => UserRequest::TYPE_CREDIT, 'title' => 'Balance credited', 'details' => 'Credited $'.number_format($amount, 2).' to available balance.'],
                'debit_balance' => ['type' => UserRequest::TYPE_DEDUCT, 'title' => 'Balance debited', 'details' => 'Debited $'.number_format($amount, 2).' from available balance.'],
                'add_profit' => ['type' => UserRequest::TYPE_PROFIT, 'title' => 'Profit', 'details' => 'Made profit of $'.number_format($amount, 2).'.'],
                'deduct_profit' => ['type' => UserRequest::TYPE_LOSS, 'title' => 'Loss', 'details' => 'Encountered a loss of $'.number_format($amount, 2).'.'],
                'withdraw_balance' => ['type' => UserRequest::TYPE_WITHDRAWAL, 'title' => 'Withdrawal processed', 'details' => 'Withdrawal of $'.number_format($amount, 2).' from available balance was processed.'],
            ];

            $account->requests()->create([
                'type' => $ledger[$action]['type'],
                'status' => UserRequest::STATUS_ACCEPTED,
                'title' => $ledger[$action]['title'],
                'amount' => $amount,
                'details' => $ledger[$action]['details'],
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);

            $messages = [
                'credit_balance' => 'Credited $'.number_format($amount, 2).' to '.$account->name.'.',
                'debit_balance' => 'Debited $'.number_format($amount, 2).' from '.$account->name.'.',
                'add_profit' => 'Added $'.number_format($amount, 2).' profit to '.$account->name.'.',
                'deduct_profit' => 'Deducted $'.number_format($amount, 2).' profit from '.$account->name.'.',
                'withdraw_balance' => 'Processed $'.number_format($amount, 2).' withdrawal for '.$account->name.'.',
            ];

            $this->logActivity($messages[$action], 'Funds adjusted by an administrator.', $account->id);

            return back()->with('status', $messages[$action]);
        });
    }

    public function toggleSuspension(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot modify your own admin account.');
        }

        $user->is_suspended = ! $user->is_suspended;
        $user->save();

        $this->logActivity(
            ($user->is_suspended ? 'Deactivated account for ' : 'Reactivated account for ').$user->name,
            'Account status changed by an administrator.',
            $user->id,
        );

        return back()->with('status', ($user->is_suspended ? 'Suspended account for ' : 'Reactivated account for ').$user->name.'.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot delete your own admin account.');
        }

        $name = $user->name;
        $user->delete();

        $this->logActivity('Deleted account for '.$name, 'Account removed by an administrator.');

        return back()->with('status', 'Deleted account for '.$name.'.');
    }

    public function copyTraders(): View
    {
        return view('admin.copy-traders', [
            'traders' => CopyTrader::query()->orderBy('sort_order')->orderBy('id')->get(),
            'copyRequests' => UserRequest::query()
                ->where('type', UserRequest::TYPE_COPY_TRADER)
                ->with(['user', 'reviewer'])
                ->latest()
                ->limit(25)
                ->get(),
        ]);
    }

    public function storeCopyTrader(Request $request): RedirectResponse
    {
        $validated = $this->validateCopyTrader($request);

        $trader = CopyTrader::query()->create([
            ...$this->copyTraderAttributes($validated),
            'image' => $this->storeTraderImage($request),
        ]);

        $this->logActivity('Added copy trader: '.$trader->name, 'New strategy published to the copy trading page.');

        return back()->with('status', 'Copy trader '.$trader->name.' added successfully.');
    }

    public function editCopyTrader(CopyTrader $copyTrader): View
    {
        return view('admin.copy-trader-edit', [
            'trader' => $copyTrader,
        ]);
    }

    public function updateCopyTrader(Request $request, CopyTrader $copyTrader): RedirectResponse
    {
        $validated = $this->validateCopyTrader($request, $copyTrader);

        $copyTrader->update([
            ...$this->copyTraderAttributes($validated),
            'image' => $this->storeTraderImage($request, $copyTrader->image),
        ]);

        $this->logActivity('Updated copy trader: '.$copyTrader->name, 'Strategy details were changed by an administrator.');

        return redirect()->route('admin.copy-traders')->with('status', 'Copy trader '.$copyTrader->name.' updated successfully.');
    }

    public function destroyCopyTrader(CopyTrader $copyTrader): RedirectResponse
    {
        $name = $copyTrader->name;
        $copyTrader->delete();

        $this->logActivity('Removed copy trader: '.$name, 'Strategy was removed from the copy trading page.');

        return back()->with('status', 'Copy trader '.$name.' removed.');
    }

    public function toggleCopyTrader(CopyTrader $copyTrader): RedirectResponse
    {
        $copyTrader->update(['is_active' => ! $copyTrader->is_active]);

        $this->logActivity(
            ($copyTrader->is_active ? 'Activated' : 'Paused').' copy trader: '.$copyTrader->name,
            'Strategy visibility was toggled by an administrator.',
        );

        return back()->with('status', 'Copy trader '.$copyTrader->name.' is now '.($copyTrader->is_active ? 'active' : 'paused').'.');
    }

    public function investmentReport(Request $request): View
    {
        $perPage = $request->integer('per_page');
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;
        $search = trim((string) $request->query('search', ''));

        return $this->renderReport(
            UserRequest::TYPE_INVESTMENT,
            (string) $request->query('status', ''),
            'admin.investment-logs',
            $request->integer('user_id'),
            $perPage,
            $search,
        );
    }

    public function toggleInvestmentStatus(UserRequest $userRequest): RedirectResponse
    {
        if ($userRequest->type !== UserRequest::TYPE_INVESTMENT || ! in_array($userRequest->status, [UserRequest::STATUS_PENDING, UserRequest::STATUS_ACCEPTED], true)) {
            return back()->with('status', 'Only pending or active investments can be paused or resumed.');
        }

        $meta = is_array($userRequest->meta) ? $userRequest->meta : [];
        $meta['paused'] = ! (bool) data_get($meta, 'paused', false);
        $userRequest->update(['meta' => $meta]);

        $status = $meta['paused'] ? 'paused' : 'resumed';

        $this->logActivity(
            ucfirst($status).' investment: '.(string) $userRequest->title,
            'Investment status was changed by an administrator.',
        );

        return back()->with('status', 'Investment '.$status.' for '.($userRequest->user?->name ?? 'guest').'.');
    }

    public function userInterestReport(Request $request): View
    {
        $perPage = $request->integer('per_page');
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

        return $this->renderReport(
            UserRequest::TYPE_INTEREST,
            '',
            'admin.user-interest-logs',
            $request->integer('user_id'),
            $perPage,
            trim((string) $request->query('search', '')),
        );
    }

    public function commissionReport(Request $request): View
    {
        $perPage = $request->integer('per_page');
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

        return $this->renderReport(
            UserRequest::TYPE_COMMISSION,
            '',
            'admin.commission-logs',
            $request->integer('user_id'),
            $perPage,
            trim((string) $request->query('search', '')),
        );
    }

    public function withdrawalReport(Request $request): View
    {
        return $this->renderReport(UserRequest::TYPE_WITHDRAWAL, (string) $request->query('status', ''), 'admin.reports.withdrawals', $request->integer('user_id'));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function copyTraderAttributes(array $validated): array
    {
        return [
            'name' => $validated['name'],
            'handle' => $validated['handle'] ?? null,
            'return_rate' => $validated['return_rate'],
            'accuracy' => $validated['accuracy'],
            'followers' => (int) ($validated['followers'] ?? 0),
            'copiers' => (int) ($validated['copiers'] ?? 0),
            'trading_style' => $validated['trading_style'] ?? null,
            'markets' => $validated['markets'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCopyTrader(Request $request, ?CopyTrader $copyTrader = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'handle' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'return_rate' => ['required', 'string', 'max:20'],
            'accuracy' => ['required', 'string', 'max:20'],
            'followers' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'copiers' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'trading_style' => ['nullable', 'string', 'max:100'],
            'markets' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function storeTraderImage(Request $request, ?string $current = null): ?string
    {
        if (! $request->hasFile('image')) {
            return $current;
        }

        $file = $request->file('image');
        $filename = Str::slug((string) $request->input('name', 'trader')).'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('images/traders'), $filename);

        return $filename;
    }

    private function renderReport(string $type, string $status, string $view, int $userId = 0, int $perPage = 25, string $search = ''): View
    {
        $filteredUser = $userId > 0 ? User::find($userId) : null;
        $scopedQuery = fn () => UserRequest::query()
            ->ofType($type)
            ->when($filteredUser, fn ($query) => $query->where('user_id', $filteredUser->id));

        $query = $scopedQuery()->with('user')->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('details', 'like', '%'.$search.'%')
                    ->orWhereHas('user', fn ($query) => $query->where('name', 'like', '%'.$search.'%'));
            });
        }

        return view($view, [
            'requests' => $query->paginate($perPage)->withQueryString(),
            'status' => $status,
            'search' => $search,
            'perPage' => $perPage,
            'filteredUser' => $filteredUser,
            'totals' => [
                'all' => (float) $scopedQuery()->sum('amount'),
                'accepted' => (float) $scopedQuery()->where('status', UserRequest::STATUS_ACCEPTED)->sum('amount'),
                'pending' => (float) $scopedQuery()->where('status', UserRequest::STATUS_PENDING)->sum('amount'),
                'rejected' => (float) $scopedQuery()->where('status', UserRequest::STATUS_REJECTED)->sum('amount'),
                'count' => $scopedQuery()->count(),
            ],
        ]);
    }

    public function plans(): View
    {
        return view('admin.plans');
    }

    public function planCreate(): View
    {
        return view('admin.plan-create');
    }

    public function pages(): View
    {
        return view('admin.pages');
    }

    public function pageCreate(): View
    {
        return view('admin.page-create');
    }

    public function requests(Request $request): View
    {
        return $this->renderRequests(
            (string) $request->query('type', ''),
            (string) $request->query('status', ''),
            $request->integer('user_id'),
        );
    }

    public function tickets(Request $request): View
    {
        return $this->renderRequests(UserRequest::TYPE_TICKET, '', $request->integer('user_id'));
    }

    public function withdrawPending(Request $request): View
    {
        return $this->renderRequests(UserRequest::TYPE_WITHDRAWAL, UserRequest::STATUS_PENDING, $request->integer('user_id'));
    }

    public function updateRequestAmount(Request $request, UserRequest $userRequest): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        if ($userRequest->status !== UserRequest::STATUS_PENDING) {
            return back()->withErrors(['amount' => 'Only pending requests can be edited.']);
        }

        $amount = round((float) $validated['amount'], 2);
        $meta = is_array($userRequest->meta) ? $userRequest->meta : [];

        if ($userRequest->type === UserRequest::TYPE_WITHDRAWAL) {
            $fee = User::withdrawalFee($amount);
            $meta['withdrawal_amount'] = $amount;
            $meta['withdrawal_fee'] = $fee;
            $meta['withdrawal_total'] = round($amount + $fee, 2);
        }

        $userRequest->update([
            'amount' => $amount,
            'meta' => $meta ?: null,
        ]);

        return back()->with('status', 'Request amount updated.');
    }

    public function destroyRequest(UserRequest $userRequest): RedirectResponse
    {
        if ($userRequest->type === UserRequest::TYPE_WITHDRAWAL && $userRequest->status === UserRequest::STATUS_PENDING && $userRequest->user_id !== null && $userRequest->amount !== null) {
            $userRequest->user()->decrement('pending_withdraw', (float) $userRequest->amount);
        }

        if ($userRequest->type === UserRequest::TYPE_INVESTMENT && $userRequest->status === UserRequest::STATUS_PENDING && $userRequest->user_id !== null && $userRequest->amount !== null) {
            $userRequest->user()->decrement('pending_investment', (float) $userRequest->amount);
        }

        if ($userRequest->type === UserRequest::TYPE_COPY_TRADER && $userRequest->status === UserRequest::STATUS_PENDING && $userRequest->user_id !== null && $userRequest->amount !== null) {
            $userRequest->user()->decrement('pending_copy', (float) $userRequest->amount);
        }

        $userRequest->delete();

        return back()->with('status', 'Request deleted.');
    }

    public function updateRequestStatus(Request $request, UserRequest $userRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $action = (string) $request->route('action');

        if (! in_array($action, ['accept', 'reject'], true)) {
            abort(404);
        }

        $canReopenRejectedKyc = $userRequest->type === UserRequest::TYPE_KYC
            && $userRequest->status === UserRequest::STATUS_REJECTED;

        if ($userRequest->status !== UserRequest::STATUS_PENDING && ! $canReopenRejectedKyc) {
            return back()->with('status', 'This request has already been reviewed.');
        }

        $status = $action === 'accept'
            ? UserRequest::STATUS_ACCEPTED
            : UserRequest::STATUS_REJECTED;

        $result = DB::transaction(function () use ($validated, $status, $userRequest, $request): ?RedirectResponse {
            $lockedRequest = UserRequest::query()->whereKey($userRequest->id)->lockForUpdate()->firstOrFail();

            if ($lockedRequest->user_id !== null) {
                $account = User::query()->whereKey($lockedRequest->user_id)->lockForUpdate()->firstOrFail();
                $amount = (float) ($lockedRequest->amount ?? 0);
                $failure = $this->applyRequestDecision($lockedRequest, $account, $status, $amount);

                if ($failure !== null) {
                    return $failure;
                }
            }

            $lockedRequest->update([
                'status' => $status,
                'admin_note' => $validated['admin_note'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return null;
        });

        if ($result !== null) {
            return $result;
        }

        $verb = $status === UserRequest::STATUS_ACCEPTED ? 'Accepted' : 'Rejected';

        return back()->with('status', $verb.' '.$userRequest->typeLabel().' request for '.($userRequest->user?->name ?? 'guest').'.');
    }

    public function replyTicket(Request $request, UserRequest $userRequest): RedirectResponse
    {
        $validated = $request->validate([
            'reply' => ['required', 'string', 'max:2000'],
        ]);

        if ($userRequest->type !== UserRequest::TYPE_TICKET) {
            abort(404);
        }

        if ($userRequest->status === UserRequest::STATUS_REJECTED) {
            return back()->withErrors(['reply' => 'This ticket is closed.']);
        }

        $messages = $userRequest->ticketMessages();
        $messages[] = [
            'from' => 'admin',
            'message' => $validated['reply'],
            'at' => now()->toIso8601String(),
        ];
        $meta = is_array($userRequest->meta) ? $userRequest->meta : [];
        $meta['ticket_messages'] = $messages;

        $userRequest->update([
            'status' => UserRequest::STATUS_ACCEPTED,
            'admin_note' => $validated['reply'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'meta' => $meta,
        ]);

        return back()->with('status', 'Ticket reply sent to '.($userRequest->user?->name ?? 'the user').'.');
    }

    private function renderRequests(string $type, string $status, int $userId = 0): View
    {
        $filteredUser = $userId > 0 ? User::find($userId) : null;
        $query = UserRequest::query()
            ->with(['user', 'reviewer'])
            ->latest()
            ->when($filteredUser, fn ($query) => $query->where('user_id', $filteredUser->id));

        if ($type !== '') {
            $query->ofType($type);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($type === UserRequest::TYPE_DEPOSIT) {
            return view('admin.deposit-logs', [
                'requests' => $query->get(),
                'type' => $type,
                'status' => $status,
                'filteredUser' => $filteredUser,
            ]);
        }

        return view('admin.requests', [
            'requests' => $query->get(),
            'type' => $type,
            'status' => $status,
            'filteredUser' => $filteredUser,
        ]);
    }

    private function applyRequestDecision(UserRequest $userRequest, User $account, string $status, float $amount): ?RedirectResponse
    {
        if ($userRequest->type === UserRequest::TYPE_KYC) {
            $account->update([
                'kyc_status' => $status === UserRequest::STATUS_ACCEPTED ? 'approved' : 'rejected',
                'kyc_approved_at' => $status === UserRequest::STATUS_ACCEPTED ? now() : null,
            ]);

            return null;
        }

        if ($status === UserRequest::STATUS_REJECTED) {
            if ($userRequest->type === UserRequest::TYPE_WITHDRAWAL && $amount > 0) {
                $account->decrement('pending_withdraw', $amount);
            }

            if ($userRequest->type === UserRequest::TYPE_INVESTMENT && $amount > 0) {
                $account->decrement('pending_investment', $amount);
            }

            if ($userRequest->type === UserRequest::TYPE_COPY_TRADER && $amount > 0) {
                $account->decrement('pending_copy', $amount);
            }

            return null;
        }

        $requiredBalance = $userRequest->type === UserRequest::TYPE_WITHDRAWAL
            ? $userRequest->withdrawalTotal()
            : $amount;

        if (in_array($userRequest->type, [UserRequest::TYPE_WITHDRAWAL, UserRequest::TYPE_INVESTMENT, UserRequest::TYPE_COPY_TRADER], true) && $requiredBalance > (float) $account->main_balance) {
            return back()->withErrors(['amount' => 'The user balance is too low to accept this request.']);
        }

        match ($userRequest->type) {
            UserRequest::TYPE_DEPOSIT => $account->increment('main_balance', $amount),
            UserRequest::TYPE_WITHDRAWAL => $this->acceptWithdrawal($account, $amount, $userRequest->withdrawalFee()),
            UserRequest::TYPE_INVESTMENT => $this->acceptInvestment($account, $amount, (string) $userRequest->title),
            UserRequest::TYPE_COPY_TRADER => $this->acceptCopyTrader($account, $amount),
            default => null,
        };

        return null;
    }

    private function acceptWithdrawal(User $account, float $amount, float $fee): void
    {
        $account->decrement('main_balance', round($amount + $fee, 2));
        $account->decrement('pending_withdraw', $amount);
        $account->increment('total_withdrawals', $amount);
    }

    private function acceptInvestment(User $account, float $amount, string $plan): void
    {
        $account->decrement('main_balance', $amount);
        $account->decrement('pending_investment', $amount);
        $account->increment('total_investment', $amount);
        $account->increment('current_investment', $amount);
        $account->update(['current_plan' => $plan]);
    }

    private function acceptCopyTrader(User $account, float $amount): void
    {
        $account->decrement('main_balance', $amount);
        $account->decrement('pending_copy', $amount);
        $account->increment('total_copy', $amount);
        $account->increment('active_copy', $amount);
    }

    private function creditProfit(User $account, float $amount): void
    {
        $account->increment('profit_balance', $amount);
        $account->increment('main_balance', $amount);
    }

    private function debitWithdrawal(User $account, float $amount): void
    {
        $account->decrement('main_balance', $amount);
        $account->increment('total_withdrawals', $amount);
    }

    private function logActivity(string $title, ?string $details = null, ?int $userId = null): void
    {
        UserRequest::query()->create([
            'user_id' => $userId ?? Auth::id(),
            'type' => UserRequest::TYPE_ADMIN_ACTIVITY,
            'status' => UserRequest::STATUS_ACCEPTED,
            'title' => $title,
            'details' => $details,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);
    }

    public function profile(): View
    {
        return view('admin.profile');
    }

    public function languages(): View
    {
        return view('admin.languages');
    }
}
