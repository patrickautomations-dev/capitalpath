<x-layouts.public title="CapitalPath LLC - Blog">
    <x-page-hero title="CapitalPath insights" crumb="Blog" />

    @php
        $articles = [
            ['category' => 'Investing', 'title' => 'How to read an investment plan before you commit', 'description' => 'A practical walkthrough of minimums, maximums, duration, ROI and capital-back terms.', 'read' => '6 min read', 'image' => 'images/el-2.png'],
            ['category' => 'Copy trading', 'title' => 'How to review a copy trading strategy', 'description' => 'What to check before following a trader, from recent returns to the minimum trade amount.', 'read' => '5 min read', 'image' => 'images/steps-background.jpg'],
            ['category' => 'Markets', 'title' => 'Using market context without chasing noise', 'description' => 'A calm approach to reading charts, currency rates and crypto strength before acting.', 'read' => '7 min read', 'image' => 'images/frontend_login_image.png'],
            ['category' => 'Platform', 'title' => 'What a visible request workflow changes', 'description' => 'How status, review and history work together to make capital movement easier to follow.', 'read' => '4 min read', 'image' => 'images/crypto-hero-poster.jpg'],
        ];
    @endphp

    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">Insights</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">Notes from the CapitalPath team.</h2>
                <p class="mt-4 text-base leading-8 text-muted">Market notes, platform updates and investor education.</p>
                <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-faint">{{ count($articles) }} articles published</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ($articles as $article)
                    <article class="overflow-hidden rounded-2xl border border-line bg-white">
                        <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" class="h-52 w-full object-cover">
                        <div class="p-6 sm:p-8">
                            <div class="flex items-center justify-between gap-4">
                                <span class="rounded-full bg-brand/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand">{{ $article['category'] }}</span>
                                <span class="text-xs text-faint">{{ $article['read'] }}</span>
                            </div>
                            <h3 class="mt-5 font-display text-2xl font-bold text-ink">{{ $article['title'] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-muted">{{ $article['description'] }}</p>
                            <a href="{{ route('register') }}" class="mt-5 inline-block text-sm font-bold text-brand transition hover:text-brand-dark">Read the note</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ink">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-16 sm:flex-row sm:items-center lg:px-8">
            <div>
                <p class="font-script text-2xl text-rose">Stay close to the market</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-white">Place decisions beside market context.</h2>
                <p class="mt-2 max-w-2xl text-sm text-faint">The CapitalPath home page includes TradingView charts and market tables so you can review opportunities alongside current market context.</p>
            </div>
            <a href="{{ route('home') }}" class="rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Open the landing page</a>
        </div>
    </section>
</x-layouts.public>
