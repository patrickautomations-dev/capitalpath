<x-layouts.public title="CapitalPath LLC - Blog">
    <x-page-hero title="CapitalPath insights" crumb="Blog" />

    @php
        $articles = [
            ['category' => 'Investing', 'title' => 'How to read an investment plan before you commit', 'description' => 'A practical walkthrough of minimums, maximums, duration, ROI and capital-back terms.', 'read' => '6 min read'],
            ['category' => 'Copy trading', 'title' => 'Why a stop loss threshold matters', 'description' => 'How a defined copied-capital limit keeps a strategy aligned with your own risk plan.', 'read' => '5 min read'],
            ['category' => 'Markets', 'title' => 'Using market context without chasing noise', 'description' => 'A calm approach to reading charts, currency rates and crypto strength before acting.', 'read' => '7 min read'],
            ['category' => 'Platform', 'title' => 'What a visible request workflow changes', 'description' => 'How status, review and history work together to make capital movement easier to follow.', 'read' => '4 min read'],
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white">Notes from the CapitalPath team</h2>
                <p class="mt-2 text-sm text-slate-300">Market notes, platform updates and investor education.</p>
            </div>
            <span class="rounded-full border border-white/15 bg-[#1d3557] px-4 py-2 text-xs text-slate-200">{{ count($articles) }} articles published</span>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($articles as $article)
                <article class="rounded-2xl border border-white/10 bg-[#1d3557] p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <span class="rounded-full bg-[#0CA24B]/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#4ade80]">{{ $article['category'] }}</span>
                        <span class="text-xs text-slate-400">{{ $article['read'] }}</span>
                    </div>
                    <h3 class="mt-5 text-xl font-bold text-white">{{ $article['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">{{ $article['description'] }}</p>
                    <div class="mt-6 h-1 w-12 bg-[#0CA24B]"></div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Stay close to the market</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Live context on the landing page</h2>
                <p class="mt-4 leading-8 text-slate-300">The CapitalPath home page includes TradingView charts and market tables so you can place investment decisions alongside current market context.</p>
            </div>
            <a href="{{ route('home') }}" class="inline-flex w-fit rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white">Open the landing page</a>
        </div>
    </section>
</x-layouts.public>
