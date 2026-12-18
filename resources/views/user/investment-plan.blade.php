<x-layouts.user title="Investment Plans">
    @php
        $balance = (float) (Auth::user()?->main_balance ?? 0);
    @endphp

    <div class="space-y-6">
        <section class="rounded-2xl border border-white/10 bg-[#003049] p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Choose a plan</h2>
                    <p class="mt-1 text-xs text-slate-400">Review every term before you submit an investment request. Minimum investment is $1,000.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-[#1d3557] px-4 py-3 sm:text-right">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Available balance</p>
                    <p class="mt-1 text-xl font-bold text-white">{{ '$'.number_format($balance, 2) }}</p>
                </div>
            </div>

            @error('balance')
                <div class="mt-5 rounded-xl border border-red-400/40 bg-red-400/10 px-4 py-3 text-sm text-red-300">{{ $message }}</div>
            @enderror

            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($plans as $plan)
                    <article class="flex flex-col rounded-2xl border p-5 {{ isset($plan['badge']) ? 'border-[#0CA24B] bg-[#1d3557]' : 'border-white/10 bg-[#1d3557]' }}">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-base font-bold tracking-wide text-white">{{ $plan['name'] }}</h3>
                            @if (isset($plan['badge']))
                                <span class="shrink-0 rounded-full bg-[#ff7e3d] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">{{ $plan['badge'] }}</span>
                            @endif
                        </div>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-300">Minimum</dt>
                                <dd class="font-bold text-white">{{ $plan['minimum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-300">Maximum</dt>
                                <dd class="font-bold text-white">{{ $plan['maximum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-300">Contract Lasts For</dt>
                                <dd class="font-bold text-white">{{ $plan['duration'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-300">ROI</dt>
                                <dd class="font-bold text-[#4ade80]">{{ $plan['roi'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-300">Capital Back</dt>
                                <dd class="font-bold {{ $plan['capital_back'] === 'YES' ? 'text-[#4ade80]' : 'text-amber-300' }}">{{ $plan['capital_back'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-auto space-y-3 pt-6">
                            <a href="{{ route('deposit', ['plan' => $plan['key']]) }}" class="block rounded-lg bg-[#FF1493] py-3 text-center text-sm font-bold text-white transition hover:bg-[#d90f7f]">Invest with new deposit</a>
                            <button type="button" data-invest-balance="investment-amount-{{ $plan['key'] }}" class="w-full rounded-lg border border-white/20 py-3 text-center text-sm font-bold text-white transition hover:border-[#FF1493] hover:text-[#FF69B4]">Invest using balance</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        @foreach ($plans as $plan)
            <div id="investment-amount-{{ $plan['key'] }}" data-invest-panel @if ($errors->has('amount') && old('plan') === $plan['key']) data-invest-auto-open @endif aria-hidden="true" class="fixed inset-0 z-[150] hidden">
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" data-invest-close></div>
                <div data-invest-sheet role="dialog" aria-modal="true" aria-labelledby="investment-amount-title-{{ $plan['key'] }}" class="absolute inset-x-0 top-0 -translate-y-full border-b border-white/10 bg-[#0b1220] px-4 pb-6 pt-6 opacity-0 shadow-2xl transition-all duration-300 ease-out sm:px-6">
                    <div class="mx-auto max-w-xl">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 id="investment-amount-title-{{ $plan['key'] }}" class="text-lg font-bold text-white">Invest in {{ $plan['name'] }}</h3>
                                <p class="mt-1 text-sm text-slate-300">Enter the amount you want to invest.</p>
                            </div>
                            <button type="button" data-invest-close aria-label="Close investment amount" class="rounded-lg border border-white/10 px-3 py-1 text-xl leading-none text-slate-300 transition hover:border-white/30 hover:text-white">×</button>
                        </div>
                        <form method="POST" action="{{ route('invest.submit') }}" class="mt-5 space-y-4">
                            @csrf
                            <input type="hidden" name="plan" value="{{ $plan['key'] }}">
                            <input type="hidden" name="funding" value="balance">
                            <label class="block text-left">
                                <span class="text-xs font-semibold text-slate-300">Investment amount</span>
                                <span class="relative mt-2 block">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                                    <input type="number" name="amount" min="{{ $plan['minimum'] }}" max="{{ $plan['maximum'] }}" step="0.01" inputmode="decimal" value="{{ old('plan') === $plan['key'] ? old('amount') : '' }}" placeholder="{{ $plan['minimum_label'] }}" class="w-full rounded-lg border border-white/10 bg-[#1d3557] py-3 pl-8 pr-3 text-sm text-white placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30" required>
                                </span>
                            </label>
                            @error('amount')
                                @if (old('plan') === $plan['key'])
                                    <p class="text-xs text-red-300">{{ $message }}</p>
                                @endif
                            @enderror
                            <div class="flex flex-col gap-3 sm:flex-row">
                                <button type="button" data-invest-close class="order-2 rounded-lg border border-white/20 py-3 text-sm font-bold text-white transition hover:border-white/40 sm:order-1">Cancel</button>
                                <button type="submit" class="order-1 rounded-lg bg-[#FF1493] py-3 text-sm font-bold text-white transition hover:bg-[#d90f7f] sm:order-2">Submit investment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <section class="rounded-2xl border border-white/10 bg-[#003049] p-5">
            <div class="grid gap-6 sm:grid-cols-3">
                <div>
                    <h3 class="text-sm font-bold text-white">Plan clarity</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-300">Every term is shown before you submit a request.</p>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">One wallet</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-300">Your available balance funds plans and copy trading.</p>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Visible outcomes</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-300">Accepted results appear in performance and history.</p>
                </div>
            </div>
        </section>
    </div>
</x-layouts.user>
