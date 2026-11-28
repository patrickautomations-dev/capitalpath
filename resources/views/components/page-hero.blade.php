@props(['title', 'crumb'])

<section class="border-b border-gray-800 bg-gradient-to-r from-[#0d2a1d] via-[#08090d] to-[#2a1320]">
    <div class="mx-auto max-w-7xl px-4 py-14 lg:px-8">
        <h1 class="text-3xl font-bold text-white sm:text-4xl">{{ $title }}</h1>
        <div class="mt-3 flex items-center gap-2 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-[#0CA24B]">Home</a>
            <span>/</span>
            <span class="text-gray-200">{{ $crumb }}</span>
        </div>
    </div>
</section>
