@props(['title'])

<x-layouts.app :title="$title">
    @php
        $pendingByType = \App\Models\UserRequest::query()
            ->selectRaw('type, count(*) as aggregate')
            ->where('status', \App\Models\UserRequest::STATUS_PENDING)
            ->groupBy('type')
            ->pluck('aggregate', 'type');

        $pendingDeposits = (int) ($pendingByType[\App\Models\UserRequest::TYPE_DEPOSIT] ?? 0);
        $pendingWithdrawals = (int) ($pendingByType[\App\Models\UserRequest::TYPE_WITHDRAWAL] ?? 0);
        $pendingTickets = (int) ($pendingByType[\App\Models\UserRequest::TYPE_TICKET] ?? 0);
        $pendingCopyRequests = (int) ($pendingByType[\App\Models\UserRequest::TYPE_COPY_TRADER] ?? 0);

        $navigation = [
            ['heading' => 'Overview', 'links' => [
                ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z', 'active' => 'admin.dashboard'],
            ]],
            ['heading' => 'People', 'links' => [
                ['route' => 'admin.users', 'label' => 'Users', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87', 'active' => 'admin.users*'],
                ['route' => 'admin.copy-traders', 'label' => 'Copy Traders', 'icon' => 'M4 19h16M4 15l4-4 3 3 5-6 4 4', 'active' => 'admin.copy-traders*', 'badge' => $pendingCopyRequests],
                ['route' => 'admin.tickets', 'label' => 'Support Tickets', 'icon' => 'M4 5h16v11H8l-4 4z', 'active' => 'admin.tickets', 'badge' => $pendingTickets],
            ]],
            ['heading' => 'Money', 'links' => [
                ['route' => 'admin.reports.investments', 'label' => 'Investment Report', 'icon' => 'M3 7h18v13H3zM3 11h18', 'active' => 'admin.reports.investments'],
                ['route' => 'admin.reports.withdrawals', 'label' => 'Withdrawal Report', 'icon' => 'M12 3v18M5 10l7-7 7 7', 'active' => 'admin.reports.withdrawals'],
                ['route' => 'admin.requests', 'label' => 'Requests', 'icon' => 'M9 5h6M9 12h6M9 19h6M5 5h.01M5 12h.01M5 19h.01', 'active' => 'admin.requests', 'inactiveQuery' => ['type' => 'deposit']],
                ['route' => 'admin.requests', 'query' => ['type' => 'deposit', 'status' => 'pending'], 'label' => 'Deposit Requests', 'icon' => 'M12 3v18M5 10l7-7 7 7', 'active' => 'admin.requests', 'activeQuery' => ['type' => 'deposit'], 'badge' => $pendingDeposits],
                ['route' => 'admin.withdraw.pending', 'label' => 'Pending Withdrawals', 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z', 'active' => 'admin.withdraw.pending', 'badge' => $pendingWithdrawals],
                ['route' => 'admin.wallets', 'label' => 'Wallet Addresses', 'icon' => 'M12 3v18M5 10l7-7 7 7', 'active' => 'admin.wallets'],
            ]],
            ['heading' => 'Content', 'links' => [
                ['route' => 'admin.plans', 'label' => 'Investment Plans', 'icon' => 'M4 7h16M4 12h16M4 17h10', 'active' => 'admin.plans'],
                ['route' => 'admin.pages', 'label' => 'Pages', 'icon' => 'M6 3h9l5 5v13H6z', 'active' => 'admin.pages'],
                ['route' => 'admin.languages', 'label' => 'Languages', 'icon' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18', 'active' => 'admin.languages'],
            ]],
            ['heading' => 'Account', 'links' => [
                ['route' => 'admin.profile', 'label' => 'Profile', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0', 'active' => 'admin.profile'],
            ]],
        ];

        $activeAccounts = \App\Models\User::query()->where('is_admin', false)->where('is_suspended', false)->count();
        $deactivatedAccounts = \App\Models\User::query()->where('is_admin', false)->where('is_suspended', true)->count();
        $deletedAccounts = \App\Models\UserRequest::query()
            ->where('type', \App\Models\UserRequest::TYPE_ADMIN_ACTIVITY)
            ->where('title', 'like', 'Deleted account for%')
            ->count();
    @endphp

    <style>
        @keyframes sidebar-bell-ring {
            0%, 60%, 100% { transform: rotate(0); }
            10% { transform: rotate(14deg); }
            20% { transform: rotate(-12deg); }
            30% { transform: rotate(10deg); }
            40% { transform: rotate(-8deg); }
            50% { transform: rotate(6deg); }
        }
        .sidebar-bell-ring { animation: sidebar-bell-ring 2s ease-in-out infinite; transform-origin: top center; }
    </style>

    <div class="min-h-screen bg-[#f4f6fb] text-slate-800">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-slate-200 bg-white lg:flex">
            <div class="flex h-20 shrink-0 items-center border-b border-slate-200 px-6">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('images/capitalpath-logo.svg') }}" alt="CapitalPath" class="h-10 w-auto">
                </a>
            </div>
            <div class="mx-4 mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account overview</p>
                <div class="mt-3 space-y-2 text-xs">
                    <div class="flex items-center justify-between font-semibold text-slate-600">
                        <span>Active accounts</span>
                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">{{ number_format($activeAccounts) }}</span>
                    </div>
                    <a href="{{ route('admin.users', ['status' => 'suspended']) }}" class="flex items-center justify-between font-semibold text-slate-600 transition hover:text-[#FF1493]">
                        <span>Deactivated</span>
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-700">{{ number_format($deactivatedAccounts) }}</span>
                    </a>
                    <a href="{{ route('admin.requests', ['type' => 'admin_activity']) }}" class="flex items-center justify-between font-semibold text-slate-600 transition hover:text-[#FF1493]">
                        <span>Deleted accounts</span>
                        <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">{{ number_format($deletedAccounts) }}</span>
                    </a>
                </div>
            </div>
            <nav class="flex-1 space-y-5 overflow-y-auto p-4 text-sm">
                @foreach ($navigation as $group)
                    <div>
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">{{ $group['heading'] }}</p>
                        <div class="space-y-1">
                            @foreach ($group['links'] as $link)
                                @php
                                    $isActive = request()->routeIs($link['active']);

                                    foreach ($link['activeQuery'] ?? [] as $queryKey => $queryValue) {
                                        $isActive = $isActive && request()->query($queryKey) === $queryValue;
                                    }

                                    foreach ($link['inactiveQuery'] ?? [] as $queryKey => $queryValue) {
                                        $isActive = $isActive && request()->query($queryKey) !== $queryValue;
                                    }
                                @endphp
                                <a href="{{ route($link['route'], $link['query'] ?? []) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ $isActive ? 'bg-[#FF1493] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $link['icon'] }}"></path></svg>
                                    <span class="flex-1">{{ $link['label'] }}</span>
                                    @if (($link['badge'] ?? 0) > 0)
                                        <span class="flex items-center gap-1">
                                            <svg class="h-3.5 w-3.5 shrink-0 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                                            <span class="rounded-full bg-[#003049] px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $link['badge'] }}</span>
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
        </aside>

        <div class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden" data-admin-menu-backdrop></div>

        <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-300 lg:hidden" data-admin-menu>
            <div class="flex h-20 shrink-0 items-center justify-between border-b border-slate-200 px-5">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('images/capitalpath-logo.svg') }}" alt="CapitalPath" class="h-9 w-auto">
                </a>
                <button type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600" data-admin-menu-close aria-label="Close menu">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"></path></svg>
                </button>
            </div>
            <div class="mx-4 mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account overview</p>
                <div class="mt-3 space-y-2 text-xs">
                    <div class="flex items-center justify-between font-semibold text-slate-600">
                        <span>Active accounts</span>
                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">{{ number_format($activeAccounts) }}</span>
                    </div>
                    <a href="{{ route('admin.users', ['status' => 'suspended']) }}" class="flex items-center justify-between font-semibold text-slate-600 transition hover:text-[#FF1493]">
                        <span>Deactivated</span>
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-700">{{ number_format($deactivatedAccounts) }}</span>
                    </a>
                    <a href="{{ route('admin.requests', ['type' => 'admin_activity']) }}" class="flex items-center justify-between font-semibold text-slate-600 transition hover:text-[#FF1493]">
                        <span>Deleted accounts</span>
                        <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">{{ number_format($deletedAccounts) }}</span>
                    </a>
                </div>
            </div>
            <nav class="flex-1 space-y-5 overflow-y-auto p-4 text-sm">
                @foreach ($navigation as $group)
                    <div>
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">{{ $group['heading'] }}</p>
                        <div class="space-y-1">
                            @foreach ($group['links'] as $link)
                                @php
                                    $isActive = request()->routeIs($link['active']);

                                    foreach ($link['activeQuery'] ?? [] as $queryKey => $queryValue) {
                                        $isActive = $isActive && request()->query($queryKey) === $queryValue;
                                    }

                                    foreach ($link['inactiveQuery'] ?? [] as $queryKey => $queryValue) {
                                        $isActive = $isActive && request()->query($queryKey) !== $queryValue;
                                    }
                                @endphp
                                <a href="{{ route($link['route'], $link['query'] ?? []) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ $isActive ? 'bg-[#FF1493] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $link['icon'] }}"></path></svg>
                                    <span class="flex-1">{{ $link['label'] }}</span>
                                    @if (($link['badge'] ?? 0) > 0)
                                        <span class="flex items-center gap-1">
                                            <svg class="h-3.5 w-3.5 shrink-0 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                                            <span class="rounded-full bg-[#003049] px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $link['badge'] }}</span>
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-600 transition hover:bg-slate-100">Logout</button>
                </form>
            </nav>
        </aside>

        <div class="lg:pl-64">
            <header class="flex h-20 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-[#FF1493] hover:text-[#FF1493] lg:hidden" data-admin-menu-open aria-label="Open menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate text-lg font-semibold text-slate-900">{{ $title }}</h1>
                        <p class="text-xs text-slate-500">CapitalPath administration</p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-3 sm:gap-4">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-slate-900">{{ Auth::user()?->name }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FF1493] text-sm font-semibold text-white">{{ strtoupper(Str::substr(Auth::user()?->name ?? 'Admin', 0, 1)) }}</div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-red-300 hover:text-red-600">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-4 sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @push('scripts')
        <script>
            const adminMenu = document.querySelector('[data-admin-menu]');
            const adminBackdrop = document.querySelector('[data-admin-menu-backdrop]');

            const setAdminMenu = (open) => {
                if (!adminMenu) {
                    return;
                }

                adminMenu.classList.toggle('-translate-x-full', !open);
                adminMenu.classList.toggle('translate-x-0', open);
                adminBackdrop?.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open);
            };

            document.querySelectorAll('[data-admin-menu-open]').forEach((button) => {
                button.addEventListener('click', () => setAdminMenu(true));
            });

            document.querySelectorAll('[data-admin-menu-close]').forEach((button) => {
                button.addEventListener('click', () => setAdminMenu(false));
            });

            adminBackdrop?.addEventListener('click', () => setAdminMenu(false));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setAdminMenu(false);
                }
            });
        </script>
    @endpush
</x-layouts.app>
