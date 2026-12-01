<x-layouts.admin title="Admin dashboard">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([['Registered users', number_format($totalUsers)], ['Pending requests', number_format($pendingRequests)], ['Approved deposits', '$'.number_format($approvedDeposits, 2)], ['Pending withdrawals', '$'.number_format($pendingWithdrawals, 2)], ['Open tickets', number_format($openTickets)]] as $card)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $card[0] }}</p>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $card[1] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-bold text-slate-900">Recent user activity</h2>
                <a href="{{ route('admin.requests') }}" class="text-xs font-bold text-[#0CA24B] hover:underline">View all requests</a>
            </div>
            @if ($recentActivity === [])
                <p class="mt-5 rounded-lg border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500">No user activity yet.</p>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($recentActivity as $activity)
                        <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $activity['user'] }}</p>
                                <p class="text-xs text-slate-400">{{ $activity['activity'] }} · {{ $activity['status'] }} · {{ $activity['date'] }}</p>
                            </div>
                            <p class="shrink-0 text-sm font-bold text-slate-900">{{ $activity['amount'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Quick links</h2>
            <div class="mt-5 grid gap-3">
                @foreach ([['admin.requests', 'Review requests'], ['admin.users', 'Manage users'], ['admin.wallets', 'Manage wallets'], ['admin.plans', 'Manage plans'], ['admin.pages', 'Edit pages']] as $link)
                    <a href="{{ route($link[0]) }}" class="rounded-lg border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-[#0CA24B] hover:text-[#0CA24B]">{{ $link[1] }}</a>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.admin>
