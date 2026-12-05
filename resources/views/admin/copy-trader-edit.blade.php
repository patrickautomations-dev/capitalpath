<x-layouts.admin :title="'Edit trader: '.$trader->name">
    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6">
        <a href="{{ route('admin.copy-traders') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-[#FF1493] hover:text-[#FF1493]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
            Back to copy traders
        </a>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Edit copy trader</h2>
                <p class="mt-1 text-xs text-slate-500">Update the strategy details shown on the user copy trading page.</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $trader->is_active ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $trader->is_active ? 'Active' : 'Paused' }}</span>
        </div>

        <form method="POST" action="{{ route('admin.copy-traders.update', $trader) }}" enctype="multipart/form-data" class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Trader name</label>
                <input id="name" name="name" value="{{ old('name', $trader->name) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="handle" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Handle</label>
                <input id="handle" name="handle" value="{{ old('handle', $trader->handle) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Replace image</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-bold file:text-slate-600">
                @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="return_rate" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Monthly return</label>
                <input id="return_rate" name="return_rate" value="{{ old('return_rate', $trader->return_rate) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="accuracy" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Win rate / accuracy</label>
                <input id="accuracy" name="accuracy" value="{{ old('accuracy', $trader->accuracy) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="trading_style" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Trading style</label>
                <input id="trading_style" name="trading_style" value="{{ old('trading_style', $trader->trading_style) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="markets" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Markets traded</label>
                <input id="markets" name="markets" value="{{ old('markets', $trader->markets) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="followers" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Followers</label>
                <input id="followers" name="followers" type="number" min="0" value="{{ old('followers', $trader->followers) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="copiers" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Copiers</label>
                <input id="copiers" name="copiers" type="number" min="0" value="{{ old('copiers', $trader->copiers) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Sort order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $trader->sort_order) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
            </div>

            <label class="flex items-center gap-2 self-end text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $trader->is_active)) class="accent-[#FF1493]">
                Active on copy trading page
            </label>

            <div class="flex items-end gap-2 md:col-span-2 xl:col-span-3">
                <button type="submit" class="rounded-lg bg-[#FF1493] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Save changes</button>
                <a href="{{ route('admin.copy-traders') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </section>
</x-layouts.admin>
