@props(['title', 'crumb'])

<section class="border-b border-white/10 bg-[#003049]">
    <div class="mx-auto max-w-7xl px-4 py-14 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0CA24B]">CapitalPath</p>
        <h1 class="mt-4 text-3xl font-bold text-white sm:text-4xl">{{ $title }}</h1>
        <div class="mt-3 flex items-center gap-2 text-sm text-slate-300">
            <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
            <span>/</span>
            <span class="text-white">{{ $crumb }}</span>
        </div>
    </div>
</section>
