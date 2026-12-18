<x-layouts.admin title="Pending Withdrawals">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="font-semibold text-slate-900">Pending withdrawals</h2>
            <p class="mt-1 text-xs text-slate-500">Approve or reject client withdrawal requests.</p>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                <tr><th class="px-6 py-3">User</th><th class="px-6 py-3">Method</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ([['sarah.k', 'Bank Transfer', '$850'], ['crypto_king', 'USDT (TRC20)', '$1,200'], ['james_w', 'Bitcoin', '$640']] as $row)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $row[0] }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $row[1] }}</td>
                        <td class="px-6 py-4 text-slate-900">{{ $row[2] }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <button type="button" class="rounded-lg bg-[#337ab7] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#286090]">Approve</button>
                                <button type="button" class="rounded-lg bg-[#d9534f] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#c9302c]">Reject</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layouts.admin>
