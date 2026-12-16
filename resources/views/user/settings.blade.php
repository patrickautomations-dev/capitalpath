<x-layouts.user title="Settings">
    @php
        $user = Auth::user();
        $currencies = ['USD', 'EUR', 'GBP', 'NGN'];
    @endphp

    <div class="mx-auto max-w-6xl space-y-6">
        @if (session('status'))
            <div class="rounded-xl border border-[#0CA24B]/40 bg-[#0CA24B]/10 px-4 py-3 text-sm text-[#86efac]">{{ session('status') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-white/10 bg-white/5 p-6">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Account</p>
                <h2 class="mt-2 text-2xl font-bold text-white">Profile Settings</h2>
                <p class="mt-1 text-sm text-slate-400">Manage your personal information, security, and support preferences.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('kyc') }}" class="rounded-lg border border-white/20 px-4 py-2 text-xs font-bold text-white transition hover:border-[#FF1493] hover:text-[#FF7EB8]">KYC Verification</a>
                <a href="{{ route('ticket') }}" class="rounded-lg border border-white/20 px-4 py-2 text-xs font-bold text-white transition hover:border-[#FF1493] hover:text-[#FF7EB8]">Support Tickets</a>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h3 class="text-lg font-bold text-white">Personal information</h3>
                <p class="mt-1 text-xs text-slate-400">Keep your details current so your account stays secure.</p>

                <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf
                    @method('PUT')

                    <div class="sm:col-span-2">
                        <label for="avatar" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Profile photo</label>
                        <div class="flex items-center gap-4 rounded-xl border border-white/10 bg-[#003049] p-4">
                            @if ($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-14 w-14 rounded-full object-cover">
                            @else
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FF1493] text-lg font-bold text-white">{{ strtoupper(Str::substr($user->name ?? 'User', 0, 1)) }}</span>
                            @endif
                            <input id="avatar" name="avatar" type="file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FF1493] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white">
                        </div>
                        @error('avatar') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @error('name') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @error('email') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Phone number</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @error('phone') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="country" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Country</label>
                        <input id="country" name="country" type="text" value="{{ old('country', $user->country) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @error('country') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="currency" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Currency</label>
                        <select id="currency" name="currency" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                            @foreach ($currencies as $currency)
                                <option value="{{ $currency }}" @selected(old('currency', $user->currency) === $currency)>{{ $currency }}</option>
                            @endforeach
                        </select>
                        @error('currency') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="city" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">City</label>
                        <input id="city" name="city" type="text" value="{{ old('city', $user->city) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @error('city') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="state" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">State / Region</label>
                        <input id="state" name="state" type="text" value="{{ old('state', $user->state) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @error('state') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="zip_code" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">ZIP / Postal code</label>
                        <input id="zip_code" name="zip_code" type="text" value="{{ old('zip_code', $user->zip_code) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @error('zip_code') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full rounded-lg bg-[#FF1493] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Save Changes</button>
                    </div>
                </form>
            </section>

            <div class="space-y-6">
                <section id="password" class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-bold text-white">Reset password</h3>
                    <p class="mt-1 text-xs text-slate-400">Use at least eight characters for your new password.</p>

                    <form method="POST" action="{{ route('user.password.update') }}" class="mt-6 space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Current password</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                            @error('current_password') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">New password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                            @error('password') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Confirm new password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-[#FF1493] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Update Password</button>
                    </form>
                </section>

                <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-bold text-white">Verification</h3>
                    <p class="mt-1 text-xs text-slate-400">Submit your identity documents to unlock higher limits.</p>
                    <div class="mt-5 flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#003049] p-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">KYC status</p>
                            <p class="mt-1 text-sm font-bold text-white">{{ $user->kycStatusLabel() }}</p>
                        </div>
                        <a href="{{ route('kyc') }}" class="rounded-lg border border-[#FF1493]/60 px-4 py-2 text-xs font-bold text-[#FF7EB8] transition hover:bg-[#FF1493] hover:text-white">Open KYC</a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layouts.user>
