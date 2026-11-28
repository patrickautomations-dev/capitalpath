@props(['title'])

<x-layouts.app :title="$title">
    <div class="min-h-screen bg-[#f4f6fb] text-slate-800">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-slate-200 bg-white lg:block">
            <div class="flex h-20 items-center border-b border-slate-200 px-6">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Copy Alpha" class="h-10 w-auto">
                </a>
            </div>
            <nav class="space-y-1 p-4 text-sm">
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z'],
                        ['route' => 'admin.users', 'label' => 'Users', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87'],
                        ['route' => 'admin.dashboard', 'label' => 'Wallet Addresses', 'icon' => 'M12 3v18M5 10l7-7 7 7', 'fragment' => 'wallet-addresses'],
                        ['route' => 'admin.plans', 'label' => 'Investment Plans', 'icon' => 'M4 7h16M4 12h16M4 17h10'],
                        ['route' => 'admin.gateways', 'label' => 'Payment Gateways', 'icon' => 'M3 7h18v12H3zM3 11h18'],
                        ['route' => 'admin.requests', 'label' => 'Requests', 'icon' => 'M9 5h6M9 12h6M9 19h6M5 5h.01M5 12h.01M5 19h.01'],
                        ['route' => 'admin.withdraw.pending', 'label' => 'Withdrawals', 'icon' => 'M12 3v18M5 10l7-7 7 7'],
                        ['route' => 'admin.tickets', 'label' => 'Support Tickets', 'icon' => 'M4 5h16v11H8l-4 4z'],
                        ['route' => 'admin.pages', 'label' => 'Pages', 'icon' => 'M6 3h9l5 5v13H6z'],
                        ['route' => 'admin.languages', 'label' => 'Languages', 'icon' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18'],
                        ['route' => 'admin.profile', 'label' => 'Profile', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0'],
                    ];
                @endphp
                @foreach ($links as $link)
                    <a href="{{ route($link['route']).(isset($link['fragment']) ? '#'.$link['fragment'] : '') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs($link['route']) ? 'bg-[#0CA24B] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $link['icon'] }}"></path></svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="lg:pl-64">
            <header class="flex h-20 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-8">
                <div>
                    <h1 class="text-lg font-semibold text-slate-900">{{ $title }}</h1>
                    <p class="text-xs text-slate-500">Copy Alpha administration</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-slate-900">{{ Auth::user()?->name }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#0CA24B] text-sm font-semibold text-white">{{ strtoupper(Str::substr(Auth::user()?->name ?? 'Admin', 0, 1)) }}</div>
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
</x-layouts.app>
