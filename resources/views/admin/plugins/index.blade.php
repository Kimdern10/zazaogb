@php
    $pluginIcons = [
        'chat-bubble-left-right' => 'chat', 'language' => 'language', 'shield-check' => 'shield', 'arrow-up-circle' => 'arrow-up',
        'megaphone' => 'megaphone', 'magnifying-glass' => 'search', 'chart-bar' => 'chart', 'chat-bubble-oval-left-ellipsis' => 'chat',
        'envelope' => 'mail', 'code-bracket' => 'code', 'wrench-screwdriver' => 'wrench',
    ];
    $categoryOrder = ['Chat & contact', 'Marketing', 'Advertising', 'Analytics', 'SEO', 'Engagement', 'Site tools', 'Security', 'Made by you'];
    $categories = $plugins->pluck('definition.category')->filter()->unique()
        ->sortBy(fn ($c) => array_search($c, $categoryOrder) === false ? 99 : array_search($c, $categoryOrder))->values();
    $activeCount = $plugins->where('enabled', true)->count();
@endphp
<x-layouts::app :title="__('Plugins')">
    @include('admin.partials.page-header', [
        'heading' => 'Plugins',
        'subheading' => 'Switch website features on or off, change their settings, or create your own. Changes go live straight away.',
        'actions' => '<a href="'.url('/').'?plugin-preview=1" target="_blank" rel="noopener" class="adm-btn-secondary">See plugins on the website</a> <a href="'.route('admin.plugins.create').'" class="adm-btn-primary"><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg> Create a plugin</a>',
    ])

    @include('admin.partials.status')

