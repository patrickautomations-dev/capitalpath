<x-layouts.admin title="Copy Traders">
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
                <h2 class="text-base font-bold text-slate-900">Add copy trader</h2>
                <p class="mt-1 text-xs text-slate-500">Publish a strategy to the user copy trading page. Every change is recorded in the admin activity log.</p>
            </div>
            <span class="rounded-full bg-[#FF1493]/10 px-3 py-1 text-xs font-bold text-[#FF1493]">{{ $traders->where('is_active', true)->count() }} active</span>
        </div>

        <form method="POST" action="{{ route('admin.copy-traders.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Trader name</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="Ben Crypto" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="handle" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Handle</label>
                <input id="handle" name="handle" value="{{ old('handle') }}" placeholder="@BenCrypto" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                @error('handle') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Trader image</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-bold file:text-slate-600">
                @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="return_rate" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Monthly return</label>
                <input id="return_rate" name="return_rate" value="{{ old('return_rate', '97%') }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                @error('return_rate') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="accuracy" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Win rate / accuracy</label>
                <input id="accuracy" name="accuracy" value="{{ old('accuracy', '97%') }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                @error('accuracy') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="trading_style" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Trading style</label>
                <input id="trading_style" name="trading_style" value="{{ old('trading_style') }}" placeholder="Swing trading" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="markets" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Markets traded</label>
                <input id="markets" name="markets" value="{{ old('markets') }}" placeholder="Crypto" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="followers" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Followers</label>
                <input id="followers" name="followers" type="number" min="0" value="{{ old('followers', 0) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="copiers" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Copiers</label>
                <input id="copiers" name="copiers" type="number" min="0" value="{{ old('copiers', 0) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Sort order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $traders->count() + 1) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <label class="flex items-center gap-2 self-end text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="accent-[#FF1493]">
                Active on copy trading page
            </label>

            <div class="flex items-end">
                <button type="submit" class="rounded-lg bg-[#FF1493] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Add copy trader</button>
            </div>
        </form>
    </section>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Copy trading requests</h2>
                    <p class="mt-1 text-xs text-slate-500">Approve or reject copy trading requests. Accepting deducts the copy amount from the user's available balance.</p>
                </div>
                @php($pendingCopyCount = $copyRequests->where('status', 'pending')->count())
                @if ($pendingCopyCount > 0)
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ $pendingCopyCount }} pending</span>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Trader</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Submitted</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($copyRequests as $copyRequest)
                        <tr>
                            <td class="px-6 py-4">
                                @if ($copyRequest->user)
                                    <a href="{{ route('admin.users.show', $copyRequest->user) }}" class="font-medium text-slate-800 transition hover:text-[#FF1493]">{{ $copyRequest->user->name }}</a>
                                @else
                                    <span class="text-slate-500">Deleted user</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <x-copy-trade-target :request="$copyRequest" />
                            </td>
                            <td class="px-6 py-4 text-slate-900">{{ $copyRequest->amount === null ? '—' : '$'.number_format((float) $copyRequest->amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $copyRequest->status === 'accepted' ? 'bg-green-50 text-green-700' : ($copyRequest->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $copyRequest->statusLabel() }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $copyRequest->created_at?->format('M d, Y H:i') }}</td>
                            <td class="px-6 py-4">
                                @if ($copyRequest->status === 'pending')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.requests.update', [$copyRequest, 'accept']) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="">
                                            <button type="submit" class="rounded-lg bg-[#FF1493] px-3 py-1.5 text-xs font-semibold text-white">Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.requests.update', [$copyRequest, 'reject']) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="">
                                            <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <p class="text-xs text-slate-500">{{ $copyRequest->reviewer?->name ?? 'Admin' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $copyRequest->reviewed_at?->format('M d, Y H:i') }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">No copy trading requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-base font-bold text-slate-900">Published copy traders</h2>
            <p class="mt-1 text-xs text-slate-500">Edit, pause, or remove strategies. Paused strategies stay in the admin list but are hidden from users.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-3">Trader</th>
                        <th class="px-6 py-3">Return</th>
                        <th class="px-6 py-3">Accuracy</th>
                        <th class="px-6 py-3">Followers</th>
                        <th class="px-6 py-3">Copiers</th>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($traders as $trader)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($trader->image && file_exists(public_path('images/traders/'.$trader->image)))
                                        <img src="{{ asset('images/traders/'.$trader->image) }}" alt="{{ $trader->name }}" class="h-10 w-10 rounded-lg object-cover">
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#FF1493] text-sm font-bold text-white">{{ strtoupper(Str::substr($trader->name, 0, 1)) }}</div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-800">{{ $trader->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $trader->handle ?: '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $trader->return_rate }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $trader->accuracy }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format($trader->followers) }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format($trader->copiers) }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $trader->sort_order }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $trader->is_active ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $trader->is_active ? 'Active' : 'Paused' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.copy-traders.edit', $trader) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:border-[#FF1493] hover:text-[#FF1493]">Edit</a>
                                    <form method="POST" action="{{ route('admin.copy-traders.toggle', $trader) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-bold text-amber-700 transition hover:bg-amber-50">{{ $trader->is_active ? 'Pause' : 'Activate' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.copy-traders.destroy', $trader) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-bold text-red-700 transition hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">No copy traders yet. Add one above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
