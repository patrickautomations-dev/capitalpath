<x-layouts.admin title="User Requests">
    <style>
        @keyframes request-bell-ring {
            0%, 60%, 100% { transform: rotate(0); }
            10% { transform: rotate(14deg); }
            20% { transform: rotate(-12deg); }
            30% { transform: rotate(10deg); }
            40% { transform: rotate(-8deg); }
            50% { transform: rotate(6deg); }
        }
        .request-bell-ring { animation: request-bell-ring 2s ease-in-out infinite; transform-origin: top center; }
    </style>

    @if (request()->routeIs('admin.requests') || request()->routeIs('admin.withdraw.pending'))
        <div class="mb-4 flex justify-end">
            <details class="relative">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-[#FF1493] hover:text-[#FF1493] [&::-webkit-details-marker]:hidden" aria-label="Pending money requests">
                    <span class="relative">
                        <svg class="h-4 w-4 {{ $pendingMoneyRequests > 0 ? 'request-bell-ring' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                        @if ($pendingMoneyRequests > 0)
                            <span class="absolute -right-2 -top-2 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#FF1493] px-1 text-[10px] font-bold text-white">{{ $pendingMoneyRequests }}</span>
                        @endif
                    </span>
                    <span>Pending money requests</span>
                    <span class="rounded-full bg-[#FF1493] px-2 py-0.5 text-[10px] font-bold text-white">{{ $pendingMoneyRequests }}</span>
                </summary>
                <div class="absolute right-0 z-50 mt-2 w-80 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
                    <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Needs review</p>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentPendingMoneyRequests as $pending)
                            <a href="{{ route('admin.requests', ['type' => $pending->type, 'status' => 'pending']) }}" class="flex items-center justify-between gap-3 px-4 py-3 transition hover:bg-slate-50">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-800">{{ $pending->user?->name ?? 'Guest' }}</p>
                                    <p class="text-xs text-slate-500">{{ $pending->typeLabel() }} &middot; {{ $pending->created_at?->diffForHumans() }}</p>
                                </div>
                                <span class="shrink-0 text-sm font-bold text-slate-900">{{ $pending->amount === null ? '—' : '$'.number_format((float) $pending->amount, 2) }}</span>
                            </a>
                        @empty
                            <p class="px-4 py-6 text-center text-xs text-slate-500">No pending money requests.</p>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.requests') }}" class="block border-t border-slate-200 bg-slate-50 px-4 py-3 text-center text-xs font-bold text-[#FF1493] transition hover:bg-slate-100">View all requests</a>
                </div>
            </details>
        </div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-900">User requests</h2>
                    <p class="mt-1 text-xs text-slate-500">Accept or reject every deposit, withdrawal, investment, KYC, ticket, contact, and copy trader request.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600">Back to dashboard</a>
            </div>

            <form method="GET" action="{{ route('admin.requests') }}" class="mt-5 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
                <select name="type" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <option value="">All request types</option>
                    @foreach (['deposit', 'withdrawal', 'investment', 'kyc', 'ticket', 'copy_trader', 'contact', 'newsletter', 'credit', 'profit', 'deduct', 'loss', 'admin_activity'] as $option)
                        <option value="{{ $option }}" @selected($type === $option)>{{ ucfirst(str_replace('_', ' ', $option)) }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <option value="">All statuses</option>
                    @foreach (['pending', 'accepted', 'rejected'] as $option)
                        <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-[#FF1493] px-5 py-2 text-sm font-semibold text-white">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Request</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Method</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Submitted</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($requests as $userRequest)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $userRequest->user?->name ?? 'Guest' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->typeLabel() }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">{{ $userRequest->title }}</p>
                                @if ($userRequest->details)
                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-500" title="{{ $userRequest->details }}">{{ $userRequest->details }}</p>
                                @endif
                                @if ($userRequest->admin_note)
                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-500">Admin note: {{ $userRequest->admin_note }}</p>
                                @endif
                                @if ($userRequest->proof_path)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($userRequest->proof_path) }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-2 rounded-lg border border-[#FF1493]/30 bg-[#FF1493]/5 p-1.5 pr-3 text-xs font-bold text-[#FF1493] transition hover:bg-[#FF1493] hover:text-white">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($userRequest->proof_path) }}" alt="Deposit proof" class="h-10 w-10 rounded object-cover">
                                        View proof
                                    </a>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-900">{{ $userRequest->amount === null ? '—' : '$'.number_format((float) $userRequest->amount, 2) }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->method ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $userRequest->status === 'accepted' ? 'bg-green-50 text-green-700' : ($userRequest->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $userRequest->statusLabel() }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->created_at?->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                @if ($userRequest->status === 'pending')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'accept']) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="">
                                            <button type="submit" class="rounded-lg bg-[#FF1493] px-3 py-1.5 text-xs font-semibold text-white">Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'reject']) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="">
                                            <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500">{{ $userRequest->reviewer?->name ?? 'Admin' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">No requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
