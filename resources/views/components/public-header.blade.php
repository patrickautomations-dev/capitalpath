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
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-[#0CA24B] px-4 py-2 text-xs font-semibold text-white">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="rounded-lg border border-white/15 px-4 py-2 text-xs font-semibold text-slate-100 transition hover:border-white/40">Login</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-[#0CA24B] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0b8a40]">Sign up</a>
            @endauth
            <button type="button" data-menu-toggle class="rounded-lg border border-white/15 p-2 text-slate-200 xl:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
        </div>
    </div>
    <div data-menu class="hidden border-t border-white/10 bg-[#003049] px-4 py-3 xl:hidden">
        <nav class="flex flex-col gap-3 text-sm text-slate-200">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('how.it.works') }}">How it works</a>
            <a href="{{ route('investment.plan') }}">Investment Plans</a>
            <a href="{{ route('copy.trading') }}">Copy Trading</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('security') }}">Security</a>
            <a href="{{ route('faq') }}">FAQ</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </div>
</header>
