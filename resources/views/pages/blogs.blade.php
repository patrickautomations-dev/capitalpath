<x-layouts.public title="CapitalPath LLC - Blog">
    <x-page-hero title="Blog" crumb="Blog" />

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-white">Latest from CapitalPath</h2>
                <p class="mt-2 text-sm text-gray-400">Market notes, platform updates and investment insights.</p>
            </div>
            <span class="rounded-full border border-gray-700 px-4 py-2 text-xs text-gray-400">0 articles published</span>
        </div>

        <div class="rounded-2xl border border-dashed border-gray-700 bg-[#0e0f13] px-6 py-20 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#0CA24B]/10 text-[#0CA24B]">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"></path></svg>
            </div>
            <h3 class="mt-5 text-lg font-semibold text-white">No posts yet</h3>
            <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-gray-400">Our editorial team is preparing the first set of articles. Check back soon for insights and platform news.</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-block rounded-lg border border-gray-700 px-5 py-2.5 text-sm font-semibold text-gray-200 transition hover:border-[#0CA24B]">Get in touch</a>
        </div>
    </section>
</x-layouts.public>
