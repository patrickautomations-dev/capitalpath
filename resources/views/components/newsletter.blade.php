<section class="border-t border-white/10 bg-brand">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-[1fr_0.9fr] lg:items-center lg:px-8">
        <div>
            <p class="font-script text-2xl text-white/80">Stay in the loop</p>
            <h2 class="mt-1 font-display text-3xl font-bold text-white sm:text-4xl">Subscribe to our newsletter for latest updates</h2>
            <p class="mt-3 max-w-xl text-sm leading-7 text-white/70">Market notes, platform updates and investor education, sent when there is something worth sharing.</p>
        </div>
        <div>
            <form method="POST" action="{{ route('newsletter.submit') }}" class="flex flex-col gap-3 sm:flex-row">
                @csrf
                <label for="newsletter-email" class="sr-only">Email</label>
                <input id="newsletter-email" name="email" type="email" value="{{ old('email') }}" required placeholder="Email" class="w-full rounded-lg border border-white/25 bg-white px-4 py-3 text-sm text-ink placeholder:text-muted focus:border-white focus:outline-none">
                <button type="submit" class="shrink-0 rounded-lg bg-ink px-7 py-3 text-sm font-bold text-white transition hover:bg-black">Subscribe</button>
            </form>
            @error('email')
                <p class="mt-2 text-xs text-white">{{ $message }}</p>
            @enderror
            <p class="mt-3 text-xs text-white/60">* We will not share your personal information with anyone.</p>
        </div>
    </div>
</section>
