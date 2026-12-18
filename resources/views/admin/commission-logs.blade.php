<x-layouts.admin title="Commission Log">
    <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-5">
            <h2 class="text-2xl font-medium text-slate-800">Commission Log</h2>

            <form method="GET" action="{{ route('admin.reports.commissions') }}" class="mt-3 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                @if ($filteredUser)
                    <input type="hidden" name="user_id" value="{{ $filteredUser->id }}">
                @endif
                <label class="flex items-center gap-2">
                    <span>show</span>
                    <select name="per_page" onchange="this.form.submit()" class="rounded border border-slate-300 bg-white px-2 py-1.5 text-xs">
                        @foreach ([10, 25, 50, 100] as $option)
                            <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <span>entries</span>
                </label>
                <label class="flex items-center gap-2">
                    <span>Search:</span>
                    <input type="search" name="search" value="{{ $search }}" class="w-48 rounded border border-slate-300 px-2 py-1.5 text-xs" aria-label="Search commission log">
                </label>
                <button type="submit" class="sr-only">Apply filters</button>
            </form>
        </div>

        <div class="overflow-x-auto border-t border-slate-200">
            <table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-[#edf0fd] text-[#676998]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Sl</th>
                        <th class="px-4 py-3 font-semibold">Commison From</th>
                        <th class="px-4 py-3 font-semibold">Commison To</th>
                        <th class="px-4 py-3 font-semibold">Amount</th>
                        <th class="px-4 py-3 font-semibold">Commison Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($requests as $userRequest)
                        @php
                            $commissionFrom = data_get($userRequest->meta, 'commission_from') ?: $userRequest->details;
                            $commissionTo = data_get($userRequest->meta, 'commission_to') ?: $userRequest->title;
                            $amount = (float) $userRequest->amount;
                            $formattedAmount = ($amount < 0 ? '-' : '').'$'.number_format(abs($amount), 2);
                        @endphp
                        <tr class="align-top text-slate-700">
                            <td class="px-4 py-4 whitespace-nowrap">{{ ($requests->currentPage() - 1) * $requests->perPage() + $loop->iteration }}</td>
                            <td class="px-4 py-4">{{ $commissionFrom ?: '-' }}</td>
                            <td class="px-4 py-4">{{ $commissionTo ?: '-' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $formattedAmount }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $userRequest->created_at?->format('y-m-d') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">No commission logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($requests->hasPages())
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-6 py-4 text-xs text-slate-600">
                <p>Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }} of {{ $requests->total() }} entries</p>
                <div class="flex items-center gap-2">
                    @if ($requests->onFirstPage())
                        <span class="rounded border border-slate-200 px-3 py-1.5 text-slate-400">Previous</span>
                    @else
                        <a href="{{ $requests->previousPageUrl() }}" class="rounded border border-slate-200 px-3 py-1.5 text-slate-600 hover:bg-slate-50">Previous</a>
                    @endif
                    @if ($requests->hasMorePages())
                        <a href="{{ $requests->nextPageUrl() }}" class="rounded border border-slate-200 px-3 py-1.5 text-slate-600 hover:bg-slate-50">Next</a>
                    @else
                        <span class="rounded border border-slate-200 px-3 py-1.5 text-slate-400">Next</span>
                    @endif
                </div>
            </div>
        @endif
    </section>
</x-layouts.admin>
