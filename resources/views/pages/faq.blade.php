<x-layouts.public title="CapitalPath LLC - FAQ">
    <x-page-hero title="Frequently asked questions" crumb="FAQ" />

    @php
        $groups = [
            ['title' => 'Getting started', 'items' => [
                ['How do I open an account?', 'Select Sign up, provide your name, email and password, then sign in to reach your dashboard.'],
                ['Is there a minimum investment?', 'Yes. The minimum investment is $1,000. Each plan page shows the full minimum and maximum before you submit a request.'],
                ['Where do I add funds?', 'Open Deposit, choose a wallet address, submit the amount and payment reference, then follow the request status.'],
            ]],
            ['title' => 'Plans and capital', 'items' => [
                ['What does capital back mean?', 'It describes whether the original capital is returned at the end of the plan term. Each plan shows YES or NO clearly.'],
                ['What is the contract duration?', 'Every plan lists how long it lasts. The duration is shown beside the minimum, maximum, ROI and capital-back terms.'],
                ['Can I invest using my balance?', 'Yes. If your single capital wallet has enough available balance, you can invest without making a new deposit.'],
            ]],
            ['title' => 'Copy trading', 'items' => [
                ['What is the Elite add-on?', 'The Elite add-on costs $3,000 and unlocks premium signals for copy traders who want that feature.'],
                ['What stop loss can I set?', 'Set a stop loss threshold of $1,000 or more. It defines the maximum copied-capital loss you are comfortable with.'],
                ['Can I review a trader first?', 'Yes. Open a trader profile from the directory to review strategy focus and reporting before you copy.'],
            ]],
            ['title' => 'Requests and reporting', 'items' => [
                ['How do I know if a request was accepted?', 'Request status is visible in your dashboard workflow, and accepted capital changes appear in history.'],
                ['Where can I see profit and loss?', 'The performance chart uses accepted profit and loss records. The history ledger shows each signed amount and its effect.'],
                ['What if I need help with a request?', 'Open a support ticket or use the contact form with the request type, amount and date.'],
            ]],
        ];
    @endphp

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Answers in detail</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Everything investors ask us</h2>
                <p class="mt-4 leading-8 text-slate-600">Find the answer by topic. If you cannot see what you need, the contact page connects you to the support team.</p>
            </div>

            <div class="mt-12 grid gap-10 lg:grid-cols-2">
                @foreach ($groups as $group)
                    <section class="px-2">
                        <h3 class="text-lg font-bold text-[#003049]">{{ $group['title'] }}</h3>
                        <div class="mt-5 space-y-3">
                            @foreach ($group['items'] as $item)
                                <details class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">
                                    <summary class="cursor-pointer text-sm font-bold text-[#003049]">{{ $item[0] }}</summary>
                                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $item[1] }}</p>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Still have a question?</h2>
                <p class="mt-2 text-sm text-slate-300">Send a message and we will help you find the right next step.</p>
            </div>
            <a href="{{ route('contact') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Contact us</a>
        </div>
    </section>
</x-layouts.public>
