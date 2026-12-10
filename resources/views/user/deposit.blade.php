<x-layouts.user title="Fund Your Account">
    @php
        $selectedMethod = old('method', $wallets->first()?->code);
        $selectedPlan = $selectedPlan ?? null;
        $suggestedAmount = old('amount', $selectedPlan['minimum'] ?? null);
        $minimumAmount = $selectedPlan['minimum'] ?? 0.01;
        $coinIcons = [
            'USDT' => 'images/coins/usdt.png',
            'ETH' => 'images/coins/ethereum.png',
            'BTC' => 'images/coins/bitcoin.png',
            'BNB' => 'images/coins/bnb.png',
        ];
    @endphp

    <div class="mx-auto max-w-6xl">
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(280px,1fr)]">
            <section class="min-w-0 rounded-2xl border border-white/10 bg-[#003049] p-5 sm:p-7">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Deposit</p>
                    <p class="mt-1 text-xs text-slate-300">Enter any amount and choose a payment method to continue.</p>
                    @if ($selectedPlan)
                        <p class="mt-2 rounded-lg border border-[#0CA24B]/40 bg-[#0CA24B]/10 px-3 py-2 text-xs text-emerald-200">
                            You are depositing for the <span class="font-bold">{{ $selectedPlan['name'] }}</span>. The minimum for this plan is <span class="font-bold">{{ $selectedPlan['minimum_label'] }}</span>.
                        </p>
                    @endif
                </div>

                <form method="GET" action="{{ route('deposit.payment') }}" class="mt-6 space-y-6">
                    @if ($selectedPlan)
                        <input type="hidden" name="plan" value="{{ $selectedPlan['key'] }}">
                    @endif
                    <div>
                        <label for="amount" class="mb-2 block text-sm font-bold text-white">Enter Amount</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                            <input id="amount" name="amount" type="number" min="{{ $minimumAmount }}" step="0.01" value="{{ $suggestedAmount }}" placeholder="Enter Amount" required class="w-full rounded-lg border border-white/10 bg-[#1d3557] py-3 pl-8 pr-4 text-sm text-white placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30">
                        </div>
                        <p class="mt-2 text-xs text-slate-400">
                            @if ($selectedPlan)
                                Minimum deposit for this plan is {{ $selectedPlan['minimum_label'] }}.
                            @else
                                You can deposit any amount you want.
                            @endif
                        </p>
                        @error('amount') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-white">Choose payment method from the list below</h3>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @forelse ($wallets as $wallet)
                                <label class="block cursor-pointer">
                                    <input type="radio" name="method" value="{{ $wallet->code }}" class="peer sr-only" required @checked($selectedMethod === $wallet->code)>

                                    <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#1d3557] px-4 py-3 transition hover:border-white/25 peer-checked:[&_svg]:opacity-100 peer-checked:border-[#0CA24B] peer-checked:bg-[#0CA24B]/10 peer-checked:ring-1 peer-checked:ring-[#0CA24B]/40">
                                        <span class="flex min-w-0 items-center gap-3">
                                            <img src="{{ asset($coinIcons[$wallet->currency] ?? 'images/coins/usdt.png') }}" alt="{{ $wallet->currency }}" class="h-7 w-7 rounded-full">
                                            <span class="min-w-0">
                                                <span class="block text-sm font-bold text-white">{{ $wallet->currency }}</span>
                                                <span class="block truncate text-[11px] text-slate-400">{{ $wallet->network }}</span>
                                            </span>
                                        </span>

                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded border border-white/30 bg-transparent">
                                            <svg class="h-3.5 w-3.5 text-white opacity-0 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"></path></svg>
                                        </span>
                                    </div>
                                </label>
                            @empty
                                <p class="rounded-xl border border-white/10 bg-[#1d3557] px-4 py-6 text-center text-sm text-slate-300 sm:col-span-2">No wallet addresses configured.</p>
                            @endforelse
                        </div>

                        @error('method') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-[#315cf0] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#2549c4]" @disabled($wallets->isEmpty())>Proceed to Payment</button>
                </form>
            </section>

            <aside class="min-w-0 space-y-4">
                <div class="rounded-2xl border border-white/10 bg-[#003049] p-5">
                    <div class="rounded-xl border border-[#315cf0] bg-[#1d3557] p-4 shadow-sm">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">TOTAL DEPOSIT</p>
                        <p class="mt-2 text-2xl font-bold text-white">${{ number_format($totalDeposit, 2) }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-[#003049] px-5 py-4">
                    <a href="{{ route('user.history') }}" class="flex items-center justify-between text-sm font-semibold text-slate-200 transition hover:text-white">
                        View deposit history
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.user>
