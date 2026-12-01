<footer class="mt-20 border-t border-gray-800 bg-[#050608]">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-12 w-auto">
            </a>
            <p class="mt-5 max-w-sm text-sm leading-7 text-gray-400">
                From exceptional customer service to excellent trading conditions, we ensure that our clients are always our top priority.
            </p>
        </div>
        <div>
            <h3 class="mb-5 text-sm font-semibold uppercase tracking-widest text-white">Company</h3>
            <ul class="space-y-3 text-sm text-gray-400">
                <li><a href="{{ route('home') }}" class="hover:text-[#0CA24B]">Home</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-[#0CA24B]">About us</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-[#0CA24B]">Contact us</a></li>
                <li><a href="{{ route('blogs') }}" class="hover:text-[#0CA24B]">Latest News</a></li>
                <li><a href="{{ route('investment.plan') }}" class="hover:text-[#0CA24B]">Investment Plans</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-5 text-sm font-semibold uppercase tracking-widest text-white">Support</h3>
            <ul class="space-y-3 text-sm text-gray-400">
                <li><a href="{{ route('ticket') }}" class="hover:text-[#0CA24B]">Help Center</a></li>
                <li><a href="{{ route('kyc') }}" class="hover:text-[#0CA24B]">Verification</a></li>
                <li><a href="mailto:Support@capitalpath.trade" class="hover:text-[#0CA24B]">Support@capitalpath.trade</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-[#0CA24B]">Client Login</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-5 text-sm font-semibold uppercase tracking-widest text-white">Subscribe</h3>
            <p class="text-sm leading-6 text-gray-400">Don’t miss updates — subscribe to our latest news and offers.</p>
            <form class="relative mt-5">
                @csrf
                <input type="email" placeholder="Email Address" class="w-full rounded-md border border-gray-700 bg-gray-800 p-3 pr-14 text-sm text-gray-200 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                <button type="button" class="absolute right-0 top-0 h-full rounded-r-md bg-[#0CA24B] px-4 text-xs font-semibold text-white transition hover:bg-[#ff7e3d]">Join</button>
            </form>
        </div>
    </div>
    <div class="border-t border-gray-800 py-6 text-center text-xs text-gray-500">
        © {{ date('Y') }} All Right Reserved. CapitalPath LLC
    </div>
</footer>
