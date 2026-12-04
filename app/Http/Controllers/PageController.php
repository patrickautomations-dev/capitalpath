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

    public function crypto(): View
    {
        return $this->market('crypto');
    }

    public function preciousMetals(): View
    {
        return $this->market('metals');
    }

    public function stockOptions(): View
    {
        return $this->market('stocks');
    }

    public function futures(): View
    {
        return $this->market('futures');
    }

    public function greenEnergy(): View
    {
        return $this->market('energy');
    }

    private function market(string $key): View
    {
        $markets = $this->markets();

        abort_if(! isset($markets[$key]), 404);

        return view('pages.market', [
            'market' => $markets[$key],
        ]);
    }

    /** @return array<string, array<string, mixed>> */
    private function markets(): array
    {
        return [
            'crypto' => [
                'name' => 'Cryptocurrency',
                'eyebrow' => 'Digital assets, actively managed',
                'hero' => 'Your gateway to cryptocurrency and beyond',
                'intro' => 'Access digital asset investment services with active management, algorithmic support and a clear view of every capital decision.',
                'image' => 'images/crypto-hero-poster.jpg',
                'secondary_image' => 'images/el-2.png',
                'sections' => [
                    [
                        'title' => 'How cryptocurrency markets work',
                        'body' => [
                            'Cryptocurrency markets run across a global network rather than being issued by a central authority. Digital assets are bought and sold through exchanges and held in wallets, with ownership recorded on a blockchain.',
                            'CapitalPath brings this market into the same workspace as the rest of your capital. Review available plans, follow market context and keep the outcome of each request connected to your dashboard.',
                        ],
                    ],
                    [
                        'title' => 'A measured route into digital assets',
                        'body' => [
                            'Digital assets can move quickly. A clear plan, a defined amount and a visible record matter more than chasing every headline.',
                            'Choose an investment plan that fits your goals, or review a copy strategy with a stop loss boundary before any capital is committed.',
                        ],
                    ],
                ],
                'highlights' => ['Plan-based exposure', 'Visible request review', 'Single capital wallet'],
            ],
            'metals' => [
                'name' => 'Precious Metals',
                'eyebrow' => 'Gold and silver exposure',
                'hero' => 'Want to invest in gold and silver?',
                'intro' => 'Precious metals can play a different role in a portfolio when investors are preparing for uncertainty and looking beyond traditional assets.',
                'image' => 'images/steps-background.jpg',
                'secondary_image' => 'images/el-2.png',
                'sections' => [
                    [
                        'title' => 'How you can invest in gold and silver',
                        'body' => [
                            'Investors can gain exposure through physical metals, exchange-traded funds or shares in mining companies. Each route carries different costs, storage considerations and tax treatment.',
                        ],
                        'bullets' => [
                            'Physical metals: bars and coins held through a third-party depository or delivered for personal storage.',
                            'Exchange-traded funds: fund shares that track metal prices without requiring physical storage.',
                            'Mining stocks and funds: exposure to companies that explore for, mine and produce gold and silver.',
                        ],
                    ],
                    [
                        'title' => 'Fit metals into a wider plan',
                        'body' => [
                            'The right allocation depends on your goals, time horizon and tolerance for price movement. Review the role of metals alongside your other investments rather than in isolation.',
                            'CapitalPath keeps funding, investment requests and outcomes together so you can see how a position fits your overall capital plan.',
                        ],
                    ],
                ],
                'highlights' => ['Physical, fund or equity exposure', 'Portfolio diversification', 'Visible capital records'],
            ],
            'stocks' => [
                'name' => 'Stock Options',
                'eyebrow' => 'Equities and options',
                'hero' => 'The better place for stock market traders',
                'intro' => 'Research, plan and act on equity opportunities with tools that keep the terms, the market and your available capital in view.',
                'image' => 'images/steps-background.jpg',
                'secondary_image' => 'images/el-2.png',
                'sections' => [
                    [
                        'title' => 'How stock options work',
                        'body' => [
                            'Options give traders the right, but not the obligation, to buy or sell an underlying stock at a set price before a set date. They can be used to express a view on direction, manage risk or define a limited opportunity.',
                            'Review the contract, expiration and potential loss before acting. CapitalPath keeps the request and the resulting capital movement visible in your workspace.',
                        ],
                    ],
                    [
                        'title' => 'Reasons to consider stocks and options',
                        'body' => [
                            'Equities offer participation in businesses and long-term market growth. Options can add defined strategies around that exposure, but they require a clear risk plan.',
                        ],
                        'bullets' => [
                            'Own a share of businesses you understand and follow.',
                            'Use market growth as part of a long-term wealth plan.',
                            'Diversify across companies, sectors and strategies.',
                            'Define the amount at risk before you commit capital.',
                        ],
                    ],
                ],
                'highlights' => ['Equity market access', 'Defined strategy terms', 'Transparent request workflow'],
            ],
            'futures' => [
                'name' => 'Futures',
                'eyebrow' => 'Contract-based market access',
                'hero' => 'Your gateway to futures trading',
                'intro' => 'Trade a view on where an asset may move without owning the underlying asset itself, with leverage and risk made explicit before you act.',
                'image' => 'images/crypto-hero-poster.jpg',
                'secondary_image' => 'images/el-2.png',
                'sections' => [
                    [
                        'title' => 'How futures trading works',
                        'body' => [
                            'A futures contract sets a price for an asset on a future date. Traders can go long if they expect the price to rise or short if they expect it to fall, potentially profiting in either direction.',
                            'Leverage allows a larger position with less capital, which amplifies both potential gains and potential losses. A defined risk boundary is essential.',
                        ],
                    ],
                    [
                        'title' => 'Keep leverage under control',
                        'body' => [
                            'Futures markets can move quickly. Review the contract size, margin requirement and maximum loss before submitting a request.',
                            'CapitalPath keeps the request details and accepted outcomes connected so every change to your capital remains traceable.',
                        ],
                    ],
                ],
                'highlights' => ['Long and short exposure', 'Leverage awareness', 'Visible capital history'],
            ],
            'energy' => [
                'name' => 'Green Energy',
                'eyebrow' => 'Renewable energy investing',
                'hero' => 'Investing in green energy',
                'intro' => 'Follow the transition to cleaner energy through a market shaped by solar, wind, water and other renewable technologies.',
                'image' => 'images/steps-background.jpg',
                'secondary_image' => 'images/el-2.png',
                'sections' => [
                    [
                        'title' => 'What is green energy?',
                        'body' => [
                            'Green energy is generated from natural resources such as sunlight, wind and water. These sources can produce power without the greenhouse gas emissions associated with many traditional energy sources.',
                            'Solar, wind, geothermal, biomass and hydroelectric technologies each work differently, but they share a focus on cleaner generation.',
                        ],
                    ],
                    [
                        'title' => 'Why investors watch the transition',
                        'body' => [
                            'Renewable capacity has attracted significant investment as costs have fallen and global generating capacity has grown.',
                            'The theme is long-term, but individual companies and projects still carry risk. Review the opportunity, the time horizon and your overall allocation before committing capital.',
                        ],
                    ],
                ],
                'highlights' => ['Long-term thematic exposure', 'Multiple renewable technologies', 'Clear capital tracking'],
            ],
        ];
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

    public function newsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        UserRequest::query()->create([
            'type' => UserRequest::TYPE_NEWSLETTER,
            'title' => 'Newsletter subscription',
            'method' => $validated['email'],
            'details' => 'Subscribed from the public website newsletter form.',
        ]);

        return back()->with('status', 'Thanks for subscribing. Market notes will arrive at '.$validated['email'].'.');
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
