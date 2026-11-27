<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 text-center" style="background-color: var(--tx-body-bg)" x-data>
        <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
            <x-icon name="phone-off" :size="36" />
        </span>
        <p class="mt-8 text-title-md font-bold text-heading">404</p>
        <h1 class="mt-2 text-xl font-semibold text-heading" x-text="$t('notFound.title')"></h1>
        <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('notFound.desc')"></p>

        <template x-if="$store.auth.isAuthenticated">
            <a href="{{ route('dashboard') }}" class="mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="arrow-right" :size="18" /> <span x-text="$t('notFound.back')"></span>
            </a>
        </template>
        <template x-if="!$store.auth.isAuthenticated">
            <a href="{{ route('home') }}" class="mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="arrow-right" :size="18" /> <span x-text="$t('notFound.home')"></span>
            </a>
        </template>
    </div>
</x-layout.blank>
