<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        get queues() { return $store.cc.queues; },
        get agents() { return $store.cc.agents; },
        get totalWaiting() { return this.queues.reduce((s, q) => s + q.waiting, 0); },
        get avgSla() { return this.queues.length ? Math.round(this.queues.reduce((s, q) => s + q.serviceLevel, 0) / this.queues.length) : 0; },
        get stats() { return window.ccHelpers.agentStats(this.agents); }
    }">
        <x-app.page-header title="queues.title" subtitle="queues.subtitle" />

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-warning-50 dark:bg-warning-500/15"><x-icon name="clock" :size="22" class="text-warning-600" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('queues.waiting')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="totalWaiting"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 dark:bg-success-500/15"><x-icon name="check-circle" :size="22" class="text-success-600" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('queues.serviceLevel')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="window.ccHelpers.percent(avgSla)"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-500/15"><x-icon name="users" :size="22" class="text-brand-500" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('statuses.available')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="stats.available"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-light-50 dark:bg-blue-light-500/15"><x-icon name="phone" :size="22" class="text-blue-light-500" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('statuses.on-call')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="stats.onCall"></h4></div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="q in queues" :key="q.id">
                <x-cc.queue-card queue="q" />
            </template>
        </div>
    </div>
</x-layout.app>
