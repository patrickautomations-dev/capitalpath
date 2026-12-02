<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRequest;
use App\Models\WalletAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function landing(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function howItWorks(): View
    {
        return view('pages.how-it-works');
    }

    public function copyTrading(): View
    {
        return view('pages.copy-trading');
    }

    public function security(): View
    {
        return view('pages.security');
    }

    public function faq(): View
    {
        return view('pages.faq');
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
        return view(Auth::check() ? 'user.investment-plan' : 'pages.investment-plan', [
            'plans' => $this->investmentPlans(),
        ]);
    }

    public function traders(): View
    {
        return view('pages.traders', [
            'traders' => $this->copyTraders(),
            'search' => '',
        ]);
    }

    public function traderSearch(Request $request): View
    {
        $validated = $request->validate([
            'trader_name' => ['required', 'string', 'max:100'],
        ]);

        $term = strtolower($validated['trader_name']);
        $traders = array_values(array_filter(
            $this->copyTraders(),
            fn (array $trader): bool => str_contains(strtolower($trader['name']), $term),
        ));

        return view('pages.traders', [
            'traders' => $traders,
            'search' => $validated['trader_name'],
        ]);
    }

    public function traderOverview(int $trader): View
    {
        $selected = collect($this->copyTraders())->firstWhere('id', $trader);

        abort_if($selected === null, 404);

        return view('pages.trader-overview', [
            'trader' => $selected,
        ]);
    }

    public function copyTrader(Request $request): RedirectResponse
    {
        $amount = (float) $request->input('amount', 0);
        $isElite = abs($amount - 3000.0) < 0.001;

        $validated = $request->validate([
            'trader_id' => ['required', Rule::in(array_map('strval', array_column($this->copyTraders(), 'id')))],
            'amount' => ['required', 'numeric', 'min:1000', 'max:3000'],
            'stop_loss' => ['required', 'numeric', 'min:1000', 'lte:amount'],
            'signal_mode' => $isElite ? ['required', Rule::in(['instant', 'priority', 'scheduled'])] : ['nullable'],
            'agreement' => ['accepted'],
        ]);

        $copyAmount = (float) $validated['amount'];
        $stopLoss = (float) $validated['stop_loss'];
        $user = User::query()->findOrFail(Auth::id());

        if ((float) $user->main_balance < $copyAmount) {
            return back()->withErrors(['balance' => 'Your balance is too low to fund this copy amount.'])->withInput();
        }

        $trader = collect($this->copyTraders())->firstWhere('id', (int) $validated['trader_id']);
        $tier = $isElite ? 'Elite + Premium Signals' : ($copyAmount >= 2000 ? 'Pro' : 'Starter');
        $signalModes = [
            'instant' => 'Instant signals',
            'priority' => 'Priority signals',
            'scheduled' => 'Scheduled signals',
        ];

        $details = 'Tier: '.$tier."\n"
            .'Copy amount: $'.number_format($copyAmount, 2)."\n"
            .'Maximum loss / stop loss: $'.number_format($stopLoss, 2)."\n"
            .'Risk coverage: '.round(($stopLoss / $copyAmount) * 100).'% of copied capital';

        if ($isElite) {
            $details .= "\nPremium signal mode: ".$signalModes[$validated['signal_mode']];
            $details .= "\nElite signal pack: mandatory premium trade signals included";
        }

        $user->increment('pending_copy', $copyAmount);
        $this->createUserRequest(UserRequest::TYPE_COPY_TRADER, [
            'title' => 'Copy '.$trader['name'].' · '.$tier,
            'amount' => $copyAmount,
            'method' => $isElite ? 'Copy Trader · Elite Signals' : 'Copy Trader',
            'details' => $details,
        ]);

        $status = $isElite
            ? 'Elite copy request for '.$trader['name'].' submitted. Premium trade signals are included and awaiting admin review.'
            : 'Copy request for '.$trader['name'].' submitted for admin review.';

        return back()->with('status', $status);
    }

    public function home(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function dashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('user.dashboard', [
            'wallets' => WalletAddress::active()->get(),
            'performance' => $this->performanceData($user),
        ]);
    }

    /** @return array{points: array<int, array{label: string, date: string, amount: float, cumulative: float, result: string}>, outcomes: int} */
    private function performanceData(User $user): array
    {
        $events = UserRequest::query()
            ->where('user_id', $user->id)
            ->whereIn('type', [UserRequest::TYPE_PROFIT, UserRequest::TYPE_LOSS])
            ->where('status', UserRequest::STATUS_ACCEPTED)
            ->orderBy('created_at')
            ->get(['type', 'amount', 'created_at']);

        $cumulative = 0.0;

        $points = $events
            ->map(function (UserRequest $event) use (&$cumulative): array {
                $amount = $event->type === UserRequest::TYPE_PROFIT
                    ? (float) $event->amount
                    : -(float) $event->amount;

                $cumulative += $amount;

                return [
                    'label' => $event->created_at?->format('M d') ?? '',
                    'date' => $event->created_at?->format('M d, Y') ?? '',
                    'amount' => round($amount, 2),
                    'cumulative' => round($cumulative, 2),
                    'result' => $event->type === UserRequest::TYPE_PROFIT ? 'Profit' : 'Loss',
                ];
            })
            ->all();

        return [
            'points' => $points,
            'outcomes' => count($points),
        ];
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
        return view('user.history', [
            'requests' => Auth::user()->requests()->latest()->get(),
        ]);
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

        $proofPath = $request->file('proof')->store('deposit-proofs', 'public');
        $wallet = WalletAddress::query()->where('code', $validated['method'])->firstOrFail();
        $this->createUserRequest(UserRequest::TYPE_DEPOSIT, [
            'title' => 'Deposit via '.$wallet->network,
            'amount' => $validated['amount'],
            'method' => $wallet->network,
            'details' => 'Wallet code: '.$wallet->code,
            'proof_path' => $proofPath,
        ]);

        return back()->with('status', 'Deposit proof uploaded via '.$wallet->network.'. Awaiting admin approval.');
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

        $user->increment('pending_investment', $plan['minimum']);
        $this->createUserRequest(UserRequest::TYPE_INVESTMENT, [
            'title' => $plan['name'],
            'amount' => $plan['minimum'],
            'method' => 'Account balance',
            'details' => 'Investment plan: '.$plan['name'].'. Duration: '.$plan['duration'].'.',
        ]);

        return back()->with('status', 'Investment in '.$plan['name'].' using balance submitted for admin review.');
    }

    public function storeWithdraw(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'method' => ['required', Rule::in(['ethereum', 'usdt', 'bitcoin'])],
            'wallet_address' => ['required', 'string', 'max:255'],
            'transfer_code' => ['required', 'string', 'max:255'],
        ]);

        $methods = [
            'ethereum' => 'Ethereum Withdrawal',
            'usdt' => 'USDT (TRC20)',
            'bitcoin' => 'Bitcoin Withdrawal',
        ];
        $method = $methods[$validated['method']];

        Auth::user()->increment('pending_withdraw', $validated['amount']);
        $this->createUserRequest(UserRequest::TYPE_WITHDRAWAL, [
            'title' => 'Withdrawal via '.$method,
            'amount' => $validated['amount'],
            'method' => $method,
            'details' => 'Receiving wallet: '.$validated['wallet_address']."\nTransfer code: ".$validated['transfer_code'],
        ]);

        return back()->with('status', 'Withdrawal request of '.$validated['amount'].' submitted for admin review.');
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $this->createUserRequest(UserRequest::TYPE_TICKET, [
            'title' => $validated['subject'],
            'details' => $validated['message'],
            'method' => 'Support',
        ]);

        return back()->with('status', 'Ticket created: '.$validated['subject'].'. Awaiting admin review.');
    }

    public function storeKyc(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'document_type' => ['required', 'string', 'max:50'],
            'document_number' => ['required', 'string', 'max:50'],
        ]);

        $this->createUserRequest(UserRequest::TYPE_KYC, [
            'title' => 'Verification for '.$validated['full_name'],
            'method' => $validated['document_type'],
            'details' => 'Document number: '.$validated['document_number'],
        ]);

        return back()->with('status', 'Verification submitted for '.$validated['full_name'].'. Awaiting admin review.');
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

        UserRequest::query()->create([
            'type' => UserRequest::TYPE_CONTACT,
            'title' => 'Contact from '.$validated['name'],
            'method' => $validated['email'],
            'details' => $validated['message'],
        ]);

        return back()->with('status', 'Thanks '.$validated['name'].', your message is awaiting admin review.');
    }

    private function createUserRequest(string $type, array $attributes = []): UserRequest
    {
        $user = User::query()->findOrFail(Auth::id());

        return $user->requests()->create(array_merge(['type' => $type], $attributes));
    }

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

    private function copyTraders(): array
    {
        return [
            ['id' => 1, 'name' => 'Ben Crypto', 'image' => 'ben-crypto.jpeg', 'return_rate' => '97%', 'followers' => '47,487', 'copiers' => '17,487', 'accuracy' => '97.65%'],
            ['id' => 2, 'name' => 'Bitbull', 'image' => 'bitbull.jpeg', 'return_rate' => '91%', 'followers' => '46,843', 'copiers' => '15,840', 'accuracy' => '97%'],
            ['id' => 5, 'name' => 'Crypto Crush', 'image' => 'crypto-crush.jpeg', 'return_rate' => '96.90%', 'followers' => '54,043', 'copiers' => '19,316', 'accuracy' => '97%'],
            ['id' => 6, 'name' => 'Crypto Hulk', 'image' => 'crypto-hulk.jpg', 'return_rate' => '95.79%', 'followers' => '64,071', 'copiers' => '27,122', 'accuracy' => '96%'],
            ['id' => 7, 'name' => 'Crypto Jack', 'image' => 'crypto-jack.jpeg', 'return_rate' => '98.95%', 'followers' => '78,653', 'copiers' => '57,983', 'accuracy' => '98%'],
            ['id' => 8, 'name' => 'Crypto Kid', 'image' => 'crypto-kid.jpeg', 'return_rate' => '94%', 'followers' => '56,265', 'copiers' => '22,714', 'accuracy' => '99%'],
            ['id' => 9, 'name' => 'Cryptoes', 'image' => 'cryptoes.jpeg', 'return_rate' => '90.09%', 'followers' => '54,616', 'copiers' => '18,320', 'accuracy' => '91%'],
            ['id' => 10, 'name' => 'Cryptosage26_AI', 'image' => 'cryptosage26-ai.jpeg', 'return_rate' => '96%', 'followers' => '50,099', 'copiers' => '19,122', 'accuracy' => '98%'],
            ['id' => 11, 'name' => 'Crypto Daily Trade Signals', 'image' => 'crypto-daily-trade-signals.jpeg', 'return_rate' => '98%', 'followers' => '39,060', 'copiers' => '11,348', 'accuracy' => '98%'],
            ['id' => 12, 'name' => 'Giovanni Santostasi', 'image' => 'giovanni-santostasi.jpeg', 'return_rate' => '99.67%', 'followers' => '53,083', 'copiers' => '11,713', 'accuracy' => '96%'],
        ];
    }
}
