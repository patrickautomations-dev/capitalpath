<x-layouts.public title="CapitalPath LLC - About">
    <x-page-hero title="About" crumb="About" />

    <section class="mx-auto grid max-w-7xl gap-12 px-4 py-16 lg:grid-cols-2 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#0CA24B]">Who we are</p>
            <h2 class="mt-4 text-3xl font-bold text-white sm:text-4xl">Building a smarter way to grow your capital</h2>
            <p class="mt-6 leading-8 text-gray-400">
                CapitalPath is a modern investment platform built around transparency, disciplined strategy and a simple client experience. Our goal is to make sophisticated portfolio tools accessible to everyone.
            </p>
            <p class="mt-4 leading-8 text-gray-400">
                We combine carefully selected investment plans, clear reporting and responsive support so you can focus on your long-term goals.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('investment.plan') }}" class="rounded-lg bg-[#0CA24B] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#ff7e3d]">View plans</a>
                <a href="{{ route('contact') }}" class="rounded-lg border border-gray-700 px-6 py-3 text-sm font-semibold text-gray-200 transition hover:border-[#0CA24B]">Contact us</a>
            </div>
        </div>
        <div class="relative">
            <img src="{{ asset('images/el-2.png') }}" alt="CapitalPath growth" class="w-full rounded-2xl border border-gray-800 object-cover">
            <div class="absolute -bottom-6 -left-6 rounded-2xl border border-gray-800 bg-[#0e0f13] p-6 shadow-2xl">
                <p class="text-3xl font-bold text-[#0CA24B]">24/7</p>
                <p class="text-xs uppercase tracking-widest text-gray-400">Client support</p>
            </div>
        </div>
    </section>

    <section class="border-y border-gray-800 bg-[#0b0d12]">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:grid-cols-3 lg:px-8">
            @foreach ([['Trusted strategies', 'Plans designed around measured, repeatable performance.'], ['Clear reporting', 'Know where your capital is at every step.'], ['Real support', 'A dedicated team available whenever you need help.']] as $feature)
                <div class="rounded-2xl border border-gray-800 bg-[#0e0f13] p-7">
                    <div class="mb-5 h-1 w-12 rounded bg-[#0CA24B]"></div>
                    <h3 class="text-lg font-semibold text-white">{{ $feature[0] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-400">{{ $feature[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.public>
