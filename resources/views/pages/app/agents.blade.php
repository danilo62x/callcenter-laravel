<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($statuses = ['available', 'on-call', 'paused', 'offline'])
    <div x-data="{
        get agents() { return $store.cc.agents; },
        get stats() { return window.ccHelpers.agentStats(this.agents); },
        queueName(id) { return window.ccHelpers.queueName($store.cc.queues, id); },
        changeStatus(id, s) {
            $store.cc.setAgentStatus(id, s);
            $store.ui.notify($t('agents.statusChanged', { status: $t('statuses.' + s) }), 'success');
        }
    }">
        <x-app.page-header title="agents.title" subtitle="agents.subtitle" />

        <div class="grid grid-cols-2 gap-5 sm:grid-cols-4">
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 dark:bg-success-500/15"><x-icon name="users" :size="22" class="text-success-600" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('statuses.available')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="stats.available"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-500/15"><x-icon name="phone" :size="22" class="text-brand-500" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('statuses.on-call')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="stats.onCall"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-warning-50 dark:bg-warning-500/15"><x-icon name="pause" :size="22" class="text-warning-600" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('statuses.paused')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="stats.paused"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-error-50 dark:bg-error-500/15"><x-icon name="phone-off" :size="22" class="text-error-500" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('statuses.offline')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="stats.offline"></h4></div>
            </div>
        </div>

        <div class="mt-6 surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('agents.columns.agent')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('agents.columns.extension')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('agents.columns.status')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('agents.columns.queue')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('agents.columns.calls')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('agents.columns.aht')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('agents.setStatus')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="a in agents" :key="a.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white" x-text="window.ccHelpers.initials(a.name)"></span>
                                        <div>
                                            <p class="font-medium text-heading" x-text="a.name"></p>
                                            <p class="text-xs text-muted" x-text="a.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="flex items-center gap-1 font-mono text-xs text-muted"><x-icon name="hash" :size="12" /> <span x-text="a.extension"></span></span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-2">
                                        <x-cc.status-dot expr="a.status" size="sm" />
                                        <span class="text-sm" x-text="$t('statuses.' + a.status)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3" x-text="queueName(a.queueId)"></td>
                                <td class="px-5 py-3" x-text="a.callsToday"></td>
                                <td class="px-5 py-3" x-text="a.aht ? window.ccHelpers.formatDurationShort(a.aht) : '—'"></td>
                                <td class="px-5 py-3">
                                    <select :value="a.status" @change="changeStatus(a.id, $event.target.value)"
                                        class="h-9 rounded-lg border border-themed bg-transparent px-2 text-xs text-body focus-ring">
                                        @foreach ($statuses as $s)
                                            <option value="{{ $s }}" x-text="$t('statuses.{{ $s }}')"></option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.app>
