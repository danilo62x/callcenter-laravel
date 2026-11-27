<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($features = [
        ['icon' => 'layers', 'key' => 'queues'],
        ['icon' => 'phone-outgoing', 'key' => 'dialer'],
        ['icon' => 'headset', 'key' => 'softphone'],
        ['icon' => 'activity', 'key' => 'metrics'],
        ['icon' => 'voicemail', 'key' => 'recording'],
        ['icon' => 'link', 'key' => 'integrations'],
    ])
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('landing.features.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('landing.features.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $f)
                <div class="surface-card rounded-2xl border p-6 transition hover:shadow-theme-md">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $f['icon'] }}" :size="24" />
                    </span>
                    <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('landing.features.items.{{ $f['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('landing.features.items.{{ $f['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-16 text-center">
            <a href="{{ route('register') }}" class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                <span x-text="$t('landing.cta.button')"></span><x-icon name="arrow-right" :size="18" />
            </a>
        </div>
    </div>
</x-layout.public>
