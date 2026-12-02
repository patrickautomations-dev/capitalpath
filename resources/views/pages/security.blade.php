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

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">How we think about safety</p>
            <h2 class="mt-4 text-3xl font-bold text-white">Visibility is part of protection</h2>
            <p class="mt-5 leading-8 text-slate-300">CapitalPath is built so that important actions are reviewed, recorded and easy to trace. The goal is not to hide complexity behind a button, but to show what happened to your capital at every step.</p>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($pillars as $pillar)
                <article class="rounded-2xl border border-white/10 bg-[#1d3557] p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-white/10 text-[#0CA24B]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $pillar['icon'] }}"></path></svg>
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-white">{{ $pillar['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">{{ $pillar['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#003049]">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Review flow</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Every request leaves a trail</h2>
                <p class="mt-5 leading-8 text-slate-300">From deposit to withdrawal, the platform keeps the request status and resulting balance change connected. That makes it simpler to reconcile what you submitted with what appears in your wallet.</p>
            </div>
            <div class="space-y-3">
                @foreach ($workflow as $item)
                    <div class="rounded-xl border border-white/10 bg-[#1d3557] p-5">
                        <h3 class="text-sm font-bold text-white">{{ $item[0] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-300">{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1fr_0.8fr]">
            <div>
                <h2 class="text-2xl font-bold text-white">Practice good account hygiene</h2>
                <ul class="mt-6 space-y-4">
                    @foreach (['Use a unique password for your CapitalPath account.', 'Keep your email address current so request updates reach you.', 'Review your history after every accepted profit, loss, credit or deduction.', 'Set a stop loss threshold that reflects your own risk plan before copying.', 'Contact support if a request or balance looks unfamiliar.'] as $item)
                        <li class="flex items-start gap-3 rounded-xl border border-white/10 bg-[#1d3557] p-4">
                            <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-[#0CA24B]"></span>
                            <span class="text-sm leading-7 text-slate-300">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#003049] p-6">
                <h3 class="text-lg font-bold text-white">Need to check something?</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">Open a support ticket or send a message with the request type and date. The team can help you trace the status and the balance effect.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="rounded-lg bg-[#0CA24B] px-5 py-3 text-sm font-bold text-white">Contact support</a>
                    <a href="{{ route('faq') }}" class="rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white">Read FAQ</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
