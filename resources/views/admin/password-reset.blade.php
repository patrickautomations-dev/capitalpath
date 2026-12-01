<x-layouts.admin-auth title="CapitalPath LLC - Admin Password Reset">
    <h2 class="mb-7 text-center text-xl font-semibold text-slate-900">Reset Admin Password</h2>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.password.reset.submit') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
        </div>
        <button type="submit" class="w-full rounded-lg bg-[#0CA24B] py-3 text-sm font-semibold text-white transition hover:bg-[#0b8a40]">Send Reset Code</button>
        <p class="text-center text-sm text-slate-500">
            <a href="{{ route('admin.login') }}" class="text-[#0CA24B] hover:underline">Login Here</a>
        </p>
    </form>
</x-layouts.admin-auth>
