<x-layouts.public title="CapitalPath LLC - Contact">
    <x-page-hero title="Contact CapitalPath" crumb="Contact" />

    @php
        $channels = [
            ['title' => 'Email support', 'description' => 'Best for account questions and request follow-up.', 'value' => 'Support@capitalpath.trade', 'href' => 'mailto:Support@capitalpath.trade'],
            ['title' => 'Call us', 'description' => 'Monday to Friday, 9am to 5pm.', 'value' => '+44 7443 758592', 'href' => 'tel:+447443758592'],
            ['title' => 'Open a ticket', 'description' => 'Already have an account? Attach the request type and date so the team can trace it quickly.', 'value' => 'Open a ticket', 'href' => route('ticket')],
        ];
    @endphp

    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-script text-2xl text-brand">Get in touch with us</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink sm:text-5xl">Tell us how we can help.</h2>
                <p class="mt-4 text-base leading-8 text-muted">Your message enters the support workflow and can be reviewed by the team. Choose the channel that suits you best.</p>
            </div>
            <div class="mt-12 grid gap-5 sm:grid-cols-3">
                @foreach ($channels as $channel)
                    <div class="rounded-2xl border border-line bg-mist p-7 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand/10 text-brand">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5h16v14H4zM4 7l8 6 8-6"></path></svg>
                        </div>
                        <h3 class="mt-5 font-display text-xl font-bold text-ink">{{ $channel['title'] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-muted">{{ $channel['description'] }}</p>
                        <a href="{{ $channel['href'] }}" class="mt-4 inline-block text-sm font-bold text-brand transition hover:text-brand-dark">{{ $channel['value'] }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-mist">
        <div class="mx-auto max-w-4xl px-4 py-16 lg:px-8">
            <div class="text-center">
                <p class="font-script text-2xl text-brand">Send a message</p>
                <h2 class="mt-1 font-display text-4xl font-bold text-ink">We will follow up from here.</h2>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-xl border border-brand/30 bg-brand/10 px-4 py-3 text-sm text-brand">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="mt-8 space-y-5 rounded-3xl border border-line bg-white p-6 sm:p-8">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-ink">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Your name" class="w-full rounded-lg border border-line bg-mist p-3 text-sm text-ink placeholder:text-faint focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        @error('name') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-ink">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full rounded-lg border border-line bg-mist p-3 text-sm text-ink placeholder:text-faint focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">
                        @error('email') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="message" class="mb-2 block text-sm font-semibold text-ink">Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="How can we help?" class="w-full rounded-lg border border-line bg-mist p-3 text-sm text-ink placeholder:text-faint focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="rounded-lg bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-dark">Send Message</button>
            </form>
        </div>
    </section>

    <section class="bg-ink">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-16 sm:flex-row sm:items-center lg:px-8">
            <div>
                <p class="font-script text-2xl text-rose">Already have an account?</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-white">Track every request in one place.</h2>
                <p class="mt-2 text-sm text-faint">Use your ticket page to attach the request type and date so the team can trace it quickly.</p>
            </div>
            <a href="{{ route('ticket') }}" class="rounded-lg border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:border-white/50">Open a ticket</a>
        </div>
    </section>
</x-layouts.public>
