@php
    $languageNames = [
        'en' => ['English', 'GB'], 'fr' => ['Français', 'FR'], 'ar' => ['العربية', 'SA'], 'zh-CN' => ['中文', 'CN'],
        'es' => ['Español', 'ES'], 'pt' => ['Português', 'PT'], 'de' => ['Deutsch', 'DE'], 'hi' => ['हिन्दी', 'IN'],
        'it' => ['Italiano', 'IT'], 'ru' => ['Русский', 'RU'], 'tr' => ['Türkçe', 'TR'], 'ja' => ['日本語', 'JP'],
        'ko' => ['한국어', 'KR'], 'nl' => ['Nederlands', 'NL'], 'sw' => ['Kiswahili', 'KE'], 'ha' => ['Hausa', 'NG'],
        'yo' => ['Yorùbá', 'NG'], 'ig' => ['Igbo', 'NG'], 'id' => ['Bahasa Indonesia', 'ID'], 'vi' => ['Tiếng Việt', 'VN'],
        'pl' => ['Polski', 'PL'], 'uk' => ['Українська', 'UA'], 'fa' => ['فارسی', 'IR'], 'ur' => ['اردو', 'PK'],
    ];
    $codes = array_values(array_unique(array_filter(array_map('trim', explode(',', 'en,'.($config['languages'] ?? ''))))));
    $languages = collect($codes)->mapWithKeys(fn ($code) => [$code => [
        'name' => $languageNames[$code][0] ?? strtoupper($code),
        'flag' => $languageNames[$code][1] ?? null,
    ]])->all();
@endphp


<div class="relative notranslate" translate="no"
     x-data="{
        open: false,
        current: 'en',
        languages: @js(collect($languages)->map(fn ($l, $code) => ['code' => $code, 'name' => $l['name'], 'badge' => strtoupper(substr($code, 0, 2))])->values()),
        init() {
            const match = document.cookie.match(/(?:^|;\s*)googtrans=\/[^/]+\/([^;]+)/);
            if (match) this.current = decodeURIComponent(match[1]);
        },
        get active() { return this.languages.find(l => l.code === this.current) || this.languages[0]; },
        remember(code) {
            const host = location.hostname;
            const expire = code === 'en' ? 'expires=Thu, 01 Jan 1970 00:00:00 GMT;' : '';
            const value = code === 'en' ? '' : '/en/' + code;
            document.cookie = 'googtrans=' + value + '; path=/; ' + expire;
            if (host.includes('.') && ! /^[\d.]+$/.test(host)) {
                document.cookie = 'googtrans=' + value + '; path=/; domain=' + host + '; ' + expire;
                document.cookie = 'googtrans=' + value + '; path=/; domain=.' + host.replace(/^www\./, '') + '; ' + expire;
            }
        },
        choose(code) {
            this.open = false;
            if (code === this.current) return;
            this.remember(code);
            // Back to English: Google can only undo a translation with a fresh page load.
            if (code === 'en') { location.reload(); return; }
            // Translate straight away through Google's hidden menu (it may still be loading: wait up to 5 s),
            // otherwise reload: the saved choice then translates the page.
            window.zzLoadTranslate && window.zzLoadTranslate();
            this.current = code;
            const started = Date.now();
            const tryNow = () => {
                const combo = document.querySelector('.goog-te-combo');
                if (combo && [...combo.options].some(o => o.value === code)) {
                    combo.value = code;
                    combo.dispatchEvent(new Event('change'));
                } else if (Date.now() - started < 5000) {
                    setTimeout(tryNow, 150);
                } else {
                    location.reload();
                }
            };
            tryNow();
        }
     }"
     x-on:click.outside="open = false" x-on:keydown.escape="open = false">
    <button type="button" x-on:click="open = ! open; window.zzLoadTranslate && window.zzLoadTranslate()" x-on:mouseenter.once="window.zzLoadTranslate && window.zzLoadTranslate()" :aria-expanded="open" aria-haspopup="listbox"
            class="inline-flex items-center gap-2 rounded-md border border-line bg-white px-3 py-1.5 text-xs font-semibold text-ink transition hover:border-slate-400">
        <x-svg-icon name="language" class="size-4 text-ink" />
        <span x-text="active.name">English</span>
        <x-svg-icon name="chevron-down" class="size-3.5 transition" x-bind:class="{ 'rotate-180': open }" />
    </button>
    <div x-cloak x-show="open"
         x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="absolute right-0 z-[60] mt-2 max-h-80 w-56 origin-top-right overflow-y-auto rounded-md bg-white p-1.5 text-sm shadow-xl ring-1 ring-line" role="listbox">
        <p class="px-3 pb-1 pt-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Choose language</p>
        <template x-for="language in languages" :key="language.code">
            <button type="button" x-on:click="choose(language.code)" role="option" :aria-selected="language.code === current"
                    class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-left transition hover:bg-paper"
                    :class="language.code === current ? 'bg-brand-50 text-ink font-semibold' : 'text-slate-700'">
                <span class="flex h-6 w-8 items-center justify-center rounded text-[10px] font-bold"
                      :class="language.code === current ? 'bg-brand-400 text-ink' : 'bg-slate-100 text-slate-500'" x-text="language.badge"></span>
                <span class="flex-1" x-text="language.name"></span>
                <template x-if="language.code === current">
                    <svg class="size-4 text-ink" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </template>
            </button>
        </template>
    </div>
</div>
