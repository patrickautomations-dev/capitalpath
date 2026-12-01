<x-layouts.auth title="CapitalPath LLC- Reset Password">
    <h3 class="mb-6 text-center text-xl font-semibold text-white">Set A New Password</h3>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.reset.submit') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-white">Email Address</label>
            <input type="email" name="email" id="email" value="{{ $email }}" readonly class="w-full rounded-lg border border-gray-700 bg-gray-800 p-3 text-gray-300">
        </div>
        <div class="relative">
            <label for="password" class="mb-2 block text-sm font-semibold text-white">New Password</label>
            <input type="password" name="password" id="password" data-password-field class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 pr-12 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
            <button type="button" data-password-toggle aria-label="Show password" class="absolute right-3 top-10 cursor-pointer text-gray-400 hover:text-[#0CA24B]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </button>
        </div>
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-white">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
        </div>
        <button type="submit" class="w-full rounded-lg bg-[#0CA24B] py-3 font-semibold text-white transition hover:bg-[#ff7e3d]">Reset Password</button>
    </form>
</x-layouts.auth>
