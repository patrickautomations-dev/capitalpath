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

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Insights</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Notes from the CapitalPath team</h2>
                <p class="mt-4 leading-8 text-slate-600">Market notes, platform updates and investor education.</p>
                <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ count($articles) }} articles published</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ($articles as $article)
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                        <div class="flex items-center justify-between gap-4">
                            <span class="rounded-full bg-[#0CA24B]/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#087F3C]">{{ $article['category'] }}</span>
                            <span class="text-xs text-slate-500">{{ $article['read'] }}</span>
                        </div>
                        <h3 class="mt-5 text-xl font-bold text-[#003049]">{{ $article['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $article['description'] }}</p>
                        <div class="mt-6 h-1 w-12 bg-[#0CA24B]"></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Stay close to the market</h2>
                <p class="mt-2 text-sm text-slate-300">The CapitalPath home page includes TradingView charts and market tables so you can place investment decisions alongside current market context.</p>
            </div>
            <a href="{{ route('home') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Open the landing page</a>
        </div>
    </section>
</x-layouts.public>
