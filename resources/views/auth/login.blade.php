<x-layouts.auth title="CapitalPath LLC - Login">
    <h2 class="text-center font-display text-2xl font-bold text-white">Welcome Back</h2>
    <p class="mt-2 text-center text-sm text-slate-400">Please login to continue</p>

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="sr-only">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Enter Email" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
        </div>

        <div class="relative">
            <label for="password" class="sr-only">Password</label>
            <input type="password" name="password" id="password" data-password-field required autocomplete="current-password" placeholder="Enter Password" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 pr-12 text-sm text-white placeholder:text-slate-500 focus:border-[#2F55D4] focus:outline-none focus:ring-1 focus:ring-[#2F55D4]">
            <button type="button" data-password-toggle aria-label="Show password" class="absolute right-3 top-3 text-slate-500 transition hover:text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </button>
        </div>

        <div class="flex items-center justify-between gap-4 text-sm">
            <label class="flex items-center gap-2 text-slate-400">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/20 bg-[#0F172A] text-[#2F55D4] focus:ring-[#2F55D4]">
                Remember me
            </label>
            <a href="{{ route('forgot.password') }}" class="text-slate-400 transition hover:text-white">Forgot password?</a>
        </div>

        <button type="submit" class="w-full rounded-lg bg-[#2F55D4] py-3 text-sm font-semibold text-white transition hover:bg-[#2446b5] focus:outline-none focus:ring-2 focus:ring-[#2F55D4] focus:ring-offset-2 focus:ring-offset-[#1E293B]">Log In</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-400">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-[#7ea1ff] hover:text-white">Create account</a>
    </p>
</x-layouts.auth>
