<x-layouts.admin title="User Interest Log">
    <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-5">
            <h2 class="text-2xl font-medium text-slate-800">User Interest Log</h2>

            <form method="GET" action="{{ route('admin.reports.user-interest') }}" class="mt-3 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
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
                    <input type="search" name="search" value="{{ $search }}" class="w-48 rounded border border-slate-300 px-2 py-1.5 text-xs" aria-label="Search user interest log">
                </label>
                <button type="submit" class="sr-only">Apply filters</button>
            </form>
        </div>

        <div class="overflow-x-auto border-t border-slate-200">
            <table class="w-full min-w-[1180px] text-left text-sm">
                <thead class="bg-[#edf0fd] text-[#676998]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Sl</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Plan Name</th>
                        <th class="px-4 py-3 font-semibold">Interest Amount</th>
                        <th class="px-4 py-3 font-semibold">How Many Time get paid</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($requests as $userRequest)
                        @php
                            $paidTimes = data_get($userRequest->meta, 'times_paid');
                            $totalTimes = data_get($userRequest->meta, 'total_times');
                            $paymentProgress = trim(($paidTimes ?? '').' Out of '.($totalTimes ?? '').' Times');
                        @endphp
                        <tr class="align-top text-slate-700">
                            <td class="px-4 py-4 whitespace-nowrap">{{ ($requests->currentPage() - 1) * $requests->perPage() + $loop->iteration }}</td>
                            <td class="px-4 py-4 whitespace-nowrap font-medium text-slate-800">{{ $userRequest->user?->name ?? 'Guest' }}</td>
                            <td class="px-4 py-4">{{ $userRequest->title }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ '$'.number_format((float) $userRequest->amount, 2) }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $paymentProgress }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $userRequest->created_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">No user interest logs found.</td>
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
