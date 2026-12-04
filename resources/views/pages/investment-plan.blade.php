<x-layouts.public title="CapitalPath LLC - Investment Plans">
    <x-page-hero title="Investment plans" crumb="Investment Plans" />

    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">Choose a plan</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">Choose a plan that fits your goals</h2>
                <p class="mt-4 text-sm leading-7 text-muted">Transparent returns, flexible terms, and a dashboard built to keep every investment easy to follow. Minimum investment is $1,000.</p>
            </div>

            @error('balance')
                <div class="mx-auto mt-6 max-w-3xl rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">{{ $message }}</div>
            @enderror

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($plans as $plan)
                    <article class="rounded-2xl border p-6 {{ isset($plan['badge']) ? 'border-brand bg-white shadow-sm' : 'border-line bg-white' }}">
                        @if (isset($plan['badge']))
                            <span class="inline-flex rounded-full bg-brand px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">{{ $plan['badge'] }}</span>
                        @endif

                        <h3 class="mt-4 font-display text-xl font-bold tracking-wide text-ink">{{ $plan['name'] }}</h3>
                        <p class="mt-4 text-xs text-faint">Your Balance: ₦{{ number_format((float) (Auth::user()?->main_balance ?? 0), 0) }}</p>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 border-b border-line pb-3">
                                <dt class="text-muted">Minimum</dt>
                                <dd class="font-bold text-ink">{{ $plan['minimum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-line pb-3">
                                <dt class="text-muted">Maximum</dt>
                                <dd class="font-bold text-ink">{{ $plan['maximum_label'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-line pb-3">
                                <dt class="text-muted">Contract Lasts For</dt>
                                <dd class="font-bold text-ink">{{ $plan['duration'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-line pb-3">
                                <dt class="text-muted">ROI</dt>
                                <dd class="font-bold text-brand">{{ $plan['roi'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-muted">Capital Back</dt>
                                <dd class="font-bold {{ $plan['capital_back'] === 'YES' ? 'text-brand' : 'text-rose' }}">{{ $plan['capital_back'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-7 space-y-3">
                            <a href="{{ route('deposit', ['plan' => $plan['key']]) }}" class="block rounded-lg bg-brand py-3 text-center text-sm font-bold text-white transition hover:bg-brand-dark">Invest with new deposit</a>
                            <form method="POST" action="{{ route('invest.submit') }}">
                                @csrf
                                <input type="hidden" name="plan" value="{{ $plan['key'] }}">
                                <input type="hidden" name="funding" value="balance">
                                <button type="submit" class="w-full rounded-lg border border-line py-3 text-sm font-bold text-ink transition hover:border-brand hover:text-brand">Invest using balance</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid gap-5 sm:grid-cols-3">
                @foreach ([['Plan clarity', 'Every term is shown before you submit a request.'], ['One wallet', 'Your available balance funds plans and copy trading.'], ['Visible outcomes', 'Accepted results appear in performance and history.']] as $item)
                    <div class="rounded-2xl border border-line bg-white p-6 text-center">
                        <div class="mx-auto h-1 w-12 bg-brand"></div>
                        <h3 class="mt-5 font-display text-xl font-bold text-ink">{{ $item[0] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-muted">{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ink">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-16 sm:flex-row sm:items-center lg:px-8">
            <div>
                <p class="font-script text-2xl text-rose">Choose with the terms in view</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-white">Keep every term visible.</h2>
                <p class="mt-2 text-sm text-faint">Compare the minimum, maximum, duration, ROI and capital-back terms before you invest.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Create your account</a>
        </div>
    </section>
</x-layouts.public>
