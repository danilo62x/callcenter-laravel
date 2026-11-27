<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        statusOptions: ['available', 'paused', 'offline'],
        get me() { return $store.cc.agents.find(a => a.id === window.ccHelpers.currentAgentId) || $store.cc.agents[0]; },
        get ac() { return $store.cc.activeCall; },
        get history() {
            if (!this.ac || !this.ac.number) return [];
            return $store.cc.calls.filter(c => c.number === this.ac.number && c.id !== this.ac.id).slice(0, 4);
        },
        get nextInQueue() {
            return $store.cc.calls.filter(c => c.status === 'ringing' && c.direction === 'inbound').slice(0, 5);
        },
        queueName(id) { return window.ccHelpers.queueName($store.cc.queues, id); }
    }">
        <x-app.page-header title="softphone.title" subtitle="softphone.subtitle" />

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[380px_1fr]">
            {{-- Left: softphone + my status --}}
            <div class="space-y-5">
                <x-cc.softphone />

                <div class="surface-card rounded-2xl border p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white"
                            x-text="window.ccHelpers.initials(me.name)"></span>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-heading" x-text="me.name"></p>
                            <p class="flex items-center gap-1.5 text-xs text-muted">
                                <x-icon name="hash" :size="12" /> <span x-text="me.extension"></span>
                            </p>
                        </div>
                        <x-cc.status-dot expr="me.status" />
                    </div>
                    <p class="mt-4 mb-2 text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('softphone.myStatus')"></p>
                    <div class="flex gap-2">
                        <template x-for="s in statusOptions" :key="s">
                            <button type="button" @click="$store.cc.setAgentStatus(me.id, s)"
                                class="flex-1 rounded-lg border px-2 py-2 text-xs font-medium transition"
                                :class="me.status === s ? 'border-brand-300 bg-brand-50 text-brand-600 dark:border-brand-500/40 dark:bg-brand-500/15 dark:text-brand-400' : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-white/5'"
                                x-text="$t('statuses.' + s)"></button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Right: contact data, notes/disposition, next in queue --}}
            <div class="space-y-5">
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div class="surface-card rounded-2xl border p-5">
                        <h3 class="text-base font-semibold text-heading" x-text="$t('softphone.contactData')"></h3>
                        <template x-if="ac">
                            <div class="mt-4 flex items-center gap-3">
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-base font-bold text-white"
                                    x-text="window.ccHelpers.initials(ac.contactName || '#')"></span>
                                <div>
                                    <p class="text-base font-semibold text-heading" x-text="ac.contactName || $t('softphone.unknownContact')"></p>
                                    <p class="text-sm text-muted" x-text="ac.number"></p>
                                </div>
                            </div>
                        </template>
                        <template x-if="!ac">
                            <p class="mt-4 text-sm text-muted" x-text="$t('softphone.idle')"></p>
                        </template>

                        <div class="mt-5">
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('softphone.history')"></p>
                            <template x-if="history.length === 0">
                                <p class="text-sm text-muted" x-text="$t('softphone.noHistory')"></p>
                            </template>
                            <template x-if="history.length > 0">
                                <div class="-mx-2">
                                    <template x-for="c in history" :key="c.id">
                                        <x-cc.call-row call="c" :compact="true" />
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="surface-card rounded-2xl border p-5">
                        <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('disposition.label')"></h3>
                        <x-cc.disposition-form
                            disabled="!$store.cc.activeCall"
                            onSubmit="if ($store.cc.activeCall) $store.cc.setCallDisposition($store.cc.activeCall.id, d, n); $store.ui.notify($t('softphone.dispositionSaved'), 'success')" />
                    </div>
                </div>

                <div class="surface-card rounded-2xl border p-5">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('softphone.nextInQueue')"></h3>
                    <template x-if="nextInQueue.length === 0">
                        <p class="mt-4 text-sm text-muted" x-text="$t('softphone.queueEmpty')"></p>
                    </template>
                    <template x-if="nextInQueue.length > 0">
                        <ul class="mt-4 divide-y divide-themed">
                            <template x-for="c in nextInQueue" :key="c.id">
                                <li class="flex items-center gap-3 py-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-warning-50 text-warning-600 dark:bg-warning-500/15">
                                        <x-icon name="phone-incoming" :size="16" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="c.contactName || c.number"></p>
                                        <p class="text-xs text-muted"
                                            x-text="queueName(c.queueId) + ' · ' + $t('softphone.waitingSince') + ' ' + window.ccHelpers.formatDurationShort(c.waitTime)"></p>
                                    </div>
                                    <button type="button"
                                        @click="$store.cc.startCall(c.number, { contactName: c.contactName, direction: 'inbound', queueId: c.queueId })"
                                        class="flex h-9 items-center gap-1.5 rounded-lg bg-success-500 px-3 text-xs font-medium text-white transition hover:bg-success-600">
                                        <x-icon name="phone" :size="14" />
                                        <span x-text="$t('softphone.answer')"></span>
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
