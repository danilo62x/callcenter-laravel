@props([
    'queue' => 'queue', {{-- Alpine expression for the queue object --}}
])
{{-- Queue card with SLA bar (mirrors callcenter/react cc/QueueCard.tsx). --}}
<div x-data="{ get __q() { return {{ $queue }}; } }" class="surface-card rounded-2xl border p-5">
    <div class="flex items-start justify-between">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl text-white" :style="`background-color: ${__q.color}`">
                <x-icon name="headset" :size="20" />
            </span>
            <div>
                <p class="text-sm font-semibold text-heading" x-text="__q.name"></p>
                <p class="text-xs text-muted" x-text="__q.agents + ' ' + $t('queues.agents').toLowerCase()"></p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-2xl font-bold text-heading" x-text="__q.waiting"></p>
            <p class="text-xs text-muted" x-text="$t('queues.waiting').toLowerCase()"></p>
        </div>
    </div>

    <div class="mt-4">
        <div class="mb-1.5 flex items-center justify-between text-xs">
            <span class="text-muted" x-text="$t('queues.serviceLevel')"></span>
            <span class="font-medium text-heading" x-text="window.ccHelpers.percent(__q.serviceLevel)"></span>
        </div>
        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
            <div class="h-full rounded-full" :class="window.ccHelpers.slaColor(__q.serviceLevel)" :style="`width: ${__q.serviceLevel}%`"></div>
        </div>
    </div>

    <div class="mt-4 flex items-center justify-between border-t border-themed pt-3 text-xs text-muted">
        <span class="inline-flex items-center gap-1">
            <x-icon name="clock" :size="13" />
            <span x-text="$t('queues.longestWait') + ': ' + (__q.longestWait ? window.ccHelpers.formatDurationShort(__q.longestWait) : '—')"></span>
        </span>
        <span x-text="'SLA < ' + __q.slaTarget + 's'"></span>
    </div>
</div>
