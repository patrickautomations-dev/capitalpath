<x-layouts.admin title="Admin Profile">
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <h2 class="text-lg font-semibold text-slate-900">Admin profile</h2>
        <form method="POST" action="#" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                <input id="name" name="name" type="text" value="{{ Auth::user()?->name }}" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ Auth::user()?->email }}" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-700">New password</label>
                <input id="password" name="password" type="password" placeholder="Leave blank to keep current password" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-[#0CA24B] focus:outline-none focus:ring-2 focus:ring-[#0CA24B]/20">
            </div>
            <button type="button" class="w-full rounded-lg bg-[#FF1493] py-3 text-sm font-semibold text-white hover:bg-[#d90f7f]">Save Changes</button>
        </form>
    </div>
</x-layouts.admin>
