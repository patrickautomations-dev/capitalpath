<x-layouts.admin title="Investment Log">
    <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5">
            <h2 class="text-2xl font-medium text-slate-800">Investment Log</h2>

            <form method="GET" action="{{ route('admin.reports.investments') }}" class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                @if ($filteredUser)
                    <input type="hidden" name="user_id" value="{{ $filteredUser->id }}">
                @endif
                @if ($status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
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
                    <input type="search" name="search" value="{{ $search }}" class="w-48 rounded border border-slate-300 px-2 py-1.5 text-xs" aria-label="Search investment log">
                </label>
                <button type="submit" class="sr-only">Apply filters</button>
            </form>
        </div>

        <div class="overflow-x-auto border-t border-slate-200">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-[#edf0fd] text-[#676998]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Sl</th>
                        <th class="px-4 py-3 font-semibold">user Name</th>
                        <th class="px-4 py-3 font-semibold">Plan Name</th>
                        <th class="px-4 py-3 font-semibold">Amount</th>
                        <th class="px-4 py-3 font-semibold">Next Payment Date</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($requests as $userRequest)
                        <tr class="align-top text-slate-700">
                            <td class="px-4 py-4 whitespace-nowrap">{{ ($requests->currentPage() - 1) * $requests->perPage() + $loop->iteration }}</td>
                            <td class="px-4 py-4 font-medium text-slate-800">{{ $userRequest->user?->name ?? 'Guest' }}</td>
                            <td class="px-4 py-4">{{ $userRequest->title }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ '$'.number_format((float) $userRequest->amount, 2) }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $userRequest->investmentNextPaymentDate() ?: '—' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $userRequest->created_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if (in_array($userRequest->status, [\App\Models\UserRequest::STATUS_PENDING, \App\Models\UserRequest::STATUS_ACCEPTED], true))
                                        <form method="POST" action="{{ route('admin.investments.toggle', $userRequest) }}">
                                            @csrf
                                            <button type="submit" class="rounded bg-[#fc544b] px-3 py-2 text-xs font-semibold text-white hover:bg-[#e94036]">{{ $userRequest->isInvestmentPaused() ? 'Resume' : 'Pause' }}</button>
                                        </form>
                                    @endif
                                    @if ($userRequest->status === \App\Models\UserRequest::STATUS_PENDING)
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'accept']) }}">
                                            @csrf
                                            <button type="submit" class="rounded bg-[#337ab7] px-3 py-2 text-xs font-semibold text-white hover:bg-[#286090]">Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'reject']) }}">
                                            @csrf
                                            <button type="submit" class="rounded bg-[#d9534f] px-3 py-2 text-xs font-semibold text-white hover:bg-[#c9302c]">Reject</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.requests.destroy', $userRequest) }}" onsubmit="return confirm('Delete this investment log?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded bg-[#6ac363] px-3 py-2 text-xs font-semibold text-white hover:bg-[#57ad50]">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">No investment logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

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
    </section>
</x-layouts.admin>
