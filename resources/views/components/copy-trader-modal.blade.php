<div id="copy-trader-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/75 px-3 py-6 sm:px-4" role="dialog" aria-modal="true" aria-labelledby="copy-modal-title">
    <div class="max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-2xl bg-[#11131a] text-white shadow-2xl ring-1 ring-white/10">
        <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-white/10 bg-[#11131a]/95 px-5 py-4 backdrop-blur">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">Copy trading control center</p>
                <h3 id="copy-modal-title" class="mt-1 text-lg font-bold">Build your copy strategy</h3>
            </div>
            <button type="button" data-copy-close class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-bold text-slate-300 transition hover:bg-white/10">Close</button>
        </div>

        <form method="POST" action="{{ route('traders.copy') }}" class="space-y-5 p-5">
            @csrf
            <input type="hidden" name="trader_id" id="copy-trader-id" value="{{ old('trader_id') }}">

            @if ($errors->any())
                <div class="rounded-lg border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-4 rounded-xl border border-white/10 bg-[#1d3557] p-4">
                <img id="copy-trader-image" src="" alt="" class="h-14 w-14 rounded-full object-cover ring-2 ring-[#0CA24B]">
                <div class="min-w-0 flex-1">
                    <p class="text-xs text-slate-400">You are about to copy</p>
                    <p id="copy-trader-name" class="truncate text-base font-bold">Select a trader</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-400">Trader return</p>
                    <p id="copy-trader-return" class="text-sm font-bold text-[#0CA24B]">—</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-400">Win accuracy</p>
                    <p id="copy-trader-accuracy" class="text-sm font-bold text-sky-300">—</p>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-3">
                    <h4 class="text-sm font-bold">1. Choose your copy tier</h4>
                    <span class="rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold text-slate-300">$1,000 – $3,000</span>
                </div>

                <div class="mt-3 grid gap-3 md:grid-cols-3">
                    <button type="button" data-copy-tier="1000" class="copy-tier rounded-xl border border-white/10 bg-white/5 p-4 text-left transition hover:border-[#0CA24B]/60">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Starter</p>
                        <p class="mt-2 text-xl font-bold">$1,000</p>
                        <ul class="mt-3 space-y-1.5 text-xs text-slate-300">
                            <li>Mirror every trade</li>
                            <li>Daily performance digest</li>
                            <li>Basic risk alerts</li>
                        </ul>
                    </button>

                    <button type="button" data-copy-tier="2000" class="copy-tier rounded-xl border border-white/10 bg-white/5 p-4 text-left transition hover:border-[#0CA24B]/60">
                        <p class="text-xs font-bold uppercase tracking-wider text-sky-300">Pro</p>
                        <p class="mt-2 text-xl font-bold">$2,000</p>
                        <ul class="mt-3 space-y-1.5 text-xs text-slate-300">
                            <li>Everything in Starter</li>
                            <li>Real-time signal feed</li>
                            <li>Priority order routing</li>
                            <li>Advanced analytics</li>
                        </ul>
                    </button>

                    <button type="button" data-copy-tier="3000" class="copy-tier relative overflow-hidden rounded-xl border border-[#0CA24B]/40 bg-gradient-to-br from-[#0CA24B]/25 to-[#315cf0]/20 p-4 text-left ring-1 ring-[#0CA24B]/30 transition hover:ring-[#0CA24B]">
                        <span class="absolute right-3 top-3 rounded-full bg-[#0CA24B] px-2 py-0.5 text-[10px] font-bold text-white">MOST POWERFUL</span>
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-300">Elite + Signals</p>
                        <p class="mt-2 text-xl font-bold">$3,000</p>
                        <ul class="mt-3 space-y-1.5 text-xs text-slate-200">
                            <li>Everything in Pro</li>
                            <li>Mandatory premium signals</li>
                            <li>AI stop-loss shield</li>
                            <li>Private signal room</li>
                            <li>Priority execution</li>
                            <li>Weekly strategy briefing</li>
                        </ul>
                    </button>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="copy-amount" class="mb-2 block text-sm font-bold">Copy amount</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                        <input id="copy-amount" name="amount" type="number" min="1000" max="3000" step="100" value="{{ old('amount', 3000) }}" required class="w-full rounded-lg border border-white/10 bg-[#0b0d13] py-3 pl-8 pr-3 text-sm text-white focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/30">
                    </div>
                    @error('amount') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror

                    <div class="mt-3 grid grid-cols-3 gap-2">
                        @foreach ([1000, 2000, 3000] as $preset)
                            <button type="button" data-copy-amount="{{ $preset }}" class="rounded-lg border border-white/10 bg-white/5 py-2 text-xs font-bold text-slate-300 transition hover:border-[#0CA24B] hover:text-white">${{ number_format($preset) }}</button>
                        @endforeach
                    </div>

                    <div class="mt-4 rounded-lg border border-white/10 bg-white/5 p-3">
                        <p class="text-xs text-slate-400">Selected tier</p>
                        <p id="copy-tier-name" class="mt-1 text-sm font-bold text-white">Elite + Premium Signals</p>
                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10">
                            <div id="copy-tier-meter" class="h-full rounded-full bg-gradient-to-r from-[#0CA24B] to-emerald-300 transition-all duration-300" style="width: 100%"></div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="copy-stop-loss" class="mb-2 block text-sm font-bold">Stop loss · maximum loss allowed</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                        <input id="copy-stop-loss" name="stop_loss" type="number" min="1000" step="100" value="{{ old('stop_loss', 1500) }}" required class="w-full rounded-lg border border-white/10 bg-[#0b0d13] py-3 pl-8 pr-3 text-sm text-white focus:border-[#ff7e3d] focus:outline-none focus:ring-2 focus:ring-[#ff7e3d]/30">
                    </div>
                    @error('stop_loss') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror

                    <div class="mt-4 rounded-lg border border-[#ff7e3d]/30 bg-[#ff7e3d]/10 p-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-orange-200">Loss shield coverage</span>
                            <span id="copy-risk-percent" class="font-bold text-white">50%</span>
                        </div>
                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10">
                            <div id="copy-risk-meter" class="h-full rounded-full bg-gradient-to-r from-[#ff7e3d] to-yellow-300 transition-all duration-300" style="width: 50%"></div>
                        </div>
                        <p id="copy-risk-note" class="mt-2 text-[11px] leading-4 text-slate-300">Your copy closes automatically once losses reach your stop loss.</p>
                    </div>
                </div>
            </div>

            <div id="copy-signal-panel" class="rounded-xl border border-[#0CA24B]/40 bg-gradient-to-r from-[#0CA24B]/15 to-[#315cf0]/10 p-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-emerald-300">Premium signal engine unlocked</p>
                        <p class="mt-1 text-xs text-slate-300">At $3,000, elite trade signals are mandatory and included in your copy request.</p>
                    </div>
                    <span class="rounded-full bg-[#0CA24B] px-3 py-1 text-[11px] font-bold text-white">INCLUDED</span>
                </div>

                <div class="mt-4 grid gap-2 sm:grid-cols-3">
                    @foreach (['instant' => 'Instant alerts', 'priority' => 'Priority alerts', 'scheduled' => 'Scheduled digest'] as $mode => $label)
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-white/10 bg-[#0b0d13] px-3 py-2.5 text-xs font-bold text-slate-200">
                            <input type="radio" name="signal_mode" value="{{ $mode }}" class="copy-signal-radio accent-[#0CA24B]" @checked(old('signal_mode') === $mode || ($mode === 'instant' && old('signal_mode') === null))>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                @error('signal_mode') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-start gap-3 rounded-lg border border-white/10 bg-white/5 p-3 text-xs leading-5 text-slate-300">
                <input type="checkbox" name="agreement" value="1" class="mt-0.5 accent-[#0CA24B]" @checked(old('agreement') === '1')>
                <span>I understand copy trading carries risk and agree to the copy trading and elite signal terms.</span>
            </label>
            @error('agreement') <p class="-mt-3 text-xs text-red-300">{{ $message }}</p> @enderror
            @error('balance') <p class="-mt-3 text-xs text-red-300">{{ $message }}</p> @enderror

            <button type="submit" class="w-full rounded-lg bg-[#0CA24B] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#09a956]">
                Launch copy · <span id="copy-submit-amount">$3,000.00</span>
            </button>
        </form>
    </div>
</div>

<script>
    const copyModal = document.getElementById('copy-trader-modal');
    const copyAmountInput = document.getElementById('copy-amount');
    const copyStopLossInput = document.getElementById('copy-stop-loss');
    const copySignalPanel = document.getElementById('copy-signal-panel');
    const copySignalRadios = document.querySelectorAll('.copy-signal-radio');
    const copyTierButtons = document.querySelectorAll('.copy-tier');

    const copyMoney = (value) => '$' + Number(value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const copyUpdate = () => {
        const amount = Math.min(3000, Math.max(1000, Number(copyAmountInput.value) || 1000));
        const stopLossAmount = Math.min(amount, Math.max(1000, Number(copyStopLossInput.value) || 1000));
        copyAmountInput.value = amount;
        copyStopLossInput.value = stopLossAmount;
        copyStopLossInput.max = amount;

        const isElite = amount >= 3000;
        const tierName = isElite ? 'Elite + Premium Signals' : (amount >= 2000 ? 'Pro' : 'Starter');
        const riskPercent = Math.round((stopLossAmount / amount) * 100);

        document.getElementById('copy-tier-name').textContent = tierName;
        document.getElementById('copy-tier-meter').style.width = ((amount - 1000) / 20) + '%';
        document.getElementById('copy-submit-amount').textContent = copyMoney(amount);
        document.getElementById('copy-risk-percent').textContent = riskPercent + '%';
        document.getElementById('copy-risk-meter').style.width = riskPercent + '%';
        document.getElementById('copy-risk-note').textContent = isElite
            ? 'Elite AI shield monitors every copied position and enforces this loss limit first.'
            : 'Your copy closes automatically once losses reach your stop loss.';

        copySignalPanel.classList.toggle('hidden', !isElite);
        copySignalRadios.forEach((radio) => {
            radio.disabled = !isElite;
            radio.required = isElite;
        });

        copyTierButtons.forEach((button) => {
            const active = Number(button.dataset.copyTier) === amount;
            button.classList.toggle('ring-2', active);
            button.classList.toggle('ring-[#0CA24B]', active);
            button.classList.toggle('border-[#0CA24B]', active);
        });
    };

    const copyOpen = (button) => {
        document.getElementById('copy-trader-id').value = button.dataset.traderId;
        document.getElementById('copy-trader-name').textContent = button.dataset.traderName;
        document.getElementById('copy-trader-return').textContent = button.dataset.traderReturn;
        document.getElementById('copy-trader-accuracy').textContent = button.dataset.traderAccuracy;

        const image = document.getElementById('copy-trader-image');
        image.src = button.dataset.traderImage;
        image.alt = button.dataset.traderName;

        copyModal.classList.remove('hidden');
        copyModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        copyUpdate();
    };

    const copyClose = () => {
        copyModal.classList.add('hidden');
        copyModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-copy-trader-button]').forEach((button) => {
        button.addEventListener('click', () => copyOpen(button));
    });

    document.querySelector('[data-copy-close]').addEventListener('click', copyClose);

    copyModal.addEventListener('click', (event) => {
        if (event.target === copyModal) {
            copyClose();
        }
    });

    copyAmountInput.addEventListener('input', copyUpdate);
    copyStopLossInput.addEventListener('input', copyUpdate);

    document.querySelectorAll('[data-copy-amount]').forEach((button) => {
        button.addEventListener('click', () => {
            copyAmountInput.value = button.dataset.copyAmount;
            copyUpdate();
        });
    });

    copyTierButtons.forEach((button) => {
        button.addEventListener('click', () => {
            copyAmountInput.value = button.dataset.copyTier;
            copyUpdate();
        });
    });

    const copyOldTraderId = @json(old('trader_id'));
    if (copyOldTraderId) {
        const oldButton = document.querySelector('[data-copy-trader-button][data-trader-id="' + copyOldTraderId + '"]');
        if (oldButton) {
            copyOpen(oldButton);
        }
    }

    copyUpdate();
</script>
