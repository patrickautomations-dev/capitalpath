@props(['title'])

<x-layouts.app :title="$title">
    @php
        $navItems = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z'],
            ['route' => 'deposit', 'label' => 'Deposit', 'icon' => 'M12 4v16M4 12h16'],
            ['route' => 'investment.plan', 'label' => 'Investments', 'icon' => 'M3 7h18v13H3zM3 11h18'],
            ['route' => 'withdraw', 'label' => 'Withdrawals', 'icon' => 'M12 3v18M5 10l7-7 7 7'],
            ['route' => 'traders', 'label' => 'Copy Trader', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87'],
            ['route' => 'kyc', 'label' => 'KYC', 'icon' => 'M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6zM9 12l2 2 4-4'],
            ['route' => 'user.history', 'label' => 'History', 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
            ['route' => 'logs', 'label' => 'Transactions', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
            ['route' => 'ticket', 'label' => 'Support', 'icon' => 'M4 5h16v11H8l-4 4z'],
            ['route' => 'user.settings', 'label' => 'Settings', 'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1 1.55V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1.11-1.55 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.55-1H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.6 8.9a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9 4.6h.09A1.7 1.7 0 0 0 10 3.05V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1 1.55 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 9v.09a1.7 1.7 0 0 0 1.55 1H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.51 1z'],
        ];
        $mobileNavItems = [
            ['route' => 'deposit', 'label' => 'Add Funds', 'icon' => 'M12 4v16M4 12h16'],
            ['route' => 'investment.plan', 'label' => 'Plans', 'icon' => 'M3 7h18v13H3zM3 11h18'],
            ['route' => 'dashboard', 'label' => 'Home', 'icon' => 'M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z'],
            ['route' => 'withdraw', 'label' => 'Withdraw', 'icon' => 'M12 3v18M5 10l7-7 7 7'],
            ['route' => 'traders', 'label' => 'CopyTrader', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87'],
            ['route' => 'user.history', 'label' => 'History', 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
        ];

        if (Auth::user()?->is_admin) {
            $navItems[] = ['route' => 'admin.dashboard', 'label' => 'Admin Panel', 'icon' => 'M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z'];
        }

        $sidebarBalance = '$'.number_format((float) (Auth::user()?->main_balance ?? 0), 2);
    @endphp

    @if (session('impersonator_id'))
        <form method="POST" action="{{ route('impersonate.leave') }}" class="fixed bottom-5 right-5 z-[95]">
            @csrf
            <button type="submit" class="rounded-full border border-white/20 bg-[#003049] px-4 py-2 text-xs font-semibold text-white shadow-lg transition hover:bg-[#012a3f]">Return to admin</button>
        </form>
    @endif

    <div class="relative min-h-screen bg-[#2a3042] text-slate-100">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-[300px] flex-col border-r border-white/10 bg-[#003049] lg:flex">
            <div class="flex h-20 items-center justify-center border-b border-white/10 px-6">
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-12 w-auto">
                </a>
            </div>

            <div class="mx-5 mt-5 rounded-xl border border-white/10 bg-[#1d3557] p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FF1493] text-sm font-bold text-white">{{ strtoupper(Str::substr(Auth::user()?->name ?? 'User', 0, 1)) }}</div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-white">{{ Auth::user()?->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ Auth::user()?->email }}</p>
                    </div>
                </div>
                <div class="mt-4 border-t border-white/10 pt-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account balance</p>
                    <p class="mt-1 text-2xl font-bold text-white">{{ $sidebarBalance }}</p>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <a href="{{ route('deposit') }}" class="rounded-lg bg-[#FF1493] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#d90f7f]">Deposit</a>
                        <a href="{{ route('investment.plan') }}" class="rounded-lg bg-[#315cf0] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#2549c4]">Invest</a>
                    </div>
                </div>
            </div>

            <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-6 text-sm">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs($item['route']) ? 'bg-[#FF1493] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $item['icon'] }}"></path></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 17l5-5-5-5M20 12H9M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6"></path></svg>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black/60 lg:hidden"></div>

        <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[285px] -translate-x-full flex-col border-r border-white/10 bg-[#003049] transition-transform duration-300 lg:hidden">
            <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/capitalpath-logo-white.svg') }}" alt="CapitalPath" class="h-11 w-auto">
                </a>
                <button id="close-sidebar" type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/20 text-white" aria-label="Close menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"></path></svg>
                </button>
            </div>

            <div class="mx-5 mt-5 rounded-xl border border-white/10 bg-[#1d3557] p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FF1493] text-sm font-bold text-white">{{ strtoupper(Str::substr(Auth::user()?->name ?? 'User', 0, 1)) }}</div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-white">{{ Auth::user()?->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ Auth::user()?->email }}</p>
                    </div>
                </div>
                <div class="mt-4 border-t border-white/10 pt-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account balance</p>
                    <p class="mt-1 text-2xl font-bold text-white">{{ $sidebarBalance }}</p>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <a href="{{ route('deposit') }}" class="rounded-lg bg-[#FF1493] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#d90f7f]">Deposit</a>
                        <a href="{{ route('investment.plan') }}" class="rounded-lg bg-[#315cf0] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#2549c4]">Invest</a>
                    </div>
                </div>
            </div>

            <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-6 text-sm">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="mobile-nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs($item['route']) ? 'bg-[#FF1493] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $item['icon'] }}"></path></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 17l5-5-5-5M20 12H9M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6"></path></svg>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <header class="fixed inset-x-0 top-0 z-30 flex h-20 items-center justify-between border-b border-white/10 bg-[#003049] px-4 sm:px-6 lg:left-[300px] lg:px-10">
            <div class="flex items-center gap-3">
                <button id="open-sidebar" type="button" class="flex h-10 w-10 items-center justify-center rounded-lg border border-white/20 text-white transition hover:border-[#FF1493] lg:hidden" aria-label="Open menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
                </button>
                <div>
                    <p class="text-[10px] uppercase tracking-[0.22em] text-slate-400">Dashboard</p>
                    <h1 class="text-lg font-bold text-white sm:text-xl">{{ $title }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" class="relative flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-slate-300 transition hover:text-white" aria-label="Notifications">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path></svg>
                    <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-[#ff7e3d]"></span>
                </button>
                @if (Auth::user()?->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="flex h-10 items-center gap-2 rounded-full border border-[#FF1493] px-3 text-xs font-bold text-[#FF69B4] transition hover:bg-[#FF1493] hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"></path></svg>
                        <span class="hidden sm:inline">Admin</span>
                    </a>
                @endif
                <div class="relative" id="user-profile-menu">
                    <button id="user-profile-toggle" type="button" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FF1493] text-white transition hover:bg-[#d90f7f]" aria-label="Open profile menu" aria-haspopup="true" aria-expanded="false">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="8" r="4"></circle>
                        </svg>
                    </button>
                    <div id="user-profile-dropdown" class="absolute right-0 top-full z-50 mt-3 hidden w-52 overflow-hidden rounded-xl border border-white/10 bg-[#1d3557] shadow-2xl shadow-black/30">
                        <div class="border-b border-white/10 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-white">{{ Auth::user()?->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ Auth::user()?->email }}</p>
                        </div>
                        <div class="p-2">
                            <a href="{{ route('user.settings') }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Profile</a>
                            <a href="{{ route('kyc') }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">KYC</a>
                            <a href="{{ route('user.settings').'#password' }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Change Password</a>
                            <a href="{{ route('ticket') }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Support Tickets</a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-white/10 pt-1">
                                @csrf
                                <button type="submit" class="flex w-full items-center rounded-lg px-3 py-2.5 text-sm text-rose-300 transition hover:bg-white/10 hover:text-rose-200">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="px-3 pb-28 pt-24 sm:px-5 lg:ml-[300px] lg:px-10 lg:pb-10 lg:pt-28">
            {{ $slot }}
        </main>

        <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-6 border-t border-white/10 bg-[#003049] px-1 pb-[env(safe-area-inset-bottom)] lg:hidden">
            @foreach ($mobileNavItems as $item)
                <a href="{{ route($item['route']) }}" class="flex flex-col items-center gap-1 py-2.5 text-[10px] font-semibold transition {{ request()->routeIs($item['route']) ? 'text-[#4ade80]' : 'text-slate-400' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $item['icon'] }}"></path></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <script>
        const sidebar = document.getElementById('mobile-sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        document.getElementById('open-sidebar').addEventListener('click', openSidebar);
        document.getElementById('close-sidebar').addEventListener('click', closeSidebar);
        sidebarOverlay.addEventListener('click', closeSidebar);
        document.querySelectorAll('.mobile-nav-link').forEach((link) => link.addEventListener('click', closeSidebar));

        const profileToggle = document.getElementById('user-profile-toggle');
        const profileDropdown = document.getElementById('user-profile-dropdown');
        const profileMenu = document.getElementById('user-profile-menu');

        if (profileToggle && profileDropdown && profileMenu) {
            profileToggle.addEventListener('click', (event) => {
                event.preventDefault();
                const isOpen = !profileDropdown.classList.contains('hidden');
                profileDropdown.classList.toggle('hidden', isOpen);
                profileToggle.setAttribute('aria-expanded', String(!isOpen));
            });

            document.addEventListener('click', (event) => {
                if (!profileMenu.contains(event.target)) {
                    profileDropdown.classList.add('hidden');
                    profileToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    </script>
</x-layouts.app>
