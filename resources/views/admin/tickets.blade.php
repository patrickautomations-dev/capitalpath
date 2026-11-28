<x-layouts.admin title="Support Tickets">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="font-semibold text-slate-900">Support tickets</h2>
            <p class="mt-1 text-xs text-slate-500">Review and reply to client requests.</p>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-6 py-3">Subject</th><th class="px-6 py-3">User</th><th class="px-6 py-3">Updated</th><th class="px-6 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ([['Deposit not credited', 'alex_morgan', 'Nov 26, 2026', 'Open'], ['Withdrawal confirmation', 'sarah.k', 'Nov 20, 2026', 'Replied'], ['Change account currency', 'mila_r', 'Nov 11, 2026', 'Closed']] as $ticket)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $ticket[0] }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $ticket[1] }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $ticket[2] }}</td>
                        <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $ticket[3] === 'Closed' ? 'bg-slate-100 text-slate-500' : 'bg-green-50 text-[#0CA24B]' }}">{{ $ticket[3] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layouts.admin>
