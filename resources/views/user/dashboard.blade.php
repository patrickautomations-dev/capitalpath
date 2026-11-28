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

    <style>
        .tradingview-widget-copyright { font-size: 11px; text-align: right; color: #94a3b8; }
        .tradingview-widget-copyright a { color: #38bdf8; }
    </style>

    <div class="space-y-6">
        <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#003049]">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-3">
                <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-slate-300">Live Markets</h2>
                <span class="rounded-full bg-[#0CA24B]/20 px-3 py-1 text-[10px] font-bold text-[#4ade80]">LIVE</span>
            </div>
            <div class="flex gap-8 overflow-x-auto px-5 py-4 text-sm">
                @foreach ($tickers as $ticker)
                    <div class="flex min-w-max items-center gap-3">
                        <span class="font-semibold text-white">{{ $ticker[0] }}</span>
                        <span class="text-slate-300">{{ $ticker[1] }}</span>
                        <span class="font-bold {{ str_starts_with($ticker[2], '+') ? 'text-[#4ade80]' : 'text-red-400' }}">{{ $ticker[2] }}</span>
                    </div>
                @endforeach
            </div>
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
