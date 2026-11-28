<x-layouts.admin title="Manage Users">
    @php
        $balanceActions = [
            ['action' => 'credit_balance', 'label' => 'Credit'],
            ['action' => 'debit_balance', 'label' => 'Debit'],
            ['action' => 'add_profit', 'label' => 'Add profit'],
            ['action' => 'deduct_profit', 'label' => 'Deduct profit'],
        ];
    @endphp

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-base font-bold text-slate-900">User accounts</h2>
            <p class="mt-1 text-xs text-slate-500">Adjust balances, manage profit, suspend accounts, or delete users.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1120px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Balance</th>
                        <th class="px-6 py-3">Profit</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Adjust funds</th>
                        <th class="px-6 py-3">Account</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                @if ($user->is_admin)
                                    <span class="mt-1 inline-flex rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-700">Admin</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $user->main_balance, 2) }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $user->profit_balance, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $user->is_suspended ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($balanceActions as $balanceAction)
                                        <form method="POST" action="{{ route('admin.users.balance', $user) }}" class="flex items-center gap-1">
                                            @csrf
                                            <input type="hidden" name="action" value="{{ $balanceAction['action'] }}">
                                            <input type="number" name="amount" min="0.01" step="0.01" placeholder="0.00" aria-label="{{ $balanceAction['label'] }} amount for {{ $user->name }}" class="w-20 rounded-md border border-slate-200 px-2 py-1.5 text-xs focus:border-[#0CA24B] focus:outline-none" @disabled(Auth::id() === $user->id)>
                                            <button type="submit" class="rounded-md border border-slate-200 px-2 py-1.5 text-xs font-bold text-slate-600 transition hover:border-[#0CA24B] hover:text-[#0CA24B]" @disabled(Auth::id() === $user->id)>{{ $balanceAction['label'] }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md border border-amber-200 px-3 py-1.5 text-xs font-bold text-amber-700 transition hover:bg-amber-50" @disabled(Auth::id() === $user->id)>{{ $user->is_suspended ? 'Reactivate' : 'Suspend' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-bold text-red-700 transition hover:bg-red-50" @disabled(Auth::id() === $user->id)>Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
