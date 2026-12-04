<x-layouts.app :title="$title">
    <div class="min-h-screen bg-ink font-body text-white">
        <x-public-header />
        <main id="main">
            {{ $slot }}
        </main>
        <x-newsletter />
        <x-public-footer />
    </div>
</x-layouts.app>
