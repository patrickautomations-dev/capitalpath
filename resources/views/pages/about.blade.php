<x-layouts.public title="CapitalPath LLC - About">
    <x-page-hero title="About CapitalPath" crumb="About" />

    @php
        $principles = [
            ['title' => 'Clarity before action', 'description' => 'Plan terms, request status and balance effects should be readable before you commit capital.'],
            ['title' => 'One source of truth', 'description' => 'Your wallet, investments, copy requests and history all connect to the same dashboard.'],
            ['title' => 'Measured growth', 'description' => 'We favour defined plans and boundaries over vague promises or unexplained results.'],
            ['title' => 'Support that follows through', 'description' => 'Tickets and contact requests stay connected to the team that can review them.'],
        ];
        $pillars = [
            ['Investments', 'Plan-based investing with visible minimum, maximum, duration, ROI and capital-back terms.'],
            ['Copy trading', 'Trader profiles, premium signals through the optional Elite add-on and a user-defined stop loss.'],
            ['Reporting', 'Performance from accepted outcomes and a signed history ledger for every capital event.'],
            ['Requests', 'Deposits, withdrawals, investments and verification handled through a visible review flow.'],
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Who we are</p>
                <h2 class="mt-4 text-3xl font-bold text-white">A workspace for deliberate investors</h2>
                <p class="mt-5 leading-8 text-slate-300">CapitalPath is an investment platform built around a simple idea: investors should be able to see where their capital is, why it moved and what happens next. We bring plan investing, copy trading and reporting into one consistent interface.</p>
                <p class="mt-4 leading-8 text-slate-300">The experience mirrors the clarity of the dashboard: solid cards, direct language and no hidden steps between a decision and its result. Whether you are funding a wallet, reviewing a trader or checking a profit entry, the same structure applies.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('how.it.works') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white">How it works</a>
                    <a href="{{ route('contact') }}" class="rounded-lg border border-white/20 px-6 py-3 text-sm font-bold text-white">Talk to us</a>
                </div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#003049] p-5 sm:p-7">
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
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">What we built</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Four connected parts</h2>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($pillars as $pillar)
                    <article class="rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                        <div class="h-1 w-10 bg-[#0CA24B]"></div>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $pillar[0] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-300">{{ $pillar[1] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Our principles</p>
                <h2 class="mt-4 text-3xl font-bold text-white">How we make decisions</h2>
                <p class="mt-4 leading-8 text-slate-300">These principles guide the product, the review workflow and the way we explain results to clients.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($principles as $principle)
                    <div class="rounded-xl border border-white/10 bg-[#1d3557] p-5">
                        <h3 class="text-sm font-bold text-white">{{ $principle['title'] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-300">{{ $principle['description'] }}</p>
                    </div>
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
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white">Join CapitalPath</a>
        </div>
    </section>
</x-layouts.public>
