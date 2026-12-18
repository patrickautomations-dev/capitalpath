@php
    $deactivatedUsers = \App\Models\User::query()->where('is_admin', false)->where('is_suspended', true)->count();
    $pendingByType = \App\Models\UserRequest::query()
        ->selectRaw('type, status, count(*) as aggregate')
        ->where('status', \App\Models\UserRequest::STATUS_PENDING)
        ->groupBy('type', 'status')
        ->get()
        ->mapWithKeys(fn ($row) => [$row->type.'|'.$row->status => (int) $row->aggregate]);

    $pendingDeposits = (int) $pendingByType->get(\App\Models\UserRequest::TYPE_DEPOSIT.'|'.\App\Models\UserRequest::STATUS_PENDING, 0);
    $pendingInvestments = (int) $pendingByType->get(\App\Models\UserRequest::TYPE_INVESTMENT.'|'.\App\Models\UserRequest::STATUS_PENDING, 0);
    $pendingWithdrawals = (int) $pendingByType->get(\App\Models\UserRequest::TYPE_WITHDRAWAL.'|'.\App\Models\UserRequest::STATUS_PENDING, 0);
    $pendingTickets = (int) $pendingByType->get(\App\Models\UserRequest::TYPE_TICKET.'|'.\App\Models\UserRequest::STATUS_PENDING, 0);
    $pendingCopyRequests = (int) $pendingByType->get(\App\Models\UserRequest::TYPE_COPY_TRADER.'|'.\App\Models\UserRequest::STATUS_PENDING, 0);
    $pendingKycRequests = (int) $pendingByType->get(\App\Models\UserRequest::TYPE_KYC.'|'.\App\Models\UserRequest::STATUS_PENDING, 0);

    $usersSectionActive = request()->routeIs('admin.users*');
    $tradersSectionActive = request()->routeIs('admin.copy-traders*') || (request()->routeIs('admin.requests') && request()->query('type') === \App\Models\UserRequest::TYPE_COPY_TRADER);
    $investSectionActive = request()->routeIs('admin.requests') && request()->query('type') === \App\Models\UserRequest::TYPE_INVESTMENT;
    $withdrawSectionActive = request()->routeIs('admin.withdraw.pending') || (request()->routeIs('admin.requests') && request()->query('type') === \App\Models\UserRequest::TYPE_WITHDRAWAL);
    $logsSectionActive = request()->routeIs('admin.reports.*');
    $adminSectionActive = request()->routeIs('admin.plans*') || request()->routeIs('admin.tickets') || request()->routeIs('admin.languages') || request()->routeIs('admin.pages*');
    $settingsSectionActive = request()->routeIs('admin.languages');
    $othersSectionActive = request()->routeIs('admin.pages*');

    $activeClass = 'border border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]';
    $idleClass = 'border border-transparent text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white';
    $groupIdleClass = 'border border-transparent text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white';
@endphp

