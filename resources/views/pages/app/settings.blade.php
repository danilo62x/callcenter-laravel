<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [
        ['key' => 'profile', 'icon' => 'user'],
        ['key' => 'telephony', 'icon' => 'headset'],
        ['key' => 'queues', 'icon' => 'layers'],
        ['key' => 'notifications', 'icon' => 'bell'],
    ])
    <div x-data="{
        tab: 'profile',
        name: $store.auth.user?.name ?? '',
        email: $store.auth.user?.email ?? '',
        extension: $store.auth.user?.extension ?? '',
        autoAnswer: true,
        recording: true,
        queueAlerts: true,
        slaAlerts: true,
        campaignAlerts: false,
        myQueues: $store.cc.queues.slice(0, 2).map(q => q.id),
        toggleQueue(id) { this.myQueues = this.myQueues.includes(id) ? this.myQueues.filter(x => x !== id) : [...this.myQueues, id]; },
        saveProfile() { $store.auth.updateProfile({ name: this.name, email: this.email, extension: this.extension }); $store.ui.notifySuccess($t('settings.saved')); },
        save() { $store.ui.notifySuccess($t('settings.saved')); }
    }">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <div class="surface-card rounded-2xl border p-5 md:p-6">
            {{-- Tab nav --}}
            <div class="mb-6 flex flex-wrap gap-1 border-b border-themed">
                @foreach ($tabs as $t)
                    <button type="button" @click="tab = '{{ $t['key'] }}'"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === '{{ $t['key'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="{{ $t['icon'] }}" :size="16" />
                        <span x-text="$t('settings.tabs.{{ $t['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <div x-show="tab === 'profile'" class="max-w-xl space-y-5">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-500 text-lg font-bold text-white" x-text="window.ccHelpers.initials(name || '?')"></span>
                    <div>
                        <p class="text-base font-semibold text-heading" x-text="name"></p>
                        <p class="text-sm text-muted" x-text="$store.auth.user?.role"></p>
                    </div>
                </div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                    <input x-model="name" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" /></div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                    <input x-model="email" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" /></div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.extension')"></label>
                    <input x-model="extension" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" /></div>
                <button type="button" @click="saveProfile()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Telephony --}}
            <div x-show="tab === 'telephony'" x-cloak class="max-w-xl space-y-5">
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.telephony.sipServer')"></label>
                    <input value="sip.nimbuscall.com" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" /></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.telephony.extension')"></label>
                        <input x-model="extension" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" /></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.telephony.codec')"></label>
                        <select class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring">
                            <option value="opus">Opus</option><option value="g711">G.711</option><option value="g729">G.729</option>
                        </select></div>
                </div>
                <x-cc.toggle-row labelKey="settings.telephony.autoAnswer" descKey="settings.telephony.autoAnswerDesc" model="autoAnswer" />
                <x-cc.toggle-row labelKey="settings.telephony.recording" descKey="settings.telephony.recordingDesc" model="recording" />
                <button type="button" @click="save()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Queues --}}
            <div x-show="tab === 'queues'" x-cloak class="max-w-xl space-y-3">
                <p class="text-sm text-muted" x-text="$t('settings.queues.desc')"></p>
                <template x-for="q in $store.cc.queues" :key="q.id">
                    <div class="surface-card flex items-center justify-between rounded-xl border p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg text-white" :style="`background-color: ${q.color}`"><x-icon name="headset" :size="16" /></span>
                            <div>
                                <p class="text-sm font-medium text-heading" x-text="q.name"></p>
                                <p class="text-xs text-muted" x-text="q.agents + ' ' + $t('queues.agents').toLowerCase()"></p>
                            </div>
                        </div>
                        <button type="button" role="switch" :aria-checked="myQueues.includes(q.id)" @click="toggleQueue(q.id)"
                            class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
                            :class="myQueues.includes(q.id) ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="myQueues.includes(q.id) ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </div>
                </template>
            </div>

            {{-- Notifications --}}
            <div x-show="tab === 'notifications'" x-cloak class="max-w-xl space-y-5">
                <x-cc.toggle-row labelKey="settings.notifications.queueAlerts" descKey="settings.notifications.queueAlertsDesc" model="queueAlerts" />
                <x-cc.toggle-row labelKey="settings.notifications.slaAlerts" descKey="settings.notifications.slaAlertsDesc" model="slaAlerts" />
                <x-cc.toggle-row labelKey="settings.notifications.campaignAlerts" descKey="settings.notifications.campaignAlertsDesc" model="campaignAlerts" />
                <button type="button" @click="save()" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>
</x-layout.app>
