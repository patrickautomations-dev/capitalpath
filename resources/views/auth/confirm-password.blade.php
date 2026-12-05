<x-layouts.auth title="CapitalPath LLC - Confirm Password">
    <h2 class="text-center font-display text-2xl font-bold text-white">Confirm Password</h2>
    <p class="mt-2 text-center text-sm text-slate-400">Enter your login password to continue to withdrawals.</p>

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm.store') }}" class="mt-6 space-y-4">
        @csrf

        <div class="relative">
            <label for="password" class="sr-only">Password</label>
            <input type="password" name="password" id="password" data-password-field required autofocus autocomplete="current-password" placeholder="Enter Password" class="w-full rounded-lg border border-white/15 bg-[#0F172A] px-4 py-3 pr-12 text-sm text-white placeholder:text-slate-500 focus:border-[#FF1493] focus:outline-none focus:ring-1 focus:ring-[#FF1493]">
            <button type="button" data-password-toggle aria-label="Show password" class="absolute right-3 top-3 text-slate-500 transition hover:text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </button>
        </div>

        <button type="submit" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white transition hover:bg-[#d90f7f] focus:outline-none focus:ring-2 focus:ring-[#FF1493] focus:ring-offset-2 focus:ring-offset-[#1E293B]">Confirm Password</button>
    </form>

    <a href="{{ route('dashboard') }}" class="mt-6 block text-center text-sm text-slate-400 transition hover:text-white">Cancel</a>
</x-layouts.auth>