<div x-data="{ cat: 'all', q: '' }">
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-2">
            <button type="button" x-on:click="cat = 'all'" class="rounded-full px-3.5 py-1.5 text-sm font-semibold ring-1 transition" :class="cat === 'all' ? 'bg-brand-400 text-ink ring-brand-400' : 'bg-white text-slate-600 ring-line hover:text-ink'">All <span class="text-xs opacity-70">{{ $plugins->count() }}</span></button>
            <button type="button" x-on:click="cat = 'active'" class="rounded-full px-3.5 py-1.5 text-sm font-semibold ring-1 transition" :class="cat === 'active' ? 'bg-brand-400 text-ink ring-brand-400' : 'bg-white text-slate-600 ring-line hover:text-ink'">Switched on <span class="text-xs opacity-70">{{ $activeCount }}</span></button>
            @foreach ($categories as $category)
                <button type="button" x-on:click="cat = @js($category)" class="rounded-full px-3.5 py-1.5 text-sm font-semibold ring-1 transition" :class="cat === @js($category) ? 'bg-brand-400 text-ink ring-brand-400' : 'bg-white text-slate-600 ring-line hover:text-ink'">{{ $category }} <span class="text-xs opacity-70">{{ $plugins->where('definition.category', $category)->count() }}</span></button>
            @endforeach
        </div>
        <div class="relative w-full lg:w-64">
            <x-svg-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
            <input type="search" x-model="q" placeholder="Find a plugin..." class="adm-input pl-9">
        </div>
    </div>

    <a href="{{ route('admin.plugins.create') }}" class="adm-card mb-6 flex items-center gap-4 border-2 border-dashed border-slate-300 p-5 transition hover:border-brand-400">
        <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-brand-400 text-ink"><x-svg-icon name="plus" class="size-6" stroke="2.4" /></span>
        <span>
            <span class="block font-semibold text-ink">Create your own plugin</span>
            <span class="text-sm text-slate-500">Add any tool that gives you a code snippet, such as Facebook Pixel, Hotjar, Crisp or Zoho chat, Google Search Console, a booking widget or a custom banner.</span>
        </span>
    </a>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($plugins as $plugin)
            <div id="plugin-{{ $plugin['key'] }}" data-plugin-card @class(['adm-card flex flex-col p-6 transition', 'ring-2 ring-brand-500/40' => $plugin['enabled']])
                 x-show="(cat === 'all' || (cat === 'active' && {{ $plugin['enabled'] ? 'true' : 'false' }}) || cat === @js($plugin['definition']['category'] ?? '')) && (! q || @js(\Illuminate\Support\Str::lower($plugin['definition']['name'].' '.$plugin['definition']['description'])).includes(q.toLowerCase()))">
                <div class="flex items-start justify-between gap-3">
                    <span @class(['flex size-12 items-center justify-center rounded-lg', 'bg-brand-400 text-ink' => $plugin['enabled'], 'bg-slate-100 text-slate-500' => ! $plugin['enabled']])>
                        <x-svg-icon :name="$pluginIcons[$plugin['definition']['icon']] ?? $plugin['definition']['icon'] ?? 'puzzle'" class="size-6" />
                    </span>
                    <form method="POST" action="{{ route('admin.plugins.toggle', $plugin['key']) }}" data-instant>
                        @csrf
                        <button type="submit" class="relative h-7 w-12 rounded-full transition {{ $plugin['enabled'] ? 'bg-brand-400' : 'bg-slate-300' }}"
                                role="switch" aria-checked="{{ $plugin['enabled'] ? 'true' : 'false' }}"
                                title="{{ $plugin['enabled'] ? 'Turn off' : 'Turn on' }}">
                            <span class="absolute top-1 size-5 rounded-full bg-white shadow transition-all {{ $plugin['enabled'] ? 'left-6' : 'left-1' }}"></span>
                            <span class="sr-only">{{ $plugin['enabled'] ? 'Turn off' : 'Turn on' }} {{ $plugin['definition']['name'] }}</span>
                        </button>
                    </form>
                </div>
                <p class="mt-5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $plugin['definition']['category'] ?? '' }}</p>
                <h2 class="mt-1 flex items-center gap-2 font-semibold text-ink">
                    {{ $plugin['definition']['name'] }}
                    @if (! empty($plugin['definition']['custom']))<span class="rounded bg-brand-400 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-ink">Made by you</span>@endif
                </h2>
                <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-500">{{ $plugin['definition']['description'] }}</p>
                @if ($plugin['enabled'] && $plugin['missing'])
                    <a href="{{ route('admin.plugins.edit', $plugin['key']) }}" class="mt-3 flex items-start gap-2 rounded-lg bg-amber-50 px-3 py-2 text-xs font-medium text-amber-900 ring-1 ring-amber-200 hover:bg-amber-100">
                        <span class="flex size-4 shrink-0 items-center justify-center rounded-full bg-amber-400 text-[10px] font-bold text-white">!</span>
                        <span>On, but not showing yet. Add your <strong>{{ $plugin['missing'] }}</strong> in Settings.</span>
                    </a>
                @elseif ($plugin['enabled'])
                    <p class="mt-3 flex items-start gap-2 rounded-lg bg-brand-50 px-3 py-2 text-xs text-ink ring-1 ring-brand-200">
                        <x-svg-icon name="eye" class="mt-0.5 size-4 shrink-0" />
                        <span><strong>Where to see it:</strong> {{ $plugin['where'] }}</span>
                    </p>
                @endif
                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                    <span @class(['text-xs font-bold', 'text-ink' => $plugin['enabled'] && ! $plugin['missing'], 'text-amber-700' => $plugin['enabled'] && $plugin['missing'], 'text-slate-400' => ! $plugin['enabled']])>
                        {{ $plugin['enabled'] ? ($plugin['missing'] ? '● On, needs setup' : '● Active') : '○ Off' }}
                    </span>
                    <div class="flex gap-1.5">
                        @if (! empty($plugin['definition']['fields']))
                            <a href="{{ route('admin.plugins.edit', $plugin['key']) }}" class="adm-btn-secondary adm-btn-sm"><x-svg-icon name="cog" class="size-4" /> {{ empty($plugin['definition']['custom']) ? 'Settings' : 'Edit' }}</a>
                            @if (! empty($plugin['definition']['link']))
                                <a href="{{ route($plugin['definition']['link']) }}" class="adm-btn-secondary adm-btn-sm"><x-svg-icon name="eye" class="size-4" /> Open</a>
                            @endif
                        @endif
                        @if (! empty($plugin['definition']['custom']))
                            <form method="POST" action="{{ route('admin.plugins.destroy', $plugin['key']) }}" data-confirm="Its code will be removed from your website. This cannot be undone." data-confirm-title="Delete this plugin?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn-danger adm-btn-sm" title="Delete"><x-svg-icon name="trash" class="size-4" /></button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</x-layouts::app>
