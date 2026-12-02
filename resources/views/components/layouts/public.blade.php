<x-layouts.app :title="$title">
    <div class="min-h-screen bg-[#2a3042] text-slate-100">
        <x-public-header />
        <main id="main">
            {{ $slot }}
        </main>
        <x-public-footer />
    </div>
</x-layouts.app>
