<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($plans = [
        ['key' => 'starter', 'price' => 29, 'popular' => false],
        ['key' => 'pro', 'price' => 59, 'popular' => true],
        ['key' => 'enterprise', 'price' => 99, 'popular' => false],
    ])
    @php($feats = ['f1', 'f2', 'f3', 'f4'])
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('pricing.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('pricing.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach ($plans as $p)
                <div class="surface-card relative flex flex-col rounded-2xl border p-7 {{ $p['popular'] ? 'border-brand-500 shadow-theme-lg ring-1 ring-brand-500' : '' }}">
                    @if ($p['popular'])
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-brand-500 px-3 py-1 text-xs font-semibold text-white" x-text="$t('pricing.popular')"></span>
                    @endif
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('pricing.plans.{{ $p['key'] }}.name')"></h3>
                    <p class="mt-1 text-sm text-muted" x-text="$t('pricing.plans.{{ $p['key'] }}.desc')"></p>
                    <div class="mt-5 flex items-end gap-1">
                        <span class="text-4xl font-bold text-heading">${{ $p['price'] }}</span>
                        <span class="mb-1 text-sm text-muted" x-text="$t('pricing.perAgent')"></span>
                    </div>
                    <ul class="mt-6 flex-1 space-y-3">
                        @foreach ($feats as $f)
                            <li class="flex items-center gap-2 text-sm text-body">
                                <x-icon name="check-circle" :size="16" class="text-success-500" />
                                <span x-text="$t('pricing.plans.{{ $p['key'] }}.{{ $f }}')"></span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register') }}"
                        class="mt-7 flex h-11 items-center justify-center rounded-lg text-sm font-semibold transition {{ $p['popular'] ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' }}"
                        x-text="$t('pricing.cta')"></a>
                </div>
            @endforeach
        </div>
    </div>
</x-layout.public>
