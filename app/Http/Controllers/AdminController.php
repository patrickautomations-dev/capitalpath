<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRequest;
use App\Models\WalletAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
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

            if (! $user->is_admin && ! User::query()->where('is_admin', true)->exists()) {
                $user->forceFill(['is_admin' => true])->save();
            }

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
        $requests = UserRequest::query()->with('user')->latest()->limit(10)->get();
        $recentUsers = User::query()->where('is_admin', false)->latest()->limit(10)->get();

        $requestActivity = $requests->map(function (UserRequest $userRequest): array {
            return [
                'user' => $userRequest->user?->name ?? 'Guest',
                'activity' => $userRequest->typeLabel(),
                'amount' => $userRequest->amount === null ? '—' : '$'.number_format((float) $userRequest->amount, 2),
                'status' => $userRequest->statusLabel(),
                'date' => $userRequest->created_at?->format('M d, Y') ?? '—',
                'timestamp' => $userRequest->created_at?->timestamp ?? 0,
            ];
        });

        $registrationActivity = $recentUsers->map(function (User $user): array {
            return [
                'user' => $user->name,
                'activity' => 'New registration',
                'amount' => '—',
                'status' => $user->is_suspended ? 'Suspended' : 'Joined',
                'date' => $user->created_at?->format('M d, Y') ?? '—',
                'timestamp' => $user->created_at?->timestamp ?? 0,
            ];
        });

        $recentActivity = $requestActivity->concat($registrationActivity)
            ->sortByDesc('timestamp')
            ->take(10)
            ->values()
            ->all();

        return view('admin.dashboard', [
            'totalUsers' => User::query()->where('is_admin', false)->count(),
            'pendingRequests' => UserRequest::query()->pending()->count(),
            'approvedDeposits' => (float) UserRequest::query()->where('type', UserRequest::TYPE_DEPOSIT)->where('status', UserRequest::STATUS_ACCEPTED)->sum('amount'),
            'pendingWithdrawals' => (float) UserRequest::query()->where('type', UserRequest::TYPE_WITHDRAWAL)->where('status', UserRequest::STATUS_PENDING)->sum('amount'),
            'openTickets' => UserRequest::query()->where('type', UserRequest::TYPE_TICKET)->where('status', UserRequest::STATUS_PENDING)->count(),
            'recentActivity' => $recentActivity,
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

    public function users(): View
    {
        return view('admin.users', [
            'users' => User::query()->orderBy('id')->get(),
        ]);
    }

    public function adjustBalance(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot modify your own admin account.');
        }

        $validated = $request->validate([
            'action' => ['required', Rule::in(['credit_balance', 'debit_balance', 'add_profit', 'deduct_profit'])],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000000'],
        ]);

        $action = $validated['action'];
        $amount = (float) $validated['amount'];
        $adminId = (int) $request->user()->id;

        return DB::transaction(function () use ($action, $amount, $user, $adminId): RedirectResponse {
            $account = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($action === 'debit_balance' && $amount > (float) $account->main_balance) {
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
            };

            $ledger = [
                'credit_balance' => ['type' => UserRequest::TYPE_CREDIT, 'title' => 'Balance credited', 'details' => 'Credited $'.number_format($amount, 2).' to available balance.'],
                'debit_balance' => ['type' => UserRequest::TYPE_DEDUCT, 'title' => 'Balance debited', 'details' => 'Debited $'.number_format($amount, 2).' from available balance.'],
                'add_profit' => ['type' => UserRequest::TYPE_PROFIT, 'title' => 'Profit', 'details' => 'Encountered a profit of $'.number_format($amount, 2).'.'],
                'deduct_profit' => ['type' => UserRequest::TYPE_LOSS, 'title' => 'Loss', 'details' => 'Encountered a loss of $'.number_format($amount, 2).'.'],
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
            ];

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

        return back()->with('status', ($user->is_suspended ? 'Suspended account for ' : 'Reactivated account for ').$user->name.'.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot delete your own admin account.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', 'Deleted account for '.$name.'.');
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

    public function gateways(): View
    {
        return view('admin.gateways');
    }

    public function requests(Request $request): View
    {
        return $this->renderRequests(
            (string) $request->query('type', ''),
            (string) $request->query('status', ''),
        );
    }

    public function tickets(): View
    {
        return $this->renderRequests(UserRequest::TYPE_TICKET, UserRequest::STATUS_PENDING);
    }

    public function withdrawPending(): View
    {
        return $this->renderRequests(UserRequest::TYPE_WITHDRAWAL, UserRequest::STATUS_PENDING);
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

        if ($userRequest->status !== UserRequest::STATUS_PENDING) {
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

    private function renderRequests(string $type, string $status): View
    {
        $query = UserRequest::query()->with(['user', 'reviewer'])->latest();

        if ($type !== '') {
            $query->ofType($type);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        return view('admin.requests', [
            'requests' => $query->get(),
            'type' => $type,
            'status' => $status,
        ]);
    }

    private function applyRequestDecision(UserRequest $userRequest, User $account, string $status, float $amount): ?RedirectResponse
    {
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

        if (in_array($userRequest->type, [UserRequest::TYPE_WITHDRAWAL, UserRequest::TYPE_INVESTMENT, UserRequest::TYPE_COPY_TRADER], true) && $amount > (float) $account->main_balance) {
            return back()->withErrors(['amount' => 'The user balance is too low to accept this request.']);
        }

        match ($userRequest->type) {
            UserRequest::TYPE_DEPOSIT => $account->increment('main_balance', $amount),
            UserRequest::TYPE_WITHDRAWAL => $this->acceptWithdrawal($account, $amount),
            UserRequest::TYPE_INVESTMENT => $this->acceptInvestment($account, $amount, (string) $userRequest->title),
            UserRequest::TYPE_COPY_TRADER => $this->acceptCopyTrader($account, $amount),
            default => null,
        };

        return null;
    }

    private function acceptWithdrawal(User $account, float $amount): void
    {
        $account->decrement('main_balance', $amount);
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

    public function profile(): View
    {
        return view('admin.profile');
    }

    public function languages(): View
    {
        return view('admin.languages');
    }
}
