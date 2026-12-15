@props(['title'])

<x-layouts.app :title="$title">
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
        .admin-nav-group summary { list-style: none; }
        .admin-nav-group summary::-webkit-details-marker { display: none; }
        .admin-nav-group[open] > summary .admin-nav-chevron { transform: rotate(90deg); }
    </style>

    <div class="min-h-screen bg-[#F4F5F7] text-[#121416]">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-white/5 bg-[#101924] lg:flex">
            <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/5 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white">
                        <img src="{{ asset('images/capitalpath-icon.svg') }}" alt="Copy Alpha LLC" class="h-6 w-auto">
                    </span>
                    <span class="text-sm font-bold text-white">Copy Alpha LLC</span>
                </a>
            </div>

            @include('components.layouts.admin-nav')

            <div class="shrink-0 border-t border-white/5 p-3">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-[11px] font-semibold text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5m5 5H3M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"></path></svg>
                        Logout
                    </button>
                </form>
                <p class="px-3 pt-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-white/35">Current Version 7.6</p>
            </div>
        </aside>

        <div class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden" data-admin-menu-backdrop></div>

        <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-white/5 bg-[#101924] transition-transform duration-300 lg:hidden" data-admin-menu>
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/5 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white">
                        <img src="{{ asset('images/capitalpath-icon.svg') }}" alt="Copy Alpha LLC" class="h-6 w-auto">
                    </span>
                    <span class="text-sm font-bold text-white">Copy Alpha LLC</span>
                </a>
                <button type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/20 text-slate-200" data-admin-menu-close aria-label="Close menu">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"></path></svg>
                </button>
            </div>

            @include('components.layouts.admin-nav')

            <div class="shrink-0 border-t border-white/5 p-3">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-[11px] font-semibold text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5m5 5H3M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"></path></svg>
                        Logout
                    </button>
                </form>
                <p class="px-3 pt-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-white/35">Current Version 7.6</p>
            </div>
        </aside>

        <div class="lg:pl-64">
            <header class="flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-600 lg:hidden" data-admin-menu-open aria-label="Open menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <a href="{{ route('home') }}" class="text-sm font-semibold text-[#121416] transition hover:text-[#F57C3C]">Visit Site</a>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-xs text-slate-500">Hi,</p>
                        <p class="text-sm font-semibold text-[#121416]">{{ Auth::user()?->name }}</p>
                    </div>
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EDF0FD] text-xs font-bold text-[#101924]">{{ strtoupper(Str::substr(Auth::user()?->name ?? 'Admin', 0, 1)) }}</div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-[#F57C3C] hover:text-[#F57C3C]">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-4 sm:p-6">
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
