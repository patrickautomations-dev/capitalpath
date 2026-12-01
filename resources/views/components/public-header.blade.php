<header class="sticky top-0 z-40 border-b border-gray-800 bg-[#08090d]/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/capitalpath-logo.svg') }}" alt="CapitalPath" class="h-10 w-auto">
        </a>

        <nav class="hidden items-center gap-7 text-sm font-medium text-gray-300 lg:flex">
            <a href="{{ route('home') }}" class="transition hover:text-[#0CA24B]">Home</a>
            <a href="{{ route('investment.plan') }}" class="transition hover:text-[#0CA24B]">Investment Plans</a>
            <a href="{{ route('about') }}" class="transition hover:text-[#0CA24B]">About</a>
            <a href="{{ route('contact') }}" class="transition hover:text-[#0CA24B]">Contact</a>
            <a href="{{ route('blogs') }}" class="transition hover:text-[#0CA24B]">Blog</a>
        </nav>

        <div class="flex items-center gap-2">
            <div class="relative hidden sm:block">
                <button type="button" data-menu-toggle class="flex items-center gap-2 rounded-lg border border-gray-700 px-3 py-2 text-xs text-gray-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"></path>
                    </svg>
                    <span data-language-label>English</span>
                    <span class="text-[10px]">▼</span>
                </button>
                <div data-menu class="absolute right-0 mt-2 hidden w-40 rounded-xl border border-gray-700 bg-[#11131a] p-2 shadow-xl">
                    @foreach (['English', 'Spanish', 'French', 'German', 'Arabic'] as $language)
                        <button type="button" data-language-option="{{ $language }}" class="block w-full rounded-lg px-3 py-2 text-left text-xs text-gray-300 hover:bg-gray-800">{{ $language }}</button>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('login') }}" class="rounded-lg border border-gray-700 px-4 py-2 text-xs font-semibold text-gray-200 transition hover:border-[#0CA24B] hover:text-[#0CA24B]">Login</a>
            <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#ff7e3d]">Sign up</a>
            <button type="button" data-menu-toggle class="rounded-lg border border-gray-700 p-2 text-gray-300 lg:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
        </div>
    </div>
    <div data-menu class="hidden border-t border-gray-800 bg-[#08090d] px-4 py-3 lg:hidden">
        <nav class="flex flex-col gap-3 text-sm text-gray-300">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('investment.plan') }}">Investment Plans</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('blogs') }}">Blog</a>
        </nav>
    </div>
</header>
