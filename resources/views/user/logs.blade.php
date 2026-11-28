<x-layouts.user title="Activity Logs">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="font-semibold text-slate-900">Account activity</h2>
            <p class="mt-1 text-xs text-slate-500">Deposits, withdrawals and investment events</p>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-6 py-3">Date</th><th class="px-6 py-3">Activity</th><th class="px-6 py-3">Reference</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ([['Nov 26, 2026', 'Deposit', 'DP-48291', '+$2,000.00', 'Completed'], ['Nov 24, 2026', 'Investment', 'IN-19204', '-$5,000.00', 'Completed'], ['Nov 22, 2026', 'Withdrawal', 'WD-81002', '-$850.00', 'Completed'], ['Nov 18, 2026', 'Profit', 'PR-39441', '+$184.20', 'Completed']] as $row)
                    <tr>
                        <td class="px-6 py-4 text-slate-600">{{ $row[0] }}</td>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $row[1] }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $row[2] }}</td>
                        <td class="px-6 py-4 {{ str_starts_with($row[3], '+') ? 'text-[#0CA24B]' : 'text-slate-800' }}">{{ $row[3] }}</td>
                        <td class="px-6 py-4"><span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-[#0CA24B]">{{ $row[4] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layouts.user>