<nav class="flex flex-1 flex-col overflow-y-auto px-3 py-3 text-[11px]" aria-label="Admin navigation">
    <div class="space-y-0.5">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.dashboard') ? $activeClass : $idleClass }}">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"></path></svg>
            Dashboard
        </a>

        <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.profile') ? $activeClass : $idleClass }}">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM5 11V8a7 7 0 0 1 14 0v3M4 11h16v10H4z"></path></svg>
            Change Password
        </a>

        <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19h16M4 15l4-4 3 3 5-6 4 4"></path></svg>
            Manage Tickers
        </span>

        <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 17l6-6 4 4 8-8M21 7v6h-6"></path></svg>
            Manage Asset Trades
        </span>
    </div>

    <div class="mt-4">
        <p class="px-3 pb-1 text-[9px] font-bold uppercase tracking-[0.16em] text-white/35">Trader Management</p>
        <div class="space-y-0.5">
            <a href="{{ route('admin.copy-traders') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.copy-traders') ? $activeClass : $idleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                All Traders
            </a>

            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"></path></svg>
                Create Trader
            </span>

            <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_COPY_TRADER]) }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.requests') && request()->query('type') === \App\Models\UserRequest::TYPE_COPY_TRADER ? $activeClass : $idleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5h6M9 12h6M9 19h6M5 5h.01M5 12h.01M5 19h.01"></path></svg>
                <span class="flex-1">CopyTrader Request</span>
                @if ($pendingCopyRequests > 0)
                    <span class="flex items-center gap-1 rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">
                        <svg class="h-2.5 w-2.5 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                        {{ $pendingCopyRequests }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <div class="mt-4">
        <p class="px-3 pb-1 text-[9px] font-bold uppercase tracking-[0.16em] text-white/35 {{ $usersSectionActive ? 'text-[#F57C3C]' : '' }}">User Management</p>

        <details class="admin-nav-group" @if ($usersSectionActive) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold {{ $usersSectionActive ? $activeClass : $groupIdleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                <span class="flex-1">Manage Users</span>
                <svg class="admin-nav-chevron h-3 w-3 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"></path></svg>
            </summary>
            <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                <a href="{{ route('admin.users') }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 {{ request()->routeIs('admin.users') && request()->query('status') === null ? 'border border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'text-white/65 hover:text-white' }}">All Users</a>
                <a href="{{ route('admin.users', ['status' => 'active']) }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 {{ request()->query('status') === 'active' ? 'border border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'text-white/65 hover:text-white' }}">Active Users</a>
                <a href="{{ route('admin.users', ['status' => 'suspended']) }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 {{ request()->query('status') === 'suspended' ? 'border border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'text-white/65 hover:text-white' }}">
                    <span class="flex-1">Deactivated Users</span>
                    <span class="rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">{{ $deactivatedUsers }}</span>
                </a>
                <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65">
                    <span class="flex-1">Unverified Users</span>
                </span>
                <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65">KYC Setting</span>
                <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_KYC]) }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65 hover:text-white">
                    <span class="flex-1">KYC Request</span>
                    @if ($pendingKycRequests > 0)
                        <span class="flex items-center gap-1 rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">
                            <svg class="h-2.5 w-2.5 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                            {{ $pendingKycRequests }}
                        </span>
                    @endif
                </a>
            </div>
        </details>

        <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_DEPOSIT]) }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ $idleClass }}">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h18v13H3zM3 11h18M7 15h4"></path></svg>
            Deposit and Withdrawal
        </a>

        <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_DEPOSIT]) }}" title="Deposit Requests" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.requests') && request()->query('type') === \App\Models\UserRequest::TYPE_DEPOSIT ? $activeClass : $idleClass }}">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3h14v18l-7-4-7 4z"></path></svg>
            <span class="flex-1">Deposit Log</span>
            @if ($pendingDeposits > 0)
                <span class="flex items-center gap-1 rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">
                    <svg class="h-2.5 w-2.5 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                    {{ $pendingDeposits }}
                </span>
            @endif
        </a>

        <details class="admin-nav-group" @if ($investSectionActive) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold {{ $investSectionActive ? $activeClass : $groupIdleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                <span class="flex-1">Direct Invest Payments</span>
                <svg class="admin-nav-chevron h-3 w-3 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"></path></svg>
            </summary>
            <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_INVESTMENT]) }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">All Payments</a>
                <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_INVESTMENT, 'status' => \App\Models\UserRequest::STATUS_PENDING]) }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65 hover:text-white">
                    <span class="flex-1">Pending Payments</span>
                    @if ($pendingInvestments > 0)
                        <span class="flex items-center gap-1 rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">
                            <svg class="h-2.5 w-2.5 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                            {{ $pendingInvestments }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_INVESTMENT, 'status' => \App\Models\UserRequest::STATUS_ACCEPTED]) }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">Accepted Payments</a>
                <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_INVESTMENT, 'status' => \App\Models\UserRequest::STATUS_REJECTED]) }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">Rejected Payments</a>
            </div>
        </details>

        <details class="admin-nav-group" @if ($withdrawSectionActive) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold {{ $withdrawSectionActive ? $activeClass : $groupIdleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 19V5M5 12l7-7 7 7"></path></svg>
                <span class="flex-1">Manage Withdraw</span>
                <svg class="admin-nav-chevron h-3 w-3 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"></path></svg>
            </summary>
            <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                <a href="{{ route('admin.wallets') }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">Withdraw Method</a>
                <a href="{{ route('admin.withdraw.pending') }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65 hover:text-white">
                    <span class="flex-1">Pending Withdraws</span>
                    @if ($pendingWithdrawals > 0)
                        <span class="flex items-center gap-1 rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">
                            <svg class="h-2.5 w-2.5 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                            {{ $pendingWithdrawals }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_WITHDRAWAL, 'status' => \App\Models\UserRequest::STATUS_ACCEPTED]) }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">Accepted Withdraws</a>
                <a href="{{ route('admin.requests', ['type' => \App\Models\UserRequest::TYPE_WITHDRAWAL, 'status' => \App\Models\UserRequest::STATUS_REJECTED]) }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">Rejected Withdraws</a>
            </div>
        </details>

        <details class="admin-nav-group" @if ($logsSectionActive) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold {{ $logsSectionActive ? $activeClass : $groupIdleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16M4 10h16M4 15h10M4 20h7"></path></svg>
                <span class="flex-1">Logs</span>
                <svg class="admin-nav-chevron h-3 w-3 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"></path></svg>
            </summary>
            <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                <a href="{{ route('admin.reports.investments') }}" title="Investment Log" class="flex items-center gap-2 rounded-md px-2 py-1.5 {{ request()->routeIs('admin.reports.investments') ? 'border border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'text-white/65 hover:text-white' }}">
                    <span class="flex-1">Investment Log</span>
                    @if ($pendingInvestments > 0)
                        <span class="flex items-center gap-1 rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">
                            <svg class="h-2.5 w-2.5 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                            {{ $pendingInvestments }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.reports.user-interest') }}" class="block rounded-md px-2 py-1.5 {{ request()->routeIs('admin.reports.user-interest') ? 'border border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'text-white/65 hover:text-white' }}">User Interest Log</a>
                <a href="{{ route('admin.reports.commissions') }}" class="block rounded-md px-2 py-1.5 {{ request()->routeIs('admin.reports.commissions') ? 'border border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'text-white/65 hover:text-white' }}">Commission Log</a>
            </div>
        </details>
    </div>

    <div class="mt-4">
        <p class="px-3 pb-1 text-[9px] font-bold uppercase tracking-[0.16em] text-white/35 {{ $adminSectionActive ? 'text-[#F57C3C]' : '' }}">Administration</p>
        <div class="space-y-0.5">
            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l8 4v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V7z"></path></svg>
                Manage Role
            </span>
            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                Manage Admins
            </span>
            <a href="{{ route('admin.plans') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.plans') ? $activeClass : $idleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16v14H4zM8 9h8M8 13h8"></path></svg>
                Manage Plan
            </a>
            <a href="{{ route('admin.plan.create') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.plan.create') ? $activeClass : $idleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"></path></svg>
                Manage Plan
            </a>
            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"></path></svg>
                Schedule
            </span>
            <a href="{{ route('admin.tickets') }}" aria-label="Support Tickets" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold {{ request()->routeIs('admin.tickets') ? $activeClass : $idleClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16v11H8l-4 4z"></path></svg>
                <span class="flex-1">Ticket</span>
                @if ($pendingTickets > 0)
                    <span class="flex items-center gap-1 rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">
                        <svg class="h-2.5 w-2.5 sidebar-bell-ring" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"></path></svg>
                        {{ $pendingTickets }}
                    </span>
                @endif
            </a>
            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"></path></svg>
                Manage Referral
            </span>

            <details class="admin-nav-group" @if ($settingsSectionActive) open @endif>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold {{ $settingsSectionActive ? $activeClass : $groupIdleClass }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21h-4v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3v-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.5V3h4v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.5 1H21v4h-.1a1.7 1.7 0 0 0-1.5 1z"></path></svg>
                    <span class="flex-1">System Settings</span>
                    <svg class="admin-nav-chevron h-3 w-3 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"></path></svg>
                </summary>
                <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                    <span class="block rounded-md px-2 py-1.5 text-white/65">Email Manager</span>
                    <span class="block rounded-md px-2 py-1.5 text-white/65">General Settings</span>
                    <a href="{{ route('admin.languages') }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">Manage Language</a>
                    <span class="block rounded-md px-2 py-1.5 text-white/65">Manage Theme</span>
                </div>
            </details>

            <details class="admin-nav-group" @if ($othersSectionActive) open @endif>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold {{ $othersSectionActive ? $activeClass : $groupIdleClass }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h10"></path></svg>
                    <span class="flex-1">Others</span>
                    <svg class="admin-nav-chevron h-3 w-3 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"></path></svg>
                </summary>
                <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                    <a href="{{ route('admin.pages') }}" class="block rounded-md px-2 py-1.5 text-white/65 hover:text-white">Frontend</a>
                    <span class="block rounded-md px-2 py-1.5 text-white/65">Newsletter Subscriber</span>
                    <span class="block rounded-md px-2 py-1.5 text-white/65">Report</span>
                </div>
            </details>

            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v12m0 0l4-4m-4 4l-4-4M4 17v3h16v-3"></path></svg>
                Update System
            </span>
        </div>
    </div>
</nav>
