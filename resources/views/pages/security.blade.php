<x-layouts.public title="CapitalPath LLC - Security">
    <x-page-hero title="Security and visibility" crumb="Security" />

    @php
        $pillars = [
            ['title' => 'Account access', 'description' => 'Sign in with your own credentials and keep account actions tied to your investor profile.', 'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM5 11V8a7 7 0 0 1 14 0v3M4 11h16v10H4z'],
            ['title' => 'Request review', 'description' => 'Deposits, withdrawals, investments and copy requests pass through a review queue before they change your capital.', 'icon' => 'M9 5h6M9 12h6M9 19h6M5 5h.01M5 12h.01M5 19h.01'],
            ['title' => 'Clear records', 'description' => 'Accepted profit, loss, credit and deduction entries are stored in your history with signed effects.', 'icon' => 'M4 19V9m5 10V5m5 14v-7m5 7V7'],
            ['title' => 'Verification', 'description' => 'Identity documents are handled through a dedicated KYC request so account details can be checked consistently.', 'icon' => 'M5 4h14v16H5zM8 9h8M8 13h5'],
            ['title' => 'Support channel', 'description' => 'Tickets and contact requests give you a written trail when you need help from the team.', 'icon' => 'M4 5h16v11H8l-4 4z'],
            ['title' => 'Defined controls', 'description' => 'Copy trading requires a stop loss threshold, keeping copied capital within a boundary you chose.', 'icon' => 'M12 3l8 4v5c0 5-3.4 8.4-8 9-4.6-.6-8-4-8-9V7z'],
        ];
        $workflow = [
            ['You submit', 'The request appears in your account with its type, amount and supporting details.'],
            ['Team reviews', 'Admin checks the request against your profile and current wallet state.'],
            ['Balance updates', 'Accepted requests update the wallet and history; rejected requests stay documented.'],
            ['You verify', 'Dashboard totals and history let you confirm the outcome without guessing.'],
        ];
    @endphp

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">How we think about safety</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Visibility is part of protection</h2>
                <p class="mt-4 leading-8 text-slate-600">CapitalPath is built so that important actions are reviewed, recorded and easy to trace. The goal is not to hide complexity behind a button, but to show what happened to your capital at every step.</p>
            </div>
            <div class="mt-12 grid gap-10 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($pillars as $pillar)
                    <article class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $pillar['icon'] }}"></path></svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-[#003049]">{{ $pillar['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $pillar['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden border-y border-white/10 bg-[#003049]">
        <img src="{{ asset('images/steps-background.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-[#003049]/90"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#4ade80]">Review flow</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Every request leaves a trail</h2>
                <p class="mt-4 leading-8 text-slate-300">From deposit to withdrawal, the platform keeps the request status and resulting balance change connected. That makes it simpler to reconcile what you submitted with what appears in your wallet.</p>
            </div>
            <div class="mt-10 grid gap-8 md:grid-cols-2 xl:grid-cols-4 xl:divide-x xl:divide-white/20">
                @foreach ($workflow as $item)
                    <article class="px-2 text-center sm:px-6">
                        <p class="text-3xl font-bold text-[#4ade80]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-4 text-lg font-bold text-white">{{ $item[0] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-300">{{ $item[1] }}</p>
                        @if (! $loop->last)
                            <div class="mt-6 flex justify-center xl:hidden" aria-hidden="true">
                                <svg class="h-5 w-5 text-[#4ade80]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M6 13l6 6 6-6"></path></svg>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="grid items-start gap-12 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Account hygiene</p>
                    <h2 class="mt-4 text-3xl font-bold text-[#003049]">Practice good account habits</h2>
                    <ul class="mt-8 space-y-5">
                        @foreach (['Use a unique password for your CapitalPath account.', 'Keep your email address current so request updates reach you.', 'Review your history after every accepted profit, loss, credit or deduction.', 'Set a stop loss threshold that reflects your own risk plan before copying.', 'Contact support if a request or balance looks unfamiliar.'] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0CA24B]/10 text-[#087F3C]">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12l5 5L20 7"></path></svg>
                                </span>
                                <span class="text-sm leading-7 text-slate-600">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="rounded-3xl bg-[#003049] p-6 sm:p-8">
                    <h3 class="text-lg font-bold text-white">Need to check something?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Open a support ticket or send a message with the request type and date. The team can help you trace the status and the balance effect.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="rounded-lg bg-[#0CA24B] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Contact support</a>
                        <a href="{{ route('faq') }}" class="rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/50">Read FAQ</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
