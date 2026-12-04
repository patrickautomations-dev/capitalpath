<x-layouts.public title="CapitalPath LLC - About">
    <x-page-hero title="About CapitalPath" crumb="About Us" />

    @php
        $expectations = [
            'Forex trading platform',
            'Market analysis and research',
            'Educational resources',
            'Personalized trading support',
            'Customer support',
            'Risk management tools',
            'Automated trading solutions',
            'Account management services',
            'Social trading network',
        ];
        $pillars = [
            ['label' => 'Our Mission', 'title' => 'Client interests come first.', 'body' => 'Our mission is to create a clearer financial future for clients. We pursue that goal with high standards that keep the client at the centre of every decision.'],
            ['label' => 'Our Vision', 'title' => 'A multi-market approach.', 'body' => 'We implement a global, multi-strategy investment approach that engages a broad array of trading and investing opportunities across diversified markets.'],
            ['label' => 'Our Expertise', 'title' => 'Innovation with practical support.', 'body' => 'We have consistently embraced innovation to provide a superior level of assistance to clients globally, reaching beyond traditional practice into next-generation areas of expertise.'],
        ];
        $partnerships = [
            ['title' => 'Fulfilling partnerships', 'body' => 'We believe in building relationships that drive mutual success. Transparency, integrity and client-centric service ensure every trader receives the support and expertise they need. We work closely with clients to understand their goals and provide tools that fit their ambitions.'],
            ['title' => 'Always strive, never settle', 'body' => 'We pursue excellence through innovation, continuous improvement and unwavering support. Our goal is to give clients the tools, knowledge and confidence to navigate dynamic markets and reach their highest potential.'],
        ];
    @endphp

    <section class="border-b border-line bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-20">
            <div>
                <p class="font-script text-2xl text-brand">Your trusted partner</p>
                <h2 class="mt-1 max-w-xl font-display text-4xl font-bold leading-tight text-ink sm:text-5xl">Your trusted partner in global trading excellence.</h2>
                <blockquote class="mt-7 border-l-4 border-brand pl-5 text-lg font-medium leading-8 text-muted">
                    “Where there is no vision, there is no hope.”
                    <footer class="mt-2 text-sm font-semibold text-ink">George Washington Carver</footer>
                </blockquote>
                <div class="mt-8">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">What you can expect</p>
                    <p class="mt-2 max-w-xl text-sm leading-7 text-muted">Empowering traders worldwide with innovation, expertise and support that stays connected to every capital decision.</p>
                    <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ($expectations as $expectation)
                            <li class="flex items-center gap-2 text-sm text-muted">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"></path></svg>
                                </span>
                                {{ $expectation }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <a href="{{ route('register') }}" class="mt-8 inline-flex rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Get Started</a>
            </div>
            <div class="relative">
                <div class="overflow-hidden rounded-3xl border border-line bg-ink">
                    <img src="{{ asset('images/el-2.png') }}" alt="CapitalPath market overview" class="h-[450px] w-full object-cover sm:h-[540px]">
                </div>
                <div class="absolute -bottom-6 left-6 right-6 rounded-2xl bg-ink p-5 text-white shadow-2xl sm:right-auto sm:w-72">
                    <p class="font-script text-2xl text-rose">Built around trust</p>
                    <p class="mt-1 font-display text-xl font-bold">Clarity at every step.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto grid max-w-7xl items-start gap-10 px-4 py-16 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
            <div>
                <p class="font-script text-2xl text-brand">About CapitalPath</p>
                <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-ink">Trust is the bedrock of lasting relationships.</h2>
            </div>
            <div class="space-y-5 text-base leading-8 text-muted">
                <p>Like you, we know that trust is the foundation on which successful relationships are built. That is why we work to earn it every day through clear terms, visible records and support that follows through.</p>
                <p>Our aim is simple: to be a trusted partner for you and your family, helping protect and grow wealth with the same care you bring to life’s most important decisions.</p>
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">What guides us</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">Mission, vision and expertise.</h2>
            </div>
            <div class="mt-12 grid gap-5 lg:grid-cols-3">
                @foreach ($pillars as $pillar)
                    <article class="rounded-2xl border border-line bg-mist p-7">
                        <p class="font-display text-2xl font-bold text-brand">{{ $pillar['label'] }}</p>
                        <h3 class="mt-3 font-display text-xl font-bold text-ink">{{ $pillar['title'] }}</h3>
                        <p class="mt-4 text-sm leading-7 text-muted">{{ $pillar['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid gap-5 lg:grid-cols-2">
                @foreach ($partnerships as $partnership)
                    <article class="rounded-3xl border border-line bg-white p-8">
                        <div class="h-1 w-14 bg-brand"></div>
                        <h2 class="mt-6 font-display text-3xl font-bold text-ink">{{ $partnership['title'] }}</h2>
                        <p class="mt-4 text-sm leading-8 text-muted">{{ $partnership['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ink">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-16 sm:flex-row sm:items-center lg:px-8">
            <div>
                <p class="font-script text-2xl text-rose">Take the next step</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-white">See the platform for yourself.</h2>
                <p class="mt-2 text-sm text-faint">Review the plans, copy trading rules and market tools before you decide.</p>
            </div>
            <a href="{{ route('register') }}" class="rounded-lg bg-brand px-7 py-3.5 text-sm font-bold text-white transition hover:bg-brand-dark">Join CapitalPath</a>
        </div>
    </section>
</x-layouts.public>
