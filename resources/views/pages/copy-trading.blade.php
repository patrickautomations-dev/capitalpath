<x-layouts.public title="CapitalPath LLC - Copy trading">
    <x-page-hero title="Copy trading with boundaries" crumb="Copy trading" />

    @php
        $traders = [
            ['name' => 'BitBull', 'focus' => 'Crypto momentum', 'image' => 'images/traders/bitbull.jpeg', 'detail' => 'Tracks major digital assets with a measured entry approach.'],
            ['name' => 'Crypto Sage', 'focus' => 'Portfolio rotation', 'image' => 'images/traders/cryptosage26-ai.jpeg', 'detail' => 'Rebalances exposure as market conditions change.'],
            ['name' => 'Giovanni', 'focus' => 'Multi-market', 'image' => 'images/traders/giovanni-santostasi.jpeg', 'detail' => 'Combines forex and digital asset opportunities.'],
        ];
        $steps = [
            ['Review the trader', 'Open a profile and understand the strategy focus, market and reporting history before copying.'],
            ['Set your boundary', 'Choose a stop loss threshold of $1,000 or more so copied capital has a defined limit.'],
            ['Add Elite if needed', 'The optional $3,000 Elite add-on unlocks premium signals for traders who want them.'],
            ['Follow the outcome', 'Accepted profit and loss records appear in your dashboard and history ledger.'],
        ];
        $controls = [
            ['Stop loss', 'Your threshold is part of the copy request, not an afterthought.', 'M12 3l8 4v5c0 5-3.4 8.4-8 9-4.6-.6-8-4-8-9V7zM12 8v4M12 16h.01'],
            ['Single wallet', 'Copying uses the same capital wallet you use for plans and withdrawals.', 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['Visible records', 'Each accepted outcome is shown with a signed amount and running total.', 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['Admin review', 'Copy requests follow the same visible workflow as other capital actions.', 'M9 5h6M9 12h6M9 19h6M5 5h.01M5 12h.01M5 19h.01'],
        ];
    @endphp

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-[0.9fr_1.1fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">What it means</p>
                    <h2 class="mt-4 max-w-xl text-3xl font-bold text-[#003049] sm:text-4xl">Follow a strategy, keep the decision</h2>
                    <p class="mt-5 max-w-xl leading-8 text-slate-600">Copy trading lets you mirror the activity of a trader you have reviewed. CapitalPath keeps the trader profile, your request and the resulting outcomes connected so you can see exactly what you are following.</p>
                    <p class="mt-4 max-w-xl leading-8 text-slate-600">You remain in control of the boundary. A stop loss threshold of at least $1,000 must be set before copying, and the optional $3,000 Elite add-on is only added when you choose it.</p>
                </div>
                <div class="rounded-3xl bg-[#003049] p-6 shadow-2xl sm:p-8">
                    <h3 class="text-lg font-bold text-white">Copy request summary</h3>
                    <dl class="mt-5 space-y-3">
                        <div class="flex items-center justify-between rounded-xl bg-[#1d3557] px-4 py-3">
                            <dt class="text-sm text-slate-300">Trader</dt>
                            <dd class="text-sm font-bold text-white">You choose</dd>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-[#1d3557] px-4 py-3">
                            <dt class="text-sm text-slate-300">Stop loss</dt>
                            <dd class="text-sm font-bold text-white">$1,000 minimum</dd>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-[#1d3557] px-4 py-3">
                            <dt class="text-sm text-slate-300">Elite add-on</dt>
                            <dd class="text-sm font-bold text-white">Optional $3,000</dd>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-[#1d3557] px-4 py-3">
                            <dt class="text-sm text-slate-300">Funding</dt>
                            <dd class="text-sm font-bold text-white">Available balance</dd>
                        </div>
                    </dl>
                    <a href="{{ route('register') }}" class="mt-7 inline-flex rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Start copy trading</a>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Trader directory</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Review before you copy</h2>
                <p class="mt-4 leading-8 text-slate-600">Profiles are presented with clear context so your choice is based on strategy fit, not a badge alone.</p>
            </div>
            <div class="mt-12 grid gap-10 md:grid-cols-3">
                @foreach ($traders as $trader)
                    <article class="px-2 text-center">
                        <div class="flex justify-center">
                            <img src="{{ asset($trader['image']) }}" alt="{{ $trader['name'] }}" class="h-24 w-24 rounded-full object-cover ring-1 ring-slate-200">
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-[#003049]">{{ $trader['name'] }}</h3>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-[#087F3C]">{{ $trader['focus'] }}</p>
                        <p class="mt-4 text-sm leading-7 text-slate-600">{{ $trader['detail'] }}</p>
                    </article>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('register') }}" class="inline-flex rounded-lg border border-slate-300 px-5 py-3 text-sm font-bold text-[#003049] transition hover:border-[#003049]">View the full trader list</a>
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden border-y border-white/10 bg-[#003049]">
        <img src="{{ asset('images/steps-background.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-[#003049]/90"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">How to copy</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Four steps with clear limits</h2>
                <p class="mt-4 leading-8 text-slate-300">Review the trader, define your boundary and keep every copied outcome connected to your dashboard.</p>
            </div>
            <div class="mt-10 grid gap-8 md:grid-cols-2 xl:grid-cols-4 xl:divide-x xl:divide-white/20">
                @foreach ($steps as $step)
                    <article class="px-2 text-center sm:px-6">
                        <p class="text-3xl font-bold text-[#4ade80]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $step[0] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-300">{{ $step[1] }}</p>
                        @if (! $loop->last)
                            <div class="mt-6 flex justify-center xl:hidden" aria-hidden="true">
                                <svg class="h-5 w-5 text-[#4ade80]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M6 13l6 6 6-6"></path></svg>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Controls</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Controls that stay visible</h2>
                <p class="mt-4 leading-8 text-slate-600">The important limits stay in view before, during and after a copy request.</p>
            </div>
            <div class="mt-12 grid gap-10 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($controls as $control)
                    <article class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $control[2] }}"></path></svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-[#003049]">{{ $control[0] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $control[1] }}</p>
                    </article>
                @endforeach
            </div>
            <p class="mx-auto mt-10 max-w-2xl text-center text-xs leading-6 text-slate-500">Copy trading involves risk. Set a threshold that matches your own plan and review outcomes regularly.</p>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Copy with a boundary you choose</h2>
                <p class="mt-2 text-sm text-slate-300">Review a trader, set your stop loss and keep every outcome visible.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Create your account</a>
        </div>
    </section>
</x-layouts.public>
