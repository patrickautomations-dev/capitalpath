<x-layouts.public title="CapitalPath LLC - Copy trading">
    <x-page-hero title="Copy trading with boundaries" crumb="Copy Trading" parent="Trading" :parent-url="route('markets.crypto')" />

    @php
        $steps = [
            ['title' => 'Join the Community', 'description' => 'Share ideas and connect with a broad community of investors reviewing strategies and market context.'],
            ['title' => 'Copy Strategies', 'description' => 'Follow a strategy you have reviewed, mirror its activity and keep your stop loss threshold visible.'],
            ['title' => 'Share Your Own', 'description' => 'Share your own approach with followers and keep every copied outcome connected to your dashboard.'],
        ];
        $faqs = [
            ['question' => 'How does copy trading work?', 'answer' => 'As an investor, you choose a strategy and decide how much to allocate. Activity within that strategy is replicated in your portfolio. As a strategy manager, you share an approach and can earn a share of follower profits.'],
            ['question' => 'Can I be a strategy manager and an investor?', 'answer' => 'Yes. The same account can review and follow other strategies while also sharing its own approach, provided you understand the risks and boundaries involved.'],
            ['question' => 'Is copy trading good for new traders?', 'answer' => 'It can be a useful way to observe how experienced traders approach the market. It does not remove risk, so start with a clear amount and a stop loss threshold you understand.'],
        ];
        $traders = [
            ['name' => 'BitBull', 'focus' => 'Crypto momentum', 'image' => 'images/traders/bitbull.jpeg', 'return' => '91%'],
            ['name' => 'Crypto Sage', 'focus' => 'Portfolio rotation', 'image' => 'images/traders/cryptosage26-ai.jpeg', 'return' => '96%'],
            ['name' => 'Giovanni', 'focus' => 'Multi-market', 'image' => 'images/traders/giovanni-santostasi.jpeg', 'return' => '99.67%'],
        ];
    @endphp

    <section class="border-b border-line bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 lg:grid-cols-2 lg:px-8 lg:py-20">
            <div>
                <p class="font-script text-2xl text-brand">Copy trading</p>
                <h2 class="mt-1 max-w-xl font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Trade like an expert in no time at all.</h2>
                <h3 class="mt-4 max-w-xl font-display text-2xl font-semibold text-brand">Or earn a share of profits from your own strategies.</h3>
                <p class="mt-5 max-w-xl text-base leading-8 text-muted">
                    You do not need to be an expert to participate like one, or spend every hour in front of a chart. Follow a strategy you have reviewed, set a boundary and keep the outcome visible.
                </p>
                <a href="{{ route('register') }}" class="mt-7 inline-flex rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Start Copy Trading</a>
            </div>
            <div class="relative">
                <div class="overflow-hidden rounded-3xl border border-line bg-ink">
                    <img src="{{ asset('images/el-2.png') }}" alt="Copy trading" class="h-[430px] w-full object-cover sm:h-[500px]">
                </div>
                <div class="absolute -bottom-6 left-6 right-6 rounded-2xl bg-ink p-5 text-white shadow-2xl sm:right-auto sm:w-72">
                    <p class="font-script text-2xl text-rose">You keep the final say</p>
                    <p class="mt-1 font-display text-xl font-bold">Set the boundary first.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ($steps as $step)
                    <article class="rounded-2xl border border-line bg-white p-7">
                        <p class="font-display text-4xl font-bold text-brand">0{{ $loop->iteration }}</p>
                        <h3 class="mt-4 font-display text-2xl font-bold text-ink">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-muted">{{ $step['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-20">
            <div>
                <p class="font-script text-2xl text-brand">A large community</p>
                <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">There is no shortage of strategies to review.</h2>
                <p class="mt-5 max-w-xl text-base leading-8 text-muted">
                    Our community brings together investors and strategy managers across multiple markets. Review the focus, the approach and the boundary before you follow any strategy.
                </p>
                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach (['Forex', 'Indices', 'Crypto', 'Commodities'] as $market)
                        <div class="rounded-xl border border-line bg-mist px-4 py-4 text-center text-sm font-bold text-ink">{{ $market }}</div>
                    @endforeach
                </div>
                <a href="{{ route('register') }}" class="mt-8 inline-flex rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Join the community</a>
            </div>
            <div class="rounded-3xl border border-line bg-mist p-7">
                <p class="font-script text-2xl text-brand">Review before you copy</p>
                <div class="mt-5 space-y-4">
                    @foreach ($traders as $trader)
                        <a href="{{ route('register') }}" class="flex items-center gap-4 rounded-xl border border-line bg-white p-4 transition hover:border-brand/40">
                            <img src="{{ asset($trader['image']) }}" alt="{{ $trader['name'] }}" class="h-12 w-12 rounded-full object-cover">
                            <div>
                                <p class="text-sm font-bold text-ink">{{ $trader['name'] }}</p>
                                <p class="text-xs text-muted">{{ $trader['focus'] }}</p>
                            </div>
                            <p class="ml-auto text-sm font-bold text-brand">{{ $trader['return'] }}</p>
                        </a>
                    @endforeach
                </div>
                <p class="mt-5 text-xs leading-5 text-faint">Past performance does not guarantee future results. Copy trading involves risk.</p>
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto max-w-4xl px-4 py-16 lg:px-8">
            <div class="text-center">
                <p class="font-script text-2xl text-brand">Have any question?</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">Frequently asked questions.</h2>
            </div>
            <div class="mt-10 space-y-3">
                @foreach ($faqs as $faq)
                    <details class="rounded-xl border border-line bg-white px-5 py-4">
                        <summary class="cursor-pointer text-sm font-bold text-ink">{{ $faq['question'] }}</summary>
                        <p class="mt-3 text-sm leading-7 text-muted">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ink">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-16 sm:flex-row sm:items-center lg:px-8">
            <div>
                <p class="font-script text-2xl text-rose">Copy with a boundary you choose</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-white">Review a trader and set your stop loss.</h2>
                <p class="mt-2 text-sm text-faint">Keep every outcome visible from the same account.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-brand px-7 py-3.5 text-sm font-bold text-white transition hover:bg-brand-dark">Create your account</a>
        </div>
    </section>
</x-layouts.public>
