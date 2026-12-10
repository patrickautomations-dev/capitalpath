<x-layouts.user title="Make Payment">
    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mx-auto max-w-6xl">
        <div class="mb-12">
            <h1 class="text-[36px] font-semibold leading-[1.3] text-[#CBD5E1]">Make Payment</h1>
        </div>

        <div class="mb-5 rounded-xl border border-[#334155] p-4">
            <div class="grid gap-5 md:grid-cols-12">
                <div class="md:col-span-4">
                    <div class="rounded border border-[#0f172a] bg-white/[0.07] p-4 shadow-[0_0_20px_rgba(31,45,61,0.08)]">
                        <small class="text-[11.2px] text-white/70">PAYMENT INFO</small>
                        <h6 class="mb-6 mt-1 text-base font-semibold leading-[1.3] text-white">
                            You are depositing <strong class="font-black">{{ $amountLabel }}</strong> into your account.
                        </h6>

                        <div class="mt-1 flex items-center justify-between">
                            <span class="text-base font-normal text-white/70">Date/Time</span>
                            <span class="px-6 text-base text-[#00b8d9]">{{ $paymentDate }}</span>
                        </div>

                        <div class="mt-1 flex items-center justify-between">
                            <span class="text-base font-normal text-white/70">Mode</span>
                            <span class="px-6 text-base text-[#00b8d9]">{{ $wallet->currency }}</span>
                        </div>

                        <div class="mt-1 flex items-center justify-between">
                            <span class="text-base font-normal text-white/70">Amount</span>
                            <span class="px-6 text-base text-[#00b8d9]">{{ $amountLabel }}</span>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-8">
                    <div class="rounded-xl border border-[#334155] bg-[#172033] p-4 pb-8 md:p-6 md:pb-11">
                        <div class="mb-4 mt-2 text-center">
                            <span class="inline-flex items-center rounded-full border border-[#ffe7b8] bg-[#ffeecc] px-4 py-1.5">
                                <span class="rounded-full bg-[#ffab00] px-2.5 py-1 text-[11.2px] font-bold leading-none text-white">Payment method</span>
                            </span>
                        </div>

                        <h6 class="mb-2 mt-9 text-base font-semibold text-white"><strong class="font-black">Address:</strong></h6>

                        <div class="mb-4">
                            <div class="flex">
                                <input id="reflink" type="text" value="{{ $wallet->address }}" readonly class="h-11 min-w-0 flex-1 rounded-l-md border border-r-0 border-white/20 bg-white/[0.07] px-3 text-base leading-6 text-white shadow-[inset_0_1px_1px_rgba(31,45,61,0.075)] focus:outline-none">
                                <button id="copy-wallet-address" type="button" aria-label="Copy Address" title="Copy Address" class="flex h-11 w-10 shrink-0 items-center justify-center rounded-r border border-white/20 bg-[#2d2d2d] text-white/20 transition hover:text-white">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v1"></path></svg>
                                </button>
                            </div>

                            <small class="mt-1 block text-[12.8px] leading-[21.76px] text-white/70"><strong>Network Type:</strong> {{ $networkType }}</small>
                        </div>

                        <form method="POST" action="{{ route('deposit.submit') }}" enctype="multipart/form-data" class="mt-7">
                            @csrf
                            <input type="hidden" name="amount" value="{{ $amount }}">
                            <input type="hidden" name="method" value="{{ $wallet->code }}">
                            @if (! empty($selectedPlan))
                                <input type="hidden" name="plan" value="{{ $selectedPlan['key'] }}">
                            @endif

                            <div class="mb-4 pt-6">
                                <label class="block cursor-pointer">
                                    <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" required>
                                    <span class="flex h-[50px] w-full items-center justify-center gap-2 rounded border border-white/[0.07] bg-white/30 px-5 py-3 text-base leading-6 text-white shadow-[inset_0_1px_1px_rgba(31,45,61,0.075)] transition hover:bg-white/35">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"></path></svg>
                                        <span id="proof-file-name">Upload Proof of Payment</span>
                                    </span>
                                </label>
                                @error('proof') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                            </div>

                            <div class="mb-4">
                                <button type="submit" class="mt-2 w-full rounded border border-[#0f172a] bg-white px-7 py-3 text-base font-semibold leading-6 text-[#0f172a] shadow-[inset_0_1px_0_rgba(255,255,255,0.15)] transition hover:bg-slate-100">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const walletAddress = document.getElementById('reflink');
        const proofInput = document.getElementById('proof');
        const proofFileName = document.getElementById('proof-file-name');

        document.getElementById('copy-wallet-address').addEventListener('click', async () => {
            const address = walletAddress.value.trim();

            if (navigator.clipboard) {
                await navigator.clipboard.writeText(address);
            } else {
                const temporaryInput = document.createElement('textarea');
                temporaryInput.value = address;
                temporaryInput.style.position = 'fixed';
                temporaryInput.style.opacity = '0';
                document.body.appendChild(temporaryInput);
                temporaryInput.select();
                document.execCommand('copy');
                temporaryInput.remove();
            }

            window.showToast('Wallet address copied.');
        });

        proofInput.addEventListener('change', () => {
            proofFileName.textContent = proofInput.files[0]?.name || 'Upload Proof of Payment';
        });
    </script>
</x-layouts.user>
