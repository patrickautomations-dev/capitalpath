<x-layouts.auth title="CapitalPath LLC - Create Account" :wide="true">
    <h2 class="text-center font-display text-2xl font-bold text-white">Welcome to CapitalPath</h2>
    <p class="mt-2 text-center text-sm text-slate-400">Please sign up to continue</p>

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="fname" class="sr-only">First Name</label>
                <input type="text" name="fname" id="fname" value="{{ old('fname') }}" required autocomplete="given-name" placeholder="First Name" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
            </div>
            <div>
                <label for="lname" class="sr-only">Last Name</label>
                <input type="text" name="lname" id="lname" value="{{ old('lname') }}" required autocomplete="family-name" placeholder="Last Name" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="username" class="sr-only">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" required autocomplete="username" placeholder="Username" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
            </div>
            <div>
                <label for="phone" class="sr-only">Phone Number</label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="Phone Number" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
            </div>
        </div>

        <div>
            <label for="email" class="sr-only">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="country" class="sr-only">Country</label>
                <select name="country" id="country" required class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
                    @foreach ($countries as $country)
                        <option value="{{ $country }}" @selected(old('country', 'United States') === $country)>{{ $country }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="currency" class="sr-only">Account Currency</label>
                <select name="currency" id="currency" required class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
                    @foreach ($currencies as $code => $label)
                        <option value="{{ $code }}" @selected(old('currency', 'USD') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="relative">
                <label for="password" class="sr-only">Password</label>
                <input type="password" name="password" id="password" data-password-field required autocomplete="new-password" placeholder="Password" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 pr-12 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
                <button type="button" data-password-toggle aria-label="Show password" class="absolute right-3 top-3 text-slate-500 transition hover:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </button>
            </div>
            <div class="relative">
                <label for="password_confirmation" class="sr-only">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" data-password-field required autocomplete="new-password" placeholder="Confirm Password" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 pr-12 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
                <button type="button" data-password-toggle aria-label="Show password confirmation" class="absolute right-3 top-3 text-slate-500 transition hover:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full rounded-lg bg-[#2F55D4] py-3 text-sm font-semibold text-white transition hover:bg-[#2446b5] focus:outline-none focus:ring-2 focus:ring-[#2F55D4] focus:ring-offset-2 focus:ring-offset-[#1E293B]">Create Account</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-400">
        Already registered?
        <a href="{{ route('login') }}" class="font-semibold text-[#7ea1ff] hover:text-white">Sign In</a>
    </p>
</x-layouts.auth>
