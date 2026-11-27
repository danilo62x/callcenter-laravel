<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        createOpen: false,
        selected: null,
        form: { name: '', total: 500, callerId: '+55 11 4000-0000', queueId: ($store.cc.queues[0]?.id ?? 1), startDate: new Date().toISOString().slice(0, 10) },
        errors: {},
        get campaigns() { return $store.cc.campaigns; },
        queueName(id) { return window.ccHelpers.queueName($store.cc.queues, id); },
        progress(c) { return window.ccHelpers.campaignProgress(c); },
        statusColor(s) { return { running: 'success', paused: 'warning', scheduled: 'brand', completed: 'gray' }[s] || 'gray'; },
        statusSoft(s) { return {
            brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
            success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
            warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
            gray: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
        }[this.statusColor(s)]; },
        statusDot(s) { return { brand: 'bg-brand-500', success: 'bg-success-500', warning: 'bg-warning-500', gray: 'bg-gray-400' }[this.statusColor(s)]; },
        outcomeSoft(o) { return {
            pending: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
            contacted: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
            converted: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
            failed: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
        }[o]; },
        outcomeDot(o) { return { pending: 'bg-gray-400', contacted: 'bg-brand-500', converted: 'bg-success-500', failed: 'bg-error-500' }[o]; },
        get selectedContacts() { return this.selected ? $store.cc.contacts.filter(c => c.campaignId === this.selected.id) : []; },
        submitCreate() {
            this.errors = {};
            if (!this.form.name) this.errors.name = $t('campaigns.form.errors.name');
            if (!this.form.total || Number(this.form.total) < 1) this.errors.total = $t('campaigns.form.errors.total');
            if (!this.form.callerId) this.errors.callerId = $t('campaigns.form.errors.callerId');
            if (Object.keys(this.errors).length) return;
            $store.cc.addCampaign({ name: this.form.name, status: 'scheduled', total: Number(this.form.total), queueId: Number(this.form.queueId), startDate: this.form.startDate, callerId: this.form.callerId });
            $store.ui.notify($t('campaigns.created'), 'success');
            this.createOpen = false;
            this.form = { name: '', total: 500, callerId: '+55 11 4000-0000', queueId: ($store.cc.queues[0]?.id ?? 1), startDate: new Date().toISOString().slice(0, 10) };
        }
    }">
        <x-app.page-header title="campaigns.title" subtitle="campaigns.subtitle">
            <x-slot:action>
                <button type="button" @click="createOpen = true"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('campaigns.newCampaign')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <template x-for="c in campaigns" :key="c.id">
                <div class="surface-card rounded-2xl border p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-heading" x-text="c.name"></h3>
                            <p class="mt-0.5 text-xs text-muted" x-text="queueName(c.queueId) + ' · ' + c.callerId + ' · ' + window.ccHelpers.formatDate(c.startDate)"></p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="statusSoft(c.status)">
                            <span class="h-1.5 w-1.5 rounded-full" :class="statusDot(c.status)"></span>
                            <span x-text="$t('campaignStatus.' + c.status)"></span>
                        </span>
                    </div>

                    <div class="mt-5">
                        <div class="mb-1.5 flex items-center justify-between text-xs">
                            <span class="text-muted" x-text="$t('campaigns.progress')"></span>
                            <span class="font-medium text-heading" x-text="window.ccHelpers.formatNumber(c.dialed) + ' / ' + window.ccHelpers.formatNumber(c.total) + ' (' + window.ccHelpers.percent(progress(c).progress) + ')'"></span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                            <div class="h-full rounded-full bg-brand-500" :style="`width: ${progress(c).progress}%`"></div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                        <div>
                            <p class="text-xs text-muted" x-text="$t('campaigns.conversion')"></p>
                            <p class="text-lg font-bold text-success-600 dark:text-success-500" x-text="window.ccHelpers.percent(progress(c).conversion)"></p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="selected = c"
                                class="rounded-lg border border-themed px-3 py-2 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.details')"></button>
                            <template x-if="c.status === 'running'">
                                <button type="button" @click="$store.cc.pauseCampaign(c.id); $store.ui.notify($t('campaigns.paused'), 'warning')"
                                    class="flex items-center gap-1.5 rounded-lg border border-themed px-3 py-2 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="pause" :size="14" /> <span x-text="$t('campaigns.pause')"></span>
                                </button>
                            </template>
                            <template x-if="c.status !== 'running' && c.status !== 'completed'">
                                <button type="button" @click="$store.cc.startCampaign(c.id); $store.ui.notify($t('campaigns.started'), 'success')"
                                    class="flex items-center gap-1.5 rounded-lg bg-success-500 px-3 py-2 text-xs font-medium text-white transition hover:bg-success-600">
                                    <x-icon name="play" :size="14" /> <span x-text="$t('campaigns.start')"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Create campaign modal --}}
        <div x-show="createOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="createOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="createOpen = false" x-transition.opacity></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('campaigns.newCampaign')"></h3>
                    <button type="button" @click="createOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="submitCreate()" class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaigns.form.name')"></label>
                        <input x-model="form.name" placeholder="Black Friday 2026" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" />
                        <p x-show="errors.name" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaigns.form.total')"></label>
                            <input x-model="form.total" type="number" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" />
                            <p x-show="errors.total" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.total"></p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaigns.form.callerId')"></label>
                            <input x-model="form.callerId" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" />
                            <p x-show="errors.callerId" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.callerId"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaigns.form.queue')"></label>
                            <select x-model="form.queueId" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring">
                                <template x-for="q in $store.cc.queues" :key="q.id">
                                    <option :value="q.id" x-text="q.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaigns.form.startDate')"></label>
                            <input x-model="form.startDate" type="date" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="createOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.create')"></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Campaign contacts modal --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null" x-transition.opacity></div>
            <div class="surface-card relative w-full max-w-2xl rounded-2xl border p-6 shadow-theme-xl" x-transition x-show="selected">
                <div class="mb-4 flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-heading" x-text="selected?.name"></h3>
                        <p class="text-sm text-muted" x-text="$t('campaigns.contactsTitle')"></p>
                    </div>
                    <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="pb-2 pr-4 font-medium" x-text="$t('calls.columns.contact')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('softphone.dialPlaceholder')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('calls.columns.status')"></th>
                                <th class="pb-2 text-right font-medium" x-text="$t('campaigns.dialed')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="ct in selectedContacts" :key="ct.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-2.5 pr-4 font-medium text-heading" x-text="ct.name"></td>
                                    <td class="py-2.5 pr-4 text-muted" x-text="ct.number"></td>
                                    <td class="py-2.5 pr-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="outcomeSoft(ct.outcome)">
                                            <span class="h-1.5 w-1.5 rounded-full" :class="outcomeDot(ct.outcome)"></span>
                                            <span x-text="$t('outcome.' + ct.outcome)"></span>
                                        </span>
                                    </td>
                                    <td class="py-2.5 text-right text-muted" x-text="ct.attempts"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
