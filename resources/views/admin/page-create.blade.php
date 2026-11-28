<x-layouts.admin title="Create Page">
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <h2 class="text-lg font-semibold text-slate-900">Create page</h2>
        <form method="POST" action="#" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Title</label>
                <input id="title" name="title" type="text" placeholder="Page title" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="slug" class="mb-2 block text-sm font-medium text-slate-700">Slug</label>
                <input id="slug" name="slug" type="text" placeholder="page-slug" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="body" class="mb-2 block text-sm font-medium text-slate-700">Content</label>
                <textarea id="body" name="body" rows="8" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20"></textarea>
            </div>
            <button type="button" class="w-full rounded-lg bg-[#0CA24B] py-3 text-sm font-semibold text-white hover:bg-[#0b8a40]">Save Page</button>
        </form>
    </div>
</x-layouts.admin>
