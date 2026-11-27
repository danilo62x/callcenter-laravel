@props([
    'duration' => '0', {{-- Alpine expression for total recording length in seconds --}}
])
{{-- Mock recording player: waveform + play/seek (mirrors callcenter/react cc/RecordingPlayer.tsx). --}}
<div x-data="recordingPlayer(() => ({{ $duration }}))" x-init="init()" class="surface-card rounded-xl border p-4">
    <div class="flex items-center gap-3">
        <button type="button" @click="toggle()"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-500 text-white transition hover:bg-brand-600"
            :aria-label="$t('calls.playRecording')">
            <template x-if="playing"><x-icon name="pause" :size="18" /></template>
            <template x-if="!playing"><x-icon name="play" :size="18" /></template>
        </button>

        <div class="relative flex h-10 flex-1 items-center gap-[2px] overflow-hidden" role="slider" :aria-valuenow="Math.round(progress)"
            @click="seek($event)">
            <template x-for="(h, i) in bars" :key="i">
                <span class="w-full rounded-full"
                    :class="(i / bars.length) * 100 <= progress ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-700'"
                    :style="`height: ${h}%`"></span>
            </template>
        </div>

        <span class="shrink-0 font-mono text-xs text-muted"
            x-text="window.ccHelpers.formatDuration(pos) + ' / ' + window.ccHelpers.formatDuration(duration)"></span>
    </div>
</div>
@once
    @push('scripts')
        <script>
            function recordingPlayer(getDuration) {
                return {
                    playing: false,
                    pos: 0,
                    timer: null,
                    bars: Array.from({ length: 48 }, (_, i) => 25 + Math.round(Math.abs(Math.sin(i * 1.7) * 70))),
                    init() { this.duration = getDuration(); },
                    duration: 0,
                    get progress() { return this.duration ? (this.pos / this.duration) * 100 : 0; },
                    toggle() {
                        if (this.pos >= this.duration) this.pos = 0;
                        this.playing = !this.playing;
                        if (this.timer) { clearInterval(this.timer); this.timer = null; }
                        if (this.playing) {
                            this.timer = setInterval(() => {
                                if (this.pos >= this.duration) { this.playing = false; this.pos = this.duration; clearInterval(this.timer); this.timer = null; return; }
                                this.pos += 1;
                            }, 250);
                        }
                    },
                    seek(e) {
                        const rect = e.currentTarget.getBoundingClientRect();
                        const ratio = (e.clientX - rect.left) / rect.width;
                        this.pos = Math.round(ratio * this.duration);
                    },
                };
            }
        </script>
    @endpush
@endonce
