<x-layouts.admin :title="'Detail User: '.$user->name">
    @php
        $isSelf = Auth::id() === $user->id;
        $currency = $user->currency ?: 'USD';
        $formatMoney = fn ($amount): string => number_format((float) $amount, 2).'$';
        $ticketCount = $requests->where('type', \App\Models\UserRequest::TYPE_TICKET)->count();
        $depositCount = $requests->where('type', \App\Models\UserRequest::TYPE_DEPOSIT)->count();
        $manageButtonClass = 'flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:text-[#2196F3]';
        $fundActions = [
            ['action' => 'credit_balance', 'label' => 'Credit balance', 'class' => 'bg-emerald-600 hover:bg-emerald-700 text-white'],
            ['action' => 'debit_balance', 'label' => 'Debit balance', 'class' => 'bg-slate-800 hover:bg-slate-900 text-white'],
            ['action' => 'add_profit', 'label' => 'Add profit', 'class' => 'bg-[#FF1493] hover:bg-[#d90f7f] text-white'],
            ['action' => 'deduct_profit', 'label' => 'Deduct profit', 'class' => 'bg-amber-500 hover:bg-amber-600 text-white'],
            ['action' => 'withdraw_balance', 'label' => 'Withdraw funds', 'class' => 'bg-rose-600 hover:bg-rose-700 text-white'],
        ];
        $tabs = [
            ['key' => 'overview', 'label' => 'Overview'],
            ['key' => 'settings', 'label' => 'Settings'],
            ['key' => 'balance', 'label' => 'Balance'],
            ['key' => 'referral', 'label' => 'Referral'],
            ['key' => 'currency', 'label' => 'Currency'],
        ];
        $overviewStats = [
            ['label' => 'Choosen Account Type', 'value' => $user->current_plan ?: 'Standard', 'color' => 'bg-[#2196F3]', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="1"></rect><path d="M8 9h8M8 13h8M8 17h5"></path></svg>'],
            ['label' => 'Total Balance', 'value' => $formatMoney($user->main_balance), 'color' => 'bg-emerald-500', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18v12H3zM3 7l3-4h12l3 4M16 13h2"></path></svg>'],
            ['label' => 'Total Return Interest', 'value' => $formatMoney($user->profit_balance), 'color' => 'bg-violet-500', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"></path></svg>'],
            ['label' => 'Total Withdraw', 'value' => $formatMoney($user->total_withdrawals), 'color' => 'bg-rose-500', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>'],
            ['label' => 'Total Invest Amount', 'value' => $formatMoney($user->total_investment), 'color' => 'bg-amber-500', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path></svg>'],
            ['label' => 'Pending Deposit', 'value' => $formatMoney($user->pending_investment), 'color' => 'bg-indigo-500', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>'],
        ];
    @endphp

    <div class="mx-auto max-w-[1280px]">
        <header class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3">
                <a href="{{ route('admin.users') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-[#F57C3C] hover:text-[#F57C3C]" aria-label="Back to users">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                </a>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Detail User</p>
                    <h1 class="truncate text-lg font-bold text-[#121416]">{{ $user->name }}</h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="mailto:{{ $user->email }}" class="inline-flex items-center gap-2 rounded-lg border border-[#F57C3C] bg-white px-3 py-2 text-xs font-bold text-[#F57C3C] transition hover:bg-[#F57C3C] hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>
                    Send Email
                </a>
                <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-amber-300 px-3 py-2 text-xs font-bold text-amber-700 transition hover:bg-amber-50" @disabled($isSelf)>{{ $user->is_suspended ? 'Reactivate User' : 'Suspend User' }}</button>
                </form>
            </div>
        </header>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white px-4 py-4 shadow-sm sm:px-5">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#066163] text-lg font-bold text-white">{{ strtoupper(Str::substr($user->name, 0, 1)) }}</div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold text-[#121416]">{{ $user->name }}</h2>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $user->is_suspended ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                        @if ($user->is_admin)
                            <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-bold uppercase text-indigo-700">Admin</span>
                        @endif
                    </div>
                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $user->email }}</p>
                    <p class="mt-0.5 text-xs text-slate-400">{{ $user->phone ?: 'No phone' }} &middot; {{ $user->country ?: 'No country' }} &middot; Joined {{ $user->created_at?->format('M d, Y') }}</p>
                </div>
            </div>

            <div class="mt-4 flex gap-5 overflow-x-auto border-b border-slate-200" role="tablist" aria-label="User detail sections" data-user-tabs>
                @foreach ($tabs as $tab)
                    <button type="button" role="tab" aria-controls="user-panel-{{ $tab['key'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-user-tab="{{ $tab['key'] }}" class="shrink-0 border-b-2 pb-2 text-xs font-bold transition hover:border-[#2196F3] hover:text-[#2196F3] {{ $loop->first ? 'border-[#2196F3] text-[#2196F3]' : 'border-transparent text-slate-500' }}">{{ $tab['label'] }}</button>
                @endforeach
            </div>
        </section>

        <div class="mt-5 grid items-start gap-5 lg:grid-cols-[230px_minmax(0,1fr)]">
            <aside class="rounded-none border border-[#2196F3] bg-white p-4 shadow-sm lg:sticky lg:top-4">
                <div>
                    <h2 class="text-sm font-bold text-[#121416]">Manage User</h2>
                    <p class="mt-1 text-xs text-slate-500">Admin actions for this account.</p>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-1">
                    <form method="POST" action="{{ route('admin.users.impersonate', $user) }}">
                        @csrf
                        <button type="submit" class="{{ $manageButtonClass }}" @disabled($isSelf || $user->is_suspended)>
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            Login As User
                        </button>
                    </form>
                    <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_COMMISSION, 'user_id' => $user->id]) }}" class="{{ $manageButtonClass }}">Commission Log</a>
                    <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_INTEREST, 'user_id' => $user->id]) }}" class="{{ $manageButtonClass }}">Interest Log</a>
                    <a href="{{ route('admin.reports.investments', ['user_id' => $user->id]) }}" class="{{ $manageButtonClass }}">Investment Log</a>
                    <a href="{{ route('admin.reports.withdrawals', ['user_id' => $user->id]) }}" class="{{ $manageButtonClass }}">Withdraw Log</a>
                    <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_DEPOSIT, 'user_id' => $user->id]) }}" class="{{ $manageButtonClass }}">Deposit Log</a>
                    <a href="{{ route('admin.tickets', ['user_id' => $user->id]) }}" class="{{ $manageButtonClass }}">User Ticket</a>
                    <a href="{{ route('admin.requests', ['user_id' => $user->id]) }}" class="{{ $manageButtonClass }}">User Transactions</a>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="border border-red-500 px-3 py-2 text-left text-xs font-bold text-red-600 transition hover:bg-red-500 hover:text-white disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:text-red-600" @disabled($isSelf)>Delete User</button>
                    </form>
                </div>
            </aside>

            <div class="min-w-0 space-y-5">
                <section id="user-panel-overview" role="tabpanel" data-user-panel="overview" class="rounded-none border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-[#121416]">Overview</h2>
                    <span class="rounded-full bg-[#066163]/10 px-2.5 py-1 text-[10px] font-bold uppercase text-[#066163]">{{ $user->current_plan ?: 'Standard' }}</span>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($overviewStats as $stat)
                        <div class="flex items-center gap-3 rounded-none border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-none text-white {{ $stat['color'] }}">{!! $stat['icon'] !!}</div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $stat['label'] }}</p>
                                <p class="mt-1 truncate text-lg font-bold text-[#121416]">{{ $stat['value'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 rounded-none border border-slate-200 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs font-bold text-[#121416]">Investment Chart</p>
                        <p class="text-[10px] font-bold text-slate-400">{{ $depositCount }} deposits</p>
                    </div>
                    <div class="mt-3 h-28 w-full overflow-hidden rounded-none bg-white">
                        <svg class="h-full w-full" viewBox="0 0 320 100" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 25H320M0 50H320M0 75H320" stroke="#E5E5E5" stroke-width="1"></path>
                            <path d="M0 72C24 66 40 76 64 68S108 58 132 64S176 78 200 58S244 50 268 56S300 34 320 40L320 100H0Z" fill="#E5F3A6" fill-opacity="0.7"></path>
                            <path d="M0 72C24 66 40 76 64 68S108 58 132 64S176 78 200 58S244 50 268 56S300 34 320 40" fill="none" stroke="#2196F3" stroke-width="2.5" stroke-linejoin="round"></path>
                            <circle cx="320" cy="40" r="3.5" fill="#FF0000"></circle>
                        </svg>
                    </div>
                </div>
            </section>

            <section id="user-panel-settings" role="tabpanel" data-user-panel="settings" class="hidden rounded-none border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div>
                    <h2 class="text-sm font-bold text-[#121416]">Profile & contact details</h2>
                    <p class="mt-1 text-xs text-slate-500">Keep the account information used for support and verification up to date.</p>
                </div>

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @csrf
                    @method('PUT')

                    <div class="sm:col-span-2 lg:col-span-3">
                        <label for="name" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Full name</label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                    </div>

                    <div>
                        <label for="username" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Username</label>
                        <input id="username" name="username" value="{{ old('username', $user->username) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                    </div>

                    <div>
                        <label for="phone" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Phone</label>
                        <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                    </div>

                    <div>
                        <label for="country" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Country</label>
                        <input id="country" name="country" value="{{ old('country', $user->country) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                    </div>

                    <div>
                        <label for="currency" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Currency</label>
                        <input id="currency" name="currency" value="{{ old('currency', $user->currency) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <button type="submit" class="rounded-lg bg-[#F57C3C] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#e46d2f]">Save profile details</button>
                    </div>
                </form>
            </section>

            <section id="user-panel-balance" role="tabpanel" data-user-panel="balance" class="hidden rounded-none border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-[#121416]">Manage funds</h2>
                        <p class="mt-1 text-xs text-slate-500">Apply an adjustment to {{ $user->name }}'s account. Every action is recorded in the admin activity log.</p>
                    </div>
                    <p class="text-xs font-bold text-[#066163]">Main balance: {{ $formatMoney($user->main_balance) }}</p>
                </div>

                @if ($isSelf)
                    <p class="mt-4 rounded-lg border border-dashed border-slate-300 px-4 py-3 text-xs text-slate-500">You cannot adjust your own admin account.</p>
                @else
                    <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                        @foreach ($fundActions as $fundAction)
                            <form method="POST" action="{{ route('admin.users.balance', $user) }}" class="rounded-lg border border-slate-200 p-3">
                                @csrf
                                <input type="hidden" name="action" value="{{ $fundAction['action'] }}">
                                <label for="amount-{{ $fundAction['action'] }}" class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $fundAction['label'] }}</label>
                                <input id="amount-{{ $fundAction['action'] }}" name="amount" type="number" min="0.01" step="0.01" placeholder="0.00" required class="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                                <button type="submit" class="mt-2 w-full rounded-lg px-3 py-2 text-xs font-bold transition {{ $fundAction['class'] }}">{{ $fundAction['label'] }}</button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </section>

            <section id="user-panel-referral" role="tabpanel" data-user-panel="referral" class="hidden rounded-none border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-[#121416]">Referral & commission</h2>
                    <span class="rounded-full bg-[#F57C3C]/10 px-2.5 py-1 text-[10px] font-bold uppercase text-[#F57C3C]">{{ $ticketCount }} tickets</span>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ([
                        ['Total Refferal', $formatMoney($user->referral_earn)],
                        ['Total Commission', $formatMoney($user->total_copy)],
                        ['Total Deposit', $formatMoney($user->total_investment)],
                        ['Total Ticket', (string) $ticketCount],
                    ] as $stat)
                        <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $stat[0] }}</p>
                            <p class="mt-1 text-lg font-bold text-[#121416]">{{ $stat[1] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 rounded-none border border-slate-200 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs font-bold text-[#121416]">Withdraw Chart</p>
                        <p class="text-[10px] font-bold text-slate-400">{{ $formatMoney($user->total_withdrawals) }}</p>
                    </div>
                    <div class="mt-3 h-28 w-full overflow-hidden rounded-none bg-white">
                        <svg class="h-full w-full" viewBox="0 0 320 100" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 25H320M0 50H320M0 75H320" stroke="#E5E5E5" stroke-width="1"></path>
                            <path d="M0 78C24 72 40 80 64 72S108 64 132 68S176 80 200 62S244 58 268 64S300 44 320 50L320 100H0Z" fill="#E5F3A6" fill-opacity="0.7"></path>
                            <path d="M0 78C24 72 40 80 64 72S108 64 132 68S176 80 200 62S244 58 268 64S300 44 320 50" fill="none" stroke="#2196F3" stroke-width="2.5" stroke-linejoin="round"></path>
                            <circle cx="320" cy="50" r="3.5" fill="#2196F3"></circle>
                        </svg>
                    </div>
                </div>
            </section>

            <section id="user-panel-currency" role="tabpanel" data-user-panel="currency" class="hidden rounded-none border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <h2 class="text-sm font-bold text-[#121416]">Chosen Currency</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Account currency</p>
                        <p class="mt-1 text-lg font-bold text-[#121416]">{{ $currency }}</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Main balance</p>
                        <p class="mt-1 text-lg font-bold text-[#121416]">{{ $formatMoney($user->main_balance) }}</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Profit balance</p>
                        <p class="mt-1 text-lg font-bold text-[#121416]">{{ $formatMoney($user->profit_balance) }}</p>
                    </div>
                </div>
            </section>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const initUserDetailTabs = () => {
                const tablist = document.querySelector('[data-user-tabs]');

                if (!tablist || tablist.dataset.userTabsReady === 'true') {
                    return;
                }

                tablist.dataset.userTabsReady = 'true';

                const tabs = Array.from(tablist.querySelectorAll('[data-user-tab]'));
                const panels = Array.from(document.querySelectorAll('[data-user-panel]'));

                const activateUserTab = (key) => {
                    tabs.forEach((tab) => {
                        const active = tab.dataset.userTab === key;
                        tab.classList.toggle('border-[#2196F3]', active);
                        tab.classList.toggle('text-[#2196F3]', active);
                        tab.classList.toggle('border-transparent', !active);
                        tab.classList.toggle('text-slate-500', !active);
                        tab.setAttribute('aria-selected', active ? 'true' : 'false');
                    });

                    panels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.dataset.userPanel !== key);
                    });
                };

                tabs.forEach((tab) => {
                    tab.addEventListener('click', () => activateUserTab(tab.dataset.userTab));
                });

                activateUserTab(tabs.find((tab) => tab.dataset.userTab === 'overview')?.dataset.userTab ?? tabs[0]?.dataset.userTab);
            };

            document.addEventListener('DOMContentLoaded', initUserDetailTabs);
        </script>
    @endpush
</x-layouts.admin>
