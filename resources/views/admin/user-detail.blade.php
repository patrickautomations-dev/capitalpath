<x-layouts.admin :title="'User: '.$user->name">
    @php
        $fundActions = [
            ['action' => 'credit_balance', 'label' => 'Credit balance', 'class' => 'bg-emerald-600 hover:bg-emerald-700 text-white'],
            ['action' => 'debit_balance', 'label' => 'Debit balance', 'class' => 'bg-slate-800 hover:bg-slate-900 text-white'],
            ['action' => 'add_profit', 'label' => 'Add profit', 'class' => 'bg-[#FF1493] hover:bg-[#d90f7f] text-white'],
            ['action' => 'deduct_profit', 'label' => 'Deduct profit', 'class' => 'bg-amber-500 hover:bg-amber-600 text-white'],
            ['action' => 'withdraw_balance', 'label' => 'Withdraw funds', 'class' => 'bg-rose-600 hover:bg-rose-700 text-white'],
        ];
        $isSelf = Auth::id() === $user->id;
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-[#FF1493] hover:text-[#FF1493]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
            Back to users
        </a>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.users.impersonate', $user) }}">
                @csrf
                <button type="submit" class="rounded-lg bg-[#FF1493] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#d90f7f]" @disabled($isSelf || $user->is_suspended)>Login as this user</button>
            </form>
            <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                @csrf
                <button type="submit" class="rounded-lg border border-amber-300 px-4 py-2 text-xs font-bold text-amber-700 transition hover:bg-amber-50" @disabled($isSelf)>{{ $user->is_suspended ? 'Reactivate account' : 'Suspend account' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-xs font-bold text-red-700 transition hover:bg-red-50" @disabled($isSelf)>Delete account</button>
            </form>
        </div>
    </div>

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
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FF1493] text-xl font-bold text-white">{{ strtoupper(Str::substr($user->name, 0, 1)) }}</div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $user->is_suspended ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                    @if ($user->is_admin)
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold uppercase text-indigo-700">Admin</span>
                    @endif
                </div>
                <p class="text-sm text-slate-500">{{ $user->email }} &middot; {{ $user->phone ?: 'No phone' }} &middot; {{ $user->country ?: 'No country' }}</p>
                <p class="text-xs text-slate-400">Joined {{ $user->created_at?->format('M d, Y') }} &middot; Currency {{ $user->currency ?: 'USD' }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['Main balance', (float) $user->main_balance],
                ['Profit balance', (float) $user->profit_balance],
                ['Total invested', (float) $user->total_investment],
                ['Current investment', (float) $user->current_investment],
                ['Pending investment', (float) $user->pending_investment],
                ['Total withdrawals', (float) $user->total_withdrawals],
                ['Pending withdrawal', (float) $user->pending_withdraw],
                ['Copy exposure', (float) $user->active_copy],
            ] as $stat)
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $stat[0] }}</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">${{ number_format($stat[1], 2) }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_1fr]">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Manage funds</h2>
            <p class="mt-1 text-xs text-slate-500">Apply an adjustment to {{ $user->name }}'s account. Every action is recorded in the admin activity log.</p>

            @if ($isSelf)
                <p class="mt-4 rounded-lg border border-dashed border-slate-300 px-4 py-3 text-xs text-slate-500">You cannot adjust your own admin account.</p>
            @else
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($fundActions as $fundAction)
                        <form method="POST" action="{{ route('admin.users.balance', $user) }}" class="rounded-lg border border-slate-200 p-3">
                            @csrf
                            <input type="hidden" name="action" value="{{ $fundAction['action'] }}">
                            <label for="amount-{{ $fundAction['action'] }}" class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $fundAction['label'] }}</label>
                            <input id="amount-{{ $fundAction['action'] }}" name="amount" type="number" min="0.01" step="0.01" placeholder="0.00" required class="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                            <button type="submit" class="mt-2 w-full rounded-lg px-3 py-2 text-xs font-bold transition {{ $fundAction['class'] }}">{{ $fundAction['label'] }}</button>
                        </form>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Profile & contact details</h2>
            <p class="mt-1 text-xs text-slate-500">Keep the account information used for support and verification up to date.</p>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')

                <div class="sm:col-span-2">
                    <label for="name" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Full name</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                </div>

                <div>
                    <label for="username" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Username</label>
                    <input id="username" name="username" value="{{ old('username', $user->username) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                </div>

                <div>
                    <label for="email" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                </div>

                <div>
                    <label for="phone" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Phone</label>
                    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                </div>

                <div>
                    <label for="country" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Country</label>
                    <input id="country" name="country" value="{{ old('country', $user->country) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                </div>

                <div>
                    <label for="currency" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Currency</label>
                    <input id="currency" name="currency" value="{{ old('currency', $user->currency) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="rounded-lg bg-[#FF1493] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Save profile details</button>
                </div>
            </form>
        </section>
    </div>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-base font-bold text-slate-900">Recent account history</h2>
            <p class="mt-1 text-xs text-slate-500">Latest requests and ledger entries for this account.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($requests as $userRequest)
                        <tr>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->typeLabel() }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">{{ $userRequest->title }}</p>
                                <x-copy-trade-target :request="$userRequest" />
                                @if ($userRequest->details)
                                    <p class="mt-1 max-w-sm truncate text-xs text-slate-500">{{ $userRequest->details }}</p>
                                @endif
                                @if ($userRequest->proof_path)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($userRequest->proof_path) }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-2 rounded-lg border border-[#FF1493]/30 bg-[#FF1493]/5 p-1.5 pr-3 text-xs font-bold text-[#FF1493] transition hover:bg-[#FF1493] hover:text-white">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($userRequest->proof_path) }}" alt="Deposit proof" class="h-10 w-10 rounded object-cover">
                                        View proof
                                    </a>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-900">{{ $userRequest->amount === null ? '—' : '$'.number_format((float) $userRequest->amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $userRequest->status === 'accepted' ? 'bg-green-50 text-green-700' : ($userRequest->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $userRequest->statusLabel() }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">No history for this account yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
