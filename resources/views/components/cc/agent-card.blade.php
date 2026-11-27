@props([
    'agent' => 'agent', {{-- Alpine expression for the agent object --}}
    'queueNameExpr' => 'null', {{-- Alpine expression for the queue name (or null) --}}
])
{{-- Live agent card (mirrors callcenter/react cc/AgentCard.tsx). --}}
<div x-data="{ get __a() { return {{ $agent }}; }, get __qn() { return {{ $queueNameExpr }}; } }"
    class="surface-card flex items-center gap-3 rounded-xl border p-3">
    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white"
        x-text="window.ccHelpers.initials(__a.name)"></span>
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <p class="truncate text-sm font-semibold text-heading" x-text="__a.name"></p>
            <x-cc.status-dot expr="__a.status" size="sm" />
        </div>
        <p class="text-xs text-muted">
            <span x-text="$t('statuses.' + __a.status)"></span><span x-show="__qn" x-text="__qn ? ' · ' + __qn : ''"></span>
        </p>
    </div>
    <div class="hidden shrink-0 text-right sm:block">
        <span class="flex items-center justify-end gap-1 text-xs text-muted">
            <x-icon name="hash" :size="12" /> <span x-text="__a.extension"></span>
        </span>
        <span class="text-xs text-muted"
            x-text="__a.callsToday + ' · ' + (__a.aht ? window.ccHelpers.formatDurationShort(__a.aht) : '—')"></span>
    </div>
</div>
