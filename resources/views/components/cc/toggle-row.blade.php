@props([
    'labelKey' => '',
    'descKey' => '',
    'model' => '', {{-- name of a boolean property on the surrounding x-data scope --}}
])
{{-- Labelled switch row (mirrors callcenter/react SettingsPage ToggleRow + SwitchToggle). --}}
<div class="flex items-center justify-between gap-4">
    <div>
        <p class="text-sm font-medium text-heading" x-text="$t('{{ $labelKey }}')"></p>
        <p class="text-xs text-muted" x-text="$t('{{ $descKey }}')"></p>
    </div>
    <button type="button" role="switch" :aria-checked="{{ $model }}" @click="{{ $model }} = !{{ $model }}"
        class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
        :class="{{ $model }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="{{ $model }} ? 'translate-x-6' : 'translate-x-1'"></span>
    </button>
</div>
