<footer class="mt-20 border-t border-white/10 bg-[#003049]">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-12 w-auto">
            </a>
            <p class="mt-5 max-w-sm text-sm leading-7 text-slate-300">
                CapitalPath gives investors a clear route from first deposit to disciplined portfolio growth, with transparent plans and copy trading tools in one workspace.
            </p>
        </div>
        <div>
            <h3 class="mb-5 text-sm font-semibold uppercase tracking-widest text-white">Company</h3>
            <ul class="space-y-3 text-sm text-slate-300">
                <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                <li><a href="{{ route('about') }}" class="transition hover:text-white">About us</a></li>
                <li><a href="{{ route('how.it.works') }}" class="transition hover:text-white">How it works</a></li>
                <li><a href="{{ route('copy.trading') }}" class="transition hover:text-white">Copy Trading</a></li>
                <li><a href="{{ route('blogs') }}" class="transition hover:text-white">Latest News</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-5 text-sm font-semibold uppercase tracking-widest text-white">Support</h3>
            <ul class="space-y-3 text-sm text-slate-300">
                <li><a href="{{ route('security') }}" class="transition hover:text-white">Security</a></li>
                <li><a href="{{ route('faq') }}" class="transition hover:text-white">FAQ</a></li>
                <li><a href="{{ route('contact') }}" class="transition hover:text-white">Contact us</a></li>
                <li><a href="mailto:Support@capitalpath.trade" class="transition hover:text-white">Support@capitalpath.trade</a></li>
                <li><a href="{{ route('login') }}" class="transition hover:text-white">Client Login</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-5 text-sm font-semibold uppercase tracking-widest text-white">Stay informed</h3>
            <p class="text-sm leading-6 text-slate-300">Get platform updates and market notes straight to your inbox.</p>
            <form class="relative mt-5" action="{{ route('contact') }}" method="GET">
                <input type="email" name="email" placeholder="Email Address" class="w-full rounded-md border border-white/15 bg-[#1d3557] p-3 pr-14 text-sm text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                <button type="submit" class="absolute right-0 top-0 h-full rounded-r-md bg-[#0CA24B] px-4 text-xs font-semibold text-white transition hover:bg-[#0b8a40]">Join</button>
            </form>
        </div>
    </div>
    <div class="border-t border-white/10 py-6 text-center text-xs text-slate-400">
        © {{ date('Y') }} All Right Reserved. CapitalPath LLC
    </div>
</footer>
