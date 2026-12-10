<x-layouts.user title="Trader Overview">
    <div class="mx-auto max-w-5xl">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#003049] p-4">
            <h2 class="text-lg font-bold text-white">Trader Overview</h2>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-1 rounded-lg border border-white/20 px-3 py-2 text-xs font-bold text-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                Back
            </a>
        </div>

        <section class="mt-5 rounded-2xl bg-white p-6 text-slate-900 shadow-sm">
            <div class="mb-5">
                <h3 class="text-base font-bold">1. Trader Information</h3>

                <div class="mt-4 grid gap-5 md:grid-cols-[220px_1fr]">
                    <div class="trader-image mx-auto max-w-[200px] overflow-hidden rounded-lg border-4 border-slate-200">
                        @if (! empty($trader['image']) && file_exists(public_path('images/traders/'.$trader['image'])))
                            <img src="{{ asset('images/traders/'.$trader['image']) }}" alt="{{ $trader['name'] }}" class="w-full">
                        @else
                            <div class="flex aspect-square w-full items-center justify-center bg-[#FF1493] text-6xl font-bold text-white">{{ strtoupper(Str::substr($trader['name'], 0, 1)) }}</div>
                        @endif
                    </div>

                    <div class="overflow-hidden rounded-lg border border-slate-200">
                        <table class="w-full text-left text-sm">
                            <tbody class="divide-y divide-slate-200">
                                <tr class="odd:bg-slate-50"><th class="w-[30%] px-4 py-3 font-semibold">Trader Name</th><td class="px-4 py-3">{{ $trader['name'] }}</td></tr>
                                <tr><th class="px-4 py-3 font-semibold">Trading Style</th><td class="px-4 py-3">{{ $trader['trading_style'] ?? '—' }}</td></tr>
                                <tr class="odd:bg-slate-50"><th class="px-4 py-3 font-semibold">Markets Traded</th><td class="px-4 py-3">{{ $trader['markets'] ?? '—' }}</td></tr>
                                <tr><th class="px-4 py-3 font-semibold">Followers</th><td class="px-4 py-3">{{ str_replace(',', '', $trader['followers']) }}</td></tr>
                                <tr class="odd:bg-slate-50"><th class="px-4 py-3 font-semibold">Copiers</th><td class="px-4 py-3">{{ str_replace(',', '', $trader['copiers']) }}</td></tr>
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Status</th>
                                    <td class="px-4 py-3"><span class="rounded bg-green-100 px-2 py-1 text-xs font-bold text-green-700">Active</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h4 class="text-sm font-bold">Copy This Trader</h4>
                    <p class="mt-1 text-xs text-slate-500">Enter a trade amount between $1,000 and $3,000 to submit a copy request.</p>

                    <form method="POST" action="{{ route('traders.copy') }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto]">
                        @csrf
                        <input type="hidden" name="trader_id" value="{{ $trader['id'] }}">
                        <input type="number" name="amount" min="1000" max="3000" step="100" value="{{ old('trader_id') == $trader['id'] ? old('amount') : '' }}" placeholder="Trade amount" required class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30">
                        <label class="flex items-start gap-2 text-[11px] leading-4 text-slate-600 sm:col-span-2">
                            <input type="checkbox" name="agreement" value="1" required class="mt-0.5 accent-[#0CA24B]">
                            <span>I agree to the Copy Trading Agreement.</span>
                        </label>
                        <button type="submit" class="rounded-lg bg-[#FF1493] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#d90f7f] sm:col-span-2">Start Investment</button>
                    </form>

                    @error('amount') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('balance') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-5">
                <h3 class="text-base font-bold">2. Annual Performance Summary 2026</h3>
                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#315cf0] text-white"><tr><th class="px-4 py-3">Metric</th><th class="px-4 py-3">Value</th></tr></thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr><td class="px-4 py-3">Total Return (YTD)</td><td class="px-4 py-3 text-green-600">%</td></tr>
                            <tr class="odd:bg-slate-50"><td class="px-4 py-3">Annualized Return</td><td class="px-4 py-3 text-green-600">%</td></tr>
                            <tr><td class="px-4 py-3">Start Capital</td><td class="px-4 py-3">$</td></tr>
                            <tr class="odd:bg-slate-50"><td class="px-4 py-3">End Capital</td><td class="px-4 py-3">$</td></tr>
                            <tr><td class="px-4 py-3">Average Monthly Return</td><td class="px-4 py-3 text-green-600">%</td></tr>
                            <tr class="odd:bg-slate-50"><td class="px-4 py-3">Win Rate</td><td class="px-4 py-3 text-green-600">{{ $trader['accuracy'] }}</td></tr>
                            <tr><td class="px-4 py-3">Max Drawdown</td><td class="px-4 py-3 text-red-600">%</td></tr>
                            <tr class="odd:bg-slate-50"><td class="px-4 py-3">Sharpe Ratio</td><td class="px-4 py-3"></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mb-5">
                <h3 class="text-base font-bold">3. Performance Breakdown by Quarter</h3>
                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#315cf0] text-white">
                            <tr><th class="px-4 py-3">Quarter</th><th class="px-4 py-3">Return (%)</th><th class="px-4 py-3">Trades</th><th class="px-4 py-3">Largest Profit</th><th class="px-4 py-3">Largest Loss</th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <div class="mb-5">
                <h3 class="text-base font-bold">4. Monthly Performance</h3>
                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#315cf0] text-white">
                            <tr><th class="px-4 py-3">Month</th><th class="px-4 py-3">Return (%)</th><th class="px-4 py-3">Trades</th><th class="px-4 py-3">Comments</th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <div class="mb-5">
                <h3 class="text-base font-bold">5. Key Insights</h3>
                <div class="mt-4 rounded-lg border-l-4 border-[#4a90e2] bg-slate-50 p-4">
                    <ul></ul>
                </div>
            </div>

            <div>
                <h3 class="text-base font-bold">6. Risk Management Strategy</h3>
                <div class="mt-4 rounded-lg border-l-4 border-[#4a90e2] bg-slate-50 p-4">
                    <ul></ul>
                </div>
            </div>
        </section>
    </div>
</x-layouts.user>
