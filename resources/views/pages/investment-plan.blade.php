<x-layouts.app title="CapitalPath LLC - Investment Plans">
    <div class="min-h-screen bg-[#08090d] text-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex rounded-full border border-[#0CA24B]/30 bg-[#0CA24B]/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">Investment plans</span>
                <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">Choose a plan that fits your goals</h1>
                <p class="mt-4 text-sm leading-7 text-slate-400">Transparent returns, flexible terms, and a dashboard built to keep every investment easy to follow. Minimum investment is $1,000.</p>
            </div>

            @error('balance')
                <div class="mx-auto mt-6 max-w-3xl rounded-xl border border-red-500/40 bg-red-500/10 px-5 py-4 text-sm text-red-300">{{ $message }}</div>
            @enderror

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($plans as $plan)
                    <article class="rounded-2xl border p-6 shadow-2xl {{ isset($plan['badge']) ? 'border-[#0CA24B] bg-[#003049] ring-2 ring-[#0CA24B]/30' : 'border-white/10 bg-[#1d3557]' }}">
                        @if (isset($plan['badge']))
                            <span class="inline-flex rounded-full bg-[#ff7e3d] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">{{ $plan['badge'] }}</span>
                        @endif

                        <h2 class="mt-4 text-lg font-bold tracking-wide text-white">{{ $plan['name'] }}</h2>
                        <p class="mt-4 text-xs text-slate-400">Your Balance: ₦{{ number_format((float) (Auth::user()?->main_balance ?? 0), 0) }}</p>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-400">Minimum</dt>
                                <dd class="font-bold text-white">{{ $plan['minimum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-400">Maximum</dt>
                                <dd class="font-bold text-white">{{ $plan['maximum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-400">Contract Lasts For</dt>
                                <dd class="font-bold text-white">{{ $plan['duration'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                <dt class="text-slate-400">ROI</dt>
                                <dd class="font-bold text-[#4ade80]">{{ $plan['roi'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400">Capital Back</dt>
                                <dd class="font-bold {{ $plan['capital_back'] === 'YES' ? 'text-[#4ade80]' : 'text-amber-300' }}">{{ $plan['capital_back'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-7 space-y-3">
                            <a href="{{ route('deposit', ['plan' => $plan['key']]) }}" class="block rounded-lg bg-[#0CA24B] py-3 text-center text-sm font-bold text-white transition hover:bg-[#0b8a40]">Invest with new deposit</a>
                            <form method="POST" action="{{ route('invest.submit') }}">
                                @csrf
                                <input type="hidden" name="plan" value="{{ $plan['key'] }}">
                                <input type="hidden" name="funding" value="balance">
                                <button type="submit" class="w-full rounded-lg border border-white/20 py-3 text-sm font-bold text-white transition hover:border-[#0CA24B] hover:text-[#4ade80]">Invest using balance</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>
