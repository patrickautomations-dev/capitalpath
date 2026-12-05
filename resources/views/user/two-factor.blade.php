<x-layouts.user title="Two Factor Authentication">
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <h2 class="text-lg font-semibold text-slate-900">Secure your account</h2>
        <p class="mt-2 text-sm text-slate-500">Add an extra layer of protection with an authentication app.</p>

        <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-5">
            <div class="flex h-32 w-32 items-center justify-center rounded-lg bg-white shadow-sm">
                <svg class="h-24 w-24" viewBox="0 0 21 21" fill="#0f172a">
                    <path d="M0 0h7v7H0zM14 0h7v7h-7zM7 7h7v7H7zM0 14h7v7H0zM14 14h7v7h-7z"></path>
                </svg>
            </div>
            <p class="mt-4 text-xs text-slate-500">Scan this QR code with Google Authenticator or Authy.</p>
        </div>

        <form method="POST" action="#" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="code" class="mb-2 block text-sm font-medium text-slate-700">Verification code</label>
                <input id="code" name="code" type="text" inputmode="numeric" placeholder="000000" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm tracking-widest focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <button type="button" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white transition hover:bg-[#d90f7f]">Enable Two Factor</button>
        </form>
    </div>
</x-layouts.user>
