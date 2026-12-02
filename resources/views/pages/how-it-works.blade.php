<x-layouts.public title="CapitalPath LLC - How it works">
    <x-page-hero title="How CapitalPath works" crumb="How it works" />

    @php
        $setup = [
            ['title' => 'Register', 'description' => 'Create your investor profile with a name, email and password. Your account becomes the home for every capital action.', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z'],
            ['title' => 'Verify', 'description' => 'Submit identity documents when requested so the review team can match requests to the right account.', 'icon' => 'M12 3l8 4v5c0 5-3.4 8.4-8 9-4.6-.6-8-4-8-9V7zM9 12l2 2 4-4'],
            ['title' => 'Fund', 'description' => 'Add a wallet address, submit a deposit request and follow its status until the amount is credited.', 'icon' => 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['title' => 'Invest', 'description' => 'Choose a plan or a trader, confirm the amount and keep tracking the result from your dashboard.', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
        ];
        $requestTypes = [
            ['Deposit', 'Reviewed before funds are credited to your wallet.'],
            ['Investment', 'Checked against your available balance and selected plan.'],
            ['Withdrawal', 'Reviewed against your wallet and request details.'],
            ['Profit or loss', 'Recorded by admin and reflected in history and performance.'],
            ['KYC and tickets', 'Tracked through the same visible request workflow.'],
        ];
        $tracking = [
            ['Balance', 'Available deposit balance, total investment and current investment.', 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['Performance', 'Cumulative result from accepted profit and loss records.', 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['History', 'Signed ledger entries with category filters and effect on balance.', 'M5 4h14v16l-3-2-4 2-4-2-3 2zM9 9h6M9 13h4'],
            ['Requests', 'Pending and completed actions with status you can follow.', 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
        ];
    @endphp

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">The full route</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">One workspace from signup to review</h2>
                <p class="mt-4 leading-8 text-slate-600">CapitalPath keeps the mechanics of investing visible. You can see what you submitted, what was approved, how your balance changed and where each result came from.</p>
            </div>
            <div class="mt-12 grid gap-10 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($setup as $item)
                    <article class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $item['icon'] }}"></path></svg>
                        </div>
                        <p class="mt-5 text-xs font-bold uppercase tracking-[0.18em] text-[#087F3C]">Step {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-2 text-lg font-bold text-[#003049]">{{ $item['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden border-y border-white/10 bg-[#003049]">
        <img src="{{ asset('images/steps-background.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-[#003049]/90"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">Funding</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Add funds without losing visibility</h2>
                <p class="mt-4 leading-8 text-slate-300">Your deposit is a request first, not a silent transfer. Submit the amount and payment reference, then watch the status move from pending to accepted or rejected. Once accepted, the amount is added to your single capital wallet, which is the same balance used for investments, copy trading and withdrawals.</p>
            </div>
            <div class="mt-10 grid gap-8 md:grid-cols-2 xl:grid-cols-4 xl:divide-x xl:divide-white/20">
                @foreach (['Submitted' => 'Your request enters the review queue.', 'Under review' => 'An admin checks the details against your account.', 'Accepted' => 'The request updates your balance or plan.', 'Rejected' => 'The request stays on record with its outcome.'] as $status => $description)
                    <article class="px-2 text-center sm:px-6">
                        <p class="text-3xl font-bold text-[#4ade80]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $status }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-300">{{ $description }}</p>
                        @if (! $loop->last)
                            <div class="mt-6 flex justify-center xl:hidden" aria-hidden="true">
                                <svg class="h-5 w-5 text-[#4ade80]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M6 13l6 6 6-6"></path></svg>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('register') }}" class="inline-flex rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Open an account</a>
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Choose</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Plan investing or copy trading</h2>
                <p class="mt-4 leading-8 text-slate-600">Use a fixed investment plan when you want defined terms. Use copy trading when you want to follow a selected trader with your own stop loss boundary.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('investment.plan') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Review investment plans</a>
                    <a href="{{ route('copy.trading') }}" class="rounded-lg border border-slate-300 px-6 py-3 text-sm font-bold text-[#003049] transition hover:border-[#003049]">Explore copy trading</a>
                </div>
            </div>
            <div class="mt-12 border-t border-slate-200 pt-12">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Dashboard</p>
                    <h2 class="mt-4 text-3xl font-bold text-[#003049]">What the dashboard tracks</h2>
                </div>
                <div class="mt-12 grid gap-10 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($tracking as $item)
                        <article class="px-2 text-center">
                            <div class="flex justify-center text-slate-500">
                                <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $item[2] }}"></path></svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-[#003049]">{{ $item[0] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $item[1] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Requests</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Requests handled in one place</h2>
                <p class="mt-4 leading-8 text-slate-600">Every capital action follows the same visible review flow, so you always know what was submitted and what changed.</p>
            </div>
            <div class="mx-auto mt-10 max-w-4xl divide-y divide-slate-200 border-y border-slate-200">
                @foreach ($requestTypes as $request)
                    <div class="flex flex-col gap-2 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm font-bold text-[#003049]">{{ $request[0] }}</p>
                        <p class="text-sm text-slate-600">{{ $request[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Start with a clear first step</h2>
                <p class="mt-2 text-sm text-slate-300">Create your account, fund your wallet and choose the strategy that fits your plan.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Create your account</a>
        </div>
    </section>
</x-layouts.public>
