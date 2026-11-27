<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($statuses = ['ringing', 'in-progress', 'completed', 'abandoned', 'missed'])
    <div x-data="{
        page: 1,
        pageSize: 10,
        selected: null,
        get filters() { return $store.cc.callFilters; },
        get rows() { return window.ccHelpers.filterCalls($store.cc.calls, this.filters); },
        get paged() { return window.ccHelpers.paginate(this.rows, this.page, this.pageSize); },
        agentName(id) { return window.ccHelpers.agentName($store.cc.agents, id); },
        queueName(id) { return window.ccHelpers.queueName($store.cc.queues, id); },
        setFilter(patch) { $store.cc.setCallFilters(patch); this.page = 1; },
        saveDisposition(d, n) {
            if (!this.selected) return;
            $store.cc.setCallDisposition(this.selected.id, d, n);
            this.selected = { ...this.selected, disposition: d, notes: n };
            $store.ui.notify($t('softphone.dispositionSaved'), 'success');
        }
    }">
        <x-app.page-header title="calls.title" subtitle="calls.subtitle" />

        {{-- Filter bar --}}
        <div class="surface-card mb-5 flex flex-wrap items-center gap-3 rounded-xl border p-4">
            <span class="flex items-center gap-1.5 text-sm font-medium text-muted"><x-icon name="filter" :size="16" /></span>
            <select class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring"
                :value="filters.direction" @change="setFilter({ direction: $event.target.value })">
                <option value="" x-text="$t('calls.filters.direction') + ': ' + $t('common.all')"></option>
                <option value="inbound" x-text="$t('direction.inbound')"></option>
                <option value="outbound" x-text="$t('direction.outbound')"></option>
            </select>
            <select class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring"
                :value="filters.status" @change="setFilter({ status: $event.target.value })">
                <option value="" x-text="$t('calls.filters.status') + ': ' + $t('common.all')"></option>
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" x-text="$t('callStatus.{{ $s }}')"></option>
                @endforeach
            </select>
            <select class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring"
                :value="filters.queueId" @change="setFilter({ queueId: $event.target.value })">
                <option value="" x-text="$t('calls.filters.queue') + ': ' + $t('common.all')"></option>
                <template x-for="q in $store.cc.queues" :key="q.id">
                    <option :value="q.id" x-text="q.name"></option>
                </template>
            </select>
            <select class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring"
                :value="filters.period" @change="setFilter({ period: $event.target.value })">
                <option value="" x-text="$t('calls.filters.period') + ': ' + $t('common.all')"></option>
                <option value="today" x-text="$t('common.today')"></option>
                <option value="7d" x-text="$t('common.last7')"></option>
                <option value="30d" x-text="$t('common.last30')"></option>
            </select>
            <button type="button" @click="$store.cc.resetCallFilters(); page = 1"
                class="ml-auto rounded-lg border border-themed px-3 py-2 text-sm text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.clear')"></button>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('calls.columns.contact')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('calls.columns.direction')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('calls.columns.agent')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('calls.columns.queue')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('calls.columns.status')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('calls.columns.duration')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('calls.columns.time')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="c in paged.rows" :key="c.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white" x-text="window.ccHelpers.initials(c.contactName || '#')"></span>
                                        <div>
                                            <p class="font-medium text-heading" x-text="c.contactName || $t('calls.noContact')"></p>
                                            <p class="text-xs text-muted" x-text="c.number"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3"><x-cc.direction-icon expr="c.direction" :withLabel="true" /></td>
                                <td class="px-5 py-3" x-text="agentName(c.agentId)"></td>
                                <td class="px-5 py-3" x-text="queueName(c.queueId)"></td>
                                <td class="px-5 py-3"><x-cc.status-pill expr="c.status" /></td>
                                <td class="px-5 py-3 font-mono text-xs" x-text="window.ccHelpers.formatDuration(c.duration)"></td>
                                <td class="px-5 py-3" x-text="window.ccHelpers.formatTime(c.startedAt)"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="selected = c" class="text-brand-600 hover:text-brand-700" :aria-label="$t('common.details')">
                                        <x-icon name="chevron-right" :size="18" />
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="paged.rows.length === 0">
                            <tr><td colspan="8" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="paged.total > pageSize">
                <span class="text-muted" x-text="$t('common.showing', { from: (paged.page - 1) * pageSize + 1, to: Math.min(paged.page * pageSize, paged.total), total: paged.total })"></span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="page = Math.max(1, page - 1)" :disabled="paged.page <= 1"
                        class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                    <button type="button" @click="page = Math.min(paged.pageCount, page + 1)" :disabled="paged.page >= paged.pageCount"
                        class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.next')"></button>
                </div>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null" x-transition.opacity></div>
            <div class="surface-card absolute right-0 top-0 flex h-full w-full max-w-lg flex-col border-l shadow-theme-xl"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
                <div class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('calls.detailTitle')"></h3>
                    <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="flex-1 overflow-y-auto p-5" x-show="selected">
                    <template x-if="selected">
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-base font-bold text-white" x-text="window.ccHelpers.initials(selected.contactName || '#')"></span>
                                <div class="flex-1">
                                    <p class="text-lg font-semibold text-heading" x-text="selected.contactName || $t('calls.noContact')"></p>
                                    <p class="text-sm text-muted" x-text="selected.number"></p>
                                </div>
                                <x-cc.direction-icon expr="selected.direction" :size="22" />
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div class="surface-card rounded-lg border p-3"><p class="text-xs text-muted" x-text="$t('calls.columns.status')"></p><div class="mt-1 font-medium text-heading"><x-cc.status-pill expr="selected.status" /></div></div>
                                <div class="surface-card rounded-lg border p-3"><p class="text-xs text-muted" x-text="$t('calls.columns.queue')"></p><div class="mt-1 font-medium text-heading" x-text="queueName(selected.queueId)"></div></div>
                                <div class="surface-card rounded-lg border p-3"><p class="text-xs text-muted" x-text="$t('calls.columns.agent')"></p><div class="mt-1 font-medium text-heading" x-text="agentName(selected.agentId)"></div></div>
                                <div class="surface-card rounded-lg border p-3"><p class="text-xs text-muted" x-text="$t('calls.columns.duration')"></p><div class="mt-1 font-medium text-heading font-mono" x-text="window.ccHelpers.formatDuration(selected.duration)"></div></div>
                                <div class="surface-card rounded-lg border p-3"><p class="text-xs text-muted" x-text="$t('calls.waitTime')"></p><div class="mt-1 font-medium text-heading font-mono" x-text="window.ccHelpers.formatDuration(selected.waitTime)"></div></div>
                                <div class="surface-card rounded-lg border p-3"><p class="text-xs text-muted" x-text="$t('calls.columns.time')"></p><div class="mt-1 font-medium text-heading" x-text="window.ccHelpers.formatTime(selected.startedAt)"></div></div>
                            </div>

                            <template x-if="selected.hasRecording">
                                <div>
                                    <p class="mb-2 text-sm font-medium text-heading" x-text="$t('calls.recording')"></p>
                                    <x-cc.recording-player duration="selected.duration" />
                                </div>
                            </template>

                            <div>
                                <p class="mb-2 text-sm font-medium text-heading" x-text="$t('calls.transcript')"></p>
                                <pre class="surface-card whitespace-pre-wrap rounded-xl border p-4 text-xs leading-relaxed text-muted" x-text="$t('calls.transcriptMock')"></pre>
                            </div>

                            <div>
                                <p class="mb-3 text-sm font-medium text-heading" x-text="$t('disposition.label')"></p>
                                <template x-if="selected.disposition">
                                    <div class="mb-3">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-success-50 px-2.5 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                            <x-icon name="check" :size="12" /> <span x-text="$t('disposition.' + selected.disposition)"></span>
                                        </span>
                                    </div>
                                </template>
                                <x-cc.disposition-form
                                    initialDisposition="selected.disposition"
                                    initialNotes="selected.notes"
                                    onSubmit="saveDisposition(d, n)" />
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
