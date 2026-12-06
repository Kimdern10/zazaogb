{{-- ZazaOGB admin panel layout. Used by every page in /admin and /settings. --}}
@php
    $unreadEnquiries = \App\Models\Enquiry::where('is_read', false)->count();
    $user = auth()->user();
    $menuGroups = [
        'Overview' => [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard', 'active' => 'dashboard'],
            ['label' => 'Enquiries', 'icon' => 'inbox', 'route' => 'admin.enquiries.index', 'active' => 'admin.enquiries.*', 'badge' => $unreadEnquiries],
            ['label' => 'Subscribers', 'icon' => 'mail', 'route' => 'admin.subscribers.index', 'active' => 'admin.subscribers.*'],
        ],
        'Website content' => [
            ['label' => 'Products', 'icon' => 'cube', 'route' => 'admin.products.index', 'active' => 'admin.products.*'],
            ['label' => 'News', 'icon' => 'document', 'route' => 'admin.posts.index', 'active' => 'admin.posts.*'],
            ['label' => 'Gallery', 'icon' => 'photo', 'route' => 'admin.gallery.index', 'active' => 'admin.gallery.*'],
            ['label' => 'Company, photos & files', 'icon' => 'building', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*'],
        ],
        'Tools' => [
            ['label' => 'Plugins', 'icon' => 'puzzle', 'route' => 'admin.plugins.index', 'active' => 'admin.plugins.*'],
            ['label' => 'Trash', 'icon' => 'trash', 'route' => 'admin.trash.index', 'active' => 'admin.trash.*', 'badge' => \App\Http\Controllers\Admin\TrashController::count()],
            ['label' => 'Team', 'icon' => 'users', 'route' => 'admin.team.index', 'active' => 'admin.team.*'],
            ['label' => 'Activity log', 'icon' => 'clock', 'route' => 'admin.activity.index', 'active' => 'admin.activity.*'],
            ['label' => 'My account', 'icon' => 'user', 'route' => 'profile.edit', 'active' => ['profile.edit', 'security.edit']],
        ],
    ];
    $newItems = [
        ['Add a product', 'cube', route('admin.products.create')],
        ['Write a news article', 'document', route('admin.posts.create')],
        ['Upload gallery photos', 'photo', route('admin.gallery.index')],
        ['Create a plugin', 'puzzle', route('admin.plugins.create')],
        ['Add a team member', 'users', route('admin.team.create')],
    ];

    // Only show what this team member's role allows.
    $canOpen = fn (string $routeName) => in_array($routeName, ['profile.edit', 'security.edit'], true) || (bool) $user?->canOpen($routeName);
    foreach ($menuGroups as $groupName => $items) {
        $menuGroups[$groupName] = array_values(array_filter($items, fn ($item) => $canOpen($item['route'])));
        if ($menuGroups[$groupName] === []) {
            unset($menuGroups[$groupName]);
        }
    }
    $newItems = array_values(array_filter($newItems, function ($item) use ($user) {
        try {
            $routeName = app('router')->getRoutes()->match(\Illuminate\Http\Request::create($item[2]))->getName();
        } catch (\Throwable) {
            return false;
        }

        return (bool) $user?->canOpen($routeName);
    }));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="{{ \App\Support\Theme::cssVariables() }}; font-size: 14px;">
<head>
    @include('partials.head')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js" defer data-navigate-once></script>
    @vite(['resources/js/admin.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-paper font-body text-[14px] text-slate-600 antialiased" x-data="{ sidebar: false }" x-on:keydown.escape.window="sidebar = false">

    {{-- Mobile overlay --}}
    <div x-cloak x-show="sidebar" x-transition.opacity class="fixed inset-0 z-40 bg-ink/40 lg:hidden" x-on:click="sidebar = false"></div>

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-[260px] flex-col border-r border-line bg-white transition-transform duration-300 lg:translate-x-0"
           :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex shrink-0 items-center justify-between border-b border-line px-5" style="height: 60px">
            <a href="{{ route('dashboard') }}" class="flex items-center">
                <img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="ZazaOGB" class="h-9 w-auto">
            </a>
            <button type="button" class="flex size-9 items-center justify-center rounded-md text-slate-500 hover:bg-paper hover:text-ink lg:hidden" x-on:click="sidebar = false" aria-label="Close menu">
                <x-svg-icon name="x" class="size-5" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-2.5 pb-4" data-admin-nav>
            @foreach ($menuGroups as $groupName => $items)
                <p class="px-3.5 pb-1.5 pt-5 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">{{ $groupName }}</p>
                <ul class="space-y-0.5">
                    @foreach ($items as $item)
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <li>
                            <a href="{{ route($item['route']) }}"
                               @class([
                                   'flex items-center gap-3 rounded-lg px-3.5 py-2.5 transition',
                                   'bg-brand-400 font-semibold text-ink' => $isActive,
                                   'font-medium text-slate-600 hover:bg-paper hover:text-ink' => ! $isActive,
                               ])>
                                <x-svg-icon :name="$item['icon']" class="size-5 shrink-0" />
                                <span class="flex-1 truncate">{{ $item['label'] }}</span>
                                @if (! empty($item['badge']))
                                    <span class="rounded-full bg-ink px-2 py-0.5 text-[11px] font-bold text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <div class="shrink-0 border-t border-line p-3" x-data="{ open: false }" x-on:click.outside="open = false">
            <div x-cloak x-show="open" x-transition.origin.bottom class="mb-2 rounded-lg border border-line bg-white p-1.5 shadow-lg">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-medium text-slate-700 hover:bg-paper"><x-svg-icon name="user" class="size-4" /> My account</a>
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-md px-3 py-2 font-medium text-slate-700 hover:bg-paper"><x-svg-icon name="globe" class="size-4" /> View website</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2 font-semibold text-red-600 hover:bg-red-50" data-test="logout-button">
                        <x-svg-icon name="logout" class="size-4" /> Log out
                    </button>
                </form>
            </div>
            <button type="button" x-on:click="open = ! open" class="flex w-full items-center gap-3 rounded-lg p-2 text-left transition hover:bg-paper" :aria-expanded="open">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-brand-400">{{ $user?->initials() }}</span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate font-semibold text-ink">{{ $user?->name }}</span>
                    <span class="block text-xs text-slate-400">{{ $user?->roleLabel() }}</span>
                </span>
                <x-svg-icon name="chevron-down" class="size-4 text-slate-400 transition" x-bind:class="{ 'rotate-180': ! open }" />
            </button>
        </div>
    </aside>

    {{-- Main column --}}
    <div class="lg:pl-[260px]">
        <style>
            /* Admin top bar (plain CSS so it never depends on a rebuild) */
            .ah { position: sticky; top: 0; z-index: 30; background: rgb(255 255 255 / .92); backdrop-filter: saturate(1.4) blur(10px); border-bottom: 1px solid var(--color-line, #e3e1db); }
            .ah__row { display: flex; align-items: center; gap: .625rem; height: 60px; padding: 0 1rem; }
            @media (min-width: 640px) { .ah__row { gap: .875rem; padding: 0 1.75rem; } }
            .ah__burger, .ah__icon { display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; width: 38px; height: 38px; border-radius: 10px; color: #475569; background: #fff; box-shadow: inset 0 0 0 1px var(--color-line, #e3e1db); transition: background-color .2s, color .2s, box-shadow .2s; position: relative; }
            .ah__burger:hover, .ah__icon:hover { background: var(--color-paper, #f6f5f2); color: #0e0f12; }
            .ah__icon svg, .ah__burger svg { width: 18px; height: 18px; }
            .ah-btn svg { width: 14px; height: 14px; }
            .ah__brand { display: flex; align-items: center; min-width: 0; }
            .ah__brand img { height: 30px; width: auto; }
            .ah__title { display: none; min-width: 0; }
            .ah__title small { display: block; font-size: 11px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: #94a3b8; line-height: 1.2; }
            .ah__title strong { display: block; font-size: 15px; font-weight: 600; color: #0e0f12; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .ah__search { position: relative; display: none; flex: 1; max-width: 26rem; margin-left: auto; }
            .ah__search svg { position: absolute; left: .8rem; top: 50%; width: 16px; height: 16px; transform: translateY(-50%); color: #94a3b8; pointer-events: none; }
            .ah__search input { width: 100%; height: 38px; padding: 0 3.25rem 0 2.35rem; border-radius: 10px; border: 1px solid var(--color-line, #e3e1db); background: var(--color-paper, #f6f5f2); font-size: 13px; color: #0e0f12; outline: none; transition: border-color .2s, background-color .2s, box-shadow .2s; }
            .ah__search input:focus { background: #fff; border-color: var(--color-brand-400, #e2b230); box-shadow: 0 0 0 4px rgb(226 178 48 / .18); }
            .ah__search kbd { position: absolute; right: .6rem; top: 50%; transform: translateY(-50%); font: 600 10.5px/1 inherit; color: #94a3b8; padding: 4px 6px; border-radius: 5px; box-shadow: inset 0 0 0 1px var(--color-line, #e3e1db); background: #fff; }
            .ah__actions { display: flex; align-items: center; gap: .5rem; margin-left: auto; flex-shrink: 0; }
            .ah-btn { display: inline-flex; align-items: center; gap: .4rem; height: 38px; padding: 0 .9rem; border-radius: 10px; font-size: 13px; font-weight: 600; white-space: nowrap; transition: background-color .2s, box-shadow .2s, transform .15s; }
            .ah-btn:active { transform: scale(.97); }
            .ah-btn--ghost { color: #0e0f12; background: #fff; box-shadow: inset 0 0 0 1px #cbd5e1; }
            .ah-btn--ghost:hover { box-shadow: inset 0 0 0 1px #0e0f12; }
            .ah-btn--brand { color: #0e0f12; background: var(--color-brand-400, #e2b230); }
            .ah-btn--brand:hover { background: var(--color-brand-300, #ecc95c); }
            .ah__badge { position: absolute; top: -6px; right: -6px; min-width: 18px; height: 18px; padding: 0 4px; display: flex; align-items: center; justify-content: center; border-radius: 999px; font-size: 10px; font-weight: 700; color: #0e0f12; background: var(--color-brand-400, #e2b230); box-shadow: 0 0 0 2px #fff; }
            .ah__avatar { display: none; align-items: center; justify-content: center; width: 38px; height: 38px; flex-shrink: 0; border-radius: 999px; font-size: 12px; font-weight: 700; color: var(--color-brand-400, #e2b230); background: #0e0f12; }
            .ah-hide-sm, .ah-show-md { display: none; }
            .ah__mobile-search { padding: 0 1rem .75rem; }
            .ah__mobile-search .ah__search { display: block; max-width: none; margin: 0; }
            @media (min-width: 640px) {
                .ah__search { display: block; }
                .ah__search-toggle, .ah__mobile-search { display: none !important; }
                .ah-hide-sm { display: inline; }
                .ah__avatar { display: inline-flex; }
                .ah__search + .ah__actions { margin-left: 0; }
            }
            @media (min-width: 900px) { .ah-show-md { display: inline-flex; } }
            @media (min-width: 1024px) {
                .ah__burger, .ah__brand { display: none; }
                .ah__title { display: block; }
            }
        </style>
        <header class="ah" data-admin-header x-data="{ searchOpen: false }">
            <div class="ah__row">
                <button type="button" class="ah__burger" x-on:click="sidebar = true" aria-label="Open menu"><x-svg-icon name="menu" class="size-5" /></button>
                <a href="{{ route('dashboard') }}" class="ah__brand" aria-label="Dashboard"><img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="ZazaOGB"></a>

                <div class="ah__title">
                    <small>Admin</small>
                    <strong>{{ $title ?? 'Dashboard' }}</strong>
                </div>

                <form method="GET" action="{{ route('admin.search') }}" class="ah__search" role="search">
                    <x-svg-icon name="search" />
                    <input type="search" name="q" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" placeholder="Search enquiries, products, news…" aria-label="Search" data-admin-search>
                    <kbd>/</kbd>
                </form>

                <div class="ah__actions">
                    <button type="button" class="ah__icon ah__search-toggle" x-on:click="searchOpen = ! searchOpen; $nextTick(() => searchOpen && $refs.mobileSearch.focus())" aria-label="Search"><x-svg-icon name="search" class="size-5" /></button>

                    <a href="{{ route('home') }}" target="_blank" class="ah-btn ah-btn--ghost ah-show-md">View website <x-svg-icon name="external" class="size-3.5" /></a>

                    <a href="{{ route('admin.enquiries.index') }}" class="ah__icon" aria-label="Enquiries{{ $unreadEnquiries ? ' ('.$unreadEnquiries.' new)' : '' }}">
                        <x-svg-icon name="inbox" class="size-5" />
                        @if ($unreadEnquiries)<span class="ah__badge">{{ $unreadEnquiries > 9 ? '9+' : $unreadEnquiries }}</span>@endif
                    </a>

                    @if ($newItems)
                    <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                        <button type="button" x-on:click="open = ! open" class="ah-btn ah-btn--brand" :aria-expanded="open">
                            <x-svg-icon name="plus" class="size-4" stroke="2.4" /> <span class="ah-hide-sm">New</span>
                        </button>
                        <div x-cloak x-show="open" x-transition.origin.top.right class="absolute right-0 mt-2 w-60 rounded-lg border border-line bg-white p-1.5 shadow-lg">
                            @foreach ($newItems as [$newLabel, $newIcon, $newUrl])
                                <a href="{{ $newUrl }}" class="flex items-center gap-3 rounded-md px-3 py-2.5 font-medium text-slate-700 hover:bg-paper hover:text-ink">
                                    <span class="flex size-8 items-center justify-center rounded-md bg-brand-50 ring-1 ring-brand-200"><x-svg-icon :name="$newIcon" class="size-4 text-ink" /></span>
                                    {{ $newLabel }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <a href="{{ route('profile.edit') }}" class="ah__avatar" title="{{ $user?->name }} · {{ $user?->roleLabel() }}">{{ $user?->initials() }}</a>
                </div>
            </div>

            {{-- Phones: search drops down under the bar --}}
            <div class="ah__mobile-search" x-cloak x-show="searchOpen" x-transition.opacity>
                <form method="GET" action="{{ route('admin.search') }}" class="ah__search" role="search">
                    <x-svg-icon name="search" />
                    <input type="search" name="q" x-ref="mobileSearch" placeholder="Search enquiries, products, news…" aria-label="Search">
                </form>
            </div>
        </header>
        <script>
            // Press "/" anywhere in the admin to jump to search.
            document.addEventListener('keydown', (e) => {
                if (e.key !== '/' || e.target.closest('input, textarea, select, [contenteditable]')) return;
                const box = document.querySelector('[data-admin-search]');
                if (box && box.offsetParent) { e.preventDefault(); box.focus(); }
            });
        </script>

        <main class="px-4 py-8 sm:px-8">
            <div class="mx-auto max-w-7xl">
                {{ $slot }}
            </div>
        </main>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @livewireScripts
    @fluxScripts
</body>
</html>
