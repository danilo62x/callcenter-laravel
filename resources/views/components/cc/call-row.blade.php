@props([
    'call' => 'call', {{-- Alpine expression for the call object --}}
    'compact' => false,
    'onClick' => null, {{-- Alpine @click expression (optional) --}}
])
{{-- A single call line (mirrors callcenter/react cc/CallRow.tsx). --}}
<button type="button" @if ($onClick) @click="{{ $onClick }}" @endif
    x-data="{ get __c() { return {{ $call }}; }, get __display() { return this.__c.contactName || this.__c.number; } }"
    class="flex w-full items-center gap-3 rounded-lg px-2 py-2.5 text-left transition hover:bg-gray-50 dark:hover:bg-white/5">
    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white"
        x-text="window.ccHelpers.initials(__c.contactName || '#')"></span>
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <x-cc.direction-icon expr="__c.direction" :size="14" />
            <p class="truncate text-sm font-medium text-heading" x-text="__display"></p>
        </div>
        <p class="truncate text-xs text-muted"
            x-text="__c.contactName ? __c.number : window.ccHelpers.formatTime(__c.startedAt)"></p>
    </div>
    <div class="shrink-0 text-right">
        @if ($compact)
            <span class="text-xs font-medium text-muted" x-text="window.ccHelpers.formatDuration(__c.duration)"></span>
        @else
            <x-cc.status-pill expr="__c.status" />
        @endif
    </div>
</button>
