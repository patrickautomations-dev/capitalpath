<x-layouts.auth title="CapitalPath LLC- Register User" :wide="true">
    <h3 class="mb-6 text-center text-xl font-semibold text-white">Create An Account</h3>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="fname" class="mb-1 block text-sm font-medium text-white">First Name</label>
                <input type="text" name="fname" id="fname" value="{{ old('fname') }}" placeholder="First Name" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
            </div>
            <div>
                <label for="lname" class="mb-1 block text-sm font-medium text-white">Last Name</label>
                <input type="text" name="lname" id="lname" value="{{ old('lname') }}" placeholder="Last Name" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="username" class="mb-1 block text-sm font-medium text-white">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="Username" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
            </div>
            <div>
                <label for="phone" class="mb-1 block text-sm font-medium text-white">Phone</label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Phone" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-white">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Email" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
            </div>
            <div>
                <label for="currency" class="mb-1 block text-sm font-medium text-white">Account Currency</label>
                <select name="currency" id="currency" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                    @foreach ($currencies as $code => $label)
                        <option value="{{ $code }}" @selected(old('currency', 'USD') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="country" class="mb-1 block text-sm font-medium text-white">Country</label>
            <select name="country" id="country" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                @foreach ($countries as $country)
                    <option value="{{ $country }}" @selected(old('country', 'United States') === $country)>{{ $country }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="relative">
                <label for="password" class="mb-1 block text-sm font-medium text-white">Password</label>
                <input type="password" name="password" id="password" data-password-field placeholder="Password" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 pr-12 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                <button type="button" data-password-toggle aria-label="Show password" class="absolute right-3 top-9 cursor-pointer text-gray-400 hover:text-[#0CA24B]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </button>
            </div>
            <div class="relative">
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-white">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" data-password-field placeholder="Confirm Password" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 pr-12 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">
                <button type="button" data-password-toggle aria-label="Show password" class="absolute right-3 top-9 cursor-pointer text-gray-400 hover:text-[#0CA24B]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full rounded-lg bg-[#0CA24B] py-3 font-semibold text-white transition hover:bg-[#ff7e3d] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]">Register</button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-400">
        Already registered?
        <a href="{{ route('login') }}" class="font-medium text-[#0CA24B] hover:underline">Login</a>
    </p>
</x-layouts.auth>
