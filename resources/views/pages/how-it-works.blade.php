<x-layouts.public title="CapitalPath LLC - How it works">
    <x-page-hero title="How CapitalPath works" crumb="How it works" />

    @php
        $setup = [
            ['title' => 'Register', 'description' => 'Create your investor profile with a name, email and password. Your account becomes the home for every capital action.'],
            ['title' => 'Verify', 'description' => 'Submit identity documents when requested so the review team can match requests to the right account.'],
            ['title' => 'Fund', 'description' => 'Add a wallet address, submit a deposit request and follow its status until the amount is credited.'],
            ['title' => 'Invest', 'description' => 'Choose a plan or a trader, confirm the amount and keep tracking the result from your dashboard.'],
        ];
        $requestTypes = [
            ['Deposit', 'Reviewed before funds are credited to your wallet.'],
            ['Investment', 'Checked against your available balance and selected plan.'],
            ['Withdrawal', 'Reviewed against your wallet and request details.'],
            ['Profit or loss', 'Recorded by admin and reflected in history and performance.'],
            ['KYC and tickets', 'Tracked through the same visible request workflow.'],
        ];
        $tracking = [
            ['Balance', 'Available deposit balance, total investment and current investment.'],
            ['Performance', 'Cumulative result from accepted profit and loss records.'],
            ['History', 'Signed ledger entries with category filters and effect on balance.'],
            ['Requests', 'Pending and completed actions with status you can follow.'],
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">The full route</p>
            <h2 class="mt-4 text-3xl font-bold text-white">One workspace from signup to review</h2>
            <p class="mt-5 leading-8 text-slate-300">CapitalPath keeps the mechanics of investing visible. You can see what you submitted, what was approved, how your balance changed and where each result came from.</p>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($setup as $item)
                <article class="rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                    <h3 class="text-lg font-bold text-white">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">{{ $item['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Funding</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Add funds without losing visibility</h2>
                <p class="mt-5 leading-8 text-slate-300">Your deposit is a request first, not a silent transfer. Submit the amount and payment reference, then watch the status move from pending to accepted or rejected.</p>
                <p class="mt-4 leading-8 text-slate-300">Once accepted, the amount is added to your single capital wallet, which is the same balance used for investments, copy trading and withdrawals.</p>
                <a href="{{ route('register') }}" class="mt-7 inline-flex rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white">Open an account</a>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                <h3 class="text-lg font-bold text-white">Request lifecycle</h3>
                <div class="mt-5 space-y-3">
                    @foreach (['Submitted' => 'Your request enters the review queue.', 'Under review' => 'An admin checks the details against your account.', 'Accepted' => 'The request updates your balance or plan.', 'Rejected' => 'The request stays on record with its outcome.'] as $status => $description)
                        <div class="flex items-start gap-4 rounded-xl bg-[#003049] p-4">
                            <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-[#0CA24B]"></span>
                            <div>
                                <p class="text-sm font-bold text-white">{{ $status }}</p>
                                <p class="mt-1 text-xs leading-6 text-slate-300">{{ $description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-[#003049] p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Choose</p>
                <h2 class="mt-4 text-2xl font-bold text-white">Plan investing or copy trading</h2>
                <p class="mt-4 leading-8 text-slate-300">Use a fixed investment plan when you want defined terms. Use copy trading when you want to follow a selected trader with your own stop loss boundary.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <a href="{{ route('investment.plan') }}" class="rounded-xl bg-[#1d3557] p-5 transition hover:bg-[#254267]">
                        <p class="text-sm font-bold text-white">Investment plans</p>
                        <p class="mt-2 text-xs leading-6 text-slate-300">Minimum $1,000 with visible ROI and duration.</p>
                    </a>
                    <a href="{{ route('copy.trading') }}" class="rounded-xl bg-[#1d3557] p-5 transition hover:bg-[#254267]">
                        <p class="text-sm font-bold text-white">Copy trading</p>
                        <p class="mt-2 text-xs leading-6 text-slate-300">Follow traders with a threshold you define.</p>
                    </a>
                </div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-6 sm:p-8">
                <h3 class="text-lg font-bold text-white">What the dashboard tracks</h3>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($tracking as $item)
                        <div class="rounded-xl bg-[#003049] p-5">
                            <p class="text-sm font-bold text-white">{{ $item[0] }}</p>
                            <p class="mt-2 text-xs leading-6 text-slate-300">{{ $item[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <h2 class="text-2xl font-bold text-white">Requests handled in one place</h2>
            <div class="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-[#1d3557]">
                @foreach ($requestTypes as $request)
                    <div class="flex flex-col gap-2 border-b border-white/10 px-5 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm font-bold text-white">{{ $request[0] }}</p>
                        <p class="text-sm text-slate-300">{{ $request[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
