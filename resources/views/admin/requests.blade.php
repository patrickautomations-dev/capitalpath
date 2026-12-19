<x-layouts.admin title="User Requests">
    @php
        $hasKycActions = static fn ($request): bool => $request->type === \App\Models\UserRequest::TYPE_KYC
            && in_array($request->status, [\App\Models\UserRequest::STATUS_PENDING, \App\Models\UserRequest::STATUS_REJECTED], true);
        $proofAlt = static fn ($request): string => $request->type === \App\Models\UserRequest::TYPE_WITHDRAWAL
            ? 'Fee deposit proof'
            : 'Deposit proof';
        $proofLabel = static fn ($request): string => $request->type === \App\Models\UserRequest::TYPE_WITHDRAWAL
            ? 'View fee deposit proof'
            : 'View proof';
    @endphp

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 items-start gap-3">
                    @if ($filteredUser)
                        <a href="{{ route('admin.users.show', $filteredUser) }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-none border border-[#2196F3] text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white" aria-label="Back to user details">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                        </a>
                    @endif
                    <div class="min-w-0">
                        <h2 class="font-semibold text-slate-900">User requests</h2>
                        <p class="mt-1 text-xs text-slate-500">@if ($filteredUser) Showing requests for <span class="font-bold text-[#2196F3]">{{ $filteredUser->name }}</span> only. @else Accept or reject every deposit, withdrawal, investment, KYC, ticket, contact, and copy trader request. @endif</p>
                    </div>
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

        <div class="grid gap-3 p-4 md:hidden sm:grid-cols-2">
            @forelse ($requests as $userRequest)
                <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $userRequest->typeLabel() }}</p>
                            <p class="mt-1 truncate text-sm font-bold text-slate-900">{{ $userRequest->user?->name ?? 'Guest' }}</p>
                        </div>
                        <span class="shrink-0 rounded px-2.5 py-1 text-[10px] font-semibold {{ $userRequest->status === 'accepted' ? 'bg-green-600 text-white' : ($userRequest->status === 'rejected' ? 'bg-red-600 text-white' : 'bg-yellow-400 text-slate-900') }}">{{ $userRequest->type === \App\Models\UserRequest::TYPE_TICKET ? $userRequest->ticketStatusLabel() : ($userRequest->status === 'pending' ? 'Awaiting Payment' : $userRequest->statusLabel()) }}</span>
                    </div>

                    <div class="mt-3 space-y-1.5 text-xs text-slate-600">
                        <p class="font-medium text-slate-800">{{ $userRequest->title }}</p>
                        <x-copy-trade-target :request="$userRequest" />
                        <p><span class="font-semibold text-slate-500">Amount:</span> {{ $userRequest->amount === null ? '—' : '$'.number_format((float) $userRequest->amount, 2) }}</p>
                        <p><span class="font-semibold text-slate-500">Method:</span> {{ $userRequest->method ?? '—' }}</p>
                        <p><span class="font-semibold text-slate-500">Date:</span> {{ $userRequest->created_at?->format('M d, Y') }}</p>
                        @if ($userRequest->details)
                            <p class="line-clamp-2 text-slate-500" title="{{ $userRequest->details }}">{{ $userRequest->details }}</p>
                        @endif
                        @if ($userRequest->admin_note)
                            <p class="line-clamp-2 text-slate-500">Admin note: {{ $userRequest->admin_note }}</p>
                        @endif
                        @if ($userRequest->type === \App\Models\UserRequest::TYPE_TICKET)
                            <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">User message</p>
                                <p class="mt-1 whitespace-pre-wrap text-xs text-slate-800">{{ $userRequest->details }}</p>
                                @if ($userRequest->ticketReply())
                                    <p class="mt-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">Admin reply</p>
                                    <p class="mt-1 whitespace-pre-wrap text-xs text-slate-800">{{ $userRequest->ticketReply() }}</p>
                                @endif
                            </div>
                        @endif
                        @if ($userRequest->type === \App\Models\UserRequest::TYPE_KYC)
                            <x-kyc-request-details :user-request="$userRequest" />
                        @endif
                    </div>

                    @if ($userRequest->proof_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($userRequest->proof_path) }}" target="_blank" rel="noopener" class="mt-3 inline-flex rounded bg-[#5bc0de] px-3 py-2 text-xs font-semibold text-white hover:bg-[#31b0d5]">Proof</a>
                    @endif

                    <div class="mt-4 space-y-3">
                        @if ($userRequest->type === \App\Models\UserRequest::TYPE_TICKET && $userRequest->status !== \App\Models\UserRequest::STATUS_REJECTED)
                            <form method="POST" action="{{ route('admin.tickets.reply', $userRequest) }}" class="space-y-2">
                                @csrf
                                <label class="block">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Reply to ticket</span>
                                    <textarea name="reply" rows="2" placeholder="Type your reply..." class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800">{{ old('reply') }}</textarea>
                                </label>
                                @error('reply') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                                <button type="submit" class="w-full rounded bg-[#337ab7] px-3 py-2 text-xs font-semibold text-white hover:bg-[#286090]">Send reply</button>
                            </form>
                        @endif
                        @if ($hasKycActions($userRequest))
                            <div class="space-y-2">
                                @if ($userRequest->status === \App\Models\UserRequest::STATUS_REJECTED)
                                    <p class="text-xs text-slate-500">Reviewed by {{ $userRequest->reviewer?->name ?? 'Admin' }}</p>
                                @endif
                                <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'accept']) }}">
                                    @csrf
                                    <textarea name="admin_note" rows="2" placeholder="Review note (optional)" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs"></textarea>
                                    <div class="mt-2 grid grid-cols-2 gap-3">
                                        <button type="submit" class="w-full rounded-lg {{ $userRequest->status === \App\Models\UserRequest::STATUS_REJECTED ? 'bg-[#FF1493]' : 'bg-emerald-600' }} px-3 py-2 text-xs font-semibold text-white">
                                            {{ $userRequest->status === \App\Models\UserRequest::STATUS_REJECTED ? 'Approve' : 'Accept' }}
                                        </button>
                                        <button type="submit" formaction="{{ route('admin.requests.update', [$userRequest, 'reject']) }}" class="w-full rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">Reject</button>
                                    </div>
                                </form>
                            </div>
                        @elseif ($userRequest->status === 'pending')
                            <div class="flex flex-wrap gap-2">
                                @if ($userRequest->amount !== null)
                                    <details class="w-full">
                                        <summary class="cursor-pointer list-none rounded bg-[#f0ad4e] px-3 py-2 text-center text-xs font-semibold text-white hover:bg-[#ec971f]">Edit Amount</summary>
                                        <form method="POST" action="{{ route('admin.requests.amount', $userRequest) }}" class="mt-2 flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="amount" step="0.01" min="0.01" value="{{ (float) $userRequest->amount }}" class="w-24 rounded border border-slate-300 px-2 py-1.5 text-xs text-slate-800">
                                            <button type="submit" class="rounded bg-slate-700 px-3 py-1.5 text-xs font-semibold text-white">Save</button>
                                        </form>
                                    </details>
                                @endif
                                <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'accept']) }}">
                                    @csrf
                                    <input type="hidden" name="admin_note" value="">
                                    <button type="submit" class="rounded bg-[#337ab7] px-3 py-2 text-xs font-semibold text-white hover:bg-[#286090]">Accept</button>
                                </form>
                                <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'reject']) }}">
                                    @csrf
                                    <input type="hidden" name="admin_note" value="">
                                    <button type="submit" class="rounded bg-[#d9534f] px-3 py-2 text-xs font-semibold text-white hover:bg-[#c9302c]">Reject</button>
                                </form>
                                <form method="POST" action="{{ route('admin.requests.destroy', $userRequest) }}" onsubmit="return confirm('Delete this request?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-[#d9534f] px-3 py-2 text-xs font-semibold text-white hover:bg-[#c9302c]">Delete</button>
                                </form>
                            </div>
                        @else
                            <p class="text-xs text-slate-500">Reviewed by {{ $userRequest->reviewer?->name ?? 'Admin' }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-slate-200 px-4 py-10 text-center text-sm text-slate-500 sm:col-span-2">No requests found.</div>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto md:block">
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
                                @if ($userRequest->type === \App\Models\UserRequest::TYPE_TICKET)
                                    <div class="mt-2 max-w-xs rounded-lg border border-slate-200 bg-slate-50 p-2">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">User message</p>
                                        <p class="mt-1 whitespace-pre-wrap text-xs text-slate-800">{{ $userRequest->details }}</p>
                                        @if ($userRequest->ticketReply())
                                            <p class="mt-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Admin reply</p>
                                            <p class="mt-1 whitespace-pre-wrap text-xs text-slate-800">{{ $userRequest->ticketReply() }}</p>
                                        @endif
                                    </div>
                                @endif
                                @if ($userRequest->type === \App\Models\UserRequest::TYPE_KYC)
                                    <x-kyc-request-details :user-request="$userRequest" />
                                @endif
                                @if ($userRequest->proof_path)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($userRequest->proof_path) }}" target="_blank" rel="noopener" class="mt-2 inline-flex rounded bg-[#5bc0de] px-3 py-2 text-xs font-semibold text-white hover:bg-[#31b0d5]">Proof</a>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-900">{{ $userRequest->amount === null ? '—' : '$'.number_format((float) $userRequest->amount, 2) }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->method ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded px-2.5 py-1 text-xs font-semibold {{ $userRequest->status === 'accepted' ? 'bg-green-600 text-white' : ($userRequest->status === 'rejected' ? 'bg-red-600 text-white' : 'bg-yellow-400 text-slate-900') }}">{{ $userRequest->type === \App\Models\UserRequest::TYPE_TICKET ? $userRequest->ticketStatusLabel() : ($userRequest->status === 'pending' ? 'Awaiting Payment' : $userRequest->statusLabel()) }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $userRequest->created_at?->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                @if ($userRequest->type === \App\Models\UserRequest::TYPE_TICKET && $userRequest->status !== \App\Models\UserRequest::STATUS_REJECTED)
                                    <form method="POST" action="{{ route('admin.tickets.reply', $userRequest) }}" class="mb-3 w-72 space-y-2">
                                        @csrf
                                        <label class="block">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Reply to ticket</span>
                                            <textarea name="reply" rows="2" placeholder="Type your reply..." class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800">{{ old('reply') }}</textarea>
                                        </label>
                                        @error('reply') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                                        <button type="submit" class="rounded bg-[#337ab7] px-3 py-2 text-xs font-semibold text-white hover:bg-[#286090]">Send reply</button>
                                    </form>
                                @endif
                                @if ($hasKycActions($userRequest))
                                    <div class="space-y-2">
                                        @if ($userRequest->status === \App\Models\UserRequest::STATUS_REJECTED)
                                            <span class="block text-xs text-slate-500">Reviewed by {{ $userRequest->reviewer?->name ?? 'Admin' }}</span>
                                        @endif
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'accept']) }}">
                                            @csrf
                                            <textarea name="admin_note" rows="2" placeholder="Review note (optional)" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs"></textarea>
                                            <div class="mt-2 grid grid-cols-1 gap-2">
                                                <button type="submit" class="w-full rounded-lg {{ $userRequest->status === \App\Models\UserRequest::STATUS_REJECTED ? 'bg-[#FF1493]' : 'bg-emerald-600' }} px-3 py-1.5 text-xs font-semibold text-white">
                                                    {{ $userRequest->status === \App\Models\UserRequest::STATUS_REJECTED ? 'Approve' : 'Accept' }}
                                                </button>
                                                <button type="submit" formaction="{{ route('admin.requests.update', [$userRequest, 'reject']) }}" class="w-full rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">Reject</button>
                                            </div>
                                        </form>
                                    </div>
                                @elseif ($userRequest->status === 'pending')
                                    <div class="flex flex-wrap gap-2">
                                        @if ($userRequest->amount !== null)
                                            <details class="inline-block">
                                                <summary class="cursor-pointer list-none rounded bg-[#f0ad4e] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#ec971f]">Edit Amount</summary>
                                                <form method="POST" action="{{ route('admin.requests.amount', $userRequest) }}" class="mt-2 flex items-center gap-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="number" name="amount" step="0.01" min="0.01" value="{{ (float) $userRequest->amount }}" class="w-28 rounded border border-slate-300 px-2 py-1.5 text-xs text-slate-800">
                                                    <button type="submit" class="rounded bg-slate-700 px-3 py-1.5 text-xs font-semibold text-white">Save</button>
                                                </form>
                                            </details>
                                        @endif
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'accept']) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="">
                                            <button type="submit" class="rounded bg-[#337ab7] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#286090]">Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.requests.update', [$userRequest, 'reject']) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="">
                                            <button type="submit" class="rounded bg-[#d9534f] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#c9302c]">Reject</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.requests.destroy', $userRequest) }}" onsubmit="return confirm('Delete this request?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-[#d9534f] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#c9302c]">Delete</button>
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
