@props(['title', 'wide' => false])

<x-layouts.app :title="$title">
    <section class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#003049] px-4 py-12 font-body text-slate-200">
        <div class="w-full {{ $wide ? 'max-w-2xl' : 'max-w-md' }}">
            <div class="mb-6 flex justify-center">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-12 w-auto sm:h-14">
                </a>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#0D2B40] p-6 shadow-2xl sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">&copy; {{ date('Y') }} CapitalPath LLC. All rights reserved.</p>
        </div>
    </section>
</x-layouts.app>
