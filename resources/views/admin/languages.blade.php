<x-layouts.admin title="Languages">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="font-semibold text-slate-900">Languages</h2>
            <p class="mt-1 text-xs text-slate-500">Manage the languages available across the platform.</p>
        </div>
        <div class="grid gap-4 p-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([['English', 'en', 'Default'], ['Spanish', 'es', 'Active'], ['French', 'fr', 'Active'], ['German', 'de', 'Active'], ['Arabic', 'ar', 'Active'], ['Chinese', 'zh', 'Active'], ['Russian', 'ru', 'Draft'], ['Turkish', 'tr', 'Draft'], ['Japanese', 'ja', 'Draft']] as $language)
                <div class="flex items-center justify-between rounded-xl border border-slate-200 p-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $language[0] }}</p>
                        <p class="mt-1 text-xs uppercase text-slate-400">{{ $language[1] }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $language[2] === 'Draft' ? 'bg-slate-100 text-slate-500' : 'bg-green-50 text-[#0CA24B]' }}">{{ $language[2] }}</span>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.admin>
