<x-layouts.public title="CapitalPath LLC - Grow capital with clarity">
    @php
        $features = [
            ['title' => 'Single capital wallet', 'description' => 'Add funds, invest, withdraw and track results from one balance instead of scattered accounts.', 'icon' => 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['title' => 'Transparent plan terms', 'description' => 'Every plan shows its minimum, maximum, duration, ROI and capital-back terms before you commit.', 'icon' => 'M5 4h14v16l-3-2-4 2-4-2-3 2zM9 9h6M9 13h4'],
            ['title' => 'Copy trading controls', 'description' => 'Choose a trader, set an Elite add-on and define a stop loss threshold that fits your risk plan.', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87'],
            ['title' => 'Clear outcome history', 'description' => 'Accepted profit and loss records appear in one ledger with signed amounts and running performance.', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['title' => 'Fast review workflow', 'description' => 'Deposit, withdrawal, investment and verification requests move through a visible admin review queue.', 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
            ['title' => 'Human support', 'description' => 'Reach the team through tickets, email and contact requests without leaving the platform.', 'icon' => 'M4 5h16v11H8l-4 4z'],
        ];
        $steps = [
            ['number' => '01', 'title' => 'Create your account', 'description' => 'Register with your details and sign in to a dashboard designed around your capital position.'],
            ['number' => '02', 'title' => 'Fund your wallet', 'description' => 'Submit a deposit request and track its review status until the amount is credited to your balance.'],
            ['number' => '03', 'title' => 'Choose a strategy', 'description' => 'Select an investment plan or copy a verified trader with a stop loss threshold you control.'],
            ['number' => '04', 'title' => 'Track every outcome', 'description' => 'Review performance, transaction history and requests from the same workspace you use to invest.'],
        ];
        $markets = [
            ['BTC/USD', '92,840.25', '+1.24%', true],
            ['EUR/USD', '1.1624', '-0.06%', false],
            ['S&P 500', '6,812.44', '+0.42%', true],
            ['ETH/USD', '3,318.70', '+0.83%', true],
        ];
        $faqs = [
            ['question' => 'What is CapitalPath?', 'answer' => 'CapitalPath is an investment workspace for planned investment plans, copy trading and clear capital reporting.'],
            ['question' => 'How much do I need to start?', 'answer' => 'The minimum investment is $1,000. You can review each plan before deciding how to fund it.'],
            ['question' => 'Can I stop copying a trader?', 'answer' => 'You set a stop loss threshold when copying. Requests are reviewed through the same visibility workflow as other capital actions.'],
            ['question' => 'Where can I see my results?', 'answer' => 'Your dashboard shows balance, investment, withdrawal and performance records, with a full history ledger.'],
        ];
    @endphp

    <section class="border-b border-white/10 bg-[#003049]">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-24">
            <div>
                <span class="inline-flex rounded-full border border-[#0CA24B]/40 bg-[#0CA24B]/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">Capital growth workspace</span>
                <h1 class="mt-6 max-w-2xl text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">A clearer path from capital to confidence.</h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-slate-300">
                    CapitalPath brings investment plans, copy trading, live market context and transparent reporting into one focused workspace. Every action is easy to review, fund and follow.
                </p>
                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Start investing</a>
                    <a href="{{ route('how.it.works') }}" class="rounded-lg border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/50">See how it works</a>
                </div>
                <dl class="mt-12 grid max-w-xl gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-[#1d3557] p-4">
                        <dt class="text-xs uppercase tracking-wider text-slate-400">Minimum</dt>
                        <dd class="mt-2 text-xl font-bold text-white">$1,000</dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-[#1d3557] p-4">
                        <dt class="text-xs uppercase tracking-wider text-slate-400">Wallet</dt>
                        <dd class="mt-2 text-xl font-bold text-white">One balance</dd>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-[#1d3557] p-4">
                        <dt class="text-xs uppercase tracking-wider text-slate-400">Support</dt>
                        <dd class="mt-2 text-xl font-bold text-white">24/7</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-5 shadow-2xl">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">CapitalPath overview</p>
                        <h2 class="mt-1 text-lg font-bold text-white">Today in your workspace</h2>
                    </div>
                    <span class="rounded-full bg-[#0CA24B]/20 px-3 py-1 text-[10px] font-bold text-[#4ade80]">LIVE VIEW</span>
                </div>
                <div class="mt-4 space-y-3">
                    @foreach ($markets as $market)
                        <div class="flex items-center justify-between rounded-xl bg-[#003049] px-4 py-3">
                            <span class="text-sm font-semibold text-white">{{ $market[0] }}</span>
                            <div class="text-right">
                                <p class="text-sm text-slate-200">{{ $market[1] }}</p>
                                <p class="text-xs font-bold {{ $market[3] ? 'text-[#4ade80]' : 'text-red-400' }}">{{ $market[2] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 rounded-xl border border-white/10 bg-[#003049] p-5">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Workspace snapshot</p>
                    <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                        <div>
                            <p class="text-lg font-bold text-white">4</p>
                            <p class="text-[11px] text-slate-400">Plan types</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-white">10</p>
                            <p class="text-[11px] text-slate-400">Traders</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-white">1</p>
                            <p class="text-[11px] text-slate-400">Wallet</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-white/10 bg-[#1d3557]">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
            @foreach ([['Disciplined plans', 'Defined terms before you invest.'], ['One clear wallet', 'Fund, invest and withdraw in one place.'], ['Copy with limits', 'Set a stop loss threshold up front.'], ['Visible history', 'Every accepted outcome stays on record.']] as $item)
                <div class="rounded-xl border border-white/10 bg-[#003049] p-5">
                    <div class="h-1 w-10 bg-[#0CA24B]"></div>
                    <h3 class="mt-4 text-sm font-bold text-white">{{ $item[0] }}</h3>
                    <p class="mt-2 text-xs leading-6 text-slate-300">{{ $item[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Why CapitalPath</p>
            <h2 class="mt-4 text-3xl font-bold text-white">Built around the decisions investors actually make</h2>
            <p class="mt-4 leading-8 text-slate-300">The platform is designed to make each step understandable: where your money sits, which plan or trader you chose, what has been approved and what has changed.</p>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($features as $feature)
                <article class="rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-white/10 text-[#0CA24B]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $feature['icon'] }}"></path></svg>
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-white">{{ $feature['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">{{ $feature['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Your route</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Four steps, no guesswork</h2>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($steps as $step)
                    <article class="rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                        <p class="text-3xl font-bold text-[#0CA24B]">{{ $step['number'] }}</p>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-300">{{ $step['description'] }}</p>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">
                <a href="{{ route('investment.plan') }}" class="inline-flex rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Review investment plans</a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-[#003049] p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Copy trading</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Follow skill with boundaries</h2>
                <p class="mt-4 leading-8 text-slate-300">Browse traders, review their profile and choose who to copy. The optional $3,000 Elite add-on unlocks premium signals, while a $1,000 or more stop loss threshold defines the maximum copied-capital loss you are comfortable with.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-[#1d3557] p-5">
                        <p class="text-2xl font-bold text-white">$3,000</p>
                        <p class="mt-1 text-xs text-slate-300">Elite add-on</p>
                    </div>
                    <div class="rounded-xl bg-[#1d3557] p-5">
                        <p class="text-2xl font-bold text-white">$1,000+</p>
                        <p class="mt-1 text-xs text-slate-300">Stop loss threshold</p>
                    </div>
                </div>
                <a href="{{ route('copy.trading') }}" class="mt-7 inline-flex rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">Explore copy trading</a>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-6 sm:p-8">
                <div class="flex items-center gap-4 border-b border-white/10 pb-6">
                    <img src="{{ asset('images/traders/bitbull.jpeg') }}" alt="CapitalPath trader" class="h-14 w-14 rounded-full border border-white/20 object-cover">
                    <div>
                        <h3 class="text-lg font-bold text-white">Verified trader profiles</h3>
                        <p class="text-xs text-slate-300">Review before you copy</p>
                    </div>
                </div>
                <dl class="mt-6 space-y-4">
                    <div class="flex items-center justify-between rounded-lg bg-[#003049] px-4 py-3">
                        <dt class="text-sm text-slate-300">Strategy focus</dt>
                        <dd class="text-sm font-bold text-white">Crypto and forex</dd>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-[#003049] px-4 py-3">
                        <dt class="text-sm text-slate-300">Review status</dt>
                        <dd class="text-sm font-bold text-[#4ade80]">Visible in dashboard</dd>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-[#003049] px-4 py-3">
                        <dt class="text-sm text-slate-300">Risk control</dt>
                        <dd class="text-sm font-bold text-white">Your stop loss</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Live markets</p>
                    <h2 class="mt-4 text-3xl font-bold text-white">Market context from TradingView</h2>
                    <p class="mt-4 leading-8 text-slate-300">Study price action, currency pairs and crypto strength before you make a capital decision.</p>
                </div>
                <a href="{{ route('security') }}" class="rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">How we protect capital</a>
            </div>

            <style>
                .tradingview-widget-copyright { font-size: 11px; text-align: right; color: #94a3b8; }
                .tradingview-widget-copyright a { color: #38bdf8; }
            </style>

            <div class="mt-10 rounded-2xl border border-white/10 bg-[#1d3557] p-5">
                <h3 class="text-lg font-bold text-white">Advanced chart</h3>
                <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                    <div class="tradingview-widget-container__widget"></div>
                    <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
                    {
                        "width": "100%",
                        "height": "520",
                        "symbol": "COINBASE:BTCUSD",
                        "interval": "D",
                        "timezone": "Etc/UTC",
                        "theme": "dark",
                        "style": "1",
                        "locale": "en",
                        "backgroundColor": "#003049",
                        "allow_symbol_change": true,
                        "support_host": "https://www.tradingview.com"
                    }
                    </script>
                </div>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-5">
                    <h3 class="text-lg font-bold text-white">Forex cross rates</h3>
                    <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                        <div class="tradingview-widget-container__widget"></div>
                        <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
                        {
                            "width": "100%",
                            "height": "400",
                            "currencies": ["EUR", "USD", "JPY", "GBP", "CHF", "AUD", "CAD", "NZD", "CNY", "INR"],
                            "isTransparent": false,
                            "colorTheme": "dark",
                            "locale": "en",
                            "backgroundColor": "#003049"
                        }
                        </script>
                    </div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-5">
                    <h3 class="text-lg font-bold text-white">Crypto heatmap</h3>
                    <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                        <div class="tradingview-widget-container__widget"></div>
                        <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-crypto-coins-heatmap.js" async>
                        {
                            "dataSource": "Crypto",
                            "blockSize": "market_cap_calc",
                            "blockColor": "24h_close_change|5",
                            "locale": "en",
                            "colorTheme": "dark",
                            "hasTopBar": true,
                            "isDataSetEnabled": true,
                            "isZoomEnabled": true,
                            "hasSymbolTooltip": true,
                            "width": "100%",
                            "height": "400",
                            "backgroundColor": "#003049"
                        }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Common questions</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Answers before you begin</h2>
                <p class="mt-4 leading-8 text-slate-300">These are the basics most investors ask about. The full FAQ covers requests, copy trading and reporting in more detail.</p>
                <a href="{{ route('faq') }}" class="mt-6 inline-flex rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">Read all FAQs</a>
            </div>
            <div class="space-y-4">
                @foreach ($faqs as $faq)
                    <details class="rounded-xl border border-white/10 bg-[#1d3557] px-5 py-4">
                        <summary class="cursor-pointer text-sm font-bold text-white">{{ $faq['question'] }}</summary>
                        <p class="mt-3 text-sm leading-7 text-slate-300">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Ready to put your capital on a clear path?</h2>
                <p class="mt-2 text-sm text-slate-300">Create an account, fund your wallet and choose a strategy that fits your goals.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Create your account</a>
        </div>
    </section>
</x-layouts.public>
