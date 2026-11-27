<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get calls() { return $store.cc.calls; },
        get queues() { return $store.cc.queues; },
        get agents() { return $store.cc.agents; },
        get m() { return window.ccHelpers.computeMetrics(this.calls, this.queues, this.agents); },
        get qStats() { return window.ccHelpers.queueStats(this.queues, this.calls); },
        get liveAgents() {
            return [...this.agents].sort((a, b) => window.ccHelpers.statusOrder(a.status) - window.ccHelpers.statusOrder(b.status)).slice(0, 6);
        }
    }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-500/15"><x-icon name="phone" :size="22" class="text-brand-500" /></div>
                <div class="mt-5 flex items-end justify-between">
                    <div><span class="text-sm text-muted" x-text="$t('dashboard.kpis.callsToday')"></span>
                        <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="m.callsToday"></h4></div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                        <x-icon name="arrow-up" :size="12" :strokeWidth="2.5" /> 8%</span>
                </div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-warning-50 dark:bg-warning-500/15"><x-icon name="clock" :size="22" class="text-warning-600" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('dashboard.kpis.waiting')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="m.waiting"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-light-50 dark:bg-blue-light-500/15"><x-icon name="headset" :size="22" class="text-blue-light-500" /></div>
                <div class="mt-5"><span class="text-sm text-muted" x-text="$t('dashboard.kpis.aht')"></span>
                    <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="window.ccHelpers.formatDurationShort(m.aht)"></h4></div>
            </div>
            <div class="rounded-2xl border border-themed surface-card p-5 shadow-theme-sm md:p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 dark:bg-success-500/15"><x-icon name="check-circle" :size="22" class="text-success-600" /></div>
                <div class="mt-5 flex items-end justify-between">
                    <div><span class="text-sm text-muted" x-text="$t('dashboard.kpis.serviceLevel')"></span>
                        <h4 class="mt-2 font-bold text-heading text-title-sm" x-text="window.ccHelpers.percent(m.serviceLevel)"></h4></div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                        <x-icon name="arrow-up" :size="12" :strokeWidth="2.5" /> 3%</span>
                </div>
            </div>
        </div>

        {{-- Charts row 1: by-hour area + direction donut --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.byHourTitle')"></h3>
                <p class="text-sm text-muted" x-text="$t('dashboard.byHourSubtitle')"></p>
                <div class="mt-4" x-data="byHourChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.directionTitle')"></h3>
                <div class="mt-4" x-data="directionChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Charts row 2: queue donut + live queues --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.queueTitle')"></h3>
                <div class="mt-4" x-data="queueChart()" x-init="render()" x-ref="el"></div>
            </div>

            <div class="xl:col-span-2">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.liveQueues')"></h3>
                    <a href="{{ route('app.queues') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <template x-for="s in qStats.slice(0, 4)" :key="s.queue.id">
                        <x-cc.queue-card queue="s.queue" />
                    </template>
                </div>
            </div>
        </div>

        {{-- Live agents --}}
        <div class="mt-5">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.liveAgents')"></h3>
                <a href="{{ route('app.agents') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="a in liveAgents" :key="a.id">
                    <x-cc.agent-card agent="a" queueNameExpr="window.ccHelpers.queueName($store.cc.queues, a.queueId)" />
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function byHourChart() {
                return {
                    render() {
                        const base = chartBase();
                        const hours = window.ccHelpers.callsByHour();
                        new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#12b76a', '#465fff'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: hours.map(h => h.hour) },
                            series: [
                                { name: $t('direction.inbound'), data: hours.map(h => h.inbound) },
                                { name: $t('direction.outbound'), data: hours.map(h => h.outbound) },
                            ],
                        }).render();
                    },
                };
            }

            function directionChart() {
                return {
                    render() {
                        const base = chartBase();
                        const dir = window.ccHelpers.byDirection(Alpine.store('cc').calls);
                        new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            colors: ['#12b76a', '#465fff'],
                            legend: { ...base.legend, show: true, position: 'bottom' },
                            labels: [$t('direction.inbound'), $t('direction.outbound')],
                            series: [dir.inbound, dir.outbound],
                            plotOptions: { pie: { donut: { size: '68%' } } },
                        }).render();
                    },
                };
            }

            function queueChart() {
                return {
                    render() {
                        const base = chartBase();
                        const queues = Alpine.store('cc').queues;
                        const calls = Alpine.store('cc').calls;
                        new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            colors: queues.map(q => q.color),
                            legend: { ...base.legend, show: true, position: 'bottom' },
                            labels: queues.map(q => q.name),
                            series: queues.map(q => calls.filter(c => c.queueId === q.id).length),
                            plotOptions: { pie: { donut: { size: '68%' } } },
                        }).render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
