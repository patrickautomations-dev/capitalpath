<header class="sticky top-0 z-40 font-body">
    <div class="border-b border-line bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/capitalpath-logo.svg') }}" alt="CapitalPath" class="h-10 w-auto sm:h-11">
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-ink xl:flex">
                <a href="{{ route('home') }}" class="transition hover:text-brand">Home</a>
                <a href="{{ route('about') }}" class="transition hover:text-brand">About Us</a>
                <div class="group relative">
                    <button type="button" class="flex items-center gap-1 transition hover:text-brand group-hover:text-brand group-focus-within:text-brand" aria-haspopup="true">
                        Trading
                        <svg class="h-3.5 w-3.5 transition duration-200 group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </button>
                    <div class="invisible absolute left-0 top-full z-50 translate-y-1 pt-3 opacity-0 transition-all duration-200 ease-out group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                        <div class="w-56 border border-line bg-white py-2 shadow-lg">
                            <a href="{{ route('copy.trading') }}" class="block px-4 py-2.5 text-sm text-ink transition hover:bg-mist hover:text-brand">Copy Trading</a>
                            <a href="{{ route('markets.crypto') }}" class="block px-4 py-2.5 text-sm text-ink transition hover:bg-mist hover:text-brand">Cryptocurrency</a>
                            <a href="{{ route('markets.metals') }}" class="block px-4 py-2.5 text-sm text-ink transition hover:bg-mist hover:text-brand">Precious Metals</a>
                            <a href="{{ route('markets.stocks') }}" class="block px-4 py-2.5 text-sm text-ink transition hover:bg-mist hover:text-brand">Stock Options</a>
                            <a href="{{ route('markets.futures') }}" class="block px-4 py-2.5 text-sm text-ink transition hover:bg-mist hover:text-brand">Futures</a>
                            <a href="{{ route('markets.energy') }}" class="block px-4 py-2.5 text-sm text-ink transition hover:bg-mist hover:text-brand">Green Energy</a>
                        </div>
                    </div>
                </div>
                <a href="{{ route('how.it.works') }}" class="transition hover:text-brand">How it Works</a>
                <a href="{{ route('contact') }}" class="transition hover:text-brand">Contact</a>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="transition hover:text-brand">Login/Sign Up</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden bg-[#A2174A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#86123d] sm:inline-flex">Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="hidden bg-[#A2174A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#86123d] sm:inline-flex">Get Started</a>
                @endauth
                <button type="button" data-mobile-menu-toggle aria-controls="public-mobile-menu" aria-expanded="false" aria-label="Open navigation menu" class="border border-line p-2.5 text-ink transition hover:border-ink/30 xl:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
                </button>
            </div>
        </div>
    </div>
</header>

<div data-mobile-menu-backdrop class="fixed inset-0 z-40 hidden bg-black/70 xl:hidden" aria-hidden="true"></div>

<aside id="public-mobile-menu" data-mobile-menu inert aria-hidden="true" class="fixed inset-y-0 right-0 z-50 flex w-[min(20rem,85vw)] translate-x-full flex-col border-l border-line bg-white font-body shadow-2xl transition-transform duration-300 ease-out xl:hidden">
    <div class="flex items-center justify-between border-b border-line px-4 py-4">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/capitalpath-logo.svg') }}" alt="CapitalPath" class="h-9 w-auto">
        </a>
        <button type="button" data-mobile-menu-close aria-label="Close navigation menu" class="border border-line p-2 text-ink transition hover:border-ink/30">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 6l12 12M18 6L6 18"></path></svg>
        </button>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm font-medium text-ink">
        <a href="{{ route('home') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Home</a>
        <a href="{{ route('about') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">About Us</a>
        <details class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between px-3 py-3 transition hover:bg-mist hover:text-brand [&::-webkit-details-marker]:hidden">
                Trading
                <svg class="h-4 w-4 text-muted transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
            </summary>
            <div class="mt-1 space-y-1 border-l border-line pl-3">
                <a href="{{ route('copy.trading') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Copy Trading</a>
                <a href="{{ route('markets.crypto') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Cryptocurrency</a>
                <a href="{{ route('markets.metals') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Precious Metals</a>
                <a href="{{ route('markets.stocks') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Stock Options</a>
                <a href="{{ route('markets.futures') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Futures</a>
                <a href="{{ route('markets.energy') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Green Energy</a>
            </div>
        </details>
        <a href="{{ route('how.it.works') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">How it Works</a>
        <a href="{{ route('contact') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Contact</a>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="block px-3 py-3 transition hover:bg-mist hover:text-brand">Login/Sign Up</a>
    </nav>
    <div class="border-t border-line p-4">
        @auth
            <a href="{{ route('dashboard') }}" class="block bg-[#A2174A] px-4 py-3 text-center text-sm font-semibold text-white">Dashboard</a>
        @else
            <div class="grid gap-2">
                <a href="{{ route('login') }}" class="block border border-line px-4 py-3 text-center text-sm font-semibold text-ink transition hover:border-ink/30">Sign In</a>
                <a href="{{ route('register') }}" class="block bg-[#A2174A] px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#86123d]">Create Account</a>
            </div>
        @endauth
    </div>
</aside>

