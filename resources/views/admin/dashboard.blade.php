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
                ['hidden' => 'Total invest', 'label' => 'Total Invest', 'value' => number_format($totalInvested, 2), 'suffix' => '$'],
                ['hidden' => 'Total interest amount', 'label' => 'Total Interest Amount', 'value' => number_format($totalProfit, 2), 'suffix' => '$'],
                ['hidden' => 'Total active users', 'label' => 'Total Active User', 'value' => number_format($activeUsers), 'suffix' => ''],
                ['hidden' => 'Total pending invest', 'label' => 'Total Pending Invest', 'value' => number_format($pendingInvestments, 2), 'suffix' => '$'],
                ['hidden' => 'Total users', 'label' => 'Total User', 'value' => number_format($totalUsers), 'suffix' => ''],
                ['hidden' => 'Total deactivated users', 'label' => 'Total Pending Withdraw', 'value' => number_format($pendingWithdrawals, 2), 'suffix' => '$'],
            ];
        @endphp

        <section class="mt-5 grid gap-5 md:grid-cols-2">
            @foreach ($stats as $stat)
                <div class="rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">
                        <span class="sr-only">{{ $stat['hidden'] }}</span>
                        {{ $stat['label'] }}
                    </p>
                    <p class="mt-2 text-2xl font-semibold text-[#121416]">
                        {{ $stat['value'] }}
                        @if ($stat['suffix'] !== '')
                            <span class="ml-1 text-lg font-medium text-slate-500">{{ $stat['suffix'] }}</span>
                        @endif
                    </p>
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
