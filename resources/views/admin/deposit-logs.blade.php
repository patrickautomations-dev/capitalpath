<x-layouts.admin title="Deposit Log">
    <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="px-6 py-5">
            <h2 class="text-2xl font-medium text-slate-800">Deposit Log</h2>
        </div>

        <div class="overflow-x-auto border-t border-slate-200">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-[#e9ecef] text-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Sl</th>
                        <th class="px-4 py-3 font-semibold">user Name</th>
                        <th class="px-4 py-3 font-semibold">Plan Name</th>
                        <th class="px-4 py-3 font-semibold">Amount</th>
                        <th class="px-4 py-3 font-semibold">Next Payment Date</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($requests as $index => $userRequest)
                        @php
                            $statusText = match ($userRequest->status) {
                                \App\Models\UserRequest::STATUS_PENDING => 'Awaiting Payment',
                                \App\Models\UserRequest::STATUS_ACCEPTED => 'Approved',
                                \App\Models\UserRequest::STATUS_REJECTED => 'Rejected',
                                default => $userRequest->statusLabel(),
                            };
                            $statusClass = match ($userRequest->status) {
                                \App\Models\UserRequest::STATUS_ACCEPTED => 'bg-green-600 text-white',
                                \App\Models\UserRequest::STATUS_REJECTED => 'bg-red-600 text-white',
                                default => 'bg-yellow-400 text-slate-900',
                            };
                            $nextPaymentDate = data_get($userRequest->meta, 'next_payment_date');
                        @endphp
                        <tr class="align-top text-slate-700">
                            <td class="px-4 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="px-4 py-4 font-medium text-slate-800">{{ $userRequest->user?->name ?? 'Guest' }}</td>
                            <td class="px-4 py-4">
                                <div class="max-w-xs">{{ $userRequest->title }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ '$'.number_format((float) $userRequest->amount, 0, '.', ',') }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $nextPaymentDate ?: '—' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">{{ $userRequest->created_at?->format('M d, Y') ?? '-' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex rounded px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($userRequest->status === \App\Models\UserRequest::STATUS_PENDING)
                                        <details class="inline-block">
                                            <summary class="cursor-pointer list-none rounded bg-[#f0ad4e] px-3 py-2 text-xs font-semibold text-white hover:bg-[#ec971f]">Edit Amount</summary>
                                            <form method="POST" action="{{ route('admin.requests.amount', $userRequest) }}" class="mt-2 flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="amount" step="0.01" min="0.01" value="{{ (float) $userRequest->amount }}" class="w-28 rounded border border-slate-300 px-2 py-1.5 text-xs text-slate-800">
                                                <button type="submit" class="rounded bg-slate-700 px-3 py-1.5 text-xs font-semibold text-white">Save</button>
                                            </form>
                                        </details>
                                    @endif

                                    @if ($userRequest->proof_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($userRequest->proof_path) }}" target="_blank" rel="noopener" class="rounded bg-[#5bc0de] px-3 py-2 text-xs font-semibold text-white hover:bg-[#31b0d5]">Proof</a>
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

                                    <form method="POST" action="{{ route('admin.requests.destroy', $userRequest) }}" onsubmit="return confirm('Delete this deposit request?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded bg-[#d9534f] px-3 py-2 text-xs font-semibold text-white hover:bg-[#c9302c]">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">No deposit logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
