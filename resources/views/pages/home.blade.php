<x-layouts.public title="CapitalPath LLC - Grow capital with clarity">
    @php
        $features = [
            ['title' => 'Single capital wallet', 'description' => 'Add funds, invest, withdraw and track results from one balance instead of scattered accounts.', 'icon' => 'M4 7h16v13H4zM4 10h16M8 15h4'],
            ['title' => 'Transparent plan terms', 'description' => 'Every plan shows its minimum, maximum, duration, ROI and capital-back terms before you commit.', 'icon' => 'M5 4h14v16l-3-2-4 2-4-2-3 2zM9 9h6M9 13h4'],
            ['title' => 'Copy trading controls', 'description' => 'Choose a trader, set an Elite add-on and define a stop loss threshold that fits your risk plan.', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87'],
            ['title' => 'Clear outcome history', 'description' => 'Accepted profit and loss records appear in one ledger with signed amounts and running performance.', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['title' => 'Fast review workflow', 'description' => 'Deposit, withdrawal, investment and verification requests move through a visible admin review queue.', 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
            ['title' => 'Human support', 'description' => 'Reach the team through tickets, email and contact requests without leaving the platform.', 'icon' => 'M4 5h16v11H8l-4 4z'],
        ];
        $steps = [
            ['number' => '01', 'title' => 'Create your account', 'description' => 'Register with your details and sign in to a dashboard designed around your capital position.'],
            ['number' => '02', 'title' => 'Fund your wallet', 'description' => 'Submit a deposit request and track its review status until the amount is credited to your balance.'],
            ['number' => '03', 'title' => 'Choose a strategy', 'description' => 'Select an investment plan or copy a verified trader with a stop loss threshold you control.'],
            ['number' => '04', 'title' => 'Track every outcome', 'description' => 'Review performance, transaction history and requests from the same workspace you use to invest.'],
        ];
        $testimonials = [
            ['image' => 'claudia.jpg', 'name' => 'Claudia Bennett', 'role' => 'Private investor', 'quote' => 'The plan terms and wallet activity are in one place, so I can review a decision without jumping between different screens.'],
            ['image' => 'crian.jpg', 'name' => 'Crian Whitfield', 'role' => 'Portfolio manager', 'quote' => 'Copy trading feels clearer when the stop loss boundary is set before anything starts. That visibility matters to me.'],
            ['image' => 'jenny.jpg', 'name' => 'Jenny Alvarez', 'role' => 'Long-term investor', 'quote' => 'Requests, outcomes and history stay visible. I always know what stage each capital action is at.'],
            ['image' => 'malcome.jpg', 'name' => 'Malcome Reid', 'role' => 'Business owner', 'quote' => 'Funding my account and tracking every accepted outcome in one ledger gives me a much cleaner view of my capital.'],
            ['image' => 'mike.jpg', 'name' => 'Mike Harrison', 'role' => 'Copy trader', 'quote' => 'I can review a strategy, set my limits and follow the results without losing sight of my available balance.'],
        ];
        $faqs = [
            ['question' => 'What is CapitalPath?', 'answer' => 'CapitalPath is an investment workspace for planned investment plans, copy trading and clear capital reporting.'],
            ['question' => 'How much do I need to start?', 'answer' => 'The minimum investment is $1,000. You can review each plan before deciding how to fund it.'],
            ['question' => 'Can I stop copying a trader?', 'answer' => 'You set a stop loss threshold when copying. Requests are reviewed through the same visibility workflow as other capital actions.'],
            ['question' => 'Where can I see my results?', 'answer' => 'Your dashboard shows balance, investment, withdrawal and performance records, with a full history ledger.'],
        ];
    @endphp

    <section class="relative isolate flex min-h-[50svh] items-center overflow-hidden border-b border-white/10 bg-[#003049] lg:min-h-screen 2xl:min-h-[50vh]">
        <video class="absolute inset-0 -z-20 h-full w-full object-cover" autoplay muted loop playsinline preload="metadata" poster="{{ asset('images/crypto-hero-poster.jpg') }}" aria-hidden="true">
            <source src="{{ asset('videos/crypto-hero.mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0 -z-10 bg-[#003049]/85"></div>
        <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:py-16 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <span class="inline-flex rounded-full border border-[#0CA24B]/40 bg-[#0CA24B]/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">Capital growth workspace</span>
                <h1 class="mt-6 max-w-3xl text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">A clearer path from capital to confidence.</h1>
                <p class="mt-6 max-w-2xl text-base leading-8 text-slate-300">
                    CapitalPath brings investment plans, copy trading, live market context and transparent reporting into one focused workspace. Every action is easy to review, fund and follow.
                </p>
                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Start investing</a>
                    <a href="{{ route('how.it.works') }}" class="rounded-lg border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/50">See how it works</a>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
            @foreach ([['Disciplined plans', 'Defined terms before you invest.', 'M5 4h14v16l-3-2-4 2-4-2-3 2zM9 9h6M9 13h4'], ['One clear wallet', 'Fund, invest and withdraw in one place.', 'M4 7h16v13H4zM4 10h16M8 15h4'], ['Copy with limits', 'Set a stop loss threshold up front.', 'M4 7h16M4 17h16M9 4v6M15 14v6'], ['Visible history', 'Every accepted outcome stays on record.', 'M4 19V9m5 10V5m5 14v-7m5 7V7']] as $item)
                <div class="text-center">
                    <div class="flex justify-center text-slate-500">
                        <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $item[2] }}"></path></svg>
                    </div>
                    <h3 class="mt-5 text-base font-bold text-[#003049]">{{ $item[0] }}</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">{{ $item[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Why CapitalPath</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Built around the decisions investors actually make</h2>
                <p class="mt-4 leading-8 text-slate-600">The platform is designed to make each step understandable: where your money sits, which plan or trader you chose, what has been approved and what has changed.</p>
            </div>
            <div class="mt-12 grid gap-10 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($features as $feature)
                    <article class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $feature['icon'] }}"></path></svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-[#003049]">{{ $feature['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $feature['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden border-y border-white/10 bg-[#003049]">
        <img src="{{ asset('images/steps-background.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-[#003049]/90"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">Your route</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Four steps, no guesswork</h2>
            </div>
            <div class="mt-10 grid gap-8 md:grid-cols-2 xl:grid-cols-4 xl:divide-x xl:divide-white/20">
                @foreach ($steps as $step)
                    <article class="px-2 text-center sm:px-6">
                        <p class="text-3xl font-bold text-[#4ade80]">{{ $step['number'] }}</p>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-300">{{ $step['description'] }}</p>
                        @if (! $loop->last)
                            <div class="mt-6 flex justify-center xl:hidden" aria-hidden="true">
                                <svg class="h-5 w-5 text-[#4ade80]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M6 13l6 6 6-6"></path></svg>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('investment.plan') }}" class="inline-flex rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Review investment plans</a>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-[0.9fr_1.1fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Copy trading</p>
                    <h2 class="mt-4 max-w-xl text-3xl font-bold text-[#003049] sm:text-4xl">Copy a strategy. Keep the final say.</h2>
                    <p class="mt-5 max-w-xl leading-8 text-slate-600">Review verified trader profiles, set your own stop loss boundary and keep every copied position visible in one CapitalPath workspace.</p>
                    <div class="mt-8 space-y-5">
                        <div class="flex gap-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#003049] text-xs font-bold text-white">01</span>
                            <div>
                                <h3 class="text-sm font-bold text-[#003049]">Review the trader profile</h3>
                                <p class="mt-1 text-sm leading-7 text-slate-600">See strategy focus, review status and the controls available before you commit.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#003049] text-xs font-bold text-white">02</span>
                            <div>
                                <h3 class="text-sm font-bold text-[#003049]">Define your risk boundary</h3>
                                <p class="mt-1 text-sm leading-7 text-slate-600">Set a $1,000 or higher stop loss threshold that matches your own capital plan.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#003049] text-xs font-bold text-white">03</span>
                            <div>
                                <h3 class="text-sm font-bold text-[#003049]">Track every copied position</h3>
                                <p class="mt-1 text-sm leading-7 text-slate-600">Keep outcomes, requests and performance records visible in your dashboard.</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('copy.trading') }}" class="mt-8 inline-flex rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Explore copy trading</a>
                </div>

                <div class="relative">
                    <div class="absolute -top-3 left-6 z-10 rounded-full bg-[#0CA24B] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-white">Risk-first copying</div>
                    <div class="rounded-3xl bg-[#003049] p-6 shadow-2xl sm:p-8">
                        <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-6">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('images/traders/bitbull.jpeg') }}" alt="CapitalPath trader" class="h-14 w-14 rounded-full border border-white/20 object-cover">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#4ade80]">Verified trader</p>
                                    <h3 class="mt-1 text-lg font-bold text-white">BitBull Strategy</h3>
                                    <p class="text-xs text-slate-300">Crypto and forex focus</p>
                                </div>
                            </div>
                            <span class="rounded-full border border-[#0CA24B]/40 bg-[#0CA24B]/15 px-3 py-1 text-[10px] font-bold text-[#4ade80]">ACTIVE</span>
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-[#1d3557] p-4">
                                <p class="text-[10px] uppercase tracking-wider text-slate-400">Elite add-on</p>
                                <p class="mt-2 text-2xl font-bold text-white">$3,000</p>
                                <p class="mt-1 text-xs text-slate-400">Premium signals</p>
                            </div>
                            <div class="rounded-xl bg-[#1d3557] p-4">
                                <p class="text-[10px] uppercase tracking-wider text-slate-400">Stop loss</p>
                                <p class="mt-2 text-2xl font-bold text-white">$1,000+</p>
                                <p class="mt-1 text-xs text-slate-400">Your boundary</p>
                            </div>
                        </div>

                        <div class="mt-6 rounded-2xl border border-white/10 bg-[#1d3557] p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Your copy controls</p>
                                <span class="text-[10px] font-bold text-[#4ade80]">VISIBLE</span>
                            </div>
                            <dl class="mt-4 space-y-3 text-sm">
                                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                                    <dt class="text-slate-300">Trader selection</dt>
                                    <dd class="font-bold text-white">Verified profiles</dd>
                                </div>
                                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                                    <dt class="text-slate-300">Risk boundary</dt>
                                    <dd class="font-bold text-white">$1,000+ stop loss</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-slate-300">Elite access</dt>
                                    <dd class="font-bold text-white">$3,000 add-on</dd>
                                </div>
                            </dl>
                        </div>

                        <a href="{{ route('copy.trading') }}" class="mt-6 flex w-full items-center justify-center rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">Review copy strategies</a>
                        <p class="mt-4 text-[11px] leading-5 text-slate-400">Copy trading involves risk. A stop loss threshold helps define your boundary, but it does not remove market risk.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#2a3042]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">Investor stories</p>
                    <h2 class="mt-4 text-3xl font-bold text-white">Clearer decisions, in their own words.</h2>
                </div>
                <p class="max-w-sm text-sm leading-7 text-slate-300">A snapshot of how investors use CapitalPath to review plans, copy strategies and keep capital activity visible.</p>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <figure class="flex h-full flex-col rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                        <div class="flex items-center gap-4">
                            <div data-testimonial-avatar class="h-20 w-20 shrink-0 overflow-hidden rounded-full border-2 border-[#0CA24B]/40 bg-[#003049]">
                                <img src="{{ asset('images/testimonials/'.$testimonial['image']) }}" alt="{{ $testimonial['name'] }}" class="h-full w-full object-cover object-center" loading="lazy">
                            </div>
                            <div>
                                <figcaption class="text-sm font-bold text-white">{{ $testimonial['name'] }}</figcaption>
                                <p class="mt-1 text-xs text-slate-400">{{ $testimonial['role'] }}</p>
                            </div>
                            <svg class="ml-auto h-7 w-7 shrink-0 text-[#0CA24B]/50" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.5 5C6.5 6.5 5 9 5 12v7h6v-7H8c0-2 .8-3.6 2.8-4.6L9.5 5zm9 0c-3 1.5-4.5 4-4.5 7v7h6v-7h-3c0-2 .8-3.6 2.8-4.6L18.5 5z"></path></svg>
                        </div>
                        <blockquote class="mt-5 flex-1 text-sm leading-7 text-slate-300">“{{ $testimonial['quote'] }}”</blockquote>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Live markets</p>
                    <h2 class="mt-4 text-3xl font-bold text-white">Market context from TradingView</h2>
                    <p class="mt-4 leading-8 text-slate-300">Study price action, currency pairs and crypto strength before you make a capital decision.</p>
                </div>
                <a href="{{ route('security') }}" class="rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">How we protect capital</a>
            </div>

            <style>
                .tradingview-widget-copyright { font-size: 11px; text-align: right; color: #94a3b8; }
                .tradingview-widget-copyright a { color: #38bdf8; }
            </style>

            <div class="mt-10 rounded-2xl border border-white/10 bg-[#1d3557] p-5">
                <h3 class="text-lg font-bold text-white">Advanced chart</h3>
                <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                    <div class="tradingview-widget-container__widget"></div>
                    <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
                    {
                        "width": "100%",
                        "height": "520",
                        "symbol": "COINBASE:BTCUSD",
                        "interval": "D",
                        "timezone": "Etc/UTC",
                        "theme": "dark",
                        "style": "1",
                        "locale": "en",
                        "backgroundColor": "#003049",
                        "allow_symbol_change": true,
                        "support_host": "https://www.tradingview.com"
                    }
                    </script>
                </div>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-5">
                    <h3 class="text-lg font-bold text-white">Forex cross rates</h3>
                    <div class="tradingview-widget-container mt-4 overflow-hidden rounded-xl">
                        <div class="tradingview-widget-container__widget"></div>
                        <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span>Track all markets on TradingView</span></a></div>
                        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
                        {
                            "width": "100%",
                            "height": "400",
                            "currencies": ["EUR", "USD", "JPY", "GBP", "CHF", "AUD", "CAD", "NZD", "CNY", "INR"],
                            "isTransparent": false,
                            "colorTheme": "dark",
                            "locale": "en",
                            "backgroundColor": "#003049"
                        }
                        </script>
                    </div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-5">
                    <h3 class="text-lg font-bold text-white">Crypto heatmap</h3>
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
                            "height": "400",
                            "backgroundColor": "#003049"
                        }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Common questions</p>
                    <h2 class="mt-4 text-3xl font-bold text-[#003049]">Answers before you begin</h2>
                    <p class="mt-4 leading-8 text-slate-600">These are the basics most investors ask about. The full FAQ covers requests, copy trading and reporting in more detail.</p>
                    <a href="{{ route('faq') }}" class="mt-6 inline-flex rounded-lg border border-slate-300 px-5 py-3 text-sm font-bold text-[#003049] transition hover:border-[#003049]">Read all FAQs</a>
                </div>
                <div class="space-y-4">
                    @foreach ($faqs as $faq)
                        <details class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">
                            <summary class="cursor-pointer text-sm font-bold text-[#003049]">{{ $faq['question'] }}</summary>
                            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Ready to put your capital on a clear path?</h2>
                <p class="mt-2 text-sm text-slate-300">Create an account, fund your wallet and choose a strategy that fits your goals.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Create your account</a>
        </div>
    </section>
</x-layouts.public>
