<footer class="border-t border-white/10 bg-ink font-body">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="sm:col-span-2 lg:col-span-1">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-14 w-auto">
            </a>
            <p class="mt-5 max-w-sm text-sm leading-7 text-faint">
                CapitalPath helps investors move from first deposit to deliberate portfolio decisions with transparent plans, copy trading controls and visible reporting.
            </p>
            <a href="mailto:support@capitalpath.trade" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-rose transition hover:text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16v14H4zM4 7l8 6 8-6"></path></svg>
                support@capitalpath.trade
            </a>
        </div>
        <div>
            <h3 class="mb-5 font-display text-sm font-bold uppercase tracking-widest text-white">What we do</h3>
            <ul class="space-y-3 text-sm text-faint">
                <li><a href="{{ route('about') }}" class="transition hover:text-white">About</a></li>
                <li><a href="{{ route('contact') }}" class="transition hover:text-white">Contact us</a></li>
                <li><a href="{{ route('how.it.works') }}" class="transition hover:text-white">How it Works</a></li>
                <li><a href="{{ route('copy.trading') }}" class="transition hover:text-white">Copy trading</a></li>
                <li><a href="{{ route('investment.plan') }}" class="transition hover:text-white">Investment plans</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-5 font-display text-sm font-bold uppercase tracking-widest text-white">Discover</h3>
            <ul class="space-y-3 text-sm text-faint">
                <li><a href="{{ route('markets.crypto') }}" class="transition hover:text-white">Crypto</a></li>
                <li><a href="{{ route('markets.metals') }}" class="transition hover:text-white">Gold &amp; Silver</a></li>
                <li><a href="{{ route('markets.stocks') }}" class="transition hover:text-white">Stock Options</a></li>
                <li><a href="{{ route('markets.futures') }}" class="transition hover:text-white">Futures</a></li>
                <li><a href="{{ route('markets.energy') }}" class="transition hover:text-white">Green Energy</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-5 font-display text-sm font-bold uppercase tracking-widest text-white">Contact</h3>
            <ul class="space-y-3 text-sm text-faint">
                <li><a href="mailto:support@capitalpath.trade" class="transition hover:text-white">support@capitalpath.trade</a></li>
                <li><a href="{{ route('login') }}" class="transition hover:text-white">Client login</a></li>
                <li><a href="{{ route('register') }}" class="transition hover:text-white">Create account</a></li>
                <li><a href="{{ route('security') }}" class="transition hover:text-white">Security</a></li>
                <li><a href="{{ route('faq') }}" class="transition hover:text-white">FAQ</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10 py-6 text-center text-xs text-faint">
        &copy; {{ date('Y') }} All Right Reserved. CapitalPath LLC
    </div>
</footer>
