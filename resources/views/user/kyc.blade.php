<x-layouts.user title="Identity Verification">
    @php
        $user = Auth::user();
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

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Account verification</p>
                    <h2 class="mt-2 text-2xl font-bold text-white">Submit your identity documents</h2>
                    <p class="mt-1 text-sm text-slate-400">Complete verification to unlock withdrawals and higher investment limits.</p>
                </div>
                <span class="rounded-full border border-[#FF1493]/50 px-4 py-2 text-xs font-bold text-[#FF7EB8]">{{ $user->kycStatusLabel() }}</span>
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
    </div>
</x-layouts.user>
