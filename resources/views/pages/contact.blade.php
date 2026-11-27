<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($info = [
        ['icon' => 'mail', 'label' => 'contact.info.email', 'value' => 'vendas@nimbuscall.com', 'i18n' => false],
        ['icon' => 'phone', 'label' => 'contact.info.phone', 'value' => '+55 11 4000-1234', 'i18n' => false],
        ['icon' => 'map-pin', 'label' => 'contact.info.address', 'value' => 'contact.info.addressValue', 'i18n' => true],
    ])
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-[1fr_1.4fr]">
            <div class="space-y-4">
                @foreach ($info as $i)
                    <div class="surface-card flex items-start gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $i['icon'] }}" :size="20" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('{{ $i['label'] }}')"></p>
                            <p class="mt-0.5 text-sm text-muted" @if ($i['i18n']) x-text="$t('{{ $i['value'] }}')" @endif>@unless ($i['i18n']){{ $i['value'] }}@endunless</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="surface-card rounded-2xl border p-6 md:p-8">
                <form class="space-y-5"
                    x-data="{ form: { name: '', email: '', subject: '', message: '' }, errors: {}, sending: false,
                        submit() {
                            this.errors = {};
                            if (!this.form.name) this.errors.name = $t('contact.form.errors.name');
                            if (!this.form.email || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) this.errors.email = $t('contact.form.errors.email');
                            if (!this.form.subject) this.errors.subject = $t('contact.form.errors.subject');
                            if (!this.form.message || this.form.message.length < 10) this.errors.message = $t('contact.form.errors.message');
                            if (Object.keys(this.errors).length) return;
                            this.sending = true;
                            setTimeout(() => {
                                $store.ui.notifySuccess($t('contact.form.success'));
                                this.form = { name: '', email: '', subject: '', message: '' };
                                this.sending = false;
                            }, 500);
                        } }"
                    @submit.prevent="submit()">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.name')"></label>
                            <input x-model="form.name" placeholder="Maria Silva" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" />
                            <p x-show="errors.name" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.email')"></label>
                            <input x-model="form.email" type="email" placeholder="seu@email.com" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" />
                            <p x-show="errors.email" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.email"></p>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.subject')"></label>
                        <input x-model="form.subject" :placeholder="$t('contact.form.subject')" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body focus-ring" />
                        <p x-show="errors.subject" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.subject"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.message')"></label>
                        <textarea x-model="form.message" rows="5" :placeholder="$t('contact.form.message')" class="w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body focus-ring"></textarea>
                        <p x-show="errors.message" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.message"></p>
                    </div>
                    <button type="submit" :disabled="sending"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring disabled:opacity-60"
                        x-text="sending ? $t('contact.form.sending') : $t('contact.form.send')"></button>
                </form>
            </div>
        </div>
    </div>
</x-layout.public>
