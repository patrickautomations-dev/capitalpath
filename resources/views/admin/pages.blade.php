<x-layouts.admin title="Pages">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <h2 class="font-semibold text-slate-900">Pages</h2>
            <a href="{{ route('admin.page.create') }}" class="rounded-lg bg-[#FF1493] px-4 py-2 text-xs font-semibold text-white hover:bg-[#d90f7f]">Add page</a>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-6 py-3">Title</th><th class="px-6 py-3">Slug</th><th class="px-6 py-3">Updated</th><th class="px-6 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ([['About us', 'about', 'Nov 20, 2026', 'Published'], ['Contact us', 'contact', 'Nov 18, 2026', 'Published'], ['Terms of service', 'terms', 'Nov 12, 2026', 'Published'], ['Privacy policy', 'privacy-policy', 'Nov 10, 2026', 'Draft']] as $page)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-800">{{ $page[0] }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $page[1] }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $page[2] }}</td>
                        <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $page[3] === 'Published' ? 'bg-green-50 text-[#0CA24B]' : 'bg-slate-100 text-slate-500' }}">{{ $page[3] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layouts.admin>
