<x-layouts.public title="CapitalPath LLC - About">
    <x-page-hero title="About CapitalPath" crumb="About" />

    @php
        $principles = [
            ['title' => 'Clarity before action', 'description' => 'Plan terms, request status and balance effects should be readable before you commit capital.', 'icon' => 'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z'],
            ['title' => 'One source of truth', 'description' => 'Your wallet, investments, copy requests and history all connect to the same dashboard.', 'icon' => 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['title' => 'Measured growth', 'description' => 'We favour defined plans and boundaries over vague promises or unexplained results.', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['title' => 'Support that follows through', 'description' => 'Tickets and contact requests stay connected to the team that can review them.', 'icon' => 'M4 5h16v11H8l-4 4z'],
        ];
        $pillars = [
            ['Investments', 'Plan-based investing with visible minimum, maximum, duration, ROI and capital-back terms.', 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['Copy trading', 'Trader profiles, premium signals through the optional Elite add-on and a user-defined stop loss.', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87'],
            ['Reporting', 'Performance from accepted outcomes and a signed history ledger for every capital event.', 'M5 4h14v16H5zM8 9h8M8 13h5'],
            ['Requests', 'Deposits, withdrawals, investments and verification handled through a visible review flow.', 'M9 5h6M9 12h6M9 19h6M5 5h.01M5 12h.01M5 19h.01'],
        ];
    @endphp

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Who we are</p>
                    <h2 class="mt-4 text-3xl font-bold text-[#003049] sm:text-4xl">A workspace for deliberate investors</h2>
                    <p class="mt-5 leading-8 text-slate-600">CapitalPath is an investment platform built around a simple idea: investors should be able to see where their capital is, why it moved and what happens next. We bring plan investing, copy trading and reporting into one consistent interface.</p>
                    <p class="mt-4 leading-8 text-slate-600">The experience mirrors the clarity of the dashboard: direct language, visible records and no hidden steps between a decision and its result. Whether you are funding a wallet, reviewing a trader or checking a profit entry, the same structure applies.</p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('how.it.works') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">How it works</a>
                        <a href="{{ route('contact') }}" class="rounded-lg border border-slate-300 px-6 py-3 text-sm font-bold text-[#003049] transition hover:border-[#003049]">Talk to us</a>
                    </div>
                </div>
                <div class="rounded-3xl bg-[#003049] p-5 shadow-2xl sm:p-7">
                    <img src="{{ asset('images/el-2.png') }}" alt="CapitalPath growth" class="w-full rounded-xl border border-white/10 object-cover">
                    <div class="mt-5 grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-[#1d3557] p-5">
                            <p class="text-2xl font-bold text-white">24/7</p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">Support access</p>
                        </div>
                        <div class="rounded-xl bg-[#1d3557] p-5">
                            <p class="text-2xl font-bold text-white">$1,000</p>
                            <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">Minimum plan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">What we built</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Four connected parts</h2>
                <p class="mt-4 leading-8 text-slate-600">Each part of the platform connects back to the same wallet, review flow and history ledger.</p>
            </div>
            <div class="mt-12 grid gap-10 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($pillars as $pillar)
                    <article class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $pillar[2] }}"></path></svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-[#003049]">{{ $pillar[0] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $pillar[1] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Our principles</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">How we make decisions</h2>
                <p class="mt-4 leading-8 text-slate-600">These principles guide the product, the review workflow and the way we explain results to clients.</p>
            </div>
            <div class="mt-12 grid gap-10 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($principles as $principle)
                    <article class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $principle['icon'] }}"></path></svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-[#003049]">{{ $principle['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $principle['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">See the platform for yourself</h2>
                <p class="mt-2 text-sm text-slate-300">Review the plans, copy trading rules and market tools before you decide.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Join CapitalPath</a>
        </div>
    </section>
</x-layouts.public>
