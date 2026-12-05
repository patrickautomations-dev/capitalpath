<x-layouts.user title="Change Password">
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <h2 class="text-lg font-semibold text-slate-900">Change your password</h2>
        <p class="mt-2 text-sm text-slate-500">Use at least eight characters for your new password.</p>

        <form method="POST" action="{{ route('user.password.update') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="current_password" class="mb-2 block text-sm font-medium text-slate-700">Current password</label>
                <input id="current_password" name="current_password" type="password" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                @error('current_password') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-700">New password</label>
                <input id="password" name="password" type="password" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                @error('password') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <button type="submit" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white transition hover:bg-[#d90f7f]">Update Password</button>
        </form>
    </div>
</x-layouts.user>
