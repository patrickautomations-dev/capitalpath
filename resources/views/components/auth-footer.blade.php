@php
    $languages = [
        'English', 'Spanish', 'French', 'German', 'Arabic', 'Chinese', 'Hindi', 'Portuguese',
        'Russian', 'Italian', 'Japanese', 'Korean', 'Turkish', 'Dutch', 'Polish', 'Swedish',
        'Ukrainian', 'Greek', 'Czech', 'Romanian', 'Hungarian', 'Danish', 'Finnish', 'Thai',
        'Vietnamese', 'Indonesian', 'Malaysian', 'Bulgarian', 'Hebrew', 'Norwegian', 'Slovak',
        'Slovenian', 'Croatian', 'Lithuanian', 'Latvian', 'Estonian', 'Filipino', 'Serbian',
        'Catalan', 'Urdu', 'Tamil', 'Telugu', 'Malayalam', 'Bengali', 'Gujarati', 'Kannada',
        'Punjabi', 'Sinhala', 'Burmese', 'Swahili', 'Amharic', 'Azerbaijani',
    ];
@endphp

<footer class="border-t border-gray-800 bg-[#08090d] text-gray-300">
    <div class="border-b border-gray-800 py-9">
        <div class="mx-auto grid max-w-7xl gap-9 px-4 md:grid-cols-3 lg:px-8">
            <div class="flex flex-col items-center md:items-start">
                <div class="relative">
                    <div class="relative inline-block">
                        <button type="button" data-language-toggle class="flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-sm text-gray-900 transition hover:text-gray-700">
                            <svg class="h-4 w-5" viewBox="0 0 640 480" aria-hidden="true">
                                <path fill="#bd3d44" d="M0 0h640v480H0z"></path>
                                <path fill="#fff" d="M0 55h640v55H0zm0 110h640v55H0zm0 110h640v55H0zm0 110h640v55H0z"></path>
                                <path fill="#192f5d" d="M0 0h364v260H0z"></path>
                            </svg>
                            <span data-language-label>EN</span>
                            <span class="text-[10px]">▼</span>
                        </button>
                        <div data-language-menu class="absolute right-0 z-50 mt-2 hidden max-h-96 w-56 overflow-auto rounded-xl bg-[#1A1428] p-2 shadow-lg">
                            <ul class="space-y-1 text-sm text-gray-300">
                                @foreach ($languages as $language)
                                    <li>
                                        <button type="button" data-language-option="{{ $language }}" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-700">
                                            <span class="flex h-4 w-5 items-center justify-center rounded-sm bg-gray-700 text-[8px] text-white">{{ Str::substr($language, 0, 2) }}</span>
                                            {{ $language }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="mb-2 font-semibold text-white">Live Chat</h4>
                <p class="text-sm leading-6 text-gray-400">For quick support, use our live chat button at the side of your screen.</p>
            </div>

            <div>
                <h4 class="mb-2 font-semibold text-white">E-Mail Us</h4>
                <a href="mailto:Support@capitalpath.trade" class="text-sm text-[#0CA24B] hover:underline">Support@capitalpath.trade</a>
                <form class="relative mt-5">
                    @csrf
                    <input type="email" placeholder="Email Address" class="w-full rounded-md border border-gray-700 bg-gray-800 p-3 pr-14 text-sm text-gray-200 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                    <button type="button" class="absolute right-0 top-0 h-full rounded-r-md bg-[#0CA24B] px-4 text-xs font-semibold text-white transition hover:bg-[#ff7e3d]">Join</button>
                </form>
            </div>
        </div>
    </div>

    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 md:grid-cols-[1.5fr_1fr_1fr] lg:px-8">
        <div>
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-12 w-auto">
            </a>
            <p class="mt-5 max-w-md text-sm leading-7 text-gray-400">
                From exceptional customer service to excellent trading conditions, we ensure that our clients are always our top priority. We continually improve our services to maintain the highest standards of customer satisfaction.
            </p>
        </div>
        <div>
            <h4 class="mb-4 font-semibold text-white">Company</h4>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><a href="{{ route('home') }}" class="hover:text-[#0CA24B]">Home</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-[#0CA24B]">About us</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-[#0CA24B]">Contact us</a></li>
                <li><a href="{{ route('blogs') }}" class="hover:text-[#0CA24B]">Latest News</a></li>
                <li><a href="{{ route('investment.plan') }}" class="hover:text-[#0CA24B]">Investment Plans</a></li>
            </ul>
        </div>
        <div>
            <h4 class="mb-4 font-semibold text-white">Explore</h4>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><a href="#" class="hover:text-[#0CA24B]">Crypto Market Cap</a></li>
                <li><a href="#" class="hover:text-[#0CA24B]">Market Screener</a></li>
                <li><a href="#" class="hover:text-[#0CA24B]">Technical Analysis</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-[#0CA24B]">Login</a></li>
                <li><a href="{{ route('register') }}" class="hover:text-[#0CA24B]">Register</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-gray-800 py-5 text-center text-xs text-gray-500">
        © {{ date('Y') }} All Right Reserved. CapitalPath LLC
    </div>
</footer>
