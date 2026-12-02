<x-layouts.public title="CapitalPath LLC - Contact">
    <x-page-hero title="Contact CapitalPath" crumb="Contact" />

    @php
        $channels = [
            ['title' => 'Email support', 'description' => 'Best for account questions and request follow-up.', 'value' => 'Support@capitalpath.trade', 'href' => 'mailto:Support@capitalpath.trade', 'icon' => 'M4 5h16v14H4zM4 7l8 6 8-6'],
            ['title' => 'Call us', 'description' => 'Monday to Friday, 9am to 5pm.', 'value' => '+44 7443 758592', 'href' => 'tel:+447443758592', 'icon' => 'M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.1.9.3 1.78.6 2.63a2 2 0 0 1-.45 2.11L8 9.7a16 16 0 0 0 6 6l1.24-1.26a2 2 0 0 1 2.11-.45c.85.3 1.73.5 2.63.6A2 2 0 0 1 22 16.92z'],
            ['title' => 'Office', 'description' => 'CapitalPath LLC client support.', 'value' => 'Remote support team', 'href' => '#', 'icon' => 'M4 21V5h16v16M8 9h2M14 9h2M8 13h2M14 13h2M10 21v-4h4v4'],
        ];
    @endphp

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Contact</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">Tell us how we can help</h2>
                <p class="mt-4 leading-8 text-slate-600">Your message enters the support workflow and can be reviewed by the team. Choose the channel that suits you best.</p>
            </div>
            <div class="mt-12 grid gap-10 sm:grid-cols-3">
                @foreach ($channels as $channel)
                    <div class="px-2 text-center">
                        <div class="flex justify-center text-slate-500">
                            <svg class="h-16 w-16 sm:h-20 sm:w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $channel['icon'] }}"></path></svg>
                        </div>
                        <h3 class="mt-5 text-base font-bold text-[#003049]">{{ $channel['title'] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-600">{{ $channel['description'] }}</p>
                        <a href="{{ $channel['href'] }}" class="mt-3 inline-block text-sm font-bold text-[#087F3C] transition hover:text-[#003049]">{{ $channel['value'] }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-3xl px-4 py-16 lg:px-8">
            <div class="text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087F3C]">Send a message</p>
                <h2 class="mt-4 text-3xl font-bold text-[#003049]">We will follow up from here</h2>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-xl border border-[#0CA24B]/30 bg-[#0CA24B]/10 px-4 py-3 text-sm text-[#087F3C]">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="mt-8 space-y-5 rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-[#003049]">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Your name" class="w-full rounded-lg border border-slate-300 bg-white p-3 text-sm text-[#003049] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                        @error('name') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-[#003049]">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full rounded-lg border border-slate-300 bg-white p-3 text-sm text-[#003049] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                        @error('email') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="message" class="mb-2 block text-sm font-semibold text-[#003049]">Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="How can we help?" class="w-full rounded-lg border border-slate-300 bg-white p-3 text-sm text-[#003049] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Send Message</button>
            </form>
        </div>
    </section>

    <section class="border-t border-white/10 bg-[#003049]">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-14 sm:flex-row sm:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Already have an account?</h2>
                <p class="mt-2 text-sm text-slate-300">Use your ticket page to attach the request type and date so the team can trace it quickly.</p>
            </div>
            <a href="{{ route('ticket') }}" class="rounded-lg border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/50">Open a ticket</a>
        </div>
    </section>
</x-layouts.public>
