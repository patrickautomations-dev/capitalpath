<x-layouts.public title="CapitalPath LLC - Contact">
    <x-page-hero title="Contact" crumb="Contact" />

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-2xl border border-gray-800 bg-[#0e0f13] p-7 sm:p-10">
                <h2 class="text-2xl font-semibold text-white">Send Message</h2>
                <p class="mt-2 text-sm text-gray-400">Tell us how we can help and our team will get back to you.</p>

                <form method="POST" action="{{ route('contact.submit') }}" class="mt-8 space-y-5">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-white">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Your name" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-sm text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                            @error('name') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-white">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-sm text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                            @error('email') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="message" class="mb-2 block text-sm font-semibold text-white">Message</label>
                        <textarea id="message" name="message" rows="6" placeholder="How can we help?" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-sm text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#ff7e3d]">Send Message</button>
                </form>
            </div>

            <div class="space-y-5">
                @foreach ([['Chat to support', 'Speak to our friendly team', 'Support@capitalpath.trade', 'mailto:Support@capitalpath.trade'], ['Visit us', 'Visit our office HQ', 'CapitalPath LLC', '#'], ['Call us', 'Mon-Fri from 9am to 5pm', '+44 7443 758592', 'tel:+447443758592']] as $card)
                    <div class="rounded-2xl border border-gray-800 bg-[#0e0f13] p-7">
                        <h3 class="font-semibold text-white">{{ $card[0] }}</h3>
                        <p class="mt-2 text-sm text-gray-400">{{ $card[1] }}</p>
                        <a href="{{ $card[3] }}" class="mt-4 inline-block text-sm font-semibold text-[#0CA24B] hover:underline">{{ $card[2] }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
