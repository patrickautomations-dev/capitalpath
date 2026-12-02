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
            ['Stop loss', 'Your threshold is part of the copy request, not an afterthought.'],
            ['Single wallet', 'Copying uses the same capital wallet you use for plans and withdrawals.'],
            ['Visible records', 'Each accepted outcome is shown with a signed amount and running total.'],
            ['Admin review', 'Copy requests follow the same visible workflow as other capital actions.'],
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid items-start gap-10 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">What it means</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Follow a strategy, keep the decision</h2>
                <p class="mt-5 leading-8 text-slate-300">Copy trading lets you mirror the activity of a trader you have reviewed. CapitalPath keeps the trader profile, your request and the resulting outcomes connected so you can see exactly what you are following.</p>
                <p class="mt-4 leading-8 text-slate-300">You remain in control of the boundary. A stop loss threshold of at least $1,000 must be set before copying, and the optional $3,000 Elite add-on is only added when you choose it.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#003049] p-6 sm:p-8">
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
                <a href="{{ route('register') }}" class="mt-7 inline-flex rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white">Start copy trading</a>
            </div>
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Trader directory</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Review before you copy</h2>
                <p class="mt-4 leading-8 text-slate-300">Profiles are presented with clear context so your choice is based on strategy fit, not a badge alone.</p>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($traders as $trader)
                    <article class="rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                        <img src="{{ asset($trader['image']) }}" alt="{{ $trader['name'] }}" class="h-16 w-16 rounded-full border border-white/20 object-cover">
                        <h3 class="mt-5 text-lg font-bold text-white">{{ $trader['name'] }}</h3>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-[#0CA24B]">{{ $trader['focus'] }}</p>
                        <p class="mt-4 text-sm leading-7 text-slate-300">{{ $trader['detail'] }}</p>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">
                <a href="{{ route('register') }}" class="inline-flex rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">View the full trader list</a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">How to copy</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Four steps with clear limits</h2>
                <div class="mt-8 space-y-4">
                    @foreach ($steps as $step)
                        <div class="flex gap-4 rounded-xl border border-white/10 bg-[#1d3557] p-5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#0CA24B] text-xs font-bold text-white">{{ $loop->iteration }}</span>
                            <div>
                                <h3 class="text-sm font-bold text-white">{{ $step[0] }}</h3>
                                <p class="mt-2 text-sm leading-7 text-slate-300">{{ $step[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#003049] p-6 sm:p-8">
                <h3 class="text-lg font-bold text-white">Controls that stay visible</h3>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($controls as $control)
                        <div class="rounded-xl bg-[#1d3557] p-5">
                            <p class="text-sm font-bold text-white">{{ $control[0] }}</p>
                            <p class="mt-2 text-xs leading-6 text-slate-300">{{ $control[1] }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-6 rounded-xl border border-white/10 bg-[#1d3557] p-4 text-xs leading-6 text-slate-300">Copy trading involves risk. Set a threshold that matches your own plan and review outcomes regularly.</p>
            </div>
        </div>
    </section>
</x-layouts.public>
