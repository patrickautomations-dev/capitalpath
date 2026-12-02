<x-layouts.public title="CapitalPath LLC - Contact">
    <x-page-hero title="Contact CapitalPath" crumb="Contact" />

    @php
        $channels = [
            ['title' => 'Email support', 'description' => 'Best for account questions and request follow-up.', 'value' => 'Support@capitalpath.trade', 'href' => 'mailto:Support@capitalpath.trade'],
            ['title' => 'Call us', 'description' => 'Monday to Friday, 9am to 5pm.', 'value' => '+44 7443 758592', 'href' => 'tel:+447443758592'],
            ['title' => 'Office', 'description' => 'CapitalPath LLC client support.', 'value' => 'Remote support team', 'href' => '#'],
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-2xl border border-white/10 bg-[#003049] p-7 sm:p-10">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Send a message</p>
                <h2 class="mt-4 text-2xl font-bold text-white">Tell us how we can help</h2>
                <p class="mt-2 text-sm text-slate-300">Your message enters the support workflow and can be reviewed by the team.</p>

                @if (session('status'))
                    <div class="mt-6 rounded-xl border border-[#0CA24B]/40 bg-[#0CA24B]/10 px-4 py-3 text-sm text-[#4ade80]">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.submit') }}" class="mt-8 space-y-5">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-white">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Your name" class="w-full rounded-lg border border-white/15 bg-[#1d3557] p-3 text-sm text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                            @error('name') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-white">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full rounded-lg border border-white/15 bg-[#1d3557] p-3 text-sm text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                            @error('email') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="message" class="mb-2 block text-sm font-semibold text-white">Message</label>
                        <textarea id="message" name="message" rows="6" placeholder="How can we help?" class="w-full rounded-lg border border-white/15 bg-[#1d3557] p-3 text-sm text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Send Message</button>
                </form>
            </div>

            <div class="space-y-5">
                @foreach ($channels as $channel)
                    <div class="rounded-2xl border border-white/10 bg-[#1d3557] p-7">
                        <h3 class="font-bold text-white">{{ $channel['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-300">{{ $channel['description'] }}</p>
                        <a href="{{ $channel['href'] }}" class="mt-4 inline-block text-sm font-bold text-[#4ade80] hover:text-white">{{ $channel['value'] }}</a>
                    </div>
                @endforeach
                <div class="rounded-2xl border border-white/10 bg-[#003049] p-7">
                    <h3 class="font-bold text-white">Request support</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-300">Already have an account? Use your ticket page to attach the request type and date so the team can trace it quickly.</p>
                    <a href="{{ route('ticket') }}" class="mt-4 inline-flex rounded-lg border border-white/20 px-4 py-2 text-sm font-bold text-white">Open a ticket</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
