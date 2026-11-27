@props([
    'expr' => "''", {{-- Alpine expression evaluating to an agent status string --}}
    'size' => 'md',
    'pulse' => true,
])
{{-- Agent status dot (mirrors callcenter/react cc/StatusDot.tsx).
     Pass the status as an Alpine expression, e.g. expr="agent.status". --}}
@php($dim = $size === 'sm' ? 'h-2 w-2' : 'h-2.5 w-2.5')
<span x-data="{ get _s() { return {{ $expr }}; } }" class="relative inline-flex {{ $dim }}">
    <template x-if="{{ $pulse ? 'true' : 'false' }} && _s === 'on-call'">
        <span class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-75"
            :class="window.ccHelpers.agentDotColor(_s)"></span>
    </template>
    <span class="relative inline-flex rounded-full {{ $dim }}" :class="window.ccHelpers.agentDotColor(_s)"></span>
</span>
