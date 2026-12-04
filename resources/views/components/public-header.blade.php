<header class="sticky top-0 z-40 font-body">
    <div class="border-b border-white/10 bg-[#111114]">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2.5 text-xs text-slate-400 lg:px-8">
            <p>
                Email Us:
                <a href="mailto:support@capitalpath.trade" class="ml-1 text-slate-200 transition hover:text-white">support@capitalpath.trade</a>
            </p>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="font-semibold text-white transition hover:text-[#F58886]">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="font-semibold text-white transition hover:text-rose">Sign In!</a>
                    <a href="{{ route('register') }}" class="hidden text-slate-400 transition hover:text-white sm:inline">Login/Sign Up</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-b border-white/10 bg-[#19191C]/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-10 w-auto sm:h-11">
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-slate-300 xl:flex">
                <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                <a href="{{ route('about') }}" class="transition hover:text-white">About Us</a>
                <details class="group relative">
                    <summary class="flex cursor-pointer list-none items-center gap-1 transition hover:text-white [&::-webkit-details-marker]:hidden">
                        Trading
                        <svg class="h-3.5 w-3.5 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </summary>
                    <div class="absolute left-1/2 top-full z-50 mt-4 w-52 -translate-x-1/2 rounded-xl border border-white/10 bg-ink-soft p-2 shadow-2xl">
                        <a href="{{ route('copy.trading') }}" class="block rounded-lg px-3 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Copy Trading</a>
                        <a href="{{ route('markets.crypto') }}" class="block rounded-lg px-3 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Cryptocurrency</a>
                        <a href="{{ route('markets.metals') }}" class="block rounded-lg px-3 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Precious Metals</a>
                        <a href="{{ route('markets.stocks') }}" class="block rounded-lg px-3 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Stock Options</a>
                        <a href="{{ route('markets.futures') }}" class="block rounded-lg px-3 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Futures</a>
                        <a href="{{ route('markets.energy') }}" class="block rounded-lg px-3 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Green Energy</a>
                    </div>
                </details>
                <a href="{{ route('how.it.works') }}" class="transition hover:text-white">How it Works</a>
                <a href="{{ route('contact') }}" class="transition hover:text-white">Contact</a>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="transition hover:text-white">Login/Sign Up</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden rounded-lg bg-[#A2174A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#86123d] sm:inline-flex">Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="hidden rounded-lg bg-[#A2174A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#86123d] sm:inline-flex">Get Started</a>
                @endauth
                <button type="button" data-mobile-menu-toggle aria-controls="public-mobile-menu" aria-expanded="false" aria-label="Open navigation menu" class="rounded-lg border border-white/15 p-2.5 text-slate-200 transition hover:border-white/40 xl:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
                </button>
            </div>
        </div>
    </div>
</header>

<div data-mobile-menu-backdrop class="fixed inset-0 z-40 hidden bg-black/70 xl:hidden" aria-hidden="true"></div>

<aside id="public-mobile-menu" data-mobile-menu inert aria-hidden="true" class="fixed inset-y-0 right-0 z-50 flex w-[min(20rem,85vw)] translate-x-full flex-col border-l border-white/10 bg-[#19191C] font-body shadow-2xl transition-transform duration-300 ease-out xl:hidden">
    <div class="flex items-center justify-between border-b border-white/10 px-4 py-4">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-9 w-auto">
        </a>
        <button type="button" data-mobile-menu-close aria-label="Close navigation menu" class="rounded-lg border border-white/15 p-2 text-slate-200 transition hover:border-white/40 hover:text-white">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 6l12 12M18 6L6 18"></path></svg>
        </button>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm font-medium text-slate-200">
        <a href="{{ route('home') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Home</a>
        <a href="{{ route('about') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">About Us</a>
        <details class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white [&::-webkit-details-marker]:hidden">
                Trading
                <svg class="h-4 w-4 text-slate-400 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
            </summary>
            <div class="mt-1 space-y-1 border-l border-white/10 pl-3">
                <a href="{{ route('copy.trading') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Copy Trading</a>
                <a href="{{ route('markets.crypto') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Cryptocurrency</a>
                <a href="{{ route('markets.metals') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Precious Metals</a>
                <a href="{{ route('markets.stocks') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Stock Options</a>
                <a href="{{ route('markets.futures') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Futures</a>
                <a href="{{ route('markets.energy') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Green Energy</a>
            </div>
        </details>
        <a href="{{ route('how.it.works') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">How it Works</a>
        <a href="{{ route('contact') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Contact</a>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/5 hover:text-white">Login/Sign Up</a>
    </nav>
    <div class="border-t border-white/10 p-4">
        @auth
            <a href="{{ route('dashboard') }}" class="block rounded-lg bg-[#A2174A] px-4 py-3 text-center text-sm font-semibold text-white">Dashboard</a>
        @else
            <div class="grid gap-2">
                <a href="{{ route('login') }}" class="block rounded-lg border border-white/15 px-4 py-3 text-center text-sm font-semibold text-slate-100 transition hover:border-white/40">Sign In</a>
                <a href="{{ route('register') }}" class="block rounded-lg bg-[#A2174A] px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#86123d]">Create Account</a>
            </div>
        @endauth
    </div>
</aside>

