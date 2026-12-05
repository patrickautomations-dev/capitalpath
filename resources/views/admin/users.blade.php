<x-layouts.admin title="Manage Users">
    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">User accounts</h2>
                    <p class="mt-1 text-xs text-slate-500">Open an account to manage funds, profile details, withdrawals, or sign in as the user.</p>
                </div>
                <form method="GET" action="{{ route('admin.users') }}" class="flex w-full max-w-sm items-center gap-2 sm:w-auto">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, phone" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#FF1493] focus:outline-none">
                    <button type="submit" class="rounded-lg bg-[#FF1493] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#d90f7f]">Search</button>
                </form>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (['' => 'All users', 'active' => 'Active', 'suspended' => 'Deactivated'] as $value => $label)
                    <a href="{{ route('admin.users', $value === '' ? [] : ['status' => $value]) }}" class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $status === $value ? 'bg-[#003049] text-white' : 'border border-slate-200 text-slate-600 hover:border-[#FF1493] hover:text-[#FF1493]' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1120px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Contact</th>
                        <th class="px-6 py-3">Balance</th>
                        <th class="px-6 py-3">Profit</th>
                        <th class="px-6 py-3">Invested</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.users.show', $user) }}" class="font-semibold text-slate-800 hover:text-[#FF1493]">{{ $user->name }}</a>
                                <p class="text-xs text-slate-400">{{ '@'.($user->username ?: Str::slug($user->name, '_')) }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <p>{{ $user->email }}</p>
                                <p class="text-xs text-slate-400">{{ $user->phone ?: 'No phone' }} &middot; {{ $user->country ?: 'No country' }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $user->main_balance, 2) }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $user->profit_balance, 2) }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">${{ number_format((float) $user->total_investment, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $user->is_suspended ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.users.show', $user) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:border-[#FF1493] hover:text-[#FF1493]">Manage</a>
                                    <form method="POST" action="{{ route('admin.users.impersonate', $user) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-[#FF1493] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-[#d90f7f]" @disabled($user->is_suspended)>Login as</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-bold text-amber-700 transition hover:bg-amber-50">{{ $user->is_suspended ? 'Reactivate' : 'Suspend' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-bold text-red-700 transition hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-slate-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </section>
</x-layouts.admin>
