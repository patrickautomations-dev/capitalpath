<x-layouts.user title="Top Traders">
    <div class="mx-auto max-w-6xl">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#003049] p-4">
            <h2 class="text-lg font-bold text-white">Top Traders</h2>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-1 rounded-lg border border-white/20 px-3 py-2 text-xs font-bold text-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                Back
            </a>
        </div>

        <section class="mt-5 rounded-2xl border border-white/10 bg-[#1d3557] p-6">
            <div class="text-center">
                <button id="open-agreement" type="button" class="rounded-lg bg-[#ff7e3d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#e96d31]">
                    Read Our Copy Trading Agreement
                    <span class="ml-1">!</span>
                </button>
            </div>

            <form method="POST" action="{{ route('traders.search') }}" class="mt-6 grid gap-3 sm:grid-cols-[1fr_auto]">
                @csrf
                <input type="text" name="trader_name" value="{{ $search }}" placeholder="Search Trader to Copy..." required class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30">
                <button type="submit" class="rounded-lg bg-[#0CA24B] px-8 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Search</button>
            </form>

            @error('trader_name')
                <p class="mt-3 text-xs text-red-300">{{ $message }}</p>
            @enderror

            <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($traders as $trader)
                    <article class="flex h-full flex-col rounded-xl border border-white/10 bg-[#003049] p-5 text-center">
                        <img src="{{ asset('images/traders/'.$trader['image']) }}" alt="{{ $trader['name'] }}" class="mx-auto h-20 w-20 rounded-full object-cover">
                        <h3 class="mt-3 font-bold text-white">{{ $trader['name'] }}</h3>

                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <strong class="block text-white">{{ $trader['return_rate'] }}</strong>
                                <span class="text-xs text-slate-400">Return Rate</span>
                            </div>
                            <div>
                                <strong class="block text-white">{{ $trader['followers'] }}</strong>
                                <span class="text-xs text-slate-400">Followers</span>
                            </div>
                            <div>
                                <strong class="block text-white">{{ $trader['copiers'] }}</strong>
                                <span class="text-xs text-slate-400">Copiers</span>
                            </div>
                            <div>
                                <strong class="block text-white">{{ $trader['accuracy'] }}</strong>
                                <span class="text-xs text-slate-400">Accuracy</span>
                            </div>
                        </div>

                        <div class="mt-auto grid gap-2 pt-5 sm:grid-cols-2">
                            <a href="{{ route('viewtrader', $trader['id']) }}" class="rounded-lg bg-[#315cf0] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#2549c4]">Trader Overview</a>
                            <button type="button" data-copy-trader-button data-trader-id="{{ $trader['id'] }}" data-trader-name="{{ $trader['name'] }}" data-trader-image="{{ asset('images/traders/'.$trader['image']) }}" data-trader-return="{{ $trader['return_rate'] }}" data-trader-accuracy="{{ $trader['accuracy'] }}" class="w-full rounded-lg bg-[#0CA24B] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#0b8a40]">Copy This Trader</button>
                        </div>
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

    <x-copy-trader-modal />
</x-layouts.user>
