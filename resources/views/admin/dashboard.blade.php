<x-layouts.admin title="Admin dashboard">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Total users', '1,284'], ['Active deposits', '$248,600'], ['Pending withdrawals', '$8,420'], ['Open tickets', '12']] as $card)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $card[0] }}</p>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $card[1] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Recent activity</h2>
            <div class="mt-5 space-y-4">
                @foreach ([['New deposit', 'USDT (TRC20)', '$2,000.00'], ['Withdrawal requested', 'BTC', '$480.00'], ['New registration', 'Ada Oils', '—']] as $activity)
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $activity[0] }}</p>
                            <p class="text-xs text-slate-400">{{ $activity[1] }}</p>
                        </div>
                        <p class="text-sm font-bold text-slate-900">{{ $activity[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Quick links</h2>
            <div class="mt-5 grid gap-3">
                @foreach ([['admin.plans', 'Manage plans'], ['admin.gateways', 'Payment gateways'], ['admin.withdraw.pending', 'Pending withdrawals'], ['admin.pages', 'Edit pages']] as $link)
                    <a href="{{ route($link[0]) }}" class="rounded-lg border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-[#0CA24B] hover:text-[#0CA24B]">{{ $link[1] }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <section id="wallet-addresses" class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Demo wallet addresses</h2>
                <p class="mt-1 text-xs text-slate-500">These addresses appear on the deposit page and confirmation modal.</p>
            </div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Editable</span>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($wallets->isEmpty())
            <p class="mt-5 rounded-lg border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500">No wallets found. Run <code class="font-mono">php artisan db:seed --class=WalletAddressSeeder</code>.</p>
        @else
            <form method="POST" action="{{ route('admin.wallets.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                @foreach ($wallets as $wallet)
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <input type="hidden" name="wallets[{{ $loop->index }}][id]" value="{{ $wallet->id }}">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500" for="network-{{ $wallet->id }}">Network</label>
                                <input id="network-{{ $wallet->id }}" name="wallets[{{ $loop->index }}][network]" value="{{ old('wallets.'.$loop->index.'.network', $wallet->network) }}" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                                <p class="mt-1 text-xs text-slate-400">{{ $wallet->currency }} · {{ $wallet->code }}</p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500" for="address-{{ $wallet->id }}">Wallet address</label>
                                <input id="address-{{ $wallet->id }}" name="wallets[{{ $loop->index }}][address]" value="{{ old('wallets.'.$loop->index.'.address', $wallet->address) }}" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs text-slate-800 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                            </div>
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="rounded-lg bg-[#0CA24B] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Save wallet addresses</button>
            </form>
        @endif
    </section>
</x-layouts.admin>
