<?php

namespace App\Http\Controllers;

use App\Models\WalletAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function comingSoon(): View
    {
        return view('pages.coming-soon');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function blogs(): View
    {
        return view('pages.blogs');
    }

    public function investmentPlan(): View
    {
        return view('pages.investment-plan', [
            'plans' => $this->investmentPlans(),
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function investmentPlans(): array
    {
        return [
            ['key' => 'beginner', 'name' => 'BEGINNER PLAN', 'minimum' => 1000, 'minimum_label' => '$1,000.00', 'maximum_label' => '$2,000.00', 'duration' => '7 Days', 'roi' => 'Every Day', 'capital_back' => 'YES'],
            ['key' => 'platinum', 'name' => 'PLATINUM PLAN', 'minimum' => 3000, 'minimum_label' => '$3,000.00', 'maximum_label' => '$5,500.00', 'duration' => '18 Days', 'roi' => 'Every Day', 'capital_back' => 'NO'],
            ['key' => 'premium', 'name' => 'PREMIUM PLAN', 'badge' => 'TOP PERFOMER', 'minimum' => 30000, 'minimum_label' => '$30,000.00', 'maximum_label' => '$300,000.00', 'duration' => '1 Days', 'roi' => 'Every 7 Days', 'capital_back' => 'YES'],
            ['key' => 'standard-14x', 'name' => 'STANDARD PLAN 14X LEVERAGE', 'minimum' => 10000, 'minimum_label' => '$10,000.00', 'maximum_label' => '$29,999.00', 'duration' => '1 Days', 'roi' => 'Every 2 Weeks', 'capital_back' => 'YES'],
            ['key' => 'starter-12x', 'name' => 'STARTER PLAN 12X LEVERAGE', 'badge' => 'RECOMMENDED', 'minimum' => 5000, 'minimum_label' => '$5,000.00', 'maximum_label' => '$9,999.00', 'duration' => '1 Days', 'roi' => 'Every 7 Days', 'capital_back' => 'YES'],
        ];
    }

    public function home(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function dashboard(): View
    {
        return view('user.dashboard', [
            'wallets' => WalletAddress::active()->get(),
        ]);
    }

    public function deposit(): View
    {
        return view('user.deposit', [
            'wallets' => WalletAddress::active()->get(),
        ]);
    }

    public function withdraw(): View
    {
        return view('user.withdraw');
    }

    public function ticket(): View
    {
        return view('user.ticket');
    }

    public function kyc(): View
    {
        return view('user.kyc');
    }

    public function notification(): View
    {
        return view('user.notification');
    }

    public function logs(): View
    {
        return view('user.logs');
    }

    public function history(): View
    {
        return view('user.history');
    }

    public function twoFactor(): View
    {
        return view('user.two-factor');
    }

    public function resetPassword(): View
    {
        return view('user.reset-password');
    }

    public function storeDeposit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'method' => ['required', 'string', Rule::exists('wallet_addresses', 'code')],
            'proof' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $request->file('proof')->store('deposit-proofs', 'public');
        $wallet = WalletAddress::query()->where('code', $validated['method'])->firstOrFail();

        return back()->with('status', 'Deposit proof uploaded via '.$wallet->network.'. Awaiting blockchain confirmation.');
    }

    public function storeInvestment(Request $request): RedirectResponse
    {
        $plans = $this->investmentPlans();
        $validated = $request->validate([
            'plan' => ['required', Rule::in(array_column($plans, 'key'))],
            'funding' => ['required', Rule::in(['deposit', 'balance'])],
        ]);

        $plan = collect($plans)->firstWhere('key', $validated['plan']);

        if ($validated['funding'] === 'deposit') {
            return redirect()->route('deposit', ['plan' => $plan['key']])
                ->with('status', 'Deposit at least '.$plan['minimum_label'].' to start '.$plan['name'].'.');
        }

        $user = Auth::user();

        if ((float) $user->main_balance < $plan['minimum']) {
            return back()->withErrors(['balance' => 'Your balance is too low for '.$plan['name'].'.']);
        }

        $user->decrement('main_balance', $plan['minimum']);
        $user->increment('total_investment', $plan['minimum']);
        $user->increment('current_investment', $plan['minimum']);
        $user->update(['current_plan' => $plan['name']]);

        return back()->with('status', 'Investment in '.$plan['name'].' using balance submitted.');
    }

    public function storeWithdraw(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'method' => ['required', Rule::in(['ethereum', 'usdt', 'bitcoin'])],
            'wallet_address' => ['required', 'string', 'max:255'],
            'transfer_code' => ['required', 'string', 'max:255'],
        ]);

        return back()->with('status', 'Withdrawal request of '.$validated['amount'].' submitted.');
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        return back()->with('status', 'Ticket created: '.$validated['subject']);
    }

    public function storeKyc(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'document_type' => ['required', 'string', 'max:50'],
            'document_number' => ['required', 'string', 'max:50'],
        ]);

        return back()->with('status', 'Verification submitted for '.$validated['full_name'].'.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('status', 'Password updated successfully.');
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        return back()->with('status', 'Thanks '.$validated['name'].', your message has been sent.');
    }
}
