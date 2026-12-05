<x-layouts.admin title="Investment Plans">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h2 class="font-semibold text-slate-900">Investment plans</h2>
                <p class="mt-1 text-xs text-slate-500">Manage returns, limits and plan duration.</p>
            </div>
            <a href="{{ route('admin.plan.create') }}" class="rounded-lg bg-[#FF1493] px-4 py-2 text-xs font-semibold text-white hover:bg-[#d90f7f]">Add plan</a>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-6 py-3">Name</th><th class="px-6 py-3">Return</th><th class="px-6 py-3">Capital range</th><th class="px-6 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ([['Starter', '2.5%', '$100 - $999', 'Active'], ['Growth', '4.0%', '$1,000 - $4,999', 'Active'], ['Pro', '6.5%', '$5,000 - $19,999', 'Active'], ['Elite', '9.0%', '$20,000+', 'Active']] as $plan)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $plan[0] }}</td>
                        <td class="px-6 py-4 text-[#0CA24B]">{{ $plan[1] }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $plan[2] }}</td>
                        <td class="px-6 py-4"><span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-[#0CA24B]">{{ $plan[3] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layouts.admin>
