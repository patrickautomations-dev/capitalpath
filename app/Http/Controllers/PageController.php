<?php

namespace App\Http\Controllers;

use App\Models\CopyTrader;
use App\Models\User;
use App\Models\UserRequest;
use App\Models\WalletAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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
                            'Choose an investment plan that fits your goals, or review a copy strategy and its recent performance before any capital is committed.',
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
        $validated = $request->validate([
            'trader_id' => ['required', Rule::in(array_map('strval', array_column($this->copyTraders(), 'id')))],
            'amount' => ['required', 'numeric', 'min:1000', 'max:3000'],
            'agreement' => ['accepted'],
        ]);

        $copyAmount = (float) $validated['amount'];
        $user = User::query()->findOrFail(Auth::id());

        if ((float) $user->main_balance < $copyAmount) {
            return back()->withErrors(['balance' => 'Your balance is too low to fund this copy amount.'])->withInput();
        }

        $trader = collect($this->copyTraders())->firstWhere('id', (int) $validated['trader_id']);
        $details = 'Copy amount: $'.number_format($copyAmount, 2);

        $user->increment('pending_copy', $copyAmount);
        $this->createUserRequest(UserRequest::TYPE_COPY_TRADER, [
            'title' => 'Copy '.$trader['name'],
            'amount' => $copyAmount,
            'method' => 'Copy Trader',
            'details' => $details,
            'meta' => [
                'copy_trader' => [
                    'id' => $trader['id'],
                    'name' => $trader['name'],
                    'handle' => $trader['handle'] ?? null,
                    'trading_style' => $trader['trading_style'] ?? null,
                    'markets' => $trader['markets'] ?? null,
                ],
            ],
        ]);

        return back()->with('status', 'Your copy trading request for '.$trader['name'].' has been received and is pending review.');
    }

    public function home(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function dashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $copiedTrader = $user->requests()
            ->ofType(UserRequest::TYPE_COPY_TRADER)
            ->where('status', UserRequest::STATUS_ACCEPTED)
            ->latest()
            ->first();

        return view('user.dashboard', [
            'wallets' => WalletAddress::active()->get(),
            'performance' => $this->performanceData($user),
            'copyTraders' => array_slice($this->copyTraders(), 0, 3),
            'currentPlan' => $user->current_plan,
            'copiedTraderName' => data_get($copiedTrader?->meta, 'copy_trader.name'),
            'tickets' => $user->requests()
                ->ofType(UserRequest::TYPE_TICKET)
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    public function cryptoPrices(): JsonResponse
    {
        $prices = Cache::remember('dashboard.crypto.prices', now()->addMinute(), function (): array {
            try {
                $response = Http::acceptJson()
                    ->timeout(8)
                    ->get('https://api.coingecko.com/api/v3/simple/price', [
                        'ids' => 'bitcoin,ethereum,solana,ripple,cardano,dogecoin',
                        'vs_currencies' => 'usd',
                        'include_24hr_change' => 'true',
                    ]);
            } catch (ConnectionException) {
                return [];
            }

            if ($response->failed()) {
                return [];
            }

            $data = $response->json();

            return is_array($data) ? $data : [];
        });

        return response()->json([
            'prices' => $prices,
            'updated_at' => now()->toIso8601String(),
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

    public function deposit(Request $request): View
    {
        $user = User::query()->findOrFail(Auth::id());
        $selectedPlan = collect($this->investmentPlans())->firstWhere('key', $request->query('plan'));

        return view('user.deposit', [
            'wallets' => WalletAddress::activeForDeposit(),
            'selectedPlan' => $selectedPlan,
            'totalDeposit' => (float) $user->requests()
                ->where('type', UserRequest::TYPE_DEPOSIT)
                ->where('status', UserRequest::STATUS_ACCEPTED)
                ->sum('amount'),
        ]);
    }

    public function depositPayment(Request $request): View|RedirectResponse
    {
        $plans = $this->investmentPlans();
        $selectedPlan = collect($plans)->firstWhere('key', $request->query('plan'));
        $minimum = $selectedPlan !== null ? (float) $selectedPlan['minimum'] : 0.01;

        $validator = validator($request->query(), [
            'amount' => ['required', 'numeric', 'min:'.$minimum],
            'method' => ['required', 'string'],
        ]);

        $validator->after(function ($validator): void {
            if ($validator->errors()->has('method')) {
                return;
            }

            $method = $validator->getData()['method'] ?? null;

            if (is_string($method) && WalletAddress::resolveForDeposit($method) === null) {
                $validator->errors()->add('method', 'The selected payment method is invalid.');
            }
        });

        if ($validator->fails()) {
            return redirect()->route('deposit', array_filter(['plan' => $request->query('plan')]))->withErrors($validator)->withInput($request->query());
        }

        $validated = $validator->validated();
        $wallet = WalletAddress::resolveForDeposit((string) $validated['method']);

        if ($wallet === null) {
            return redirect()->route('deposit', array_filter(['plan' => $request->query('plan')]))->withErrors(['method' => 'The selected payment method is invalid.'])->withInput($request->query());
        }
        $amount = (float) $validated['amount'];
        $formattedAmount = number_format($amount, 2, '.', ',');

        if (str_ends_with($formattedAmount, '.00')) {
            $formattedAmount = substr($formattedAmount, 0, -3);
        }

        $networkType = preg_match('/\(([^)]+)\)/', $wallet->network, $matches)
            ? $matches[1]
            : trim(str_ireplace($wallet->currency, '', $wallet->network));
        $networkType = $networkType !== '' ? ucfirst(strtolower($networkType)) : $wallet->currency;

        return view('user.deposit-payment', [
            'wallet' => $wallet,
            'amount' => $amount,
            'amountLabel' => '$'.$formattedAmount,
            'networkType' => $networkType,
            'selectedPlan' => $selectedPlan,
            'paymentDate' => now()->format('D, j M Y'),
        ]);
    }

    public function withdraw(): View
    {
        $user = Auth::user();

        return view('user.withdraw', [
            'availableBalance' => (float) ($user?->main_balance ?? 0),
            'maxWithdrawal' => $user?->maxWithdrawalAmount() ?? 0,
            'withdrawalFeeRate' => User::WITHDRAWAL_FEE_RATE,
        ]);
    }

    public function ticket(): View
    {
        return view('user.ticket', [
            'tickets' => Auth::user()->requests()
                ->ofType(UserRequest::TYPE_TICKET)
                ->latest()
                ->get(),
        ]);
    }

    public function kyc(): View
    {
        $user = Auth::user();

        return view('user.kyc', [
            'user' => $user,
            'latestKyc' => $user->requests()
                ->ofType(UserRequest::TYPE_KYC)
                ->latest()
                ->orderByDesc('id')
                ->first(),
        ]);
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

    public function settings(): View
    {
        return view('user.settings', [
            'user' => Auth::user(),
        ]);
    }

    public function resetPassword(): RedirectResponse
    {
        return redirect()->route('user.settings');
    }

    public function storeDeposit(Request $request): RedirectResponse
    {
        $plans = $this->investmentPlans();
        $selectedPlan = collect($plans)->firstWhere('key', $request->input('plan'));
        $minimum = $selectedPlan !== null ? (float) $selectedPlan['minimum'] : 0.01;

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:'.$minimum],
            'method' => ['required', 'string'],
            'plan' => ['nullable', 'string', Rule::in(array_column($plans, 'key'))],
            'proof' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $wallet = WalletAddress::resolveForDeposit((string) $validated['method']);

        if ($wallet === null) {
            return back()->withErrors(['method' => 'The selected payment method is invalid.'])->withInput();
        }

        $details = 'Wallet code: '.$wallet->code;

        if ($selectedPlan !== null) {
            $details .= '. Investment plan: '.$selectedPlan['name'];
        }

        $proofPath = $request->file('proof')->store('deposit-proofs', 'public');
        $this->createUserRequest(UserRequest::TYPE_DEPOSIT, [
            'title' => 'Deposit via '.$wallet->network,
            'amount' => $validated['amount'],
            'method' => $wallet->network,
            'details' => $details,
            'proof_path' => $proofPath,
        ]);

        return redirect()->route('deposit')->with('status', 'Your deposit via '.$wallet->network.' has been submitted and is pending verification.');
    }

    public function storeInvestment(Request $request): RedirectResponse
    {
        $plans = $this->investmentPlans();
        $validated = $request->validate([
            'plan' => ['required', Rule::in(array_column($plans, 'key'))],
            'funding' => ['required', Rule::in(['deposit', 'balance'])],
            'amount' => ['required_if:funding,balance', 'numeric', 'min:0.01'],
        ]);

        $plan = collect($plans)->firstWhere('key', $validated['plan']);

        if ($validated['funding'] === 'deposit') {
            return redirect()->route('deposit', ['plan' => $plan['key']])
                ->with('status', 'Deposit at least '.$plan['minimum_label'].' to start '.$plan['name'].'.');
        }

        $amount = round((float) $validated['amount'], 2);
        $user = Auth::user();

        if ($amount < $plan['minimum']) {
            return back()->withErrors(['amount' => 'The minimum investment for '.$plan['name'].' is '.$plan['minimum_label'].'.'])->withInput();
        }

        if ($amount > $plan['maximum']) {
            return back()->withErrors(['amount' => 'The maximum investment for '.$plan['name'].' is '.$plan['maximum_label'].'.'])->withInput();
        }

        if ($amount > (float) $user->main_balance) {
            return back()->withErrors(['amount' => 'Your balance is too low for this investment amount.'])->withInput();
        }

        $user->increment('pending_investment', $amount);
        $this->createUserRequest(UserRequest::TYPE_INVESTMENT, [
            'title' => $plan['name'],
            'amount' => $amount,
            'method' => 'Account balance',
            'details' => 'Investment plan: '.$plan['name'].'. Duration: '.$plan['duration'].'.',
        ]);

        return back()->with('status', 'Your investment in '.$plan['name'].' has been received and is pending review.');
    }

    public function storeWithdraw(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'method' => ['required', Rule::in(['ethereum', 'usdt', 'bitcoin'])],
            'wallet_address' => ['required', 'string', 'max:255'],
            'transfer_code' => ['required', 'string', 'max:255'],
            'fee_proof' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $methods = [
            'ethereum' => 'Ethereum Withdrawal',
            'usdt' => 'USDT (TRC20)',
            'bitcoin' => 'Bitcoin Withdrawal',
        ];
        $method = $methods[$validated['method']];
        $user = $request->user();
        $amount = (float) $validated['amount'];
        $fee = User::withdrawalFee($amount);
        $totalDebit = User::withdrawalTotal($amount);

        $balance = (float) $user->main_balance;

        if ($totalDebit > $balance) {
            $depositNeeded = round($totalDebit - $balance, 2);

            return back()->withErrors(['amount' => 'Deposit at least $'.number_format($depositNeeded, 2).' to cover this withdrawal and the 5% withdrawal fee.'])->withInput();
        }

        $feeProofPath = $request->file('fee_proof')->store('withdrawal-fee-proofs', 'public');

        $user->increment('pending_withdraw', $amount);
        $this->createUserRequest(UserRequest::TYPE_WITHDRAWAL, [
            'title' => 'Withdrawal via '.$method,
            'amount' => $amount,
            'method' => $method,
            'details' => 'Receiving wallet: '.$validated['wallet_address']."\nTransfer code: ".$validated['transfer_code']."\nWithdrawal fee (5%): $".number_format($fee, 2)."\nTotal debit: $".number_format($totalDebit, 2),
            'proof_path' => $feeProofPath,
            'meta' => [
                'withdrawal_amount' => $amount,
                'withdrawal_fee' => $fee,
                'withdrawal_total' => $totalDebit,
                'fee_proof_path' => $feeProofPath,
            ],
        ]);

        return back()->with('status', 'Your withdrawal request of $'.number_format($amount, 2).' with a $'.number_format($fee, 2).' fee has been submitted and is pending review.');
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
            'meta' => [
                'ticket_messages' => [[
                    'from' => 'user',
                    'message' => $validated['message'],
                    'at' => now()->toIso8601String(),
                ]],
            ],
        ]);

        return back()->with('status', 'Your support ticket "'.$validated['subject'].'" has been created and is pending review.');
    }

    public function storeKyc(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'legal_name' => ['required', 'string', 'max:150'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'nationality' => ['required', 'string', 'max:100'],
            'occupation' => ['required', 'string', 'max:100'],
            'source_of_funds' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'document_type' => ['required', 'string', 'max:50'],
            'document_number' => ['required', 'string', 'max:100'],
            'document_expiry' => ['nullable', 'date', 'after:today'],
            'document_front' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'document_back' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'selfie' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $user = $request->user();
        $documentFrontPath = $request->file('document_front')->store('kyc-documents', 'public');
        $documentBackPath = $request->hasFile('document_back')
            ? $request->file('document_back')->store('kyc-documents', 'public')
            : $user->kyc_document_back_path;
        $selfiePath = $request->hasFile('selfie')
            ? $request->file('selfie')->store('kyc-documents', 'public')
            : $user->kyc_selfie_path;

        $user->update([
            'kyc_status' => 'pending',
            'kyc_legal_name' => $validated['legal_name'],
            'kyc_date_of_birth' => $validated['date_of_birth'],
            'kyc_nationality' => $validated['nationality'],
            'kyc_occupation' => $validated['occupation'],
            'kyc_source_of_funds' => $validated['source_of_funds'],
            'kyc_address' => $validated['address'],
            'kyc_document_type' => $validated['document_type'],
            'kyc_document_number' => $validated['document_number'],
            'kyc_document_front_path' => $documentFrontPath,
            'kyc_document_back_path' => $documentBackPath,
            'kyc_selfie_path' => $selfiePath,
            'kyc_document_expiry' => $validated['document_expiry'] ?? null,
            'kyc_submitted_at' => now(),
            'kyc_approved_at' => null,
        ]);

        $this->createUserRequest(UserRequest::TYPE_KYC, [
            'title' => 'KYC verification for '.$validated['legal_name'],
            'method' => $validated['document_type'],
            'details' => 'Document number: '.$validated['document_number'].' | Nationality: '.$validated['nationality'].' | Occupation: '.$validated['occupation'],
            'proof_path' => $documentFrontPath,
            'meta' => [
                'legal_name' => $validated['legal_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'nationality' => $validated['nationality'],
                'occupation' => $validated['occupation'],
                'source_of_funds' => $validated['source_of_funds'],
                'address' => $validated['address'],
                'document_type' => $validated['document_type'],
                'document_number' => $validated['document_number'],
                'document_expiry' => $validated['document_expiry'] ?? null,
                'document_front' => $documentFrontPath,
                'document_back' => $documentBackPath,
                'selfie' => $selfiePath,
                'submitted_at' => now()->toDateTimeString(),
            ],
        ]);

        return back()->with('status', 'Your KYC documents have been submitted and are pending review.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:100'],
            'currency' => ['nullable', 'string', 'max:10'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip_code' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $avatarPath = $user->avatar_path;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'country' => $validated['country'] ?? null,
            'currency' => $validated['currency'] ?? 'USD',
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'zip_code' => $validated['zip_code'] ?? null,
            'avatar_path' => $avatarPath,
        ]);

        return back()->with('status', 'Profile updated successfully.');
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

        return back()->with('status', 'Thank you, '.$validated['name'].'. Your message has been received and our team will respond shortly.');
    }

    private function createUserRequest(string $type, array $attributes = []): UserRequest
    {
        $user = User::query()->findOrFail(Auth::id());

        return $user->requests()->create(array_merge(['type' => $type], $attributes));
    }

    private function investmentPlans(): array
    {
        return [
            ['key' => 'beginner', 'name' => 'BEGINNER PLAN', 'minimum' => 1000, 'minimum_label' => '$1,000.00', 'maximum' => 2000, 'maximum_label' => '$2,000.00', 'duration' => '7 Days', 'roi' => 'Every Day', 'capital_back' => 'YES'],
            ['key' => 'platinum', 'name' => 'PLATINUM PLAN', 'minimum' => 3000, 'minimum_label' => '$3,000.00', 'maximum' => 5500, 'maximum_label' => '$5,500.00', 'duration' => '18 Days', 'roi' => 'Every Day', 'capital_back' => 'NO'],
            ['key' => 'premium', 'name' => 'PREMIUM PLAN', 'badge' => 'TOP PERFOMER', 'minimum' => 30000, 'minimum_label' => '$30,000.00', 'maximum' => 300000, 'maximum_label' => '$300,000.00', 'duration' => '1 Days', 'roi' => 'Every 7 Days', 'capital_back' => 'YES'],
            ['key' => 'standard-14x', 'name' => 'STANDARD PLAN 14X LEVERAGE', 'minimum' => 10000, 'minimum_label' => '$10,000.00', 'maximum' => 29999, 'maximum_label' => '$29,999.00', 'duration' => '1 Days', 'roi' => 'Every 2 Weeks', 'capital_back' => 'YES'],
            ['key' => 'starter-12x', 'name' => 'STARTER PLAN 12X LEVERAGE', 'badge' => 'RECOMMENDED', 'minimum' => 5000, 'minimum_label' => '$5,000.00', 'maximum' => 9999, 'maximum_label' => '$9,999.00', 'duration' => '1 Days', 'roi' => 'Every 7 Days', 'capital_back' => 'YES'],
        ];
    }

    private function copyTraders(): array
    {
        $traders = CopyTrader::query()->active()->get();

        if ($traders->isEmpty()) {
            return $this->legacyCopyTraders();
        }

        return $traders->map(fn (CopyTrader $trader): array => $trader->toTraderArray())->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function legacyCopyTraders(): array
    {
        return [
            ['id' => 1, 'name' => 'Ben Crypto', 'handle' => '@BenCrypto', 'image' => 'ben-crypto.jpeg', 'return_rate' => '97%', 'followers' => '47,487', 'copiers' => '17,487', 'accuracy' => '97.65%'],
            ['id' => 2, 'name' => 'Bitbull', 'handle' => '@Bitbull', 'image' => 'bitbull.jpeg', 'return_rate' => '91%', 'followers' => '46,843', 'copiers' => '15,840', 'accuracy' => '97%'],
            ['id' => 5, 'name' => 'Crypto Crush', 'handle' => '@CryptoCrush', 'image' => 'crypto-crush.jpeg', 'return_rate' => '96.90%', 'followers' => '54,043', 'copiers' => '19,316', 'accuracy' => '97%'],
            ['id' => 6, 'name' => 'Crypto Hulk', 'handle' => '@CryptoHulk', 'image' => 'crypto-hulk.jpg', 'return_rate' => '95.79%', 'followers' => '64,071', 'copiers' => '27,122', 'accuracy' => '96%'],
            ['id' => 7, 'name' => 'Crypto Jack', 'handle' => '@CryptoJack', 'image' => 'crypto-jack.jpeg', 'return_rate' => '98.95%', 'followers' => '78,653', 'copiers' => '57,983', 'accuracy' => '98%'],
            ['id' => 8, 'name' => 'Crypto Kid', 'handle' => '@CryptoKid', 'image' => 'crypto-kid.jpeg', 'return_rate' => '94%', 'followers' => '56,265', 'copiers' => '22,714', 'accuracy' => '99%'],
            ['id' => 9, 'name' => 'Cryptoes', 'handle' => '@Cryptoes', 'image' => 'cryptoes.jpeg', 'return_rate' => '90.09%', 'followers' => '54,616', 'copiers' => '18,320', 'accuracy' => '91%'],
            ['id' => 10, 'name' => 'Cryptosage26_AI', 'handle' => '@Cryptosage26AI', 'image' => 'cryptosage26-ai.jpeg', 'return_rate' => '96%', 'followers' => '50,099', 'copiers' => '19,122', 'accuracy' => '98%'],
            ['id' => 11, 'name' => 'Crypto Daily Trade Signals', 'handle' => '@CryptoDailyTradeSignals', 'image' => 'crypto-daily-trade-signals.jpeg', 'return_rate' => '98%', 'followers' => '39,060', 'copiers' => '11,348', 'accuracy' => '98%'],
            ['id' => 12, 'name' => 'Giovanni Santostasi', 'handle' => '@GiovanniSantostasi', 'image' => 'giovanni-santostasi.jpeg', 'return_rate' => '99.67%', 'followers' => '53,083', 'copiers' => '11,713', 'accuracy' => '96%'],
        ];
    }
}
