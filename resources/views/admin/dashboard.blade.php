<x-layouts.admin title="Admin dashboard">
    @php
        $stats = [
            ['label' => 'Total users', 'value' => number_format($totalUsers), 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87', 'card' => 'bg-[#003049] border-[#003049]'],
            ['label' => 'Total active users', 'value' => number_format($activeUsers), 'icon' => 'M9 12l2 2 4-4M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z', 'card' => 'bg-emerald-600 border-emerald-600'],
            ['label' => 'Total deactivated users', 'value' => number_format($deactivatedUsers), 'icon' => 'M18.36 6.64a9 9 0 1 1-12.73 0M12 8v4', 'card' => 'bg-amber-500 border-amber-500'],
            ['label' => 'Total invest', 'value' => '$'.number_format($totalInvested, 2), 'icon' => 'M3 17l6-6 4 4 8-8M21 7v6h-6', 'card' => 'bg-[#FF1493] border-[#FF1493]'],
            ['label' => 'Total pending invest', 'value' => '$'.number_format($pendingInvestments, 2), 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z', 'card' => 'bg-violet-600 border-violet-600'],
            ['label' => 'Total interest amount', 'value' => '$'.number_format($totalProfit, 2), 'icon' => 'M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6', 'card' => 'bg-sky-600 border-sky-600'],
            ['label' => 'Total withdraw', 'value' => '$'.number_format($totalWithdrawn, 2), 'icon' => 'M12 19V5M5 12l7-7 7 7', 'card' => 'bg-teal-600 border-teal-600'],
            ['label' => 'Total pending withdraw', 'value' => '$'.number_format($pendingWithdrawals, 2), 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z', 'card' => 'bg-rose-600 border-rose-600'],
        ];
    @endphp

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-xl border p-5 shadow-lg {{ $stat['card'] }}">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-white/80">{{ $stat['label'] }}</p>
                        <p class="mt-3 truncate text-2xl font-bold text-white">{{ $stat['value'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white/20 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $stat['icon'] }}"></path></svg>
                    </span>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">All users</h2>
                <p class="mt-1 text-xs text-slate-500">Every registered account, newest first. Open a user to manage funds, profile details, or sign in as them.</p>
            </div>
            <a href="{{ route('admin.users') }}" class="rounded-lg bg-[#FF1493] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#d90f7f]">Manage users</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Contact</th>
                        <th class="px-6 py-3">Balance</th>
                        <th class="px-6 py-3">Profit</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Joined</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ '@'.($user->username ?: Str::slug($user->name, '_')) }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <p>{{ $user->email }}</p>
                                <p class="text-xs text-slate-400">{{ $user->phone ?: 'No phone' }} &middot; {{ $user->country ?: 'No country' }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $user->main_balance, 2) }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $user->profit_balance, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $user->is_suspended ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $user->created_at?->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.users.show', $user) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-[#FF1493] hover:text-[#FF1493]">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">No users registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </section>
</x-layouts.admin>
