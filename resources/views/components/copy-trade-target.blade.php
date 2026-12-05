@props(['request'])

@php
    $trader = is_array($request->meta['copy_trader'] ?? null) ? $request->meta['copy_trader'] : [];
    $name = $trader['name'] ?? (str_starts_with((string) $request->title, 'Copy ') ? Str::substr((string) $request->title, 5) : null);
    $facts = array_filter([
        $trader['handle'] ?? null,
        $trader['trading_style'] ?? null,
        $trader['markets'] ?? null,
    ]);
    $traderId = $trader['id'] ?? null;
@endphp

@if ($name)
    <div class="mt-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Copied trader</p>
        <p class="mt-0.5 text-xs font-bold text-slate-800">{{ $name }}</p>
        @if ($facts)
            <p class="mt-0.5 text-[11px] text-slate-500">{{ implode(' · ', $facts) }}</p>
        @endif
        @if ($traderId)
            <a href="{{ route('viewtrader', $traderId) }}" target="_blank" rel="noopener" class="mt-1 inline-block text-[11px] font-bold text-[#FF1493] hover:text-[#d90f7f]">View trader</a>
        @endif
    </div>
@endif
