<x-layouts.user title="Dashboard">
    @php
        $user = Auth::user();
        $money = static fn (mixed $value): string => '$'.number_format((float) $value, 2);
        $whole = static fn (mixed $value): string => '$'.number_format((float) $value, 0);
        $tickers = [
            ['S&P 500 Index', '6,812.44', '+0.42%'],
            ['US 100 Cash CFD', '24,918.10', '+0.18%'],
            ['EUR to USD', '1.1624', '-0.06%'],
            ['Bitcoin', '92,840.25', '+1.24%'],
            ['Ethereum', '3,318.70', '+0.83%'],
        ];
        $primaryMetrics = [
            ['label' => 'Available Deposit Balance', 'value' => $whole($user?->main_balance), 'href' => route('investment.plan'), 'icon' => 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['label' => 'Total Investment', 'value' => $money($user?->total_investment), 'href' => '#', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['label' => 'Current Investment', 'value' => $whole($user?->current_investment), 'href' => route('withdraw'), 'icon' => 'M12 7v5l4 2M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z'],
            ['label' => 'Pending Investment', 'value' => $money($user?->pending_investment), 'href' => '#', 'icon' => 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6'],
        ];
        $secondaryMetrics = [
            ['label' => 'Current Plan', 'value' => $user?->current_plan ?: 'N/A', 'href' => route('investment.plan'), 'icon' => 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['label' => 'Pending Invest', 'value' => $money($user?->pending_investment), 'href' => '#', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['label' => 'Total Withdrawals', 'value' => $money($user?->total_withdrawals), 'href' => route('withdraw'), 'icon' => 'M3 20h18M6 17V9m4 8V9m4 8V9m4 8V9M12 3l8 4H4z'],
            ['label' => 'Pending Withdraw', 'value' => $money($user?->pending_withdraw), 'href' => route('withdraw'), 'icon' => 'M12 7v5l4 2M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z'],
            ['label' => 'Refferal Earn', 'value' => $money($user?->referral_earn), 'href' => '#', 'icon' => 'M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8'],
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
        $chartCoordinates = collect($performancePoints)
            ->map(fn (array $point, int $index): array => [
                'x' => (int) ($performanceOutcomes === 1 ? $chartPadding + ($chartPlotWidth / 2) : $chartPadding + ($chartPlotWidth / max($performanceOutcomes - 1, 1)) * $index),
                'y' => (int) $chartY((float) $point['cumulative']),
            ])
            ->all();
        $chartPoints = collect($chartCoordinates)->map(fn (array $coordinate): string => $coordinate['x'].','.$coordinate['y'])->implode(' ');
        $zeroY = (int) $chartY(0.0);
        $firstCoordinate = $chartCoordinates[0] ?? ['x' => $chartPadding, 'y' => $zeroY];
        $lastCoordinate = $chartCoordinates[$performanceOutcomes - 1] ?? ['x' => $chartWidth - $chartPadding, 'y' => $zeroY];
        $chartAreaPoints = $firstCoordinate['x'].','.$zeroY.' '.$chartPoints.' '.$lastCoordinate['x'].','.$zeroY;
        $lastPoint = $performancePoints[$performanceOutcomes - 1] ?? ['cumulative' => 0.0];
        $lineColor = (float) $lastPoint['cumulative'] < 0 ? '#f87171' : '#4ade80';
        $labelStep = (int) max((int) ceil($performanceOutcomes / 5), 1);
    @endphp

    <style>
        .tradingview-widget-copyright { font-size: 11px; text-align: right; color: #94a3b8; }
        .tradingview-widget-copyright a { color: #38bdf8; }
        .market-marquee { display: flex; width: max-content; animation: market-slide 32s linear infinite; }
        .market-marquee:hover { animation-play-state: paused; }
        .market-marquee__group { display: flex; gap: 2rem; padding-right: 2rem; }
        @keyframes market-slide {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
    </style>

    <div class="space-y-6">
        <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#003049]">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-3">
                <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-slate-300">Live Markets</h2>
                <span class="rounded-full bg-[#0CA24B]/20 px-3 py-1 text-[10px] font-bold text-[#4ade80]">LIVE</span>
            </div>
            <div class="overflow-hidden px-5 py-4 text-sm">
                <div class="market-marquee">
                    @foreach ([$tickers, $tickers] as $group)
                        <div class="market-marquee__group" @if ($loop->last) aria-hidden="true" @endif>
                            @foreach ($group as $ticker)
                                <div class="flex min-w-max items-center gap-3">
                                    <span class="font-semibold text-white">{{ $ticker[0] }}</span>
                                    <span class="text-slate-300">{{ $ticker[1] }}</span>
                                    <span class="font-bold {{ str_starts_with($ticker[2], '+') ? 'text-[#4ade80]' : 'text-red-400' }}">{{ $ticker[2] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-[#003049] p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Market overview</h2>
                    <p class="mt-1 text-xs text-slate-400">Indices, forex and crypto in one view.</p>
                </div>
                <span class="rounded-full bg-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">TradingView</span>
            </div>
            <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                <div class="tradingview-widget-container__widget"></div>
                <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/?utm_source=profitcorewealth-production-h0xoil.laravel.cloud&utm_medium=widget_new&utm_campaign=market-overview-logo" rel="noopener nofollow" target="_blank"><span>Market overview by TradingView</span></a></div>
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

        <section class="rounded-2xl border border-white/10 bg-[#003049] p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Performance</h2>
                    <p class="mt-1 text-xs text-slate-400">Cumulative performance from accepted profit and loss records.</p>
                </div>
                <span class="rounded-full bg-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">Recorded outcomes</span>
            </div>

            @if ($performanceOutcomes === 0)
                <p class="mt-5 rounded-lg border border-dashed border-white/20 px-4 py-6 text-center text-xs text-slate-400">No recorded profit or loss outcomes yet.</p>
            @else
                <div class="mt-5 rounded-xl border border-white/10 bg-[#1d3557] p-4">
                    <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="h-56 w-full" role="img" aria-label="Portfolio performance chart">
                        <defs>
                            <linearGradient id="performance-area" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="{{ $lineColor }}" stop-opacity="0.38"></stop>
                                <stop offset="100%" stop-color="{{ $lineColor }}" stop-opacity="0.02"></stop>
                            </linearGradient>
                        </defs>

                        <line x1="{{ $chartPadding }}" y1="{{ $chartPadding }}" x2="{{ $chartWidth - $chartPadding }}" y2="{{ $chartPadding }}" stroke="#ffffff" stroke-opacity="0.08"></line>
                        <line x1="{{ $chartPadding }}" y1="{{ $chartHeight - $chartPadding }}" x2="{{ $chartWidth - $chartPadding }}" y2="{{ $chartHeight - $chartPadding }}" stroke="#ffffff" stroke-opacity="0.08"></line>
                        <line x1="{{ $chartPadding }}" y1="{{ $zeroY }}" x2="{{ $chartWidth - $chartPadding }}" y2="{{ $zeroY }}" stroke="#ffffff" stroke-opacity="0.28" stroke-dasharray="5 5"></line>

                        <text x="{{ $chartPadding }}" y="{{ $chartPadding - 5 }}" fill="#94a3b8" font-size="11">{{ $maxValue > 0 ? '+'.$money($maxValue) : '$0.00' }}</text>
                        <text x="{{ $chartPadding }}" y="{{ $zeroY - 5 }}" fill="#94a3b8" font-size="11">$0.00</text>
                        <text x="{{ $chartPadding }}" y="{{ $chartHeight - $chartPadding - 5 }}" fill="#94a3b8" font-size="11">{{ $minValue < 0 ? '-'.$money(abs($minValue)) : '$0.00' }}</text>

                        <polygon points="{{ $chartAreaPoints }}" fill="url(#performance-area)"></polygon>
                        <polyline points="{{ $chartPoints }}" fill="none" stroke="{{ $lineColor }}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></polyline>

                        @foreach ($performancePoints as $index => $point)
                            @php
                                $pointColor = $point['result'] === 'Profit' ? '#4ade80' : '#f87171';
                                $amountLabel = ($point['amount'] >= 0 ? '+' : '-').$money(abs((float) $point['amount']));
                                $runningLabel = ((float) $point['cumulative'] >= 0 ? '+' : '-').$money(abs((float) $point['cumulative']));
                            @endphp
                            <circle cx="{{ $chartCoordinates[$index]['x'] }}" cy="{{ $chartCoordinates[$index]['y'] }}" r="4" fill="{{ $pointColor }}" stroke="#ffffff" stroke-width="1.5">
                                <title>{{ $point['date'] }}: {{ $point['result'] }} {{ $amountLabel }} | Running {{ $runningLabel }}</title>
                            </circle>
                        @endforeach

                        @foreach ($performancePoints as $index => $point)
                            @if ($index % $labelStep === 0 || $loop->last)
                                <text x="{{ $chartCoordinates[$index]['x'] }}" y="{{ $chartHeight - 2 }}" fill="#94a3b8" font-size="10" text-anchor="middle">{{ $point['label'] }}</text>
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

        <section class="rounded-2xl border border-white/10 bg-[#003049] p-5">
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

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($primaryMetrics as $metric)
                <a href="{{ $metric['href'] }}" class="group relative overflow-hidden rounded-2xl bg-[#1d3557] p-5 transition hover:-translate-y-0.5 hover:bg-[#254267]">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-300">{{ $metric['label'] }}</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-[#0CA24B]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $metric['icon'] }}"></path></svg>
                        </span>
                    </div>
                    <p class="mt-5 text-2xl font-bold text-white">{{ $metric['value'] }}</p>
                    <span class="absolute bottom-4 right-4 text-[#0CA24B] transition group-hover:translate-x-1">&rarr;</span>
                </a>
            @endforeach
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @foreach ($secondaryMetrics as $metric)
                <a href="{{ $metric['href'] }}" class="group relative overflow-hidden rounded-2xl bg-[#1d3557] p-5 transition hover:-translate-y-0.5 hover:bg-[#254267]">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-300">{{ $metric['label'] }}</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-[#0CA24B]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $metric['icon'] }}"></path></svg>
                        </span>
                    </div>
                    <p class="mt-5 text-xl font-bold text-white">{{ $metric['value'] }}</p>
                    <span class="absolute bottom-4 right-4 text-[#0CA24B] transition group-hover:translate-x-1">&rarr;</span>
                </a>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="rounded-2xl border border-white/10 bg-[#003049] p-5">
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

            <section class="rounded-2xl border border-white/10 bg-[#003049] p-5">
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

        <section class="rounded-2xl border border-white/10 bg-[#003049] p-5 xl:hidden">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#1d3557] text-2xl font-bold text-[#0CA24B]">{{ strtoupper(substr($user?->name ?? 'User', 0, 1)) }}</div>
                <div>
                    <h2 class="text-lg font-bold text-white">Hi, {{ $user?->name }}</h2>
                    <p class="text-xs text-slate-300">Investor - <span>No Subscriptions Yet</span></p>
                    <p class="text-xs text-slate-300">Trader Being Copied: <span class="italic">No Trader Copied Yet</span></p>
                </div>
            </div>
            <div class="mt-5 rounded-xl bg-[#1d3557] p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-300">All Wallets in USD</p>
                <div class="mt-4 flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <p class="text-2xl font-bold text-white">{{ $money($user?->main_balance) }}</p>
                        <p class="text-xs text-slate-300">Main Wallet</p>
                    </div>
                    <span class="rounded-full bg-[#0CA24B]/20 px-3 py-1 text-xs font-bold text-[#4ade80]">USD</span>
                </div>
                <div class="mt-4 flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-white">{{ $money($user?->profit_balance) }}</p>
                        <p class="text-xs text-slate-300">Profit Wallet</p>
                    </div>
                    <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-slate-200">PROFIT</span>
                </div>
            </div>
            <div class="mt-5 grid grid-cols-3 gap-3">
                <a href="{{ route('deposit') }}" class="rounded-xl bg-[#0CA24B] px-3 py-3 text-center text-xs font-bold text-white">Deposit</a>
                <a href="{{ route('investment.plan') }}" class="rounded-xl bg-[#ff7e3d] px-3 py-3 text-center text-xs font-bold text-white">Plans</a>
                <a href="{{ route('withdraw') }}" class="rounded-xl border border-white/20 px-3 py-3 text-center text-xs font-bold text-white">Withdraw</a>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#1d3557] xl:hidden">
            <div class="border-b border-white/10 px-5 py-4">
                <h2 class="text-lg font-bold text-white">Tickers</h2>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7c948] text-xs font-bold uppercase text-slate-900">
                    <tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">Ticker</th><th class="px-4 py-3">Position</th><th class="px-4 py-3">Result</th></tr>
                </thead>
                <tbody>
                    <tr><td colspan="100%" class="px-4 py-6 text-center text-slate-300">No Data Found</td></tr>
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.user>
