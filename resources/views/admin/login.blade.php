<x-layouts.admin-auth title="CapitalPath LLC - Admin Login">
    <h2 class="mb-7 text-center text-xl font-semibold text-slate-900">Sign in to Admin</h2>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter email" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
        </div>
        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
            <input id="password" type="password" name="password" placeholder="Enter password" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
        </div>
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#0CA24B] focus:ring-[#0CA24B]">
                Remember Me
            </label>
            <a href="{{ route('admin.password.reset') }}" class="text-[#0CA24B] hover:underline">Forgot Password?</a>
        </div>
        <button type="submit" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white transition hover:bg-[#d90f7f]">Login</button>
    </form>
</x-layouts.admin-auth>
