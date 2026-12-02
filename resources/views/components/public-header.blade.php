<header class="sticky top-0 z-40 border-b border-white/10 bg-[#003049]">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 lg:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center">
            <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-10 w-auto">
        </a>

        <nav class="hidden items-center gap-6 text-sm font-medium text-slate-300 xl:flex">
            <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
            <a href="{{ route('how.it.works') }}" class="transition hover:text-white">How it works</a>
            <a href="{{ route('investment.plan') }}" class="transition hover:text-white">Investment Plans</a>
            <a href="{{ route('copy.trading') }}" class="transition hover:text-white">Copy Trading</a>
            <a href="{{ route('about') }}" class="transition hover:text-white">About</a>
            <a href="{{ route('faq') }}" class="transition hover:text-white">FAQ</a>
        </nav>

        <div class="flex items-center gap-2">
            <div class="relative hidden sm:block">
                <button type="button" data-menu-toggle class="flex items-center gap-2 rounded-lg border border-white/15 px-3 py-2 text-xs text-slate-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"></path>
                    </svg>
                    <span data-language-label>English</span>
                    <span class="text-[10px]">▼</span>
                </button>
                <div data-menu class="absolute right-0 mt-2 hidden w-40 rounded-xl border border-white/10 bg-[#1d3557] p-2 shadow-xl">
                    @foreach (['English', 'Spanish', 'French', 'German', 'Arabic'] as $language)
                        <button type="button" data-language-option="{{ $language }}" class="block w-full rounded-lg px-3 py-2 text-left text-xs text-slate-200 hover:bg-white/10">{{ $language }}</button>
                    @endforeach
                </div>
            </div>
            <div class="hidden items-center gap-2 sm:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-[#0CA24B] px-4 py-2 text-xs font-semibold text-white">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-white/15 px-4 py-2 text-xs font-semibold text-slate-100 transition hover:border-white/40">Login</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0b8a40]">Sign up</a>
                @endauth
            </div>
            <button type="button" data-mobile-menu-toggle aria-controls="public-mobile-menu" aria-expanded="false" aria-label="Open navigation menu" class="rounded-lg border border-white/15 p-2 text-slate-200 xl:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
        </div>
    </div>
</header>

<div data-mobile-menu-backdrop class="fixed inset-0 z-40 hidden bg-black/60 xl:hidden" aria-hidden="true"></div>

<aside id="public-mobile-menu" data-mobile-menu inert aria-hidden="true" class="fixed inset-y-0 right-0 z-50 flex w-[min(20rem,85vw)] translate-x-full flex-col border-l border-white/10 bg-[#003049] shadow-2xl transition-transform duration-300 ease-out xl:hidden">
    <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-9 w-auto">
        </a>
        <button type="button" data-mobile-menu-close aria-label="Close navigation menu" class="rounded-lg border border-white/15 p-2 text-slate-200 transition hover:border-white/40 hover:text-white">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 6l12 12M18 6L6 18"></path></svg>
        </button>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm font-medium text-slate-200">
        <a href="{{ route('home') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">Home</a>
        <a href="{{ route('how.it.works') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">How it works</a>
        <a href="{{ route('investment.plan') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">Investment Plans</a>
        <a href="{{ route('copy.trading') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">Copy Trading</a>
        <a href="{{ route('about') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">About</a>
        <a href="{{ route('security') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">Security</a>
        <a href="{{ route('faq') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">FAQ</a>
        <a href="{{ route('contact') }}" class="block rounded-lg px-3 py-3 transition hover:bg-white/10 hover:text-white">Contact</a>
    </nav>
    <div class="border-t border-white/10 p-4">
        @auth
            <a href="{{ route('dashboard') }}" class="block rounded-lg bg-[#0CA24B] px-4 py-3 text-center text-sm font-semibold text-white">Dashboard</a>
        @else
            <div class="grid gap-2">
                <a href="{{ route('login') }}" class="block rounded-lg border border-white/15 px-4 py-3 text-center text-sm font-semibold text-slate-100 transition hover:border-white/40">Login</a>
                <a href="{{ route('register') }}" class="block rounded-lg bg-[#0CA24B] px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#0b8a40]">Create account</a>
            </div>
        @endauth
    </div>
</aside>
