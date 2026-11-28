<x-layouts.user title="Deposit">
    @php
        $selectedWallet = $wallets->first();
    @endphp

    <div class="mx-auto max-w-3xl">
        <section class="rounded-2xl border border-white/10 bg-[#003049] p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-white">Add funds</h2>
                    <p class="mt-1 text-xs text-slate-300">View your deposit wallet first, then upload your payment proof.</p>
                </div>
                <span class="rounded-full bg-[#ff7e3d]/20 px-3 py-1 text-[10px] font-bold text-[#ff9b62]">MIN $1,000</span>
            </div>

            @error('method')
                <div class="mt-5 rounded-lg border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">{{ $message }}</div>
            @enderror

            <form id="deposit-form" method="POST" action="{{ route('deposit.submit') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <input id="deposit-method" type="hidden" name="method" value="{{ $selectedWallet?->code }}">

                <div>
                    <label for="wallet-select" class="mb-2 block text-sm font-semibold text-slate-200">Network</label>
                    <select id="wallet-select" class="w-full rounded-lg border border-white/10 bg-[#1d3557] px-4 py-3 text-sm text-white focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30" @disabled($wallets->isEmpty())>
                        @forelse ($wallets as $wallet)
                            <option value="{{ $wallet->code }}" data-network="{{ $wallet->network }}" data-address="{{ $wallet->address }}" data-currency="{{ $wallet->currency }}">{{ $wallet->network }} ({{ $wallet->currency }})</option>
                        @empty
                            <option value="">No wallet addresses configured</option>
                        @endforelse
                    </select>
                    @error('method') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="amount" class="mb-2 block text-sm font-semibold text-slate-200">Amount</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-sm text-slate-400">$</span>
                        <input id="amount" name="amount" type="number" min="1000" step="0.01" value="{{ old('amount') }}" placeholder="1000.00" class="w-full rounded-lg border border-white/10 bg-[#1d3557] py-3 pl-8 pr-4 text-sm text-white placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30">
                    </div>
                    <p class="mt-2 text-xs text-slate-400">Minimum deposit is $1,000.</p>
                    @error('amount') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                </div>

                <button id="show-deposit-wallet" type="button" class="w-full rounded-lg bg-[#0CA24B] py-3 text-sm font-bold text-white transition hover:bg-[#0b8a40]" @disabled($wallets->isEmpty())>Show Deposit Wallet</button>
            </form>
        </section>
    </div>

    <div id="deposit-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/70 px-4" role="dialog" aria-modal="true" aria-labelledby="deposit-modal-title">
        <div class="w-full max-w-lg rounded-2xl border border-white/10 bg-[#003049] p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="deposit-modal-title" class="text-lg font-bold text-white">Deposit wallet</h3>
                    <p class="mt-1 text-xs text-slate-300">Send your payment only through this network.</p>
                </div>
                <button id="close-deposit-modal" type="button" class="rounded-lg border border-white/20 px-3 py-1.5 text-xs font-bold text-white hover:border-[#0CA24B]">Close</button>
            </div>

            <div id="wallet-step" class="mt-6">
                <div class="space-y-4 rounded-xl border border-white/10 bg-[#1d3557] p-4">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Network</p>
                        <p id="modal-network" class="mt-1 font-bold text-white"></p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Wallet address</p>
                        <p id="modal-address" class="mt-1 break-all font-mono text-sm text-[#4ade80]"></p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Amount</p>
                        <p id="modal-amount" class="mt-1 font-bold text-white"></p>
                    </div>
                </div>

                <p class="mt-4 text-xs leading-5 text-slate-400">Copy the address and send your payment. Uploading proof is available after this step.</p>

                <button id="copy-modal-address" type="button" class="mt-4 w-full rounded-lg border border-white/20 py-2.5 text-xs font-bold text-white hover:border-[#0CA24B]">Copy wallet address</button>
                <button id="show-proof-step" type="button" class="mt-3 w-full rounded-lg bg-[#0CA24B] py-3 text-sm font-bold text-white hover:bg-[#0b8a40]">I have sent the payment</button>
            </div>

            <div id="proof-step" class="mt-6 hidden">
                <div class="rounded-xl border border-white/10 bg-[#1d3557] p-4">
                    <p class="text-sm font-bold text-white">Upload payment proof</p>
                    <p class="mt-1 text-xs text-slate-300">Attach the screenshot of your transfer. Your deposit is confirmed once the payment is received on the blockchain.</p>

                    <label for="proof" class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-lg border border-dashed border-white/20 bg-black/20 px-4 py-7 text-center transition hover:border-[#0CA24B]">
                        <svg class="h-7 w-7 text-[#4ade80]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"></path></svg>
                        <span class="mt-2 text-sm font-bold text-white">Choose deposit screenshot</span>
                        <span class="mt-1 text-xs text-slate-400">JPG, PNG or WEBP · max 2MB</span>
                    </label>
                    <input id="proof" name="proof" form="deposit-form" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                    <p id="proof-error" class="mt-2 hidden text-xs text-red-300">Please choose a payment proof image.</p>
                </div>

                <button id="confirm-deposit" type="button" class="mt-4 w-full rounded-lg bg-[#0CA24B] py-3 text-sm font-bold text-white hover:bg-[#0b8a40]">Submit deposit proof</button>
            </div>
        </div>
    </div>

    <script>
        const depositForm = document.getElementById('deposit-form');
        const walletSelect = document.getElementById('wallet-select');
        const amountInput = document.getElementById('amount');
        const proofInput = document.getElementById('proof');
        const proofError = document.getElementById('proof-error');
        const depositModal = document.getElementById('deposit-modal');
        const walletStep = document.getElementById('wallet-step');
        const proofStep = document.getElementById('proof-step');
        const modalAddress = document.getElementById('modal-address');

        const copyAddress = async (address) => {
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
        };

        const resetModal = () => {
            walletStep.classList.remove('hidden');
            proofStep.classList.add('hidden');
            proofError.classList.add('hidden');
            proofInput.value = '';
        };

        const openDepositModal = () => {
            if (!amountInput.checkValidity()) {
                amountInput.reportValidity();
                return;
            }

            if (!walletSelect.value) {
                return;
            }

            const option = walletSelect.options[walletSelect.selectedIndex];
            document.getElementById('deposit-method').value = walletSelect.value;
            document.getElementById('modal-network').textContent = option.dataset.network || '';
            modalAddress.textContent = option.dataset.address || '';
            document.getElementById('modal-amount').textContent = '$' + Number(amountInput.value).toFixed(2);
            resetModal();
            depositModal.classList.remove('hidden');
            depositModal.classList.add('flex');
        };

        const closeDepositModal = () => {
            depositModal.classList.add('hidden');
            depositModal.classList.remove('flex');
            resetModal();
        };

        document.getElementById('show-deposit-wallet').addEventListener('click', openDepositModal);
        document.getElementById('close-deposit-modal').addEventListener('click', closeDepositModal);
        depositModal.addEventListener('click', (event) => {
            if (event.target === depositModal) {
                closeDepositModal();
            }
        });

        document.getElementById('copy-modal-address').addEventListener('click', () => copyAddress(modalAddress.textContent));
        document.getElementById('show-proof-step').addEventListener('click', () => {
            walletStep.classList.add('hidden');
            proofStep.classList.remove('hidden');
        });

        document.getElementById('confirm-deposit').addEventListener('click', () => {
            if (!proofInput.files.length) {
                proofError.classList.remove('hidden');
                return;
            }

            depositForm.submit();
        });
    </script>
</x-layouts.user>
