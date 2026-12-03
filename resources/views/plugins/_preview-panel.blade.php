{{-- Plugin test panel: only signed-in team members see it. Lists every switched-on plugin,
     where to find it on the page, and whether it still needs setup. --}}
@php
    $ppAll = \App\Support\PluginRegistry::all();
    $ppRows = collect($ppAll)->map(function ($definition, $key) {
        $values = \App\Models\Plugin::active($key);

        return $values === null ? null : [
            'key' => $key,
            'name' => $definition['name'],
            'where' => \App\Support\PluginRegistry::where($key),
            'missing' => \App\Support\PluginRegistry::missing($key, $values),
        ];
    })->filter()->sortBy(fn ($row) => [$row['missing'] ? 0 : 1, $row['name']])->values();
    $ppReady = $ppRows->whereNull('missing')->count();
    $ppSetup = $ppRows->count() - $ppReady;
    $ppOff = count($ppAll) - $ppRows->count();
@endphp
<div class="zz-pp" x-data="{ open: false, hidden: false }" x-init="try { hidden = localStorage.getItem('zz-pp-hidden') === '1' } catch (e) {}" x-show="! hidden" x-cloak data-lenis-prevent>
    <button type="button" class="zz-pp__pill" x-on:click="open = ! open" :aria-expanded="open">
        <span class="zz-pp__dot"></span> Plugins: {{ $ppReady }} working @if ($ppSetup)<span class="zz-pp__warn">· {{ $ppSetup }} need setup</span>@endif
    </button>

    <div class="zz-pp__panel" x-show="open" x-transition.origin.bottom.left x-on:click.outside="open = false">
        <div class="zz-pp__head">
            <div>
                <p class="zz-pp__title">Plugin test panel</p>
                <p class="zz-pp__sub">Only you see this, because you're signed in. Visitors don't.</p>
            </div>
            <button type="button" class="zz-pp__x" x-on:click="open = false" aria-label="Close">&times;</button>
        </div>
        <div class="zz-pp__actions">
            <a href="{{ url()->current() }}?plugin-preview=1" data-full-reload>Show popups &amp; cookie banner again</a>
            <a href="{{ route('admin.plugins.index') }}" target="_blank" rel="noopener">Open Plugins ↗</a>
        </div>
        <ul class="zz-pp__list">
            @foreach ($ppRows as $row)
                <li>
                    <span @class(['zz-pp__state', 'is-warn' => $row['missing']])>{{ $row['missing'] ? '!' : '✓' }}</span>
                    <span class="zz-pp__body">
                        <span class="zz-pp__name">{{ $row['name'] }}</span>
                        @if ($row['missing'])
                            <span class="zz-pp__where">On, but hidden until you add the <strong>{{ $row['missing'] }}</strong>.
                                <a href="{{ route('admin.plugins.edit', $row['key']) }}" target="_blank" rel="noopener">Add it ↗</a></span>
                        @else
                            <span class="zz-pp__where">{{ $row['where'] }}</span>
                        @endif
                    </span>
                </li>
            @endforeach
        </ul>
        <div class="zz-pp__foot">
            <span>{{ $ppOff }} switched off</span>
            <button type="button" x-on:click="try { localStorage.setItem('zz-pp-hidden', '1') } catch (e) {}; hidden = true">Hide this panel</button>
        </div>
    </div>
</div>
<style>
    .zz-pp { position: fixed; left: 1rem; bottom: 1.25rem; z-index: 70; font: 13px/1.45 Inter, ui-sans-serif, system-ui, sans-serif; }
    .zz-pp__pill { display: inline-flex; align-items: center; gap: .5rem; padding: .55rem .95rem; border-radius: 999px; background: #0e0f12; color: #fff; font-weight: 600; box-shadow: 0 10px 25px -8px rgb(0 0 0 / .45); cursor: pointer; }
    .zz-pp__dot { width: .5rem; height: .5rem; border-radius: 999px; background: #22c55e; box-shadow: 0 0 0 3px rgb(34 197 94 / .25); }
    .zz-pp__warn { color: #fbbf24; }
    .zz-pp__panel { position: absolute; left: 0; bottom: calc(100% + .6rem); width: min(24rem, calc(100vw - 2rem)); max-height: min(70vh, 36rem); display: flex; flex-direction: column; background: #fff; color: #334155; border-radius: 14px; box-shadow: 0 25px 60px -15px rgb(0 0 0 / .45), 0 0 0 1px rgb(0 0 0 / .06); overflow: hidden; }
    .zz-pp__head { display: flex; justify-content: space-between; gap: 1rem; padding: 1rem 1.1rem .75rem; border-bottom: 1px solid #eee; background: #fffbea; }
    .zz-pp__title { margin: 0; font-weight: 700; color: #0e0f12; font-size: 14px; }
    .zz-pp__sub { margin: .15rem 0 0; color: #64748b; font-size: 12px; }
    .zz-pp__x { font-size: 1.4rem; line-height: 1; color: #64748b; background: none; border: 0; cursor: pointer; }
    .zz-pp__actions { display: flex; flex-wrap: wrap; gap: .4rem 1rem; padding: .6rem 1.1rem; border-bottom: 1px solid #eee; font-size: 12px; }
    .zz-pp__actions a, .zz-pp__where a { color: #0e0f12; font-weight: 600; text-decoration: underline; text-decoration-color: #e2b230; text-underline-offset: 3px; }
    .zz-pp__list { list-style: none; margin: 0; padding: .25rem 0; overflow-y: auto; overscroll-behavior: contain; }
    .zz-pp__list li { display: flex; gap: .7rem; padding: .55rem 1.1rem; }
    .zz-pp__list li + li { border-top: 1px solid #f3f3f1; }
    .zz-pp__state { flex-shrink: 0; width: 1.25rem; height: 1.25rem; margin-top: .1rem; display: flex; align-items: center; justify-content: center; border-radius: 999px; background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 700; }
    .zz-pp__state.is-warn { background: #fef3c7; color: #b45309; }
    .zz-pp__body { min-width: 0; }
    .zz-pp__name { display: block; font-weight: 600; color: #0e0f12; }
    .zz-pp__where { display: block; color: #64748b; font-size: 12px; }
    .zz-pp__foot { display: flex; justify-content: space-between; align-items: center; padding: .6rem 1.1rem; border-top: 1px solid #eee; font-size: 12px; color: #94a3b8; }
    .zz-pp__foot button { background: none; border: 0; color: #64748b; font-weight: 600; cursor: pointer; text-decoration: underline; }
    @media (max-width: 767px) { .zz-pp { bottom: 5.5rem; } }
    @media print { .zz-pp { display: none; } }
</style>
