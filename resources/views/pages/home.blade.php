<x-layouts.public title="CapitalPath LLC - Your gateway to global trading success">
    @php
        $markets = [
            ['name' => 'Cryptocurrency', 'description' => 'Follow major digital assets with a clear plan and visible risk controls.', 'route' => 'markets.crypto', 'icon' => 'M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6'],
            ['name' => 'Forex', 'description' => 'Review currency pairs and global market context in one workspace.', 'route' => 'copy.trading', 'icon' => 'M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18M5 6h14M5 18h14'],
            ['name' => 'Precious Metals', 'description' => 'Add gold and silver exposure to a diversified long-term plan.', 'route' => 'markets.metals', 'icon' => 'M7 4h10l4 6-9 10L3 10zM3 10h18M8 10l4 10 4-10'],
            ['name' => 'Stock Options', 'description' => 'Explore defined equity opportunities across leading markets.', 'route' => 'markets.stocks', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['name' => 'Futures', 'description' => 'Plan around longer-term price movements with leverage awareness.', 'route' => 'markets.futures', 'icon' => 'M4 17l5-6 4 3 7-9M15 5h5v5'],
            ['name' => 'Green Energy', 'description' => 'Follow the transition to cleaner energy and renewable technology.', 'route' => 'markets.energy', 'icon' => 'M4 20c8-1 12-5 13-13-8 1-12 5-13 13zM4 20l7-7'],
        ];
        $tabs = [
            'mission' => ['label' => 'Our Mission', 'title' => 'Put the client first, every time.', 'body' => 'CapitalPath exists to make the route from funding to outcome understandable. We build around clear terms, visible balances and a review process that does not hide what happened to your capital.'],
            'vision' => ['label' => 'Our Vision', 'title' => 'A clearer standard for global investing.', 'body' => 'We want investors to review plans, markets and copy strategies without guesswork. Our goal is a workspace where every capital decision can be understood before it is made.'],
            'expertise' => ['label' => 'Our Expertise', 'title' => 'Practical tools, human support.', 'body' => 'Our platform combines market coverage, copy trading controls, transparent reporting and a support team that can follow a request from submission to outcome.'],
        ];
        $automation = [
            ['title' => '24/7 Auto Trading', 'description' => 'Automate the opening, management and closing of trades around the clock so a strategy can keep working when you are away from the screen.', 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
            ['title' => 'No Human Emotions', 'description' => 'Rules-based execution removes hesitation and impulse from the process. The strategy follows its criteria, not the mood of the moment.', 'icon' => 'M9 10h.01M15 10h.01M9 15c.9-1.2 1.8-1.8 3-1.8s2.1.6 3 1.8M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
            ['title' => 'Passive Income', 'description' => 'After setup, the system can manage activity using predefined rules, giving you a hands-off route while outcomes remain visible in your dashboard.', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
        ];
        $services = [
            ['title' => 'Forex Trading Platform', 'description' => 'A focused workspace with live data, market context and a clear path from request to outcome.'],
            ['title' => 'Market Analysis and Research', 'description' => 'Daily context across major markets, helping you review direction before you commit capital.'],
            ['title' => 'Educational Resources', 'description' => 'Guides, articles and platform notes that explain the mechanics behind each decision.'],
            ['title' => 'Personalized Trading Support', 'description' => 'Direct help with strategy questions, account requests and technical issues.'],
            ['title' => 'Risk Management Tools', 'description' => 'Defined plan terms, clear request reviews and a single view of available capital.'],
            ['title' => 'Automated Trading Solutions', 'description' => 'Rules-based execution for investors who want a disciplined, hands-off process.'],
            ['title' => 'Account Management Services', 'description' => 'A structured route for clients who prefer support managing their capital activity.'],
            ['title' => 'Social Trading Network', 'description' => 'Review experienced traders and follow a strategy with boundaries you control.'],
            ['title' => 'Customer Support', 'description' => 'Tickets, email and contact requests with a written trail the team can trace.'],
        ];
        $testimonials = [
            ['image' => 'images/testimonials/claudia.jpg', 'name' => 'Claudia Bennett', 'role' => 'Private investor', 'quote' => 'The plan terms and wallet activity are in one place, so I can review a decision without jumping between different screens.'],
            ['image' => 'images/testimonials/crian.jpg', 'name' => 'Crian Whitfield', 'role' => 'Portfolio manager', 'quote' => 'Copy trading feels clearer when I can review the strategy and choose the amount before anything starts. That visibility matters to me.'],
            ['image' => 'images/testimonials/jenny.jpg', 'name' => 'Jenny Alvarez', 'role' => 'Long-term investor', 'quote' => 'Requests, outcomes and history stay visible. I always know what stage each capital action is at.'],
            ['image' => 'images/testimonials/malcome.jpg', 'name' => 'Malcome Reid', 'role' => 'Business owner', 'quote' => 'Funding my account and tracking every accepted outcome in one ledger gives me a much cleaner view of my capital.'],
            ['image' => 'images/testimonials/mike.jpg', 'name' => 'Mike Harrison', 'role' => 'Copy trader', 'quote' => 'I can review a strategy, set my limits and follow the results without losing sight of my available balance.'],
            ['image' => 'images/traders/giovanni-santostasi.jpeg', 'name' => 'Daniel Okafor', 'role' => 'Active trader', 'quote' => 'The dashboard keeps the market context and my capital activity close together, which makes my next step easier to judge.'],
        ];
        $articles = [
            ['category' => 'Investing', 'title' => 'How to read an investment plan before you commit', 'description' => 'A practical walkthrough of minimums, maximums, duration, ROI and capital-back terms.', 'read' => '1 min read', 'image' => 'images/el-2.png'],
            ['category' => 'Copy trading', 'title' => 'How to review a copy trading strategy', 'description' => 'What to check before following a trader, from recent returns to the minimum trade amount.', 'read' => '1 min read', 'image' => 'images/steps-background.jpg'],
            ['category' => 'Markets', 'title' => 'Using market context without chasing noise', 'description' => 'A calm approach to reading charts, currency rates and crypto strength before acting.', 'read' => '3 min read', 'image' => 'images/frontend_login_image.png'],
            ['category' => 'Platform', 'title' => 'What a visible request workflow changes', 'description' => 'How status, review and history work together to make capital movement easier to follow.', 'read' => '3 min read', 'image' => 'images/crypto-hero-poster.jpg'],
        ];
        $stats = [
            ['value' => '6', 'label' => 'Global market categories', 'detail' => 'Review crypto, forex, metals, options, futures and renewable energy from one account.'],
            ['value' => '24/7', 'label' => 'Workspace access', 'detail' => 'Check balances, requests and market context whenever a decision needs your attention.'],
            ['value' => '$1,000', 'label' => 'Investment minimum', 'detail' => 'Start with transparent plan terms and a single capital wallet that keeps every outcome visible.'],
        ];
        $steps = [
            ['title' => 'Sign Up and Verify Your Account', 'points' => ['Register with your name, email and account details.', 'Submit identity documents when requested so the team can verify your account.']],
            ['title' => 'Fund Your Account', 'points' => ['Choose a payment method and submit a deposit request with proof.', 'Manage deposits, withdrawals and your available balance from one dashboard.']],
            ['title' => 'Explore the Trading Platform', 'points' => ['Navigate a workspace designed for new and experienced investors.', 'Review live market data, charts and technical context before acting.']],
            ['title' => 'Develop and Implement Trading Strategies', 'points' => ['Use educational resources, risk tools and automated options.', 'Define the amount and terms and keep them visible before you commit.']],
            ['title' => 'Execute Trades', 'points' => ['Choose the market and the amount that fits your plan.', 'Monitor positions, account balance and performance from the dashboard.']],
            ['title' => 'Access Expert Support', 'points' => ['Reach the team for strategy questions or technical issues.', 'Open a ticket any time and keep the written trail attached to your account.']],
            ['title' => 'Withdraw Your Earnings', 'points' => ['Request a withdrawal through the account dashboard.', 'Follow the review status until the outcome is reflected in your history.']],
        ];
    @endphp

    <section class="relative isolate flex min-h-[48svh] items-center overflow-hidden border-b border-white/10 bg-ink sm:min-h-[60svh] lg:min-h-[72svh]" data-hero-carousel aria-label="CapitalPath highlights">
        <div class="absolute inset-0 -z-20" aria-hidden="true">
            <div data-hero-slide class="absolute inset-0 opacity-100 transition-opacity duration-700 ease-out">
                <img src="{{ asset('images/crypto-hero-poster.jpg') }}" alt="" class="h-full w-full object-cover" fetchpriority="high" decoding="async">
                <div class="absolute inset-0 bg-ink/70"></div>
            </div>
            <div data-hero-slide class="absolute inset-0 opacity-0 transition-opacity duration-700 ease-out" aria-hidden="true">
                <img src="{{ asset('images/steps-background.jpg') }}" alt="" class="h-full w-full object-cover" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-ink/70"></div>
            </div>
        </div>

        <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid max-w-4xl">
                <div data-hero-panel class="col-start-1 row-start-1 transition-all duration-500">
                    <p class="font-script text-3xl text-rose">Your gateway to global markets</p>
                    <h1 class="mt-2 font-display text-5xl font-bold leading-[0.95] tracking-tight text-white sm:text-6xl lg:text-8xl">
                        CapitalPath
                    </h1>
                    <h2 class="mt-4 max-w-3xl font-display text-3xl font-semibold leading-tight text-white sm:text-4xl lg:text-5xl">
                        Your gateway to global trading success.
                    </h2>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-faint sm:text-lg">
                        Investment plans, copy trading, market context and transparent reporting in one focused workspace. Review every decision before your capital moves.
                    </p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="rounded-lg bg-brand px-7 py-3.5 text-center text-sm font-bold text-white transition hover:bg-brand-dark">Get Started</a>
                        <a href="{{ route('how.it.works') }}" class="rounded-lg border border-white/30 px-7 py-3.5 text-center text-sm font-bold text-white transition hover:border-white hover:bg-white/5">How it works</a>
                    </div>
                </div>

                <div data-hero-panel class="pointer-events-none col-start-1 row-start-1 opacity-0 transition-all duration-500" aria-hidden="true" inert>
                    <p class="font-script text-3xl text-rose">Markets in motion</p>
                    <h2 class="mt-2 max-w-3xl font-display text-5xl font-bold leading-[0.95] tracking-tight text-white sm:text-6xl lg:text-8xl">
                        Review before you move.
                    </h2>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-faint sm:text-lg">
                        Follow market context, compare opportunities and keep a clear view of your capital before taking the next step.
                    </p>
                    <div class="mt-9">
                        <a href="{{ route('markets.crypto') }}" class="inline-flex rounded-lg bg-brand px-7 py-3.5 text-center text-sm font-bold text-white transition hover:bg-brand-dark">Explore markets</a>
                    </div>
                </div>
            </div>

            <div class="mt-12 flex justify-end">
                <div class="flex items-center gap-2 pb-1" role="group" aria-label="Hero carousel controls">
                    <button type="button" data-hero-dot aria-label="Show slide 1" aria-current="true" class="h-2.5 w-2.5 rounded-full bg-white transition"></button>
                    <button type="button" data-hero-dot aria-label="Show slide 2" aria-current="false" class="h-2.5 w-2.5 rounded-full bg-white/40 transition"></button>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white" data-reveal>
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 lg:grid-cols-[0.95fr_1.05fr] lg:items-end lg:px-8 lg:py-20">
            <div>
                <p class="font-script text-2xl text-brand">Empowering traders</p>
                <h2 class="mt-1 max-w-xl font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Empowering traders, one decision at a time.</h2>
            </div>
            <div class="lg:pb-2">
                <h3 class="font-display text-2xl font-semibold text-ink">Unlocking your potential with cutting-edge tools and expert insight.</h3>
                <p class="mt-4 max-w-2xl text-base leading-8 text-muted">
                    Global markets can feel fragmented. CapitalPath brings plans, positions, market context and capital activity into a single view so every next step is easier to understand.
                </p>
                <a href="{{ route('how.it.works') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand transition hover:text-ink">
                    See how it works
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-mist" data-reveal>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 lg:grid-cols-2 lg:px-8 lg:py-20">
            <div class="relative">
                <div class="overflow-hidden rounded-3xl border border-line bg-ink">
                    <img src="{{ asset('images/crypto-hero-poster.jpg') }}" alt="Global trading market context" class="h-[430px] w-full object-cover opacity-90 sm:h-[520px]">
                </div>
                <div class="absolute -bottom-6 left-5 right-5 rounded-2xl border border-line bg-white p-5 shadow-xl sm:left-8 sm:right-auto sm:w-72">
                    <p class="font-script text-2xl text-brand">Your partner in market mastery</p>
                    <p class="mt-1 font-display text-2xl font-bold text-ink">Clarity before capital.</p>
                    <p class="mt-2 text-sm leading-6 text-muted">Review the market, the plan and the risk boundary first.</p>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand">Markets we cover</p>
                <h2 class="mt-3 max-w-xl font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Chart your course to financial freedom.</h2>
                <p class="mt-5 max-w-xl text-base leading-8 text-muted">
                    Explore multiple market categories with one account, one wallet and a consistent view of every capital action.
                </p>
                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach ($markets as $market)
                        <a href="{{ route($market['route']) }}" class="group flex items-start gap-3 rounded-xl border border-line bg-white p-4 transition hover:border-brand/40">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand/10 text-brand">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="{{ $market['icon'] }}"></path></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-ink transition group-hover:text-brand">{{ $market['name'] }}</h3>
                                <p class="mt-1 text-xs leading-5 text-muted">{{ $market['description'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                <div>
                    <p class="font-script text-2xl text-brand">Elevate your trading with innovation</p>
                    <h2 class="mt-1 max-w-xl font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Charting your course to financial freedom.</h2>
                    <p class="mt-5 max-w-xl text-base leading-8 text-muted">A clear mission, a long-term vision and practical expertise guide how we build the platform and support every client.</p>
                    <div class="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Company overview">
                        @foreach ($tabs as $key => $tab)
                            <button type="button" data-tab-button="{{ $key }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" class="rounded-lg px-4 py-2.5 text-sm font-bold transition {{ $loop->first ? 'bg-brand text-white' : 'border border-line text-ink hover:border-brand hover:text-brand' }}">{{ $tab['label'] }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="rounded-3xl border border-line bg-mist p-7 sm:p-9">
                    @foreach ($tabs as $key => $tab)
                        <div data-tab-panel="{{ $key }}" class="{{ $loop->first ? '' : 'hidden' }}">
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">{{ $tab['label'] }}</p>
                            <h3 class="mt-3 font-display text-3xl font-bold text-ink">{{ $tab['title'] }}</h3>
                            <p class="mt-4 text-base leading-8 text-muted">{{ $tab['body'] }}</p>
                            <a href="{{ route('about') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand transition hover:text-ink">
                                Learn more
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-12 grid gap-5 lg:grid-cols-[1fr_1fr_1.1fr]">
                <article class="rounded-2xl border border-line bg-mist p-7">
                    <h3 class="font-display text-2xl font-bold text-ink">Our Mission</h3>
                    <p class="mt-4 text-sm leading-7 text-muted">Create a clearer financial future for clients by putting their interests first and keeping every capital decision understandable.</p>
                </article>
                <article class="rounded-2xl border border-line bg-mist p-7">
                    <h3 class="font-display text-2xl font-bold text-ink">Our Vision</h3>
                    <p class="mt-4 text-sm leading-7 text-muted">Build a multi-market workspace where plans, strategies and outcomes remain connected across the full investing journey.</p>
                </article>
                <article class="relative overflow-hidden rounded-2xl bg-ink p-7 text-white">
                    <p class="font-script text-2xl text-rose">A note we live by</p>
                    <blockquote class="mt-3 font-display text-2xl font-semibold leading-snug">“Clarity is the shortest route between a decision and confidence.”</blockquote>
                    <p class="mt-4 text-sm text-faint">CapitalPath product principle</p>
                </article>
            </div>

            <div class="mt-12 rounded-3xl border border-line bg-white p-7 sm:p-9">
                <p class="font-script text-2xl text-brand">Our expertise</p>
                <p class="mt-2 max-w-4xl text-lg leading-9 text-ink">We combine innovation with practical support, reaching beyond traditional practice to build next-generation tools for clients around the world.</p>
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-mist" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">Transform your approach</p>
                <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Tools that remove hesitation from the process.</h2>
                <p class="mt-4 text-base leading-8 text-muted">Rules-based execution, defined boundaries and a visible record keep the focus on the plan rather than the emotion of the moment.</p>
            </div>
            <div class="mt-12 grid gap-5 lg:grid-cols-3">
                @foreach ($automation as $item)
                    <article class="rounded-2xl border border-line bg-white p-7">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand/10 text-brand">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="{{ $item['icon'] }}"></path></svg>
                        </span>
                        <h3 class="mt-5 font-display text-2xl font-bold text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-muted">{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="font-script text-2xl text-brand">Nine connected services</p>
                    <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">One platform, every part in view.</h2>
                </div>
                <p class="max-w-sm text-sm leading-7 text-muted">Each service connects back to the same account, wallet and request history.</p>
            </div>
            <div class="mt-12 grid gap-x-10 gap-y-8 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($services as $service)
                    <article class="flex items-start gap-4 border-t border-line pt-5">
                        <p class="shrink-0 font-display text-6xl font-normal leading-none tracking-tight text-line sm:text-7xl">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <div>
                            <h3 class="font-display text-xl font-bold text-ink">{{ $service['title'] }}</h3>
                            <p class="mt-2 text-sm leading-7 text-muted">{{ $service['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-mist" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="font-script text-2xl text-brand">Testimonials</p>
                    <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Clearer decisions, in their own words.</h2>
                </div>
                <div class="flex gap-2">
                    <button type="button" data-testimonial-prev aria-label="Previous testimonial" class="flex h-10 w-10 items-center justify-center rounded-full border border-line bg-white text-ink transition hover:border-brand hover:text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"></path></svg>
                    </button>
                    <button type="button" data-testimonial-next aria-label="Next testimonial" class="flex h-10 w-10 items-center justify-center rounded-full border border-line bg-white text-ink transition hover:border-brand hover:text-brand">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"></path></svg>
                    </button>
                </div>
            </div>
            <div data-testimonial-track class="mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach ($testimonials as $testimonial)
                    <figure class="flex min-w-[85%] snap-start flex-col rounded-2xl border border-line bg-white p-6 sm:min-w-[48%] xl:min-w-[31.8%]">
                        <div class="flex items-center gap-4">
                            <div data-testimonial-avatar class="h-20 w-20 shrink-0 overflow-hidden rounded-full border-2 border-brand/30 bg-ink">
                                <img src="{{ asset($testimonial['image']) }}" alt="{{ $testimonial['name'] }}" class="h-full w-full object-cover object-center" loading="lazy">
                            </div>
                            <div>
                                <figcaption class="font-display text-lg font-bold text-ink">{{ $testimonial['name'] }}</figcaption>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-brand">{{ $testimonial['role'] }}</p>
                            </div>
                            <svg class="ml-auto h-8 w-8 shrink-0 text-brand/20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.5 5C6.5 6.5 5 9 5 12v7h6v-7H8c0-2 .8-3.6 2.8-4.6L9.5 5zm9 0c-3 1.5-4.5 4-4.5 7v7h6v-7h-3c0-2 .8-3.6 2.8-4.6L18.5 5z"></path></svg>
                        </div>
                        <blockquote class="mt-5 flex-1 text-sm leading-7 text-muted">“{{ $testimonial['quote'] }}”</blockquote>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="font-script text-2xl text-brand">Ideas, stories and thoughts</p>
                    <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Latest blogs</h2>
                </div>
                <a href="{{ route('blogs') }}" class="rounded-lg border border-line px-5 py-3 text-sm font-bold text-ink transition hover:border-brand hover:text-brand">View all articles</a>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($articles as $article)
                    <article class="group relative min-h-[24rem] overflow-hidden rounded-2xl border border-line bg-ink">
                        <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-ink/65"></div>
                        <div class="relative flex min-h-[24rem] flex-col justify-between p-6">
                            <div class="flex items-center justify-between gap-4">
                                <span class="rounded-full bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur">{{ $article['category'] }}</span>
                                <span class="text-xs text-white/70">{{ $article['read'] }}</span>
                            </div>
                            <div>
                                <h3 class="font-display text-xl font-bold leading-snug text-white">{{ $article['title'] }}</h3>
                                <p class="mt-3 text-sm leading-7 text-white/80">{{ $article['description'] }}</p>
                                <a href="{{ route('blogs') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-white transition hover:text-rose">
                                    Read Article
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ink" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-rose">By the numbers</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-white sm:text-5xl">A wider view of the platform.</h2>
            </div>
            <div class="mt-12 grid gap-px overflow-hidden rounded-2xl border border-white/10 bg-white/10 md:grid-cols-3">
                @foreach ($stats as $stat)
                    <article class="bg-ink p-7">
                        <p class="font-display text-5xl font-bold text-white">{{ $stat['value'] }}</p>
                        <h3 class="mt-3 text-sm font-bold uppercase tracking-[0.16em] text-rose">{{ $stat['label'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-faint">{{ $stat['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">How it works</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">Seven steps from signup to withdrawal.</h2>
                <p class="mt-4 text-base leading-8 text-muted">At CapitalPath, the route is designed to stay understandable at every stage.</p>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($steps as $step)
                    <article class="rounded-2xl border border-line bg-mist p-6">
                        <p class="font-display text-3xl font-bold text-brand">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-4 font-display text-xl font-bold text-ink">{{ $step['title'] }}</h3>
                        <ul class="mt-4 space-y-2">
                            @foreach ($step['points'] as $point)
                                <li class="flex items-start gap-2 text-sm leading-6 text-muted">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand"></span>
                                    {{ $point }}
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
                <article class="flex flex-col justify-between rounded-2xl bg-brand p-7 text-white md:col-span-2 xl:col-span-1">
                    <div>
                        <p class="font-script text-2xl text-white/80">Start today</p>
                        <h3 class="mt-1 font-display text-3xl font-bold">Put your capital on a clear path.</h3>
                        <p class="mt-3 text-sm leading-7 text-white/75">Create an account, fund your wallet and choose a strategy that fits your goals.</p>
                    </div>
                    <a href="{{ route('register') }}" class="mt-8 inline-flex w-fit rounded-lg bg-ink px-6 py-3 text-sm font-bold text-white transition hover:bg-black">Create your account</a>
                </article>
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-ink" data-reveal>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <p class="font-script text-2xl text-rose">Live market context</p>
                    <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-white sm:text-5xl">Review the market before you act.</h2>
                    <p class="mt-4 leading-8 text-faint">Study price action, currency pairs and crypto strength alongside your capital decisions.</p>
                </div>
                <a href="{{ route('security') }}" class="rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">How we protect capital</a>
            </div>

            <style>
                .tradingview-widget-copyright { font-size: 11px; text-align: right; color: #A1A1A8; }
                .tradingview-widget-copyright a { color: #F58886; }
            </style>

            <div class="mt-10 rounded-2xl border border-white/10 bg-ink-soft p-5">
                <h3 class="font-display text-xl font-bold text-white">Advanced chart</h3>
                <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                    <div class="tradingview-widget-container__widget"></div>
                    <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
                    {
                        "width": "100%",
                        "height": "480",
                        "symbol": "COINBASE:BTCUSD",
                        "interval": "D",
                        "timezone": "Etc/UTC",
                        "theme": "dark",
                        "style": "1",
                        "locale": "en",
                        "backgroundColor": "#19191C",
                        "allow_symbol_change": true,
                        "support_host": "https://www.tradingview.com"
                    }
                    </script>
                </div>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-ink-soft p-5">
                    <h3 class="font-display text-xl font-bold text-white">Forex cross rates</h3>
                    <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                        <div class="tradingview-widget-container__widget"></div>
                        <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
                        {
                            "width": "100%",
                            "height": "380",
                            "currencies": ["EUR", "USD", "JPY", "GBP", "CHF", "AUD", "CAD", "NZD", "CNY", "INR"],
                            "isTransparent": false,
                            "colorTheme": "dark",
                            "locale": "en",
                            "backgroundColor": "#19191C"
                        }
                        </script>
                    </div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-ink-soft p-5">
                    <h3 class="font-display text-xl font-bold text-white">Crypto heatmap</h3>
                    <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                        <div class="tradingview-widget-container__widget"></div>
                        <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-crypto-coins-heatmap.js" async>
                        {
                            "dataSource": "Crypto",
                            "blockSize": "market_cap_calc",
                            "blockColor": "24h_close_change|5",
                            "locale": "en",
                            "colorTheme": "dark",
                            "hasTopBar": true,
                            "isDataSetEnabled": true,
                            "isZoomEnabled": true,
                            "hasSymbolTooltip": true,
                            "width": "100%",
                            "height": "380",
                            "backgroundColor": "#19191C"
                        }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            const tabButtons = document.querySelectorAll('[data-tab-button]');

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    tabButtons.forEach((item) => {
                        item.setAttribute('aria-selected', 'false');
                        item.className = 'rounded-lg border border-line px-4 py-2.5 text-sm font-bold text-ink transition hover:border-brand hover:text-brand';
                    });
                    button.setAttribute('aria-selected', 'true');
                    button.className = 'rounded-lg bg-brand px-4 py-2.5 text-sm font-bold text-white transition';

                    document.querySelectorAll('[data-tab-panel]').forEach((panel) => {
                        panel.classList.toggle('hidden', panel.dataset.tabPanel !== button.dataset.tabButton);
                    });
                });
            });

            const testimonialTrack = document.querySelector('[data-testimonial-track]');

            if (testimonialTrack) {
                const scrollTestimonials = (direction) => {
                    const card = testimonialTrack.querySelector('figure');
                    testimonialTrack.scrollBy({ left: direction * ((card?.offsetWidth ?? 320) + 20), behavior: 'smooth' });
                };

                document.querySelector('[data-testimonial-prev]')?.addEventListener('click', () => scrollTestimonials(-1));
                document.querySelector('[data-testimonial-next]')?.addEventListener('click', () => scrollTestimonials(1));
            }

            const heroCarousel = document.querySelector('[data-hero-carousel]');

            if (heroCarousel) {
                const heroSlides = Array.from(heroCarousel.querySelectorAll('[data-hero-slide]'));
                const heroPanels = Array.from(heroCarousel.querySelectorAll('[data-hero-panel]'));
                const heroDots = Array.from(heroCarousel.querySelectorAll('[data-hero-dot]'));
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let activeSlide = 0;
                let heroTimer;

                const showHeroSlide = (index) => {
                    activeSlide = (index + heroSlides.length) % heroSlides.length;

                    heroSlides.forEach((slide, slideIndex) => {
                        const isActive = slideIndex === activeSlide;
                        slide.classList.toggle('opacity-0', !isActive);
                        slide.setAttribute('aria-hidden', String(!isActive));
                    });

                    heroPanels.forEach((panel, panelIndex) => {
                        const isActive = panelIndex === activeSlide;
                        panel.classList.toggle('opacity-0', !isActive);
                        panel.classList.toggle('pointer-events-none', !isActive);
                        panel.inert = !isActive;
                        panel.setAttribute('aria-hidden', String(!isActive));
                    });

                    heroDots.forEach((dot, dotIndex) => {
                        const isActive = dotIndex === activeSlide;
                        dot.classList.toggle('bg-white', isActive);
                        dot.classList.toggle('bg-white/40', !isActive);
                        dot.setAttribute('aria-current', String(isActive));
                    });
                };

                const startHeroCarousel = () => {
                    window.clearInterval(heroTimer);

                    if (!reduceMotion) {
                        heroTimer = window.setInterval(() => showHeroSlide(activeSlide + 1), 6500);
                    }
                };

                heroDots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        showHeroSlide(index);
                        startHeroCarousel();
                    });
                });

                heroCarousel.addEventListener('mouseenter', () => window.clearInterval(heroTimer));
                heroCarousel.addEventListener('mouseleave', startHeroCarousel);
                heroCarousel.addEventListener('focusin', () => window.clearInterval(heroTimer));
                heroCarousel.addEventListener('focusout', (event) => {
                    if (!heroCarousel.contains(event.relatedTarget)) {
                        startHeroCarousel();
                    }
                });

                showHeroSlide(0);
                startHeroCarousel();
            }

            const revealItems = document.querySelectorAll('[data-reveal]');

            if ('IntersectionObserver' in window) {
                revealItems.forEach((item) => {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(22px)';
                    item.style.transition = 'opacity 700ms ease, transform 700ms ease';
                });

                const revealObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08 });

                revealItems.forEach((item) => revealObserver.observe(item));
            }
        </script>
    @endpush
</x-layouts.public>
