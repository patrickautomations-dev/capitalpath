<x-layouts.user title="Identity Verification">
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <h2 class="text-lg font-semibold text-slate-900">Submit your identity documents</h2>
        <p class="mt-2 text-sm text-slate-500">Complete verification to unlock withdrawals and higher investment limits.</p>

        <form method="POST" action="{{ route('kyc.submit') }}" class="mt-8 space-y-6">
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="full_name" class="mb-2 block text-sm font-medium text-slate-700">Full name</label>
                    <input id="full_name" name="full_name" type="text" value="{{ Auth::user()?->name }}" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                    @error('full_name') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="document_type" class="mb-2 block text-sm font-medium text-slate-700">Document type</label>
                    <select id="document_type" name="document_type" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                        <option value="passport">Passport</option>
                        <option value="national_id">National ID</option>
                        <option value="drivers_license">Driver's License</option>
                    </select>
                    @error('document_type') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="document_number" class="mb-2 block text-sm font-medium text-slate-700">Document number</label>
                <input id="document_number" name="document_number" type="text" value="{{ old('document_number') }}" placeholder="Document number" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                @error('document_number') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Upload document</label>
                <div class="flex items-center justify-center rounded-xl border-2 border-dashed border-slate-300 px-6 py-10 text-sm text-slate-500">
                    <input type="file" name="document" class="w-full text-xs">
                </div>
            </div>
            <button type="submit" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white transition hover:bg-[#d90f7f]">Submit Verification</button>
        </form>
    </div>
</x-layouts.user>
