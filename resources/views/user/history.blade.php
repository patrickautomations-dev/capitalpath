<x-layouts.user title="History">
    @php
        $user = Auth::user();
        $money = static fn (mixed $value): string => '$'.number_format((float) $value, 2);
        $requests = $requests->sortByDesc('created_at')->values();
        $accepted = $requests->where('status', \App\Models\UserRequest::STATUS_ACCEPTED);
        $sumTypes = static fn (array $types): float => (float) $accepted->whereIn('type', $types)->sum('amount');

        $summaryCards = [
            ['label' => 'Available balance', 'value' => $money($user?->main_balance), 'tone' => 'text-white'],
            ['label' => 'Profit balance', 'value' => $money($user?->profit_balance), 'tone' => 'text-[#4ade80]'],
            ['label' => 'Total money in', 'value' => $money($sumTypes([\App\Models\UserRequest::TYPE_DEPOSIT, \App\Models\UserRequest::TYPE_CREDIT, \App\Models\UserRequest::TYPE_PROFIT])), 'tone' => 'text-[#4ade80]'],
            ['label' => 'Profit', 'value' => $money($sumTypes([\App\Models\UserRequest::TYPE_PROFIT])), 'tone' => 'text-sky-300'],
            ['label' => 'Money deducted', 'value' => $money($sumTypes([\App\Models\UserRequest::TYPE_WITHDRAWAL, \App\Models\UserRequest::TYPE_INVESTMENT, \App\Models\UserRequest::TYPE_COPY_TRADER, \App\Models\UserRequest::TYPE_DEDUCT])), 'tone' => 'text-orange-300'],
            ['label' => 'Loss', 'value' => $money($sumTypes([\App\Models\UserRequest::TYPE_LOSS])), 'tone' => 'text-red-300'],
        ];

        $direction = static function (string $type): string {
            return match (true) {
                in_array($type, [\App\Models\UserRequest::TYPE_DEPOSIT, \App\Models\UserRequest::TYPE_CREDIT, \App\Models\UserRequest::TYPE_PROFIT], true) => 'positive',
                in_array($type, [\App\Models\UserRequest::TYPE_WITHDRAWAL, \App\Models\UserRequest::TYPE_INVESTMENT, \App\Models\UserRequest::TYPE_COPY_TRADER, \App\Models\UserRequest::TYPE_DEDUCT, \App\Models\UserRequest::TYPE_LOSS], true) => 'negative',
                default => 'neutral',
            };
        };

        $effectLabel = static function (string $type, string $status): string {
            $base = match (true) {
                in_array($type, [\App\Models\UserRequest::TYPE_DEPOSIT, \App\Models\UserRequest::TYPE_CREDIT, \App\Models\UserRequest::TYPE_WITHDRAWAL, \App\Models\UserRequest::TYPE_INVESTMENT, \App\Models\UserRequest::TYPE_COPY_TRADER, \App\Models\UserRequest::TYPE_DEDUCT], true) => 'Available balance',
                in_array($type, [\App\Models\UserRequest::TYPE_PROFIT, \App\Models\UserRequest::TYPE_LOSS], true) => 'Profit balance',
                default => 'Request record',
            };

            return match ($status) {
                \App\Models\UserRequest::STATUS_PENDING => 'Pending · '.$base,
                \App\Models\UserRequest::STATUS_REJECTED => 'No effect · '.$base,
                default => $base,
            };
        };

        $sections = [
            ['key' => 'credits', 'label' => 'Credits', 'types' => [\App\Models\UserRequest::TYPE_DEPOSIT, \App\Models\UserRequest::TYPE_CREDIT]],
            ['key' => 'profits', 'label' => 'Profit', 'types' => [\App\Models\UserRequest::TYPE_PROFIT]],
            ['key' => 'deductions', 'label' => 'Deductions', 'types' => [\App\Models\UserRequest::TYPE_WITHDRAWAL, \App\Models\UserRequest::TYPE_INVESTMENT, \App\Models\UserRequest::TYPE_COPY_TRADER, \App\Models\UserRequest::TYPE_DEDUCT]],
            ['key' => 'losses', 'label' => 'Loss', 'types' => [\App\Models\UserRequest::TYPE_LOSS]],
            ['key' => 'other', 'label' => 'Other requests', 'types' => [\App\Models\UserRequest::TYPE_KYC, \App\Models\UserRequest::TYPE_TICKET, \App\Models\UserRequest::TYPE_CONTACT]],
        ];
        $columns = ['Date', 'Transaction', 'Amount', 'Where it affects', 'Status'];

        $rowsFor = static function (string $sectionKey, array $types) use ($requests, $money, $direction, $effectLabel): array {
            return $requests->filter(fn ($userRequest): bool => in_array($userRequest->type, $types, true))
                ->map(function ($userRequest) use ($sectionKey, $money, $direction, $effectLabel): array {
                    $sign = match ($direction($userRequest->type)) {
                        'positive' => '+',
                        'negative' => '−',
                        default => '',
                    };
                    $details = (string) ($userRequest->title ?? $userRequest->typeLabel());

                    if ($userRequest->method !== null && $userRequest->method !== '') {
                        $details .= ' · '.$userRequest->method;
                    }

                    if ($userRequest->details !== null && $userRequest->details !== '') {
                        $details .= ' · '.$userRequest->details;
                    }

                    return [
                        'section' => $sectionKey,
                        'date' => $userRequest->created_at?->format('M d, Y') ?? '—',
                        'details' => $details,
                        'amount' => $userRequest->amount === null ? '—' : $sign.$money($userRequest->amount),
                        'effect' => $effectLabel($userRequest->type, (string) $userRequest->status),
                        'status' => $userRequest->statusLabel(),
                        'status_class' => match ($userRequest->status) {
                            \App\Models\UserRequest::STATUS_ACCEPTED => 'bg-green-400/10 text-[#4ade80]',
                            \App\Models\UserRequest::STATUS_REJECTED => 'bg-red-400/10 text-red-300',
                            default => 'bg-amber-400/10 text-amber-300',
                        },
                        'amount_class' => match ($direction($userRequest->type)) {
                            'positive' => 'text-[#4ade80]',
                            'negative' => 'text-red-300',
                            default => 'text-white',
                        },
                    ];
                })
                ->all();
        };

        $rows = [];

        foreach ($sections as $section) {
            $rows = array_merge($rows, $rowsFor($section['key'], $section['types']));
        }
    @endphp

    <div class="mx-auto max-w-6xl">
        <section class="rounded-2xl border border-white/10 bg-[#003049] p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Transaction history</h2>
                    <p class="mt-1 text-xs text-slate-300">See every credit, profit, deduction, and loss with its effect on your balances.</p>
                </div>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">Live ledger</span>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($summaryCards as $card)
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $card['label'] }}</p>
                        <p class="mt-2 text-xl font-bold {{ $card['tone'] }}">{{ $card['value'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap gap-2" role="tablist" aria-label="History filters">
                <button type="button" data-history-toggle="all" class="history-toggle rounded-lg bg-[#FF1493] px-4 py-2 text-xs font-bold text-white">All</button>
                @foreach ($sections as $section)
                    <button type="button" data-history-toggle="{{ $section['key'] }}" class="history-toggle rounded-lg border border-white/20 px-4 py-2 text-xs font-bold text-slate-300 transition hover:border-[#FF1493] hover:text-white">{{ $section['label'] }}</button>
                @endforeach
            </div>
        </section>

        <div class="mt-6">
            <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#1d3557]">
                <div class="border-b border-white/10 px-6 py-5">
                    <h3 class="text-base font-bold text-white">All transactions</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left text-sm">
                        <thead class="bg-white text-xs uppercase tracking-wider text-slate-700">
                            <tr>
                                @foreach ($columns as $column)
                                    <th class="px-6 py-3">{{ $column }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($rows as $row)
                                <tr data-history-row="{{ $row['section'] }}" class="history-row">
                                    <td class="px-6 py-4 text-slate-300">{{ $row['date'] }}</td>
                                    <td class="px-6 py-4 text-slate-200">{{ $row['details'] }}</td>
                                    <td class="px-6 py-4 font-bold {{ $row['amount_class'] }}">{{ $row['amount'] }}</td>
                                    <td class="px-6 py-4 text-slate-300">{{ $row['effect'] }}</td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $row['status_class'] }}">{{ $row['status'] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-6 text-center text-sm text-slate-400">No transactions yet.</td>
                                </tr>
                            @endforelse
                            <tr id="history-empty-filter" class="hidden">
                                <td colspan="5" class="px-6 py-6 text-center text-sm text-slate-400">No transactions for this filter.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script>
        const historyToggles = document.querySelectorAll('[data-history-toggle]');
        const historyRows = document.querySelectorAll('[data-history-row]');
        const historyEmptyFilter = document.getElementById('history-empty-filter');

        historyToggles.forEach((button) => {
            button.addEventListener('click', () => {
                const selected = button.dataset.historyToggle;
                let visibleCount = 0;

                historyToggles.forEach((toggle) => {
                    const isSelected = toggle === button;
                    toggle.classList.toggle('bg-[#FF1493]', isSelected);
                    toggle.classList.toggle('text-white', isSelected);
                    toggle.classList.toggle('border-white/20', !isSelected);
                    toggle.classList.toggle('text-slate-300', !isSelected);
                });

                historyRows.forEach((row) => {
                    const visible = selected === 'all' || row.dataset.historyRow === selected;
                    row.classList.toggle('hidden', !visible);
                    if (visible) {
                        visibleCount++;
                    }
                });

                if (historyEmptyFilter) {
                    historyEmptyFilter.classList.toggle('hidden', visibleCount !== 0);
                }
            });
        });
    </script>
</x-layouts.user>
