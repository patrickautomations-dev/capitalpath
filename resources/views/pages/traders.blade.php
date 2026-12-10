<x-layouts.user title="All Strategies">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#003049] p-4">
            <div>
                <h2 class="text-lg font-bold text-white">All Strategies</h2>
                <p class="mt-1 text-xs text-slate-400">Review a strategy, enter your trade amount and start investing.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-1 rounded-lg border border-white/20 px-3 py-2 text-xs font-bold text-slate-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                    Back
                </a>
                <button id="open-agreement" type="button" class="rounded-lg bg-[#ff7e3d] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#e96d31]">Copy Trading Agreement</button>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-xl border border-[#0CA24B]/40 bg-[#0CA24B]/10 px-4 py-3 text-sm text-emerald-200">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="mt-5 rounded-2xl border border-white/10 bg-[#1d3557] p-4 sm:p-6">
            <form method="POST" action="{{ route('traders.search') }}" class="grid gap-3 sm:grid-cols-[1fr_auto]">
                @csrf
                <input type="text" name="trader_name" value="{{ $search }}" placeholder="Search Trader to Copy..." required class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30">
                <button type="submit" class="rounded-lg bg-[#FF1493] px-8 py-3 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Search</button>
            </form>

            @error('trader_name')
                <p class="mt-3 text-xs text-red-300">{{ $message }}</p>
            @enderror

            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($traders as $trader)
                    @php
                        $handle = $trader['handle'] ?? '@'.str_replace(' ', '', $trader['name']);
                        $investors = (int) str_replace(',', '', $trader['copiers']);
                        $totalInvestments = $investors * 1000;
                    @endphp

                    <article class="flex h-full flex-col rounded-xl border border-white/10 bg-[#0D2B40] p-4 shadow-none">
                        <div class="flex items-start gap-3">
                            @if (! empty($trader['image']) && file_exists(public_path('images/traders/'.$trader['image'])))
                                <img src="{{ asset('images/traders/'.$trader['image']) }}" alt="{{ $trader['name'] }}" class="h-14 w-14 shrink-0 rounded-lg object-cover">
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[#FF1493] text-lg font-bold text-white">{{ strtoupper(Str::substr($trader['name'], 0, 1)) }}</div>
                            @endif
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-white">{{ $trader['name'] }}</p>
                                <p class="truncate text-xs text-slate-400">({{ $handle }})</p>
                                <p class="mt-1 text-[11px] text-slate-400">Min. $1,000</p>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2 text-center text-[11px] sm:grid-cols-3">
                            <div class="rounded-lg bg-[#263539] px-2 py-3">
                                <p class="text-slate-300">1M Return</p>
                                <p class="mt-1 font-bold text-white">{{ $trader['return_rate'] }}</p>
                            </div>
                            <div class="rounded-lg bg-[#263539] px-2 py-3">
                                <p class="text-slate-300">Investors</p>
                                <p class="mt-1 font-bold text-white">{{ $trader['copiers'] }}</p>
                            </div>
                            <div class="rounded-lg bg-[#263539] px-2 py-3">
                                <p class="text-slate-300">Leverage</p>
                                <p class="mt-1 font-bold text-white">1</p>
                            </div>
                            <div class="rounded-lg bg-[#263539] px-2 py-3">
                                <p class="text-slate-300">Trading Fees</p>
                                <p class="mt-1 font-bold text-white">10%</p>
                            </div>
                            <div class="rounded-lg bg-[#263539] px-2 py-3">
                                <p class="text-slate-300">Min. Investment</p>
                                <p class="mt-1 font-bold text-white">$1,000</p>
                            </div>
                            <div class="rounded-lg bg-[#263539] px-2 py-3">
                                <p class="text-slate-300">Total Investments</p>
                                <p class="mt-1 font-bold text-white">${{ number_format($totalInvestments) }}</p>
                            </div>
                        </div>

                        <div class="my-4 border-t border-white/10"></div>

                        <form method="POST" action="{{ route('traders.copy') }}" class="mt-auto">
                            @csrf
                            <input type="hidden" name="trader_id" value="{{ $trader['id'] }}">
                            <label for="trader-amount-{{ $trader['id'] }}" class="mb-1 block text-xs font-bold text-white">Trade Amount</label>
                            <input id="trader-amount-{{ $trader['id'] }}" name="amount" type="number" min="1000" max="3000" step="100" value="{{ old('trader_id') == $trader['id'] ? old('amount') : '' }}" placeholder="$0" required class="w-full rounded-lg border border-white/10 bg-transparent px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30">
                            <p class="mt-1 text-[11px] text-slate-400">Minimum trade amount is $1,000 and maximum is $3,000.</p>

                            <label class="mt-3 flex items-start gap-2 text-[11px] leading-4 text-slate-300">
                                <input type="checkbox" name="agreement" value="1" required class="mt-0.5 accent-[#0CA24B]">
                                <span>I agree to the Copy Trading Agreement.</span>
                            </label>

                            <button type="submit" class="mt-3 w-full rounded-lg bg-[#FF1493] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Start Investment</button>
                        </form>

                        <a href="{{ route('viewtrader', $trader['id']) }}" class="mt-3 text-center text-xs font-semibold text-slate-300 transition hover:text-white">Trader Overview</a>
                    </article>
                @empty
                    <p class="col-span-full rounded-xl border border-white/10 bg-[#003049] px-4 py-10 text-center text-sm text-slate-300">No traders found.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div id="agreement-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/70 px-4" role="dialog" aria-modal="true" aria-labelledby="agreement-title">
        <div class="max-h-[85vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white p-6 text-slate-800 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 id="agreement-title" class="text-lg font-bold">Copy Trading Agreement</h3>
                <button id="close-agreement" type="button" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600">Close</button>
            </div>
            <div class="mt-4 space-y-4 text-sm leading-6">
                <p>The users including copiers and traders of the copy trading service must read the Copy Trading Service Agreement carefully before accepting the Agreement. By continuing to access or use the copy trading service, you consent to bear all the risks and the loss incurred as provided in the Agreement.</p>
                <p><strong>1. Copiers need to be aware of the following risks:</strong></p>
                <p>Copy trading activities may not be executed simultaneously or at all due to delayed execution of system instructions, delays in trading signals from external platforms, or other network issues. The opening price, closing price and PnL ratios of copiers may differ because of market changes and insufficient market depth.</p>
                <p><strong>2. Copiers agree that the platform has the right to adjust the Copy Trading community rules</strong>, including adjusting trader profit share, public trading information, settlement cycles, ranking rules, and trading fees.</p>
                <p><strong>3. Traders agree to comply with platform restrictions</strong> on leverage, number of copiers, trading volume, trading pair varieties, and other copy trading activities.</p>
                <p><strong>4. Prohibitions and penalties:</strong> Traders are prohibited from using multiple accounts, plagiarizing trading strategies, displaying social accounts, or increasing copiers through wash trades. Violations may reduce ranking weight, lower leverage or volume limits, or remove the trader from the list.</p>
            </div>
        </div>
    </div>

    <script>
        const agreementModal = document.getElementById('agreement-modal');

        document.getElementById('open-agreement').addEventListener('click', () => {
            agreementModal.classList.remove('hidden');
            agreementModal.classList.add('flex');
        });

        document.getElementById('close-agreement').addEventListener('click', () => {
            agreementModal.classList.add('hidden');
            agreementModal.classList.remove('flex');
        });

        agreementModal.addEventListener('click', (event) => {
            if (event.target === agreementModal) {
                agreementModal.classList.add('hidden');
                agreementModal.classList.remove('flex');
            }
        });
    </script>
</x-layouts.user>
