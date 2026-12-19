<x-layouts.user title="Dashboard">
    @php
        $user = Auth::user();
        $money = static fn (mixed $value): string => '$'.number_format((float) $value, 2);
        $cryptoMarkets = [
            ['id' => 'bitcoin', 'symbol' => 'BTC', 'name' => 'Bitcoin', 'color' => '#F7931A', 'price' => '$51,059.00', 'change' => '-1.35%'],
            ['id' => 'ethereum', 'symbol' => 'ETH', 'name' => 'Ethereum', 'color' => '#627EEA', 'price' => '$1,566.00', 'change' => '+4.65%'],
            ['id' => 'solana', 'symbol' => 'SOL', 'name' => 'Solana', 'color' => '#14F195', 'price' => '$66.62', 'change' => '+5.81%'],
            ['id' => 'ripple', 'symbol' => 'XRP', 'name' => 'XRP', 'color' => '#3B82F6', 'price' => '$0.815679', 'change' => '-5.08%'],
            ['id' => 'cardano', 'symbol' => 'ADA', 'name' => 'Cardano', 'color' => '#2563EB', 'price' => '$0.138039', 'change' => '+3.26%'],
            ['id' => 'dogecoin', 'symbol' => 'DOGE', 'name' => 'Dogecoin', 'color' => '#C2A633', 'price' => '$0.055130', 'change' => '+3.77%'],
        ];
        $mainStats = [
            ['label' => 'In', 'value' => $money($user?->total_deposit)],
            ['label' => 'Out', 'value' => $money($user?->total_withdrawals)],
        ];
        $primaryMetrics = [
            ['label' => 'Total Investment', 'value' => $money($user?->total_investment), 'caption' => 'All funded plans', 'badge' => 'All time', 'href' => route('investment.plan'), 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7', 'accent' => '#4ade80'],
            ['label' => 'Current Investment', 'value' => $money($user?->current_investment), 'caption' => 'Capital currently active', 'badge' => 'Active', 'href' => route('investment.plan'), 'icon' => 'M3 12h4l2-7 4 14 2-7h6', 'accent' => '#38bdf8'],
            ['label' => 'Pending Investment', 'value' => $money($user?->pending_investment), 'caption' => 'Pending review', 'badge' => 'Review', 'href' => route('user.history'), 'icon' => 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6', 'accent' => '#fbbf24'],
            ['label' => 'Current Plan', 'value' => $user?->current_plan ?: 'N/A', 'caption' => 'Active allocation', 'badge' => 'Plan', 'href' => route('investment.plan'), 'icon' => 'M4 7h16v13H4zM4 10h16M8 15h4', 'accent' => '#a78bfa'],
            ['label' => 'Total Withdrawals', 'value' => $money($user?->total_withdrawals), 'caption' => 'Completed payouts', 'badge' => 'Paid', 'href' => route('withdraw'), 'icon' => 'M12 21V3M5 14l7 7 7-7', 'accent' => '#fb7185'],
            ['label' => 'Pending Withdraw', 'value' => $money($user?->pending_withdraw), 'caption' => 'Withdrawals in review', 'badge' => 'Pending', 'href' => route('withdraw'), 'icon' => 'M12 7v5l4 2M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z', 'accent' => '#22d3ee'],
        ];
    @endphp

    @php
        $performancePoints = $performance['points'];
        $performanceOutcomes = (int) $performance['outcomes'];
        $cumulativeValues = collect($performancePoints)->pluck('cumulative')->map(fn (mixed $value): float => (float) $value);
        $minValue = $performanceOutcomes > 0 ? min(0.0, (float) $cumulativeValues->min()) : 0.0;
        $maxValue = $performanceOutcomes > 0 ? max(0.0, (float) $cumulativeValues->max()) : 0.0;
        $valueRange = max($maxValue - $minValue, 1.0);
        $chartWidth = 720;
        $chartHeight = 220;
        $chartPadding = 20;
        $chartPlotWidth = $chartWidth - ($chartPadding * 2);
        $chartPlotHeight = $chartHeight - ($chartPadding * 2);
        $chartY = static fn (float $value): float => $chartPadding + $chartPlotHeight - (($value - $minValue) / $valueRange) * $chartPlotHeight;
        $zeroY = (int) $chartY(0.0);
        $labelStep = (int) max((int) ceil($performanceOutcomes / 5), 1);
        $barSlotWidth = $chartPlotWidth / max($performanceOutcomes, 1);
        $barWidth = min(36.0, max(6.0, $barSlotWidth * 0.55));
    @endphp

    <style>
        .tradingview-widget-copyright { font-size: 11px; text-align: right; color: #94a3b8; }
        .tradingview-widget-copyright a { color: #38bdf8; }
        .market-marquee { display: flex; width: max-content; animation: market-slide 42s linear infinite; }
        .market-marquee:hover { animation-play-state: paused; }
        .market-marquee__group { display: flex; gap: 1.25rem; padding-right: 1.25rem; }
        @keyframes market-slide {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        @media (prefers-reduced-motion: reduce) {
            .market-marquee { animation: none; }
        }
    </style>

    <div class="flex flex-col gap-6">
        <section class="max-xl:order-2 rounded-2xl border border-white/10 p-5 xl:hidden">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#FF1493] text-white">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M20 21a8 8 0 0 0-16 0"></path>
                        <circle cx="12" cy="8" r="4"></circle>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">Hi, {{ $user?->name }}</h2>
                    <p class="text-xs text-slate-300">Investor - <span>{{ $currentPlan ?: 'No active subscription' }}</span></p>
                    <p class="text-xs text-slate-300">Trader Being Copied: <span>{{ $copiedTraderName ?: 'No active trader' }}</span></p>
                </div>
            </div>
            <div class="mt-5 rounded-xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-300">All Wallets in USD</p>
                <div class="mt-4 flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <p class="text-2xl font-bold text-white">{{ $money($user?->main_balance) }}</p>
                        <p class="text-xs text-slate-300">Main Wallet</p>
                    </div>
                    <span class="rounded-full border border-[#0CA24B]/40 px-3 py-1 text-xs font-bold text-[#4ade80]">USD</span>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-white">{{ $money($user?->profit_balance) }}</p>
                        <p class="text-xs text-slate-300">Profit Wallet</p>
                    </div>
                    <span class="rounded-full border border-white/10 px-3 py-1 text-xs font-bold text-slate-200">PROFIT</span>
                </div>
            </div>
            <div class="mt-5 grid grid-cols-3 gap-3">
                <a href="{{ route('deposit') }}" class="rounded-xl bg-[#FF1493] px-3 py-3 text-center text-xs font-bold text-white">Deposit</a>
                <a href="{{ route('investment.plan') }}" class="rounded-xl bg-[#ff7e3d] px-3 py-3 text-center text-xs font-bold text-white">Plans</a>
                <a href="{{ route('withdraw') }}" class="rounded-xl border border-white/20 px-3 py-3 text-center text-xs font-bold text-white">Withdraw</a>
            </div>
        </section>

        <section class="max-xl:order-first overflow-hidden rounded-2xl border border-white/10">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 px-5 py-3">
                <div class="flex items-center gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-slate-300">Live Crypto Markets</h2>
                    <span class="rounded-full border border-[#0CA24B]/40 px-3 py-1 text-[10px] font-bold text-[#4ade80]">LIVE</span>
                </div>
                <div class="flex items-center gap-2 text-[10px] font-semibold text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#4ade80]"></span>
                    <span>Live prices</span>
                </div>
            </div>
            <div class="overflow-hidden px-5 py-4 text-sm">
                <div class="market-marquee">
                    @foreach ([$cryptoMarkets, $cryptoMarkets] as $group)
                        <div class="market-marquee__group" @if ($loop->last) aria-hidden="true" @endif>
                            @foreach ($group as $coin)
                                <div class="flex min-w-max items-center gap-3 rounded-xl border border-white/5 px-3 py-2" data-crypto-ticker data-coin="{{ $coin['id'] }}">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold" style="background-color: {{ $coin['color'] }}1a; color: {{ $coin['color'] }}">{{ $coin['symbol'][0] }}</span>
                                    <div class="leading-tight">
                                        <p class="font-semibold text-white">{{ $coin['symbol'] }}</p>
                                        <p class="text-[10px] uppercase tracking-wider text-slate-400">{{ $coin['name'] }}</p>
                                    </div>
                                    <div class="ml-2 text-right leading-tight">
                                        <p class="font-bold text-white" data-crypto-price>{{ $coin['price'] }}</p>
                                        <p class="text-[11px] font-bold {{ str_starts_with($coin['change'], '+') ? 'text-[#4ade80]' : 'text-red-400' }}" data-crypto-change>{{ $coin['change'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="contents xl:grid xl:grid-cols-[minmax(0,0.95fr)_minmax(0,2.1fr)] xl:gap-4">
            <div class="relative max-xl:order-last overflow-hidden rounded-2xl border border-white/10 p-6 xl:order-none">
                <div class="relative">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Assets Balance</p>
                            <p class="mt-2 text-xs font-semibold text-slate-300">Available Deposit Balance</p>
                            <p class="mt-2 text-4xl font-bold tracking-tight text-white">{{ $money($user?->main_balance) }}</p>
                        </div>
                        <span class="rounded-full border border-white/20 px-3 py-1 text-[10px] font-bold text-slate-300">USD</span>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3">
                        @foreach ($mainStats as $stat)
                            <div class="rounded-xl border border-white/10 p-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">{{ $stat['label'] }}</p>
                                <p class="mt-1 text-lg font-bold text-white">{{ $stat['value'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 grid grid-cols-3 gap-2">
                        <a href="{{ route('deposit') }}" class="rounded-lg border border-[#FF1493]/60 px-3 py-2.5 text-center text-xs font-bold text-[#FF7EB8] transition hover:bg-[#FF1493]/10">Deposit</a>
                        <a href="{{ route('investment.plan') }}" class="rounded-lg border border-[#315cf0]/60 px-3 py-2.5 text-center text-xs font-bold text-[#93aaf8] transition hover:bg-[#315cf0]/10">Invest</a>
                        <a href="{{ route('withdraw') }}" class="rounded-lg border border-white/20 px-3 py-2.5 text-center text-xs font-bold text-white transition hover:border-white/40 hover:bg-white/5">Withdraw</a>
                    </div>

                    <div class="mt-6 border-t border-white/10 pt-5">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Copy Trading</p>
                                <p class="mt-1 text-xs text-slate-400">Follow top traders with a set amount.</p>
                            </div>
                            <a href="{{ route('copy.trading') }}" class="text-xs font-semibold text-[#FF7EB8] transition hover:text-white">Explore more &rarr;</a>
                        </div>

                        <div class="mt-4 space-y-3">
                            @forelse (($copyTraders ?? []) as $trader)
                                <a href="{{ route('copy.trading') }}" class="flex items-center gap-3 border border-white/10 px-3 py-3 transition hover:border-white/30">
                                    <img src="{{ asset('images/traders/'.($trader['image'] ?? 'crypto-hulk.jpg')) }}" alt="{{ $trader['name'] }}" class="h-10 w-10 object-cover">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-white">{{ $trader['name'] }}</p>
                                        <p class="truncate text-[11px] text-slate-400">{{ $trader['handle'] ?? 'Verified trader' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs font-bold text-[#4ade80]">{{ $trader['return_rate'] ?? '—' }}</p>
                                        <p class="text-[10px] uppercase tracking-wider text-slate-500">Return</p>
                                    </div>
                                </a>
                            @empty
                                <p class="border border-dashed border-white/10 px-3 py-4 text-center text-xs text-slate-400">No copy traders available yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-xl:order-3 rounded-2xl border border-white/10 p-5">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-white">Investment overview</h2>
                        <p class="mt-1 text-xs text-slate-400">Your capital, plans and payouts at a glance.</p>
                    </div>
                    <span class="rounded-full border border-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">Live account</span>
                </div>

                <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($primaryMetrics as $metric)
                        <a href="{{ $metric['href'] }}" class="group relative overflow-hidden rounded-xl border border-white/10/80 p-4 transition hover:-translate-y-0.5 hover:border-white/20">
                            <div class="flex items-start justify-between gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-lg" style="background-color: {{ $metric['accent'] }}1a; color: {{ $metric['accent'] }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $metric['icon'] }}"></path></svg>
                                </span>
                                <span class="rounded-full px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider" style="background-color: {{ $metric['accent'] }}1a; color: {{ $metric['accent'] }}">{{ $metric['badge'] }}</span>
                            </div>
                            <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ $metric['label'] }}</p>
                            <p class="mt-1 truncate text-2xl font-bold text-white">{{ $metric['value'] }}</p>
                            <div class="mt-3 flex items-center justify-between gap-3">
                                <span class="text-[11px] text-slate-400">{{ $metric['caption'] }}</span>
                                <span class="text-slate-500 transition group-hover:translate-x-1 group-hover:text-white">&rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="max-xl:order-3 rounded-2xl border border-white/10 p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Performance</h2>
                    <p class="mt-1 text-xs text-slate-400">Cumulative performance from accepted profit and loss records.</p>
                </div>
                <span class="rounded-full border border-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">Recorded outcomes</span>
            </div>

            @if ($performanceOutcomes === 0)
                <p class="mt-5 rounded-lg border border-dashed border-white/20 px-4 py-6 text-center text-xs text-slate-400">No recorded profit or loss outcomes yet.</p>
            @else
                <div class="mt-5 rounded-xl border border-white/10 p-4">
                    <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="h-56 w-full" role="img" aria-label="Portfolio performance chart">
                        <line x1="{{ $chartPadding }}" y1="{{ $chartPadding }}" x2="{{ $chartWidth - $chartPadding }}" y2="{{ $chartPadding }}" stroke="#ffffff" stroke-opacity="0.08"></line>
                        <line x1="{{ $chartPadding }}" y1="{{ $chartHeight - $chartPadding }}" x2="{{ $chartWidth - $chartPadding }}" y2="{{ $chartHeight - $chartPadding }}" stroke="#ffffff" stroke-opacity="0.08"></line>
                        <line x1="{{ $chartPadding }}" y1="{{ $zeroY }}" x2="{{ $chartWidth - $chartPadding }}" y2="{{ $zeroY }}" stroke="#ffffff" stroke-opacity="0.28" stroke-dasharray="5 5"></line>

                        <text x="{{ $chartPadding }}" y="{{ $chartPadding - 5 }}" fill="#94a3b8" font-size="11">{{ $maxValue > 0 ? '+'.$money($maxValue) : '$0.00' }}</text>
                        <text x="{{ $chartPadding }}" y="{{ $zeroY - 5 }}" fill="#94a3b8" font-size="11">$0.00</text>
                        <text x="{{ $chartPadding }}" y="{{ $chartHeight - $chartPadding - 5 }}" fill="#94a3b8" font-size="11">{{ $minValue < 0 ? '-'.$money(abs($minValue)) : '$0.00' }}</text>

                        @foreach ($performancePoints as $index => $point)
                            @php
                                $pointColor = $point['result'] === 'Profit' ? '#4ade80' : '#f87171';
                                $amountLabel = ($point['amount'] >= 0 ? '+' : '-').$money(abs((float) $point['amount']));
                                $runningLabel = ((float) $point['cumulative'] >= 0 ? '+' : '-').$money(abs((float) $point['cumulative']));
                                $barX = $chartPadding + ($barSlotWidth * $index) + (($barSlotWidth - $barWidth) / 2);
                                $barY = min($chartY((float) $point['cumulative']), $zeroY);
                                $barHeight = max(1.0, abs($zeroY - $chartY((float) $point['cumulative'])));
                            @endphp
                            <rect x="{{ $barX }}" y="{{ $barY }}" width="{{ $barWidth }}" height="{{ $barHeight }}" rx="2" fill="{{ $pointColor }}" fill-opacity="0.85">
                                <title>{{ $point['date'] }}: {{ $point['result'] }} {{ $amountLabel }} | Running {{ $runningLabel }}</title>
                            </rect>
                        @endforeach

                        @foreach ($performancePoints as $index => $point)
                            @if ($index % $labelStep === 0 || $loop->last)
                                <text x="{{ $chartPadding + ($barSlotWidth * $index) + ($barSlotWidth / 2) }}" y="{{ $chartHeight - 2 }}" fill="#94a3b8" font-size="10" text-anchor="middle">{{ $point['label'] }}</text>
                            @endif
                        @endforeach
                    </svg>
                </div>

                <div class="mt-3 flex items-center gap-4 text-[11px] text-slate-400">
                    <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#4ade80]"></span> Profit</span>
                    <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-red-400"></span> Loss</span>
                </div>
            @endif
        </section>

        <section class="max-xl:order-3 rounded-2xl border border-white/10 p-5">
            <h2 class="mb-4 text-lg font-bold text-white">MetaTrader</h2>
            <div class="tradingview-widget-container overflow-hidden rounded-xl">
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
        </section>

        <div class="max-xl:order-3 grid gap-6 xl:grid-cols-2">
            <section class="rounded-2xl border border-white/10 p-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-white">Forex Live Market</h2>
                    <span class="text-xs text-slate-400">Live rates</span>
                </div>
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
                        "backgroundColor": "#003049b3"
                    }
                    </script>
                </div>
            </section>

            <section class="rounded-2xl border border-white/10 p-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-white">Crypto Live Market</h2>
                    <span class="text-xs text-slate-400">Crypto heatmap</span>
                </div>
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
                        "backgroundColor": "#003049b3"
                    }
                    </script>
                </div>
            </section>
        </div>

        <section class="max-xl:order-3 overflow-hidden rounded-2xl border border-white/10 xl:hidden">
            <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-4">
                <h2 class="text-lg font-bold text-white">Support tickets</h2>
                <a href="{{ route('ticket') }}" class="text-xs font-semibold text-[#f7c948] hover:underline">View all</a>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7c948] text-xs font-bold uppercase text-slate-900">
                    <tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">Subject</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Admin reply</th></tr>
                </thead>
                <tbody>
                    @forelse (($tickets ?? collect()) as $ticket)
                        @php
                            $ticketStatusClass = match ($ticket->ticketStatusLabel()) {
                                'Open' => 'bg-yellow-400 text-slate-900',
                                'Replied' => 'bg-green-600 text-white',
                                'Closed' => 'bg-slate-100 text-slate-600',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr class="border-t border-white/10 align-top text-slate-200">
                            <td class="whitespace-nowrap px-4 py-3 text-xs">{{ $ticket->created_at?->format('M d, Y') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('ticket') }}" class="block max-w-[9rem] truncate text-xs font-semibold text-white hover:text-[#f7c948]">{{ $ticket->title }}</a>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-[10px] font-semibold {{ $ticketStatusClass }}">{{ $ticket->ticketStatusLabel() }}</span></td>
                            <td class="px-4 py-3 text-xs text-slate-300">{{ $ticket->ticketReply() ? \Illuminate\Support\Str::limit($ticket->ticketReply(), 60) : 'Awaiting reply' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-300">No Data Found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="max-xl:order-3 rounded-2xl border border-white/10 p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Market overview</h2>
                    <p class="mt-1 text-xs text-slate-400">Indices, forex and crypto in one view.</p>
                </div>
                <span class="rounded-full border border-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">TradingView</span>
            </div>
            <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                <div class="tradingview-widget-container__widget"></div>
                <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/?utm_campaign=market-overview-logo" rel="noopener nofollow" target="_blank"><span>Market overview by TradingView</span></a></div>
                <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
                {
                    "colorTheme": "dark",
                    "dateRange": "12M",
                    "locale": "en",
                    "largeChartUrl": "",
                    "isTransparent": false,
                    "showSymbolLogo": true,
                    "showChart": true,
                    "tabs": [
                        {
                            "title": "Indices",
                            "symbols": [
                                {"s": "FOREXCOM:SPXUSD", "d": "S&P 500 Index"},
                                {"s": "FOREXCOM:NSXUSD", "d": "US 100 Cash CFD"},
                                {"s": "FOREXCOM:DJI", "d": "Dow Jones Industrial Average Index"},
                                {"s": "INDEX:NKY", "d": "Japan 225"},
                                {"s": "INDEX:DEU40", "d": "DAX Index"},
                                {"s": "FOREXCOM:UKXGBP", "d": "UK 100"}
                            ],
                            "originalTitle": "Indices"
                        },
                        {
                            "title": "Forex",
                            "symbols": [
                                {"s": "FX:EURUSD", "d": "EUR to USD"},
                                {"s": "FX:GBPUSD", "d": "GBP to USD"},
                                {"s": "FX:USDJPY", "d": "USD to JPY"},
                                {"s": "FX:USDCHF", "d": "USD to CHF"},
                                {"s": "FX:AUDUSD", "d": "AUD to USD"},
                                {"s": "FX:USDCAD", "d": "USD to CAD"}
                            ],
                            "originalTitle": "Forex"
                        },
                        {
                            "title": "Crypto",
                            "symbols": [
                                {"s": "COINBASE:BTCUSD", "d": "Bitcoin"},
                                {"s": "COINBASE:ETHUSD", "d": "Ethereum"},
                                {"s": "COINBASE:SOLUSD", "d": "Solana"},
                                {"s": "COINBASE:XRPUSD", "d": "XRP"},
                                {"s": "COINBASE:ADAUSD", "d": "Cardano"},
                                {"s": "COINBASE:DOGEUSD", "d": "Dogecoin"}
                            ],
                            "originalTitle": "Crypto"
                        }
                    ],
                    "width": "100%",
                    "height": "600",
                    "backgroundColor": "#003049"
                }
                </script>
            </div>
        </section>

        <script>
            (() => {
                const priceEndpoint = @json(route('dashboard.crypto.prices'));

                const formatPrice = (value) => {
                    const amount = Number(value);

                    if (!Number.isFinite(amount)) {
                        return 'â€”';
                    }

                    if (amount >= 1000) {
                        return '$' + amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    }

                    if (amount >= 1) {
                        return '$' + amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 4 });
                    }

                    return '$' + amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 6 });
                };

                const formatChange = (value) => {
                    const amount = Number(value);

                    if (!Number.isFinite(amount)) {
                        return '0.00%';
                    }

                    return (amount >= 0 ? '+' : '') + amount.toFixed(2) + '%';
                };

                const refreshCryptoPrices = async () => {
                    try {
                        const response = await fetch(priceEndpoint, {
                            headers: { Accept: 'application/json' },
                            cache: 'no-store',
                        });

                        if (!response.ok) {
                            return;
                        }

                        const payload = await response.json();
                        const prices = payload.prices ?? {};

                        document.querySelectorAll('[data-crypto-ticker]').forEach((ticker) => {
                            const price = prices[ticker.dataset.coin];

                            if (!price || typeof price.usd !== 'number') {
                                return;
                            }

                            const priceNode = ticker.querySelector('[data-crypto-price]');
                            const changeNode = ticker.querySelector('[data-crypto-change]');
                            const change = Number(price.usd_24h_change ?? 0);

                            if (priceNode) {
                                priceNode.textContent = formatPrice(price.usd);
                            }

                            if (changeNode) {
                                changeNode.textContent = formatChange(change);
                                changeNode.classList.toggle('text-[#4ade80]', change >= 0);
                                changeNode.classList.toggle('text-red-400', change < 0);
                            }
                        });


                    } catch (error) {
                        return;
                    }
                };

                refreshCryptoPrices();
                window.setInterval(() => {
                    if (!document.hidden) {
                        refreshCryptoPrices();
                    }
                }, 60000);
            })();
        </script>
    </div>
</x-layouts.user>


