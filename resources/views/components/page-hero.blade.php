@props(['title', 'crumb', 'parent' => null, 'parentUrl' => null])

<section class="border-b border-white/10 bg-ink">
    <div class="mx-auto max-w-7xl px-4 py-14 lg:px-8 lg:py-16">
        <p class="font-script text-2xl text-rose">CapitalPath</p>
        <h1 class="mt-2 max-w-4xl font-display text-4xl font-bold tracking-tight text-white sm:text-5xl">{{ $title }}</h1>
        <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-faint">
            <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
            <span>/</span>
            @if ($parent)
                <a href="{{ $parentUrl }}" class="transition hover:text-white">{{ $parent }}</a>
                <span>/</span>
            @endif
            <span class="text-white">{{ $crumb }}</span>
        </div>
    </div>
</section>
