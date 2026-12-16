<x-layouts.user title="Identity Verification">
    @php
        $user = Auth::user();
        $isKycApproved = $user->kyc_status === 'approved';
        $isKycRejected = $user->kyc_status === 'rejected';
        $rejectionNote = $isKycRejected ? $latestKyc?->admin_note : null;
        $verificationTitle = match (true) {
            $isKycApproved => 'Submitted identity details',
            $isKycRejected => 'Submit updated identity documents',
            default => 'Submit your identity documents',
        };
        $verificationDescription = match (true) {
            $isKycApproved => 'Your approved identity details are shown below.',
            $isKycRejected => 'Your previous submission was rejected. Review the note and submit updated documents.',
            default => 'Complete verification to unlock withdrawals and higher investment limits.',
        };
        $statusLabel = $isKycApproved ? 'Verified' : $user->kycStatusLabel();
        $statusClasses = match (true) {
            $isKycApproved => 'rounded-full border border-[#4ade80]/50 px-4 py-2 text-xs font-bold text-[#86efac]',
            $isKycRejected => 'rounded-full border border-red-400/50 px-4 py-2 text-xs font-bold text-red-300',
            default => 'rounded-full border border-[#FF1493]/50 px-4 py-2 text-xs font-bold text-[#FF7EB8]',
        };
        $confettiPieces = [
            ['x' => '-150px', 'y' => '-92px', 'r' => '220deg', 'color' => '#FF1493', 'delay' => '0ms'],
            ['x' => '-116px', 'y' => '74px', 'r' => '-190deg', 'color' => '#38bdf8', 'delay' => '40ms'],
            ['x' => '-82px', 'y' => '-116px', 'r' => '280deg', 'color' => '#fbbf24', 'delay' => '90ms'],
            ['x' => '-48px', 'y' => '96px', 'r' => '-260deg', 'color' => '#4ade80', 'delay' => '20ms'],
            ['x' => '-12px', 'y' => '-128px', 'r' => '160deg', 'color' => '#a78bfa', 'delay' => '120ms'],
            ['x' => '24px', 'y' => '104px', 'r' => '-210deg', 'color' => '#FF7EB8', 'delay' => '60ms'],
            ['x' => '62px', 'y' => '-112px', 'r' => '300deg', 'color' => '#38bdf8', 'delay' => '30ms'],
            ['x' => '98px', 'y' => '82px', 'r' => '-170deg', 'color' => '#fbbf24', 'delay' => '100ms'],
            ['x' => '138px', 'y' => '-74px', 'r' => '240deg', 'color' => '#4ade80', 'delay' => '70ms'],
            ['x' => '158px', 'y' => '38px', 'r' => '-280deg', 'color' => '#FF1493', 'delay' => '130ms'],
            ['x' => '-132px', 'y' => '8px', 'r' => '180deg', 'color' => '#a78bfa', 'delay' => '150ms'],
            ['x' => '-68px', 'y' => '-40px', 'r' => '-240deg', 'color' => '#fbbf24', 'delay' => '110ms'],
            ['x' => '48px', 'y' => '-56px', 'r' => '270deg', 'color' => '#FF7EB8', 'delay' => '80ms'],
            ['x' => '112px', 'y' => '-20px', 'r' => '-200deg', 'color' => '#38bdf8', 'delay' => '160ms'],
            ['x' => '176px', 'y' => '-108px', 'r' => '320deg', 'color' => '#4ade80', 'delay' => '50ms'],
            ['x' => '-176px', 'y' => '-112px', 'r' => '-320deg', 'color' => '#a78bfa', 'delay' => '90ms'],
        ];
        $document = $user->kyc_document_type && $user->kyc_document_number
            ? $user->kyc_document_type.' - '.$user->kyc_document_number
            : null;
        $kycRows = [
            ['label' => 'Legal name', 'value' => $user->kyc_legal_name],
            ['label' => 'Date of birth', 'value' => $user->kyc_date_of_birth?->format('M d, Y')],
            ['label' => 'Nationality', 'value' => $user->kyc_nationality],
            ['label' => 'Occupation', 'value' => $user->kyc_occupation],
            ['label' => 'Source of funds', 'value' => $user->kyc_source_of_funds],
            ['label' => 'Address', 'value' => $user->kyc_address],
            ['label' => 'Document', 'value' => $document],
            ['label' => 'Document expiry', 'value' => $user->kyc_document_expiry?->format('M d, Y')],
            ['label' => 'Submitted', 'value' => $user->kyc_submitted_at?->format('M d, Y h:i A')],
            ['label' => 'Approved', 'value' => $user->kyc_approved_at?->format('M d, Y h:i A')],
        ];
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">
        @if (session('status'))
            <div class="rounded-xl border border-[#0CA24B]/40 bg-[#0CA24B]/10 px-4 py-3 text-sm text-[#86efac]">{{ session('status') }}</div>
        @endif

        @if ($isKycRejected)
            <section class="rounded-2xl border border-red-400/50 bg-[#4A1D24] px-6 py-5">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-2xl shadow-sm" aria-hidden="true">😞</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-red-200">Verification needs attention</p>
                        <h2 class="mt-1 text-xl font-bold text-white">Your KYC was rejected</h2>
                        <p class="mt-1 text-sm text-red-100">Review the note below and submit updated documents for another review.</p>
                        @if ($rejectionNote)
                            <p class="mt-3 rounded-lg border border-red-300/30 bg-red-500/10 px-4 py-3 text-sm text-red-50">
                                <span class="font-bold">Reviewer note:</span> {{ $rejectionNote }}
                            </p>
                        @endif
                    </div>
                    <span class="rounded-full bg-red-400 px-4 py-2 text-xs font-bold text-[#4A1D24]">Rejected</span>
                </div>
            </section>
        @endif

        @if ($isKycApproved)
            <style>
                .kyc-confetti { position: absolute; inset: 0; overflow: hidden; pointer-events: none; }
                .kyc-confetti i {
                    position: absolute;
                    top: 48%;
                    left: 50%;
                    width: 8px;
                    height: 13px;
                    border-radius: 2px;
                    opacity: 0;
                    animation: kyc-confetti-burst 1.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
                }
                .kyc-confetti i:nth-child(3n) { width: 7px; height: 7px; border-radius: 9999px; }
                @keyframes kyc-confetti-burst {
                    0% { opacity: 0; transform: translate(-50%, -50%) scale(0.4) rotate(0deg); }
                    12% { opacity: 1; }
                    100% { opacity: 0; transform: translate(calc(-50% + var(--x)), calc(-50% + var(--y))) scale(1) rotate(var(--r)); }
                }
                @media (prefers-reduced-motion: reduce) { .kyc-confetti { display: none; } }
            </style>

            <section class="relative overflow-hidden rounded-2xl border border-[#4ade80]/40 bg-[#073B2F] px-6 py-5">
                <div class="kyc-confetti" aria-hidden="true">
                    @foreach ($confettiPieces as $piece)
                        <i style="--x: {{ $piece['x'] }}; --y: {{ $piece['y'] }}; --r: {{ $piece['r'] }}; background: {{ $piece['color'] }}; animation-delay: {{ $piece['delay'] }};"></i>
                    @endforeach
                </div>
                <div class="relative flex flex-wrap items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-[#16A34A] shadow-sm">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Z"></path>
                            <path fill="#ffffff" d="M10.8 16.6 7 12.8l1.4-1.4 2.4 2.4 5.2-5.2 1.4 1.4-6.6 6.6Z"></path>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#86efac]">Verification complete</p>
                        <h2 class="mt-1 text-xl font-bold text-white">Your KYC is verified</h2>
                        <p class="mt-1 text-sm text-slate-300">Your identity has been approved. You can now continue with withdrawals and higher investment limits.</p>
                    </div>
                    <span class="rounded-full bg-[#4ade80] px-4 py-2 text-xs font-bold text-[#052e16]">Verified</span>
                </div>
            </section>
        @endif

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Account verification</p>
                    <h2 class="mt-2 text-2xl font-bold text-white">{{ $verificationTitle }}</h2>
                    <p class="mt-1 text-sm text-slate-400">{{ $verificationDescription }}</p>
                </div>
                <span class="{{ $statusClasses }}">{{ $statusLabel }}</span>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ($kycRows as $row)
                    <div class="rounded-xl border border-white/10 bg-[#003049] px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $row['label'] }}</p>
                        <p class="mt-1 break-words text-sm font-semibold {{ $row['value'] ? 'text-white' : 'text-slate-500' }}">{{ $row['value'] ?: 'Not provided' }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        @unless ($isKycApproved)
            <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h3 class="text-lg font-bold text-white">Verification details</h3>
            <p class="mt-1 text-xs text-slate-400">All fields are reviewed by the compliance team before approval.</p>

            <form method="POST" action="{{ route('kyc.submit') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 sm:grid-cols-2">
                @csrf

                <div class="sm:col-span-2">
                    <label for="legal_name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Legal name</label>
                    <input id="legal_name" name="legal_name" type="text" value="{{ old('legal_name', $user->kyc_legal_name ?? $user->name) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                    @error('legal_name') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="date_of_birth" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Date of birth</label>
                    <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $user->kyc_date_of_birth?->toDateString()) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                    @error('date_of_birth') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nationality" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Nationality</label>
                    <input id="nationality" name="nationality" type="text" value="{{ old('nationality', $user->kyc_nationality) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                    @error('nationality') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="occupation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Occupation</label>
                    <input id="occupation" name="occupation" type="text" value="{{ old('occupation', $user->kyc_occupation) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                    @error('occupation') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="source_of_funds" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Source of funds</label>
                    <select id="source_of_funds" name="source_of_funds" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @foreach (['Salary', 'Business income', 'Investments', 'Savings', 'Inheritance', 'Other'] as $source)
                            <option value="{{ $source }}" @selected(old('source_of_funds', $user->kyc_source_of_funds) === $source)>{{ $source }}</option>
                        @endforeach
                    </select>
                    @error('source_of_funds') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Address</label>
                    <textarea id="address" name="address" rows="3" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">{{ old('address', $user->kyc_address) }}</textarea>
                    @error('address') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document_type" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Document type</label>
                    <select id="document_type" name="document_type" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                        @foreach (['passport' => 'Passport', 'national_id' => 'National ID', 'drivers_license' => "Driver's License"] as $value => $label)
                            <option value="{{ $value }}" @selected(old('document_type', $user->kyc_document_type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('document_type') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document_number" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Document number</label>
                    <input id="document_number" name="document_number" type="text" value="{{ old('document_number', $user->kyc_document_number) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                    @error('document_number') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document_expiry" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Document expiry</label>
                    <input id="document_expiry" name="document_expiry" type="date" value="{{ old('document_expiry', $user->kyc_document_expiry?->toDateString()) }}" class="w-full rounded-lg border border-white/10 bg-[#003049] px-4 py-3 text-sm text-white focus:border-[#FF1493] focus:outline-none">
                    @error('document_expiry') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document_front" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Front of document</label>
                    <input id="document_front" name="document_front" type="file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FF1493] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white">
                    @error('document_front') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document_back" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Back of document</label>
                    <input id="document_back" name="document_back" type="file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FF1493] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white">
                    @error('document_back') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="selfie" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Selfie with document</label>
                    <input id="selfie" name="selfie" type="file" accept="image/*" class="w-full text-xs text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FF1493] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white">
                    @error('selfie') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="w-full rounded-lg bg-[#FF1493] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Submit Verification</button>
                </div>
            </form>
            </section>
        @endunless
    </div>
</x-layouts.user>
