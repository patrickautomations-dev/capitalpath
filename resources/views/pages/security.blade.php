<x-layouts.public title="CapitalPath LLC - Security">
    <x-page-hero title="Security and visibility" crumb="Security" />

    @php
        $pillars = [
            ['title' => 'Account access', 'description' => 'Sign in with your own credentials and keep account actions tied to your investor profile.'],
            ['title' => 'Request review', 'description' => 'Deposits, withdrawals, investments and copy requests pass through a review queue before they change your capital.'],
            ['title' => 'Clear records', 'description' => 'Accepted profit, loss, credit and deduction entries are stored in your history with signed effects.'],
            ['title' => 'Verification', 'description' => 'Identity documents are handled through a dedicated KYC request so account details can be checked consistently.'],
            ['title' => 'Support channel', 'description' => 'Tickets and contact requests give you a written trail when you need help from the team.'],
            ['title' => 'Defined controls', 'description' => 'Copy trading requests show the selected strategy and trade amount before they enter the review queue.'],
        ];
        $workflow = [
            ['You submit', 'The request appears in your account with its type, amount and supporting details.'],
            ['Team reviews', 'Our review team verifies the request against your profile and current wallet state.'],
            ['Balance updates', 'Accepted requests update the wallet and history; rejected requests stay documented.'],
            ['You verify', 'Dashboard totals and history let you confirm the outcome without guessing.'],
        ];
    @endphp

    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">How we think about safety</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">Visibility is part of protection.</h2>
                <p class="mt-4 text-base leading-8 text-muted">CapitalPath is built so that important actions are reviewed, recorded and easy to trace. The goal is not to hide complexity behind a button, but to show what happened to your capital at every step.</p>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($pillars as $pillar)
                    <article class="rounded-2xl border border-line bg-mist p-6">
                        <div class="h-1 w-12 bg-brand"></div>
                        <h3 class="mt-5 font-display text-xl font-bold text-ink">{{ $pillar['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-muted">{{ $pillar['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden border-y border-white/10 bg-ink">
        <img src="{{ asset('images/steps-background.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-ink/90"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-rose">Review flow</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-white">Every request leaves a trail.</h2>
                <p class="mt-4 text-base leading-8 text-faint">From deposit to withdrawal, the platform keeps the request status and resulting balance change connected. That makes it simpler to reconcile what you submitted with what appears in your wallet.</p>
            </div>
            <div class="mt-10 grid gap-8 md:grid-cols-2 xl:grid-cols-4 xl:divide-x xl:divide-white/20">
                @foreach ($workflow as $item)
                    <article class="px-2 text-center sm:px-6">
                        <p class="font-display text-3xl font-bold text-rose">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-4 font-display text-xl font-bold text-white">{{ $item[0] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-faint">{{ $item[1] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid items-start gap-12 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <p class="font-script text-2xl text-brand">Account hygiene</p>
                    <h2 class="mt-1 font-display text-4xl font-bold text-ink">Practice good account habits.</h2>
                    <ul class="mt-8 space-y-5">
                        @foreach (['Use a unique password for your CapitalPath account.', 'Keep your email address current so request updates reach you.', 'Review your history after every accepted profit, loss, credit or deduction.', 'Review the strategy and trade amount before submitting a copy request.', 'Contact support if a request or balance looks unfamiliar.'] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"></path></svg>
                                </span>
                                <span class="text-sm leading-7 text-muted">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="rounded-3xl bg-ink p-6 sm:p-8">
                    <p class="font-script text-2xl text-rose">Need to check something?</p>
                    <h3 class="mt-1 font-display text-2xl font-bold text-white">Trace the request and its effect.</h3>
                    <p class="mt-3 text-sm leading-7 text-faint">Open a support ticket or send a message with the request type and date. The team can help you trace the status and the balance effect.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="rounded-lg bg-brand px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Contact support</a>
                        <a href="{{ route('faq') }}" class="rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">Read FAQ</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
