<x-layouts.public title="CapitalPath LLC - How it works">
    <x-page-hero title="How CapitalPath works" crumb="How it Works" />

    @php
        $steps = [
            ['title' => 'Sign Up and Verify Your Account', 'body' => 'Create an account with a simple registration form, then complete verification with the requested identification documents so the team can secure your profile.', 'points' => ['Register with your name, email and account details.', 'Submit identity documents when requested.']],
            ['title' => 'Fund Your Account', 'body' => 'Choose from supported payment methods and submit a deposit request with proof. Your available balance updates after review.', 'points' => ['Choose a secure payment method.', 'Manage deposits, withdrawals and balance from one dashboard.']],
            ['title' => 'Explore the Trading Platform', 'body' => 'Navigate a workspace designed for new and experienced investors, with market data, charts and technical context in view.', 'points' => ['Use the dashboard to review live market context.', 'Open plan and copy trading tools from the same account.']],
            ['title' => 'Develop and Implement Trading Strategies', 'body' => 'Use the educational library and risk tools to shape an approach. Define the amount, duration and boundary before committing capital.', 'points' => ['Review risk management tools and stop loss controls.', 'Use automated options only when the strategy is clear.']],
            ['title' => 'Execute Trades', 'body' => 'Select the market and amount that fit your plan. Monitor open positions, account balance and performance from the dashboard.', 'points' => ['Choose the market and submit the request.', 'Monitor positions and outcomes as they are recorded.']],
            ['title' => 'Access Expert Support', 'body' => 'Reach the support team for strategy questions, account requests or technical issues, with a written trail attached to your account.', 'points' => ['Open a ticket or send a contact request.', 'Keep the request type and date available for follow-up.']],
            ['title' => 'Withdraw Your Earnings', 'body' => 'Request a withdrawal through the dashboard and follow the review status until the outcome is reflected in your history.', 'points' => ['Choose a supported withdrawal method.', 'Track the status through to the final balance effect.']],
        ];
    @endphp

    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">The full route</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">How it works.</h2>
                <p class="mt-4 text-base leading-8 text-muted">At CapitalPath, the platform is built to make trading and investing accessible at every level. Here is the step-by-step route.</p>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-2">
                @foreach ($steps as $step)
                    <article class="rounded-2xl border border-line bg-mist p-6">
                        <div class="flex items-start gap-4">
                            <p class="font-display text-3xl font-bold text-brand">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                            <div>
                                <h3 class="font-display text-xl font-bold text-ink">{{ $step['title'] }}</h3>
                                <p class="mt-2 text-sm leading-7 text-muted">{{ $step['body'] }}</p>
                            </div>
                        </div>
                        <ul class="mt-4 space-y-2 pl-12">
                            @foreach ($step['points'] as $point)
                                <li class="flex items-start gap-2 text-sm leading-6 text-muted">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand"></span>
                                    {{ $point }}
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
                <article class="flex flex-col justify-between rounded-2xl bg-ink p-7 text-white">
                    <div>
                        <p class="font-script text-2xl text-rose">Ready when you are</p>
                        <h3 class="mt-1 font-display text-3xl font-bold">Start with a clear first step.</h3>
                        <p class="mt-3 text-sm leading-7 text-faint">Create your account, fund your wallet and choose the strategy that fits your plan.</p>
                    </div>
                    <a href="{{ route('register') }}" class="mt-8 inline-flex w-fit rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Open an account</a>
                </article>
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="font-script text-2xl text-brand">Choose your route</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink">Plan investing or copy trading.</h2>
                <p class="mt-4 text-base leading-8 text-muted">Use a fixed investment plan when you want defined terms. Use copy trading when you want to follow a selected trader with your own stop loss boundary.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('investment.plan') }}" class="rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Review investment plans</a>
                    <a href="{{ route('copy.trading') }}" class="rounded-lg border border-line px-6 py-3 text-sm font-bold text-ink transition hover:border-brand hover:text-brand">Explore copy trading</a>
                </div>
            </div>
            <div class="rounded-3xl border border-line bg-white p-7">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">Dashboard</p>
                <h3 class="mt-2 font-display text-2xl font-bold text-ink">What the workspace tracks</h3>
                <ul class="mt-5 space-y-4">
                    @foreach ([['Balance', 'Available capital, total investment and current investment.'], ['Performance', 'Accepted profit and loss with a cumulative total.'], ['History', 'Every signed ledger entry and its effect on your balance.'], ['Requests', 'Pending and completed actions with a status you can follow.']] as $item)
                        <li class="flex items-start gap-3 border-b border-line pb-4 last:border-0 last:pb-0">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"></path></svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-ink">{{ $item[0] }}</p>
                                <p class="mt-1 text-sm leading-6 text-muted">{{ $item[1] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
</x-layouts.public>
