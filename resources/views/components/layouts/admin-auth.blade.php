<x-layouts.app :title="$title">
    <div class="flex min-h-screen items-center justify-center bg-[#0b1020] px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border border-white/10 bg-white p-7 shadow-2xl sm:p-9">
            <div class="mb-8 flex justify-center">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/capitalpath-logo.svg') }}" alt="CapitalPath" class="h-14 w-auto">
                </a>
            </div>
            {{ $slot }}
        </div>
    </div>
</x-layouts.app>
