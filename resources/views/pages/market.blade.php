<x-layouts.public :title="'CapitalPath LLC - '.$market['name']">
    <x-page-hero :title="$market['name']" :crumb="$market['name']" parent="Trading" :parent-url="route('copy.trading')" />

    <section class="border-b border-line bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 lg:grid-cols-2 lg:px-8 lg:py-20">
            <div>
                <p class="font-script text-2xl text-brand">{{ $market['eyebrow'] }}</p>
                <h2 class="mt-2 max-w-xl font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">{{ $market['hero'] }}</h2>
                <p class="mt-5 max-w-xl text-base leading-8 text-muted">{{ $market['intro'] }}</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Get Started</a>
                    <a href="{{ route('investment.plan') }}" class="rounded-lg border border-line px-6 py-3 text-sm font-bold text-ink transition hover:border-brand hover:text-brand">View plans</a>
                </div>
                <ul class="mt-8 grid gap-3 sm:grid-cols-3">
                    @foreach ($market['highlights'] as $highlight)
                        <li class="flex items-center gap-2 text-xs font-semibold text-muted">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand/10 text-brand">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"></path></svg>
                            </span>
                            {{ $highlight }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="relative">
                <div class="overflow-hidden rounded-3xl border border-line">
                    <img src="{{ asset($market['image']) }}" alt="{{ $market['name'] }}" class="h-[420px] w-full object-cover sm:h-[500px]">
                </div>
                <div class="absolute -bottom-6 left-5 right-5 rounded-2xl bg-ink p-5 text-white shadow-2xl sm:left-auto sm:right-8 sm:w-72">
                    <p class="font-script text-2xl text-rose">Built for clarity</p>
                    <p class="mt-1 font-display text-xl font-bold">Review before you move.</p>
                    <p class="mt-2 text-sm leading-6 text-faint">Terms, balances and outcomes remain visible in one workspace.</p>
                </div>
            </div>
        </div>
    </section>

    @foreach ($market['sections'] as $section)
        <section class="border-b border-line {{ $loop->even ? 'bg-mist' : 'bg-white' }}">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 lg:grid-cols-[1.05fr_0.95fr] lg:px-8">
                <div class="{{ $loop->even ? 'lg:order-2' : '' }}">
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand">0{{ $loop->iteration }}</p>
                    <h2 class="mt-3 font-display text-3xl font-bold text-ink sm:text-4xl">{{ $section['title'] }}</h2>
                    <div class="mt-5 space-y-4 text-base leading-8 text-muted">
                        @foreach ($section['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    @if (isset($section['bullets']))
                        <ul class="mt-6 space-y-4">
                            @foreach ($section['bullets'] as $bullet)
                                <li class="flex items-start gap-3 text-sm leading-7 text-muted">
                                    <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"></path></svg>
                                    </span>
                                    {{ $bullet }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div class="{{ $loop->even ? 'lg:order-1' : '' }}">
                    <div class="overflow-hidden rounded-3xl border border-line bg-ink">
                        <img src="{{ asset($market['secondary_image']) }}" alt="{{ $market['name'] }} overview" class="h-[360px] w-full object-cover sm:h-[440px]">
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    <section class="bg-ink">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-16 sm:flex-row sm:items-center lg:px-8">
            <div>
                <p class="font-script text-2xl text-rose">Choose your next step</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-white">See the plans and choose what fits.</h2>
                <p class="mt-2 text-sm text-faint">Review the terms before you commit any capital.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-brand px-7 py-3.5 text-sm font-bold text-white transition hover:bg-brand-dark">Create your account</a>
        </div>
    </section>
</x-layouts.public>
