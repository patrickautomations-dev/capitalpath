<x-layouts.user title="History">
    @php
        $sections = [
            [
                'key' => 'deposits',
                'label' => 'Deposits',
                'columns' => ['Date', 'Network', 'Amount', 'Status'],
                'rows' => [
                    ['Nov 24, 2026', 'USDT (TRC20)', '$2,000.00', 'Completed'],
                    ['Nov 18, 2026', 'Bitcoin (BTC)', '$1,500.00', 'Completed'],
                    ['Nov 09, 2026', 'Ethereum (ETH)', '$1,000.00', 'Pending'],
                ],
            ],
            [
                'key' => 'investments',
                'label' => 'Investments',
                'columns' => ['Date', 'Plan', 'Amount', 'Status'],
                'rows' => [
                    ['Nov 22, 2026', 'Growth plan', '$5,000.00', 'Active'],
                    ['Nov 12, 2026', 'Starter plan', '$1,000.00', 'Completed'],
                    ['Oct 28, 2026', 'Premium plan', '$10,000.00', 'Active'],
                ],
            ],
            [
                'key' => 'withdrawals',
                'label' => 'Withdrawals',
                'columns' => ['Date', 'Method', 'Amount', 'Status'],
                'rows' => [
                    ['Nov 20, 2026', 'Bank transfer', '$480.00', 'Completed'],
                    ['Nov 10, 2026', 'USDT (TRC20)', '$750.00', 'Pending'],
                    ['Oct 30, 2026', 'Bank transfer', '$300.00', 'Completed'],
                ],
            ],
        ];
    @endphp

    <div class="mx-auto max-w-6xl">
        <section class="rounded-2xl border border-white/10 bg-[#003049] p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Transaction history</h2>
                    <p class="mt-1 text-xs text-slate-300">Switch between histories to review deposits, investments, and withdrawals.</p>
                </div>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">All activity</span>
            </div>

            <div class="mt-6 flex flex-wrap gap-2" role="tablist" aria-label="History filters">
                <button type="button" data-history-toggle="all" class="history-toggle rounded-lg bg-[#0CA24B] px-4 py-2 text-xs font-bold text-white">All</button>
                @foreach ($sections as $section)
                    <button type="button" data-history-toggle="{{ $section['key'] }}" class="history-toggle rounded-lg border border-white/20 px-4 py-2 text-xs font-bold text-slate-300 transition hover:border-[#0CA24B] hover:text-white">{{ $section['label'] }}</button>
                @endforeach
            </div>
        </section>

        <div class="mt-6 space-y-6">
            @foreach ($sections as $section)
                <section data-history-panel="{{ $section['key'] }}" class="history-panel overflow-hidden rounded-2xl border border-white/10 bg-[#1d3557]">
                    <div class="border-b border-white/10 px-6 py-5">
                        <h3 class="text-base font-bold text-white">{{ $section['label'] }}</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[560px] text-left text-sm">
                            <thead class="bg-white/5 text-xs uppercase tracking-wider text-slate-300">
                                <tr>
                                    @foreach ($section['columns'] as $column)
                                        <th class="px-6 py-3">{{ $column }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach ($section['rows'] as $row)
                                    <tr>
                                        @foreach ($row as $index => $value)
                                            @if ($index === 3)
                                                <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ in_array($value, ['Completed', 'Active']) ? 'bg-green-400/10 text-[#4ade80]' : 'bg-amber-400/10 text-amber-300' }}">{{ $value }}</span></td>
                                            @elseif ($index === 2)
                                                <td class="px-6 py-4 font-bold text-white">{{ $value }}</td>
                                            @else
                                                <td class="px-6 py-4 text-slate-300">{{ $value }}</td>
                                            @endif
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach
        </div>
    </div>

    <script>
        const historyToggles = document.querySelectorAll('[data-history-toggle]');
        const historyPanels = document.querySelectorAll('[data-history-panel]');

        historyToggles.forEach((button) => {
            button.addEventListener('click', () => {
                const selected = button.dataset.historyToggle;

                historyToggles.forEach((toggle) => {
                    const isSelected = toggle === button;
                    toggle.classList.toggle('bg-[#0CA24B]', isSelected);
                    toggle.classList.toggle('text-white', isSelected);
                    toggle.classList.toggle('border-white/20', !isSelected);
                    toggle.classList.toggle('text-slate-300', !isSelected);
                });

                historyPanels.forEach((panel) => {
                    panel.classList.toggle('hidden', selected !== 'all' && panel.dataset.historyPanel !== selected);
                });
            });
        });
    </script>
</x-layouts.user>
