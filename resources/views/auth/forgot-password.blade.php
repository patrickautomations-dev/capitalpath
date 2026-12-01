<x-layouts.auth title="CapitalPath LLC- Forgot Password">
    <h3 class="mb-6 text-center text-xl font-semibold text-white">Request For Reset Password Code</h3>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('forgot.password.submit') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-white">Email Address <span class="text-red-500">*</span></label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Enter Email" class="w-full rounded-lg border border-gray-700 bg-gray-900 p-3 text-gray-100 transition focus:outline-none focus:ring-2 focus:ring-[#f26a23]">
        </div>
        <button type="submit" class="flex w-full items-center justify-center rounded-lg bg-[#f26a23] py-3 font-semibold text-white transition hover:bg-[#ff7e3d] focus:outline-none focus:ring-2 focus:ring-[#f26a23]">Send Verification Code</button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-400">
        Back to Login?
        <a href="{{ route('login') }}" class="font-medium text-[#0CA24B] hover:underline">Login</a>
    </p>
</x-layouts.auth>
