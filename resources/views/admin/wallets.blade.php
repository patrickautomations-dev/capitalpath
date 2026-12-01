<x-layouts.admin title="Wallet Addresses">
    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Add wallet address</h2>
                <p class="mt-1 text-xs text-slate-500">Deposit options are built from active wallet addresses.</p>
            </div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">New</span>
        </div>

        <form method="POST" action="{{ route('admin.wallets.store') }}" class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @csrf

            <div>
                <label for="code" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Code</label>
                <input id="code" name="code" value="{{ old('code') }}" placeholder="usdc-erc20" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none">
                @error('code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="network" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Network</label>
                <input id="network" name="network" value="{{ old('network') }}" placeholder="USDC (ERC20)" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none">
                @error('network') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="currency" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Currency</label>
                <input id="currency" name="currency" value="{{ old('currency') }}" placeholder="USDC" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none">
                @error('currency') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="address" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Wallet address</label>
                <input id="address" name="address" value="{{ old('address') }}" placeholder="Paste wallet address" required class="w-full rounded-lg border border-slate-200 px-3 py-2 font-mono text-xs text-slate-800 focus:border-[#0CA24B] focus:outline-none">
                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Sort order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $wallets->count() + 1) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-[#0CA24B] focus:outline-none">
                @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="accent-[#0CA24B]">
                Active on deposit page
            </label>

            <div class="flex items-end md:col-span-2 xl:col-span-3">
                <button type="submit" class="rounded-lg bg-[#0CA24B] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Add wallet address</button>
            </div>
        </form>
    </section>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-base font-bold text-slate-900">Existing wallet addresses</h2>
            <p class="mt-1 text-xs text-slate-500">Edit network, currency, address, order, and availability.</p>
        </div>

        @if ($wallets->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-slate-500">No wallets found. Add one above.</p>
        @else
            <form method="POST" action="{{ route('admin.wallets.update') }}">
                @csrf
                @method('PUT')

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1080px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Code</th>
                                <th class="px-6 py-3">Network</th>
                                <th class="px-6 py-3">Currency</th>
                                <th class="px-6 py-3">Address</th>
                                <th class="px-6 py-3">Order</th>
                                <th class="px-6 py-3">Active</th>
                                <th class="px-6 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($wallets as $wallet)
                                <tr>
                                    <td class="px-6 py-4 align-top">
                                        <input type="hidden" name="wallets[{{ $loop->index }}][id]" value="{{ $wallet->id }}">
                                        <span class="rounded bg-slate-100 px-2 py-1 font-mono text-xs text-slate-600">{{ $wallet->code }}</span>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <input name="wallets[{{ $loop->index }}][network]" value="{{ old('wallets.'.$loop->index.'.network', $wallet->network) }}" class="w-40 rounded-md border border-slate-200 px-2 py-1.5 text-xs focus:border-[#0CA24B] focus:outline-none">
                                        @error('wallets.'.$loop->index.'.network') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <input name="wallets[{{ $loop->index }}][currency]" value="{{ old('wallets.'.$loop->index.'.currency', $wallet->currency) }}" class="w-20 rounded-md border border-slate-200 px-2 py-1.5 text-xs focus:border-[#0CA24B] focus:outline-none">
                                        @error('wallets.'.$loop->index.'.currency') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <input name="wallets[{{ $loop->index }}][address]" value="{{ old('wallets.'.$loop->index.'.address', $wallet->address) }}" class="w-80 rounded-md border border-slate-200 px-2 py-1.5 font-mono text-xs focus:border-[#0CA24B] focus:outline-none">
                                        @error('wallets.'.$loop->index.'.address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <input name="wallets[{{ $loop->index }}][sort_order]" type="number" min="0" max="9999" value="{{ old('wallets.'.$loop->index.'.sort_order', $wallet->sort_order) }}" class="w-20 rounded-md border border-slate-200 px-2 py-1.5 text-xs focus:border-[#0CA24B] focus:outline-none">
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <input type="checkbox" name="wallets[{{ $loop->index }}][is_active]" value="1" @checked(old('wallets.'.$loop->index.'.is_active', $wallet->is_active)) class="accent-[#0CA24B]">
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <button type="submit" form="delete-wallet-{{ $wallet->id }}" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-bold text-red-600 transition hover:border-red-400 hover:bg-red-50">Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    <button type="submit" class="rounded-lg bg-[#0CA24B] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#0b8a40]">Save wallet addresses</button>
                </div>
            </form>

            @foreach ($wallets as $wallet)
                <form id="delete-wallet-{{ $wallet->id }}" method="POST" action="{{ route('admin.wallets.destroy', $wallet) }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </section>
</x-layouts.admin>
