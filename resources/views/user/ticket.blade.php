<x-layouts.user title="Support Tickets">
    <div class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Open a ticket</h2>
            <form method="POST" action="{{ route('ticket.submit') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="subject" class="mb-2 block text-sm font-medium text-slate-700">Subject</label>
                    <input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="How can we help?" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
                    @error('subject') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="message" class="mb-2 block text-sm font-medium text-slate-700">Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="Describe your issue" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white transition hover:bg-[#d90f7f]">Create Ticket</button>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">Your tickets</h2>
            <div class="mt-5 space-y-3">
                @foreach ([['Deposit not credited', 'OPEN', 'Nov 26, 2026'], ['Withdrawal confirmation', 'REPLIED', 'Nov 20, 2026'], ['Change account currency', 'CLOSED', 'Nov 11, 2026']] as $ticket)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 p-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $ticket[0] }}</p>
                            <p class="mt-1 text-xs text-slate-500">Updated {{ $ticket[2] }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $ticket[1] === 'CLOSED' ? 'bg-slate-100 text-slate-500' : 'bg-green-50 text-[#0CA24B]' }}">{{ $ticket[1] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.user>
