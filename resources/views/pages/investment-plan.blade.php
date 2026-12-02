<x-layouts.public title="CapitalPath LLC - Investment Plans">
    <x-page-hero title="Investment plans" crumb="Investment Plans" />

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Choose a plan</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Choose a plan that fits your goals</h2>
                <p class="mt-4 text-sm leading-7 text-slate-600">Transparent returns, flexible terms, and a dashboard built to keep every investment easy to follow. Minimum investment is $1,000.</p>
            </div>

            @error('balance')
                <div class="mx-auto mt-6 max-w-3xl rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">{{ $message }}</div>
            @enderror

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($plans as $plan)
                    <article class="rounded-2xl border p-6 {{ isset($plan['badge']) ? 'border-[#0CA24B] bg-white shadow-sm' : 'border-slate-200 bg-white' }}">
                        @if (isset($plan['badge']))
                            <span class="inline-flex rounded-full bg-[#ff7e3d] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">{{ $plan['badge'] }}</span>
                        @endif

                        <h3 class="mt-4 text-lg font-bold tracking-wide text-[#003049]">{{ $plan['name'] }}</h3>
                        <p class="mt-4 text-xs text-slate-500">Your Balance: ₦{{ number_format((float) (Auth::user()?->main_balance ?? 0), 0) }}</p>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3">
                                <dt class="text-slate-600">Minimum</dt>
                                <dd class="font-bold text-[#003049]">{{ $plan['minimum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3">
                                <dt class="text-slate-600">Maximum</dt>
                                <dd class="font-bold text-[#003049]">{{ $plan['maximum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3">
                                <dt class="text-slate-600">Contract Lasts For</dt>
                                <dd class="font-bold text-[#003049]">{{ $plan['duration'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3">
                                <dt class="text-slate-600">ROI</dt>
                                <dd class="font-bold text-[#087F3C]">{{ $plan['roi'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-600">Capital Back</dt>
                                <dd class="font-bold {{ $plan['capital_back'] === 'YES' ? 'text-[#087F3C]' : 'text-amber-600' }}">{{ $plan['capital_back'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-7 space-y-3">
                            <a href="{{ route('deposit', ['plan' => $plan['key']]) }}" class="block rounded-lg bg-[#0CA24B] py-3 text-center text-sm font-bold text-white transition hover:bg-[#0b8a40]">Invest with new deposit</a>
                            <form method="POST" action="{{ route('invest.submit') }}">
                                @csrf
                                <input type="hidden" name="plan" value="{{ $plan['key'] }}">
                                <input type="hidden" name="funding" value="balance">
                                <button type="submit" class="w-full rounded-lg border border-slate-300 py-3 text-sm font-bold text-[#003049] transition hover:border-[#0CA24B] hover:text-[#087F3C]">Invest using balance</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid gap-10 sm:grid-cols-3">
                @foreach ([['Plan clarity', 'Every term is shown before you submit a request.', 'M5 4h14v16l-3-2-4 2-4-2-3 2zM9 9h6M9 13h4'], ['One wallet', 'Your available balance funds plans and copy trading.', 'M4 7h16v13H4zM4 10h16M8 15h4'], ['Visible outcomes', 'Accepted results appear in performance and history.', 'M4 19V9m5 10V5m5 14v-7m5 7V7']] as $item)
                    <div class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $item[2] }}"></path></svg>
                        </div>
                        <h3 class="mt-5 text-base font-bold text-[#003049]">{{ $item[0] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-600">{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Choose a plan, then keep every term visible</h2>
                <p class="mt-2 text-sm text-slate-300">Compare the minimum, maximum, duration, ROI and capital-back terms before you invest.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Create your account</a>
        </div>
    </section>
</x-layouts.public>
