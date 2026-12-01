@props(['title', 'wide' => false])

<x-layouts.app :title="$title">
    <section class="min-h-screen bg-[#08090d] text-gray-200 md:flex">
        <div class="flex w-full flex-col justify-center items-center px-6 py-12 md:w-1/2 lg:px-16">
            <div class="mb-6 flex justify-center">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="w-40 md:w-52">
                </a>
            </div>

            <div class="{{ $wide ? 'max-w-2xl' : 'max-w-md' }} w-full rounded-2xl border border-gray-800 bg-[#0e0f13] p-8 shadow-2xl">
                {{ $slot }}
            </div>
        </div>

        <div class="hidden w-1/2 items-center justify-center bg-black md:flex">
            <img src="{{ asset('images/frontend_login_image.png') }}" alt="Login Image" class="h-full w-full object-cover opacity-90">
        </div>
    </section>

    <button type="button" class="fixed bottom-8 left-5 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] shadow-2xl transition hover:scale-105">
        <svg class="h-7 w-7 fill-white" viewBox="0 0 32 32">
            <path d="M19.11 17.39c-.27-.14-1.6-.79-1.85-.88-.25-.09-.43-.14-.61.14-.18.27-.7.88-.86 1.06-.16.18-.32.2-.59.07-.27-.14-1.14-.42-2.18-1.35-.81-.72-1.36-1.61-1.52-1.88-.16-.27-.02-.42.12-.56.12-.12.27-.32.41-.48.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.48-.07-.14-.61-1.47-.84-2.02-.22-.53-.44-.46-.61-.46h-.52c-.18 0-.48.07-.73.34-.25.27-.95.93-.95 2.27s.97 2.63 1.11 2.82c.14.18 1.91 2.91 4.63 4.08.65.28 1.16.45 1.56.58.66.21 1.26.18 1.74.11.53-.08 1.6-.65 1.82-1.28.23-.63.23-1.17.16-1.28-.07-.11-.25-.18-.52-.32z"></path>
            <path d="M16 3C9.37 3 4 8.07 4 14.32c0 2.5.84 4.81 2.27 6.71L5 29l8.26-2.14c1.82.96 3.9 1.5 6.06 1.5 6.63 0 12-5.07 12-11.32C31.32 8.07 26.63 3 16 3zm0 20.6c-1.95 0-3.76-.55-5.28-1.49l-.38-.23-4.9 1.27 1.31-4.63-.25-.47c-1.02-1.57-1.56-3.37-1.56-5.22C4.94 9.2 9.97 4.6 16 4.6c6.03 0 11.06 4.6 11.06 10.23S22.03 23.6 16 23.6z"></path>
        </svg>
    </button>

    <x-auth-footer />
</x-layouts.app>
