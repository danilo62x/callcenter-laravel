@props([
    'initialDisposition' => "''", {{-- Alpine expression --}}
    'initialNotes' => "''", {{-- Alpine expression --}}
    'onSubmit' => '', {{-- Alpine expression: receives (disposition, notes) --}}
    'disabled' => 'false', {{-- Alpine expression --}}
])
{{-- Wrap-up form: disposition (tabulação) + notes (mirrors callcenter/react cc/DispositionForm.tsx). --}}
@php($options = ['sale', 'callback', 'resolved', 'not-interested', 'no-answer', 'voicemail'])
<form x-data="{ disposition: {{ $initialDisposition }} || '', notes: {{ $initialNotes }} || '', error: '',
        get isDisabled() { return {{ $disabled }}; },
        submit() {
            if (!this.disposition) { this.error = $t('disposition.placeholder'); return; }
            this.error = '';
            const onSubmit = (d, n) => { {{ $onSubmit }} };
            onSubmit(this.disposition, this.notes);
        } }"
    @submit.prevent="submit()" class="space-y-4">
    <div>
        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('disposition.label')"></label>
        <select x-model="disposition" :disabled="isDisabled"
            class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring disabled:cursor-not-allowed disabled:opacity-50">
            <option value="" x-text="$t('disposition.placeholder')"></option>
            @foreach ($options as $o)
                <option value="{{ $o }}" x-text="$t('disposition.{{ $o }}')"></option>
            @endforeach
        </select>
        <p x-show="error" x-cloak class="mt-1 text-xs text-error-500" x-text="error"></p>
    </div>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('softphone.notes')"></label>
        <textarea x-model="notes" rows="4" :disabled="isDisabled" :placeholder="$t('softphone.notesPlaceholder')"
            class="w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body focus-ring disabled:cursor-not-allowed disabled:opacity-50"></textarea>
    </div>

    <button type="submit" :disabled="isDisabled"
        class="flex h-10 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring disabled:cursor-not-allowed disabled:opacity-50">
        <x-icon name="check" :size="16" />
        <span x-text="$t('softphone.saveDisposition')"></span>
    </button>
</form>
