<x-layouts.admin title="Withdrawal Report">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Total requested', '$'.number_format($totals['all'], 2)],
            ['Paid out', '$'.number_format($totals['accepted'], 2)],
            ['Pending', '$'.number_format($totals['pending'], 2)],
            ['Rejected', '$'.number_format($totals['rejected'], 2)],
        ] as $card)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $card[0] }}</p>
                <p class="mt-3 text-2xl font-bold text-slate-900">{{ $card[1] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 items-start gap-3">
                    @if ($filteredUser)
                        <a href="{{ route('admin.users.show', $filteredUser) }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-none border border-[#2196F3] text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white" aria-label="Back to user details">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                        </a>
                    @endif
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-slate-900">Withdrawal report</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ number_format($totals['count']) }} withdrawal requests recorded @if ($filteredUser) for <span class="font-bold text-[#2196F3]">{{ $filteredUser->name }}</span> @endif.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.reports.withdrawals') }}" class="flex items-center gap-2">
                    @if ($filteredUser)
                        <input type="hidden" name="user_id" value="{{ $filteredUser->id }}">
                    @endif
                    <select name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                        <option value="">All statuses</option>
                        @foreach (['pending', 'accepted', 'rejected'] as $option)
                            <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-[#FF1493] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Filter</button>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Withdrawal</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Method</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Submitted</th>
                        <th class="px-6 py-3">Reviewed</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($requests as $userRequest)
                        <tr>
                            <td class="px-6 py-4">
                                @if ($userRequest->user)
                                    <a href="{{ route('admin.users.show', $userRequest->user) }}" class="font-medium text-slate-800 hover:text-[#FF1493]">{{ $userRequest->user->name }}</a>
                                @else
                                    <span class="text-slate-500">Guest</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">{{ $userRequest->title }}</p>
                                @if ($userRequest->details)
                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-500" title="{{ $userRequest->details }}">{{ $userRequest->details }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-900">{{ $userRequest->amount === null ? '—' : '$'.number_format((float) $userRequest->amount, 2) }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->method ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $userRequest->status === 'accepted' ? 'bg-green-50 text-green-700' : ($userRequest->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $userRequest->statusLabel() }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->created_at?->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->reviewed_at?->format('M d, Y') ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if ($userRequest->status === 'pending')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'accept']) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-[#FF1493] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-[#d90f7f]">Pay</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'reject']) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500">{{ $userRequest->reviewer?->name ?? 'Reviewed' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">No withdrawal requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($requests->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">{{ $requests->links() }}</div>
        @endif
    </section>
</x-layouts.admin>
