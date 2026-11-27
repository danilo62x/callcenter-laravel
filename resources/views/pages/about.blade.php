<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($stats = [
        ['value' => '4.2M', 'key' => 'calls'],
        ['value' => '850+', 'key' => 'clients'],
        ['value' => '14', 'key' => 'countries'],
        ['value' => '99.9%', 'key' => 'uptime'],
    ])
    @php($values = [
        ['icon' => 'headset', 'key' => 'v1'],
        ['icon' => 'pie-chart', 'key' => 'v2'],
        ['icon' => 'shield-check', 'key' => 'v3'],
    ])
    <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('about.subtitle')"></p>
        </div>

        <div class="surface-card mt-12 rounded-2xl border p-8">
            <h2 class="text-xl font-semibold text-heading" x-text="$t('about.missionTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('about.mission')"></p>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($stats as $s)
                <div class="surface-card rounded-2xl border p-5 text-center">
                    <p class="text-2xl font-bold text-heading sm:text-3xl">{{ $s['value'] }}</p>
                    <p class="mt-1 text-xs text-muted" x-text="$t('about.stats.{{ $s['key'] }}')"></p>
                </div>
            @endforeach
        </div>

        <h2 class="mt-16 text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($values as $v)
                <div class="surface-card rounded-2xl border p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $v['icon'] }}" :size="24" />
                    </span>
                    <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('about.values.{{ $v['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('about.values.{{ $v['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>
    </div>
</x-layout.public>
