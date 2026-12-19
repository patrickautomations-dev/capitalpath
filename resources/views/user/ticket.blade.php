<x-layouts.user title="Support Tickets">
    <div class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Open a ticket</h2>
            <form method="POST" action="{{ route('ticket.submit') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="subject" class="mb-2 block text-sm font-medium text-slate-700">Subject</label>
                    <input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="How can we help?" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                    @error('subject') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="message" class="mb-2 block text-sm font-medium text-slate-700">Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="Describe your issue" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white transition hover:bg-[#d90f7f]">Create Ticket</button>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Your tickets</h2>
            <div class="mt-5 space-y-3">
                @forelse (($tickets ?? collect()) as $ticket)
                    @php
                        $statusLabel = $ticket->ticketStatusLabel();
                        $statusClass = match ($statusLabel) {
                            'Open' => 'bg-yellow-400 text-slate-900',
                            'Replied' => 'bg-green-600 text-white',
                            'Closed' => 'bg-slate-100 text-slate-600',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <details class="overflow-hidden rounded-xl border border-slate-200" @if ($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $ticket->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">Updated {{ $ticket->updated_at?->format('M d, Y') }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                        </summary>
                        <div class="space-y-3 border-t border-slate-200 bg-slate-50 p-4">
                            @forelse ($ticket->ticketMessages() as $message)
                                @php($isAdminReply = $message['from'] === 'admin')
                                <div class="rounded-lg border p-3 {{ $isAdminReply ? 'border-[#0CA24B]/30 bg-white' : 'border-slate-200 bg-white' }}">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-[10px] font-bold uppercase tracking-wider {{ $isAdminReply ? 'text-[#0CA24B]' : 'text-slate-500' }}">{{ $isAdminReply ? 'Admin reply' : 'Your message' }}</p>
                                        <p class="text-[10px] text-slate-400">{{ \Illuminate\Support\Carbon::parse($message['at'])->format('M d, Y h:i A') }}</p>
                                    </div>
                                    <p class="mt-1 whitespace-pre-wrap text-xs text-slate-800">{{ $message['message'] }}</p>
                                </div>
                            @empty
                                <div class="rounded-lg border border-slate-200 bg-white p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Your message</p>
                                    <p class="mt-1 whitespace-pre-wrap text-xs text-slate-800">{{ $ticket->details }}</p>
                                </div>
                                @if ($ticket->admin_note)
                                    <div class="rounded-lg border border-[#0CA24B]/30 bg-white p-3">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#0CA24B]">Admin reply</p>
                                        <p class="mt-1 whitespace-pre-wrap text-xs text-slate-800">{{ $ticket->admin_note }}</p>
                                    </div>
                                @endif
                            @endforelse
                        </div>
                    </details>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">No tickets yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.user>
