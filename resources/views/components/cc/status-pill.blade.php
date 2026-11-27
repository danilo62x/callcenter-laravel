@props([
    'expr' => "''", {{-- Alpine expression evaluating to a CallStatus string --}}
])
{{-- Call status pill (mirrors callcenter/react cc/StatusPill.tsx) — soft badge + dot. --}}
<span x-data="{ get _s() { return {{ $expr }}; },
        get _c() { return window.ccHelpers.callStatusColor(this._s); },
        get _soft() { return {
            brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
            success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
            warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
            error: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
            gray: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
        }[this._c]; },
        get _dot() { return {
            brand: 'bg-brand-500', success: 'bg-success-500', warning: 'bg-warning-500',
            error: 'bg-error-500', gray: 'bg-gray-400',
        }[this._c]; } }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="_soft">
    <span class="h-1.5 w-1.5 rounded-full" :class="_dot"></span>
    <span x-text="$t('callStatus.' + _s)"></span>
</span>
