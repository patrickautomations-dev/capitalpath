<x-layouts.user title="Notifications">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Notifications</h2>
                <p class="mt-1 text-xs text-slate-500">Your latest account updates</p>
            </div>
            <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-[#FF1493] hover:text-[#FF1493]">Mark all as read</button>
        </div>
        <div class="mt-6 divide-y divide-slate-100">
            @foreach ([['Deposit confirmed', 'Your deposit of $2,000.00 has been credited to your account.', 'Nov 26, 2026'], ['New plan available', 'The Elite plan is now open for new investments.', 'Nov 24, 2026'], ['Security notice', 'A new device signed in to your account.', 'Nov 21, 2026']] as $notification)
                <div class="flex gap-4 py-5">
                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#0CA24B]"></span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">{{ $notification[0] }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $notification[1] }}</p>
                        <p class="mt-2 text-xs text-slate-400">{{ $notification[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.user>
