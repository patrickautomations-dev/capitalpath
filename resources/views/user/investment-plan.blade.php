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
                            <form method="POST" action="{{ route('invest.submit') }}">
                                @csrf
                                <input type="hidden" name="plan" value="{{ $plan['key'] }}">
                                <input type="hidden" name="funding" value="balance">
                                <button type="submit" class="w-full rounded-lg border border-white/20 py-3 text-sm font-bold text-white transition hover:border-[#FF1493] hover:text-[#FF69B4]">Invest using balance</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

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
