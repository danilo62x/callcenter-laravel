{{-- Fake softphone: dial pad + active-call controls (mirrors callcenter/react cc/Softphone.tsx).
     All call state lives in the cc store; the controls toggle store flags and a live timer ticks. --}}
<div x-data="softphone()" x-init="init()" class="surface-card rounded-2xl border p-6">
    {{-- Active call view --}}
    <template x-if="active && ac.status !== 'ended'">
        <div class="text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                <x-icon name="phone-call" :size="28" />
            </span>
            <p class="mt-4 text-lg font-semibold text-heading" x-text="ac.contactName || ac.number"></p>
            <p class="text-sm text-muted" x-text="ac.contactName ? ac.number : ''"></p>

            <div class="mt-3 flex items-center justify-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-sm font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-brand-500"></span>
                    <span x-text="ac.onHold ? $t('softphone.onHold') : $t('softphone.onCall')"></span>
                </span>
                <span class="font-mono text-sm text-heading" x-text="window.ccHelpers.formatDuration(elapsed)"></span>
            </div>

            <div class="mt-6 grid grid-cols-3 gap-3">
                <button type="button" @click="$store.cc.toggleMute()"
                    class="flex flex-col items-center gap-1.5 rounded-xl border px-2 py-3 text-xs font-medium transition"
                    :class="ac.muted ? 'border-brand-300 bg-brand-50 text-brand-600 dark:border-brand-500/40 dark:bg-brand-500/15 dark:text-brand-400' : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-white/5'">
                    <template x-if="ac.muted"><x-icon name="mic-off" :size="20" /></template>
                    <template x-if="!ac.muted"><x-icon name="mic" :size="20" /></template>
                    <span x-text="ac.muted ? $t('softphone.unmute') : $t('softphone.mute')"></span>
                </button>
                <button type="button" @click="$store.cc.toggleHold()"
                    class="flex flex-col items-center gap-1.5 rounded-xl border px-2 py-3 text-xs font-medium transition"
                    :class="ac.onHold ? 'border-brand-300 bg-brand-50 text-brand-600 dark:border-brand-500/40 dark:bg-brand-500/15 dark:text-brand-400' : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-white/5'">
                    <x-icon name="pause" :size="20" />
                    <span x-text="ac.onHold ? $t('softphone.resume') : $t('softphone.hold')"></span>
                </button>
                <button type="button" @click="$store.ui.notify($t('softphone.transfer'), 'info')"
                    class="flex flex-col items-center gap-1.5 rounded-xl border border-themed px-2 py-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-white/5">
                    <x-icon name="transfer" :size="20" />
                    <span x-text="$t('softphone.transfer')"></span>
                </button>
            </div>

            <button type="button" @click="$store.cc.endCall(); $store.ui.notify($t('softphone.ended'), 'warning')"
                class="mt-4 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-error-500 text-sm font-semibold text-white transition hover:bg-error-600">
                <x-icon name="phone-off" :size="18" />
                <span x-text="$t('softphone.end')"></span>
            </button>
        </div>
    </template>

    {{-- Ended view --}}
    <template x-if="active && ac.status === 'ended'">
        <div class="text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 text-gray-500 dark:bg-gray-800">
                <x-icon name="phone-off" :size="28" />
            </span>
            <p class="mt-4 text-lg font-semibold text-heading" x-text="$t('softphone.ended')"></p>
            <p class="text-sm text-muted" x-text="ac.contactName || ac.number"></p>
            <button type="button" @click="$store.cc.clearActiveCall(); dialed = ''"
                class="mt-5 flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="dialpad" :size="18" />
                <span x-text="$t('softphone.dialPlaceholder')"></span>
            </button>
        </div>
    </template>

    {{-- Idle dial pad --}}
    <template x-if="!active">
        <div>
            <div class="flex items-center rounded-xl border border-themed bg-gray-50 px-4 py-3 dark:bg-gray-900">
                <input x-model="dialed" @input="dialed = dialed.replace(/[^0-9*#+]/g, '').slice(0, 20)"
                    :placeholder="$t('softphone.dialPlaceholder')" @keydown.enter="placeCall()"
                    class="w-full bg-transparent text-center text-2xl font-semibold tracking-widest text-heading outline-none placeholder:text-base placeholder:font-normal placeholder:tracking-normal placeholder:text-muted" />
                <button type="button" x-show="dialed" @click="dialed = dialed.slice(0, -1)"
                    class="ml-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="backspace">
                    <x-icon name="backspace" :size="20" />
                </button>
            </div>

            <div class="mt-5 grid grid-cols-3 gap-3">
                <template x-for="k in keys" :key="k">
                    <button type="button" @click="dialed = (dialed + k).slice(0, 20)"
                        class="flex h-14 items-center justify-center rounded-xl border border-themed text-xl font-semibold text-heading transition hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-brand-500/10"
                        x-text="k"></button>
                </template>
            </div>

            <button type="button" @click="placeCall()" :disabled="!dialed"
                class="mt-5 flex h-13 w-full items-center justify-center gap-2 rounded-xl bg-success-500 py-3 text-sm font-semibold text-white transition hover:bg-success-600 disabled:cursor-not-allowed disabled:opacity-40">
                <x-icon name="phone" :size="18" />
                <span x-text="$t('softphone.call')"></span>
            </button>
        </div>
    </template>
</div>
@once
    @push('scripts')
        <script>
            function softphone() {
                return {
                    dialed: '',
                    keys: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '*', '0', '#'],
                    now: Date.now(),
                    timer: null,
                    init() {
                        this.timer = setInterval(() => { this.now = Date.now(); }, 1000);
                    },
                    get ac() { return $store.cc.activeCall; },
                    get active() { return this.ac && this.ac.status !== null; },
                    get elapsed() {
                        if (!this.ac) return 0;
                        if (this.ac.onHold) return Math.max(0, Math.round((this.holdAt() - this.ac.connectedAt) / 1000));
                        return Math.max(0, Math.round((this.now - this.ac.connectedAt) / 1000));
                    },
                    holdAt() { return this.now; },
                    placeCall() {
                        if (!this.dialed) return;
                        $store.cc.startCall(this.dialed, { direction: 'outbound' });
                        $store.ui.notify($t('softphone.callStarted'), 'success');
                    },
                };
            }
        </script>
    @endpush
@endonce
