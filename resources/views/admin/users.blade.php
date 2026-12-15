@php
    $pageTitle = match ($status) {
        'active' => 'Active Users',
        'suspended' => 'Deactivated Users',
        default => 'All Users',
    };
@endphp

<x-layouts.admin title="{{ $pageTitle }}">
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mx-auto max-w-[1280px]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold tracking-tight text-[#121416]">{{ $pageTitle }}</h1>
            <a href="mailto:{{ $users->getCollection()->pluck('email')->implode(',') }}" class="rounded-md bg-[#F57C3C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#e46d2f]">Send Email TO All Users</a>
        </div>

        <section class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <form method="GET" action="{{ route('admin.users') }}" class="flex w-full max-w-sm items-center gap-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search emails username" class="w-full rounded-md border border-slate-200 px-3 py-2 text-xs focus:border-[#F57C3C] focus:outline-none">
                    <button type="submit" class="rounded-md bg-[#F57C3C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#e46d2f]">Search</button>
                </form>

                <div class="flex flex-wrap gap-2">
                    @foreach (['' => 'All users', 'active' => 'Active', 'suspended' => 'Deactivated'] as $value => $label)
                        <a href="{{ route('admin.users', $value === '' ? [] : ['status' => $value]) }}" class="rounded-md px-3 py-1.5 text-xs font-bold transition {{ $status === $value ? 'bg-[#101924] text-white' : 'border border-slate-200 text-slate-600 hover:border-[#F57C3C] hover:text-[#F57C3C]' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[960px] text-left text-xs">
                    <thead class="bg-[#EDF0FD] text-[11px] font-semibold uppercase tracking-wide text-[#121416]">
                        <tr>
                            <th class="px-5 py-3">Username</th>
                            <th class="px-5 py-3">Full Name</th>
                            <th class="px-5 py-3">Phone</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Country</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-[#121416]">{{ '@'.($user->username ?: Str::slug($user->name, '_')) }}</td>
                                <td class="px-5 py-3 text-slate-700">{{ $user->name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $user->phone ?: '—' }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $user->country ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $user->is_suspended ? 'bg-red-50 text-red-700' : 'bg-[#47C363]/15 text-[#2E8B45]' }}">{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.users.show', $user) }}" class="inline-flex items-center gap-1.5 rounded-md border border-[#F57C3C] px-3 py-1.5 text-[11px] font-bold text-[#F57C3C] transition hover:bg-[#F57C3C]/10">
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"></path><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path></svg>
                                        Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.admin>
