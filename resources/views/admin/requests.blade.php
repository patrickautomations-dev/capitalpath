<x-layouts.admin title="User Requests">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-900">User requests</h2>
                    <p class="mt-1 text-xs text-slate-500">@if ($filteredUser) Showing requests for <span class="font-bold text-[#2196F3]">{{ $filteredUser->name }}</span> only. @else Accept or reject every deposit, withdrawal, investment, KYC, ticket, contact, and copy trader request. @endif</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600">Back to dashboard</a>
            </div>

            <form method="GET" action="{{ route('admin.requests') }}" class="mt-5 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
                @if ($filteredUser)
                    <input type="hidden" name="user_id" value="{{ $filteredUser->id }}">
                @endif
                <select name="type" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <option value="">All request types</option>
                    @foreach (['deposit', 'withdrawal', 'investment', 'kyc', 'ticket', 'copy_trader', 'contact', 'newsletter', 'credit', 'profit', 'deduct', 'loss', 'commission', 'interest', 'admin_activity'] as $option)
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
                                <x-copy-trade-target :request="$userRequest" />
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
