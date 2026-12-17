<x-layouts.user title="Withdraw Your Funds">
    @php
        $balance = number_format($availableBalance, 2);
        $maximumWithdrawal = number_format($maxWithdrawal, 2);
    @endphp

    <div class="mx-auto max-w-6xl">
        <div class="mb-5 flex items-center justify-between lg:hidden">
            <h2 class="text-lg font-bold text-white">Withdraw Your Funds</h2>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-1 rounded-lg border border-white/20 px-3 py-2 text-xs font-bold text-slate-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                Back
            </a>
        </div>

        <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#08090d] shadow-2xl">
            <div class="grid lg:grid-cols-2">
                <div class="border-b border-white/10 px-6 py-8 sm:px-10 lg:border-b-0 lg:border-r lg:px-14 lg:py-12">
                    <p class="text-sm font-semibold text-white">Balance: <span>$</span>{{ $balance }}</p>

                    <div class="mt-8">
                        <h2 class="text-4xl font-medium leading-tight tracking-tight text-white sm:text-5xl">Withdraw Crypto</h2>

                        <div class="mt-8 space-y-4">
                            <a href="{{ route('deposit') }}" class="block text-lg font-medium text-white/70 transition hover:text-white">Deposit Crypto</a>
                            <span class="block cursor-default text-lg font-medium text-white/20">Withdraw Crypto</span>
                        </div>
                    </div>

                    <a href="{{ route('user.history') }}" class="mt-10 block w-full rounded-lg bg-[#315cf0] px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-[#2549c4]">View all Withdraws</a>
                </div>

                <div class="px-6 py-8 sm:px-10 lg:px-14 lg:py-12">
                    <form method="POST" action="{{ route('withdraw.submit') }}" enctype="multipart/form-data" class="mx-auto max-w-xl">
                        @csrf
                        <input id="withdraw-method" type="hidden" name="method" value="ethereum" required>

                        <p class="text-sm leading-6 text-slate-300">Choosen withdrawal method should corresspond with deposit method.</p>

                        <p class="mt-6 text-sm font-semibold text-white">Balance: <span>$</span>{{ $balance }}</p>
                        <p class="mt-2 text-xs text-slate-400">A 5% withdrawal fee must be deposited before your withdrawal can be processed on any network. Maximum withdrawable: <span class="font-semibold text-slate-200">${{ $maximumWithdrawal }}</span></p>

                        @error('method')
                            <div class="mt-4 rounded-lg border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">{{ $message }}</div>
                        @enderror

                        <div class="mt-6">
                            <p class="mb-3 text-base font-medium text-white">Network</p>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" data-withdraw-tab data-method="ethereum" class="rounded border border-[#315df1] bg-[#315df1] px-6 py-3 text-sm font-medium text-white transition">Ethereum Withdrawal</button>
                                <button type="button" data-withdraw-tab data-method="usdt" class="rounded border border-white/10 bg-transparent px-6 py-3 text-sm font-medium text-white transition">USDT (TRC20)</button>
                                <button type="button" data-withdraw-tab data-method="bitcoin" class="rounded border border-white/10 bg-transparent px-6 py-3 text-sm font-medium text-white transition">Bitcoin Withdrawal</button>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="amount" class="mb-3 block text-base font-medium text-white">Amount</label>
                            <input id="amount" name="amount" type="text" inputmode="decimal" value="{{ old('amount') }}" placeholder="Amount" class="w-full rounded-lg border border-white/10 bg-[#11131a] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#315df1] focus:outline-none focus:ring-2 focus:ring-[#315df1]/30">
                            @error('amount') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                            <div class="mt-3 rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-xs text-slate-300">
                                <p>Withdrawal fee to deposit (5%): <span id="withdraw-fee" class="font-semibold text-white">$0.00</span></p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="wallet_address" class="mb-3 block text-base font-medium text-white">Enter receiving wallet address</label>
                            <input id="wallet_address" name="wallet_address" type="text" value="{{ old('wallet_address') }}" placeholder="Enter wallet address" class="w-full rounded-lg border border-white/10 bg-[#11131a] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#315df1] focus:outline-none focus:ring-2 focus:ring-[#315df1]/30">
                            @error('wallet_address') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                        </div>

                        <div class="mt-6">
                            <label for="transfer_code" class="mb-3 block text-base font-medium text-white">Transfer Code</label>
                            <input id="transfer_code" name="transfer_code" type="text" value="{{ old('transfer_code') }}" placeholder="Request your transfer code from support" class="w-full rounded-lg border border-white/10 bg-[#11131a] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#315df1] focus:outline-none focus:ring-2 focus:ring-[#315df1]/30">
                            @error('transfer_code') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                        </div>

                        <div class="mt-6">
                            <label for="fee_proof" class="mb-3 block text-base font-medium text-white">Upload withdrawal fee deposit proof</label>
                            <input id="fee_proof" name="fee_proof" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-white/10 bg-[#11131a] px-4 py-3 text-sm text-white file:mr-4 file:rounded file:border-0 file:bg-[#315df1] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
                            <p class="mt-2 text-xs text-slate-400">Upload the receipt or screenshot showing the 5% withdrawal fee deposit.</p>
                            @error('fee_proof') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="mt-8 w-full rounded-lg bg-[#315cf0] py-3 text-sm font-bold text-white transition hover:bg-[#2549c4]">Continue</button>

                        <a href="#" onclick="window.showToast('Bank withdrawals are not available in this demo.'); return false;" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-[#00bdb0] py-3 text-sm font-bold text-white transition hover:bg-[#009e93]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 10h18M5 10v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8M7 10V7a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v3M3 10l9-6 9 6"></path></svg>
                            Withdraw to Bank
                        </a>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        const withdrawMethodInput = document.getElementById('withdraw-method');
        const withdrawTabs = document.querySelectorAll('[data-withdraw-tab]');
        const withdrawalAmountInput = document.getElementById('amount');
        const withdrawalFeeOutput = document.getElementById('withdraw-fee');
        const withdrawalFeeRate = {{ $withdrawalFeeRate }};

        const updateWithdrawalSummary = () => {
            const rawAmount = parseFloat(withdrawalAmountInput.value);
            const amount = Number.isFinite(rawAmount) && rawAmount > 0 ? rawAmount : 0;
            const fee = Math.round(amount * withdrawalFeeRate * 100) / 100;

            withdrawalFeeOutput.textContent = `$${fee.toFixed(2)}`;
        };

        withdrawalAmountInput.addEventListener('input', updateWithdrawalSummary);
        updateWithdrawalSummary();

        withdrawTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                withdrawTabs.forEach((item) => {
                    item.classList.remove('border-[#315df1]', 'bg-[#315df1]');
                    item.classList.add('border-white/10', 'bg-transparent');
                });

                tab.classList.remove('border-white/10', 'bg-transparent');
                tab.classList.add('border-[#315df1]', 'bg-[#315df1]');
                withdrawMethodInput.value = tab.dataset.method;
            });
        });
    </script>
</x-layouts.user>
