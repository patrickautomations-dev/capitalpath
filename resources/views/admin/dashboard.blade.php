<x-layouts.admin title="Admin dashboard">
    <div class="mx-auto max-w-[1280px]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold tracking-tight text-[#121416]">Dashboard</h1>
            <p class="text-xs font-medium text-slate-500">{{ now()->format('H:i d/m/Y') }}</p>
        </div>

        <section class="mt-5 flex flex-col gap-4 rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-sm md:flex-row md:items-center md:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-[#121416]">Please Set Cron url To Your Server to dispatched Return</p>
                <p class="mt-1 truncate text-xs text-slate-500">curl -s https://mobile-copyalpha.com/return/interest</p>
            </div>
            <button type="button" class="shrink-0 rounded-md bg-[#F57C3C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#e46d2f]">Set Cron Url</button>
        </section>

        @php
            $stats = [
                ['hidden' => 'Total invest', 'label' => 'Total Invest', 'value' => number_format($totalInvested, 2), 'suffix' => '$', 'background' => 'bg-[#2563EB]', 'icon_color' => 'text-[#2563EB]', 'icon' => 'invest'],
                ['hidden' => 'Total interest amount', 'label' => 'Total Interest Amount', 'value' => number_format($totalProfit, 2), 'suffix' => '$', 'background' => 'bg-[#16A34A]', 'icon_color' => 'text-[#16A34A]', 'icon' => 'interest'],
                ['hidden' => 'Total active users', 'label' => 'Total Active User', 'value' => number_format($activeUsers), 'suffix' => '', 'background' => 'bg-[#EA580C]', 'icon_color' => 'text-[#EA580C]', 'icon' => 'active_users'],
                ['hidden' => 'Total pending invest', 'label' => 'Total Pending Invest', 'value' => number_format($pendingInvestments, 2), 'suffix' => '$', 'background' => 'bg-[#7C3AED]', 'icon_color' => 'text-[#7C3AED]', 'icon' => 'pending_invest'],
                ['hidden' => 'Total users', 'label' => 'Total User', 'value' => number_format($totalUsers), 'suffix' => '', 'background' => 'bg-[#0891B2]', 'icon_color' => 'text-[#0891B2]', 'icon' => 'users'],
                ['hidden' => 'Total deactivated users', 'label' => 'Total Pending Withdraw', 'value' => number_format($pendingWithdrawals, 2), 'suffix' => '$', 'background' => 'bg-[#E11D48]', 'icon_color' => 'text-[#E11D48]', 'icon' => 'pending_withdraw'],
            ];
        @endphp

        <section class="mt-5 grid gap-5 md:grid-cols-2">
            @foreach ($stats as $stat)
                <div class="rounded-lg border border-white/10 px-5 py-4 shadow-sm {{ $stat['background'] }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-white/80">
                                <span class="sr-only">{{ $stat['hidden'] }}</span>
                                {{ $stat['label'] }}
                            </p>
                            <p class="mt-2 text-2xl font-semibold text-white">
                                {{ $stat['value'] }}
                                @if ($stat['suffix'] !== '')
                                    <span class="ml-1 text-lg font-medium text-white/80">{{ $stat['suffix'] }}</span>
                                @endif
                            </p>
                        </div>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-black/5 {{ $stat['icon_color'] }}">
                            @switch($stat['icon'])
                                @case('invest')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 15h4v5H4v-5Zm6-5h4v10h-4V10Zm6-6h4v16h-4V4Z"></path></svg>
                                    @break
                                @case('interest')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm10 9a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM19.8 4.4 4.4 19.8l1.4 1.4L21.2 5.8l-1.4-1.4Z"></path></svg>
                                    @break
                                @case('active_users')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.4 0-8 2.2-8 5v2h16v-2c0-2.8-3.6-5-8-5Z"></path></svg>
                                    @break
                                @case('pending_invest')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 5v5.6l4.3 2.5-1 1.7L11 13V7h2Z"></path></svg>
                                    @break
                                @case('users')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM9 14c-4 0-7 2.2-7 5v1h14v-1c0-2.8-3-5-7-5Zm7 0c-.7 0-1.4.1-2 .2 2 1 3.2 2.7 3.2 4.8V20H21v-1c0-2.6-2.2-4.7-5-5Z"></path></svg>
                                    @break
                                @case('pending_withdraw')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 3h2v10l3.5-3.5 1.4 1.4L12 17.4 6.1 10.9l1.4-1.4L11 13V3Zm-8 15h18v2H3v-2Z"></path></svg>
                                    @break
                            @endswitch
                        </span>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="text-sm font-bold text-[#121416]">All users</h2>
                    <p class="mt-1 text-xs text-slate-500">Newest registered accounts.</p>
                </div>
                <a href="{{ route('admin.users') }}" class="rounded-md border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-[#F57C3C] hover:text-[#F57C3C]">Manage users</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead class="bg-[#EDF0FD] text-[11px] font-semibold uppercase tracking-wide text-[#121416]">
                        <tr>
                            <th class="px-5 py-3">Username</th>
                            <th class="px-5 py-3">Full Name</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Country</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-[#121416]">{{ '@'.($user->username ?: Str::slug($user->name, '_')) }}</td>
                                <td class="px-5 py-3 text-slate-700">{{ $user->name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $user->country ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $user->is_suspended ? 'bg-red-50 text-red-700' : 'bg-[#47C363]/15 text-[#2E8B45]' }}">{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.users.show', $user) }}" class="inline-flex items-center gap-1.5 rounded-md border border-[#F57C3C] px-3 py-1.5 text-[11px] font-bold text-[#F57C3C] transition hover:bg-[#F57C3C]/10">
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"></path><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path></svg>
                                        Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">No users registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.admin>
