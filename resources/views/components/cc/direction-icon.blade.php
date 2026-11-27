@props([
    'expr' => "''", {{-- Alpine expression evaluating to a CallDirection string --}}
    'withLabel' => false,
    'size' => 16,
])
{{-- Inbound/outbound direction icon (mirrors callcenter/react cc/DirectionIcon.tsx). --}}
<span x-data="{ get _d() { return {{ $expr }}; }, get _in() { return this._d === 'inbound'; } }"
    class="inline-flex items-center gap-1.5"
    :class="_in ? 'text-success-600 dark:text-success-500' : 'text-brand-600 dark:text-brand-400'">
    <template x-if="_in"><x-icon name="phone-incoming" :size="$size" /></template>
    <template x-if="!_in"><x-icon name="phone-outgoing" :size="$size" /></template>
    @if ($withLabel)
        <span class="text-sm" x-text="$t('direction.' + _d)"></span>
    @endif
</span>
