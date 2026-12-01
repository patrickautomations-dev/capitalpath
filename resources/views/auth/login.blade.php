<x-layouts.auth title="CapitalPath LLC- Login Page">
    <h3 class="mb-6 text-center text-xl font-semibold text-white">Welcome, Login to your account!</h3>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-white">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Enter Your Email" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 transition focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
        </div>

        <div class="relative">
            <label for="password" class="mb-2 block text-sm font-semibold text-white">Password</label>
            <input type="password" name="password" id="password" data-password-field placeholder="Enter Password" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 pr-12 text-gray-100 transition focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
            <button type="button" data-password-toggle aria-label="Show password" class="absolute right-3 top-10 cursor-pointer text-gray-400 transition hover:text-[#0CA24B]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </button>
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-gray-400">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-700 bg-gray-900 text-[#0CA24B] focus:ring-[#0CA24B]">
                Remember me
            </label>
            <a href="{{ route('forgot.password') }}" class="text-gray-400 transition hover:text-[#0CA24B]">Forget password? Click here to reset</a>
        </div>

        <button type="submit" class="flex w-full items-center justify-center rounded-lg bg-[#0CA24B] py-3 font-semibold text-white transition hover:bg-[#ff7e3d] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">Log In</button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-400">
        Don't Own an Account?
        <a href="{{ route('register') }}" class="font-medium text-[#0CA24B] hover:underline">Register</a>
    </p>
</x-layouts.auth>
