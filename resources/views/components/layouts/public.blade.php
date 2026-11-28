<x-layouts.app :title="$title">
    <x-public-header />
    <main id="main">
        {{ $slot }}
    </main>
    <x-public-footer />
</x-layouts.app>
