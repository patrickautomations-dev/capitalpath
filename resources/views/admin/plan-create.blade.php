<x-layouts.admin title="Create Plan">
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <h2 class="text-lg font-semibold text-slate-900">Create investment plan</h2>
        <form method="POST" action="#" class="mt-8 grid gap-5 sm:grid-cols-2">
            @csrf
            <div class="sm:col-span-2">
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Plan name</label>
                <input id="name" name="name" type="text" placeholder="e.g. Premium" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="return" class="mb-2 block text-sm font-medium text-slate-700">Return percentage</label>
                <input id="return" name="return" type="number" step="0.1" placeholder="5.0" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="duration" class="mb-2 block text-sm font-medium text-slate-700">Duration (days)</label>
                <input id="duration" name="duration" type="number" placeholder="30" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="minimum" class="mb-2 block text-sm font-medium text-slate-700">Minimum investment</label>
                <input id="minimum" name="minimum" type="number" placeholder="100" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="maximum" class="mb-2 block text-sm font-medium text-slate-700">Maximum investment</label>
                <input id="maximum" name="maximum" type="number" placeholder="10000" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div class="sm:col-span-2">
                <button type="button" class="w-full rounded-lg bg-[#0CA24B] py-3 text-sm font-semibold text-white hover:bg-[#0b8a40]">Save Plan</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
