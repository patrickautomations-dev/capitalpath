<x-layouts.admin title="Payment Gateways">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="font-semibold text-slate-900">Payment gateways</h2>
            <p class="mt-1 text-xs text-slate-500">Configure deposit and withdrawal methods.</p>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-6 py-3">Gateway</th><th class="px-6 py-3">Currency</th><th class="px-6 py-3">Fee</th><th class="px-6 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ([['Bank Transfer', 'USD', '0%', 'Enabled'], ['USDT (TRC20)', 'USDT', '1%', 'Enabled'], ['Bitcoin', 'BTC', '1.5%', 'Enabled'], ['Credit Card', 'USD', '3%', 'Disabled']] as $gateway)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $gateway[0] }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $gateway[1] }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $gateway[2] }}</td>
                        <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $gateway[3] === 'Enabled' ? 'bg-green-50 text-[#0CA24B]' : 'bg-slate-100 text-slate-500' }}">{{ $gateway[3] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layouts.admin>
