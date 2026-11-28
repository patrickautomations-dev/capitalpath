<?php

namespace App\Http\Controllers;

use App\Models\User;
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

        if (Auth::attempt($credentials, $request->boolean('remember')) && Auth::user()->is_admin) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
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
            'wallets' => WalletAddress::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function updateWallets(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'wallets' => ['required', 'array'],
            'wallets.*.id' => ['required', 'integer', 'exists:wallet_addresses,id'],
            'wallets.*.network' => ['required', 'string', 'max:100'],
            'wallets.*.address' => ['required', 'string', 'max:255'],
        ]);

        foreach ($validated['wallets'] as $wallet) {
            WalletAddress::query()->whereKey($wallet['id'])->update([
                'network' => $wallet['network'],
                'address' => $wallet['address'],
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

        return DB::transaction(function () use ($action, $amount, $user): RedirectResponse {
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
                'add_profit' => $account->increment('profit_balance', $amount),
                'deduct_profit' => $account->decrement('profit_balance', $amount),
            };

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

    public function tickets(): View
    {
        return view('admin.tickets');
    }

    public function withdrawPending(): View
    {
        return view('admin.withdraw-pending');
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
