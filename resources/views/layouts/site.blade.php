@props(['title' => null, 'description' => null, 'image' => null])

@php
    $company = \App\Models\Setting::get('company_name');
    $tagline = \App\Models\Setting::get('tagline');
    $email = \App\Models\Setting::get('email');
    $phoneNg = \App\Models\Setting::get('phone_ng');
    $phoneUs = \App\Models\Setting::get('phone_us');
    $tel = fn (?string $phone) => 'tel:'.preg_replace('/[^\d+]/', '', (string) $phone);
    $menuProducts = \App\Models\Product::menu();
    $dropdownProducts = $menuProducts->take(8); // the Products dropdown shows 8; "View all" lists the rest
    $socials = array_filter([
        'LinkedIn' => \App\Models\Setting::get('linkedin_url'),
        'Facebook' => \App\Models\Setting::get('facebook_url'),
        'Instagram' => \App\Models\Setting::get('instagram_url'),
        'X' => \App\Models\Setting::get('x_url'),
    ]);
    $waPluginConfig = \App\Models\Plugin::active('whatsapp-chat');
    if ($waPluginConfig && ($waDigits = preg_replace('/\D/', '', $waPluginConfig['phone'] ?? ''))) {
        $socials['WhatsApp'] = 'https://wa.me/'.$waDigits;
    }
    // Page title and Google description: the SEO plugin can override them per page.
    $seoConfig = \App\Models\Plugin::active('seo-meta') ?? [];
    $seoPage = [
        'home' => 'home', 'about' => 'about', 'values' => 'values', 'metals.index' => 'products', 'gallery' => 'gallery',
        'news.index' => 'news', 'contact' => 'contact', 'foundation' => 'foundation',
    ][request()->route()?->getName() ?? ''] ?? null;
    $fullTitle = $title ? $title.' | '.$company : $company.' | '.$tagline;
    if ($seoPage && filled($seoConfig['title_'.$seoPage] ?? '')) {
        $fullTitle = trim($seoConfig['title_'.$seoPage]);
    }
    if ($seoPage && filled($seoConfig['desc_'.$seoPage] ?? '')) {
        $description = trim($seoConfig['desc_'.$seoPage]);
    }
    $description = $description ? \Illuminate\Support\Str::limit(trim(strip_tags($description)), 300) : null;
    $nav = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'About', 'route' => 'about', 'active' => ['about', 'values', 'foundation', 'gallery'], 'children' => [
            ['label' => 'About us', 'route' => 'about', 'text' => 'Who we are and how we work'],
            ['label' => 'Our values', 'route' => 'values', 'text' => 'The principles behind every deal'],
            ['label' => 'Foundation', 'route' => 'foundation', 'text' => \App\Models\Setting::get('foundation_title')],
            ['label' => 'Gallery', 'route' => 'gallery', 'text' => 'Photos of our materials and team'],
        ]],
        ['label' => 'Products', 'route' => 'metals.index', 'active' => 'metals.*', 'dropdown' => true],
        ['label' => 'News', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Contact', 'route' => 'contact', 'active' => 'contact'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" style="{{ \App\Support\Theme::cssVariables() }}"@if (\App\Support\PluginRegistry::needsFullReload()) data-full-reload @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>{{ $fullTitle }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="icon" href="{{ asset('images/zazaogb-icon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('images/zazaogb-icon.png') }}">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Speed: the font loads without holding up the page (text shows straight away in a similar system font). --}}
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    {{-- Speed: the website only uses Inter, so the admin's extra fonts (@fonts) are not loaded here. --}}
    <script>
        // Show the branded loading screen only on the first page of a visit.
        try { if (sessionStorage.getItem('zaza-visited')) document.documentElement.classList.add('is-loaded'); sessionStorage.setItem('zaza-visited', '1'); } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/site.js'])
    @livewireStyles
    <script>
        document.addEventListener('alpine:init', () => document.documentElement.classList.add('reveal-ready'));
    </script>
    @include('plugins._slot', ['pluginSlot' => 'head', 'pageDescription' => $description, 'pageTitle' => $title, 'pageFullTitle' => $fullTitle, 'pageImage' => $image])
</head>
<body class="min-h-screen bg-white font-body text-slate-600 antialiased selection:bg-brand-300 selection:text-ink"
      x-data="{ scrolled: false, mobileOpen: false }"
      x-init="scrolled = window.scrollY > 40"
      x-on:scroll.window.passive="scrolled = window.scrollY > 40"
      x-on:keydown.escape.window="mobileOpen = false"
      :class="mobileOpen && 'overflow-hidden'">

    {{-- Loading screen (first visit only; Livewire page changes show a yellow progress bar instead) --}}
    <div class="page-loader" aria-hidden="true">
        <img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="" class="h-12 w-auto">
        <div class="page-loader__bar"></div>
    </div>

    {{-- Price strip first, then announcements, then the contact bar and header. --}}
    @include('plugins._slot', ['pluginSlot' => 'ticker'])
    @include('plugins._slot', ['pluginSlot' => 'top'])

    {{-- Contact bar --}}
    <div class="hidden bg-brand-400 text-xs font-medium text-ink md:block">
        <div class="mx-auto flex h-10 max-w-7xl items-center justify-between gap-6 px-5 lg:px-8">
            <div class="flex items-center gap-6">
                @if ($phoneNg)<a href="{{ $tel($phoneNg) }}" class="transition hover:text-ink"><span class="text-ink/60">Nigeria</span> &nbsp;{{ $phoneNg }}</a>@endif
                @if ($phoneUs)<a href="{{ $tel($phoneUs) }}" class="transition hover:text-ink"><span class="text-ink/60">USA</span> &nbsp;{{ $phoneUs }}</a>@endif
                @if ($email)<a href="mailto:{{ $email }}" class="transition hover:text-ink">{{ $email }}</a>@endif
            </div>
            <div class="flex items-center gap-4">
                @if ($socials)
                    <div class="flex items-center gap-3">
                        @foreach ($socials as $label => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" class="text-ink/75 transition hover:text-ink"><x-social-icon :name="$label" class="size-4" /></a>
                        @endforeach
                    </div>
                @endif
                @include('plugins._slot', ['pluginSlot' => 'translate'])
            </div>
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur transition-shadow duration-300" :class="scrolled && 'shadow-[0_1px_0_0_var(--color-line),0_8px_24px_-12px_rgb(0_0_0/0.12)]'">
        <div id="scroll-progress" class="absolute inset-x-0 bottom-0 h-[3px] bg-brand-400" aria-hidden="true"></div>
        <div class="mx-auto flex h-[5.25rem] max-w-7xl items-center justify-between gap-6 px-5 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="{{ $company }} home">
                <img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="{{ $company }}" class="h-10 w-auto sm:h-11">
            </a>

            <nav class="hidden h-full items-stretch lg:flex" aria-label="Main">
                @foreach ($nav as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    @if (! empty($item['children']))
                        <div class="relative flex" x-data="{ open: false, t: null }"
                             x-on:mouseenter="clearTimeout(t); open = true" x-on:mouseleave="t = setTimeout(() => open = false, 120)">
                            <button type="button" x-on:click="open = ! open" :aria-expanded="open"
                                    @class(['relative flex items-center gap-1.5 px-3 text-[15px] font-medium transition xl:px-4', 'font-semibold text-ink' => $isActive, 'text-slate-700 hover:text-ink' => ! $isActive])>
                                {{ $item['label'] }}
                                <x-svg-icon name="chevron-down" class="size-3.5 transition" x-bind:class="{ 'rotate-180': open }" />
                                @if ($isActive)<span class="absolute inset-x-3 bottom-0 h-[3px] bg-brand-500 xl:inset-x-4"></span>@endif
                            </button>
                            <div x-cloak x-show="open" x-on:click.outside="open = false" x-transition.opacity.duration.150ms
                                 class="absolute left-0 top-full z-50 w-80 border border-line bg-white py-2 shadow-[0_16px_40px_-16px_rgb(0_0_0/0.18)]">
                                @foreach ($item['children'] as $child)
                                    <a href="{{ route($child['route']) }}" class="group block border-l-[3px] border-transparent px-5 py-3 transition hover:border-brand-400 hover:bg-paper">
                                        <span class="block text-sm font-semibold text-ink">{{ $child['label'] }}</span>
                                        <span class="block text-xs text-slate-500">{{ $child['text'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @elseif (! empty($item['dropdown']))
                        <div class="relative flex" x-data="{ open: false, t: null }"
                             x-on:mouseenter="clearTimeout(t); open = true" x-on:mouseleave="t = setTimeout(() => open = false, 120)">
                            <button type="button" x-on:click="open = ! open" :aria-expanded="open"
                                    @class(['relative flex items-center gap-1.5 px-3 text-[15px] font-medium transition xl:px-4', 'font-semibold text-ink' => $isActive, 'text-slate-700 hover:text-ink' => ! $isActive])>
                                {{ $item['label'] }}
                                <x-svg-icon name="chevron-down" class="size-3.5 transition" x-bind:class="{ 'rotate-180': open }" />
                                @if ($isActive)<span class="absolute inset-x-3 bottom-0 h-[3px] xl:inset-x-4 bg-brand-500"></span>@endif
                            </button>
                            <div x-cloak x-show="open" x-on:click.outside="open = false"
                                 x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                 class="absolute left-1/2 top-full z-50 w-[48rem] -translate-x-1/2">
                                <div class="grid grid-cols-3 border border-line bg-white shadow-[0_16px_40px_-16px_rgb(0_0_0/0.18)]">
                                    <div class="col-span-2 grid grid-cols-2 gap-px bg-line">
                                        @foreach ($dropdownProducts as $menuProduct)
                                            <a href="{{ route('metals.show', $menuProduct) }}" class="group flex items-center gap-4 overflow-hidden bg-white p-3 transition hover:bg-paper">
                                                <span class="block size-14 shrink-0 overflow-hidden"><img src="{{ $menuProduct->imageUrl() }}" alt="" loading="lazy" class="size-full object-cover transition duration-300 group-hover:scale-110"></span>
                                                <span class="min-w-0">
                                                    <span class="line-clamp-2 block text-sm font-semibold leading-snug text-ink">{{ $menuProduct->name }}</span>
                                                    <span class="block truncate text-xs text-slate-500">{{ $menuProduct->categoryLabel() }}</span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('metals.index') }}" class="group relative isolate flex min-h-[18rem] flex-col justify-end overflow-hidden bg-ink p-6">
                                        <img src="{{ \App\Support\StockPhotos::resolve('banner', 900) }}" alt="" loading="lazy"
                                             class="absolute inset-0 -z-20 size-full object-cover transition duration-700 ease-out group-hover:scale-110">
                                        <span class="absolute inset-0 -z-10 bg-linear-to-t from-[#0a0c10]/95 via-[#0a0c10]/55 to-[#0a0c10]/10" aria-hidden="true"></span>
                                        <span class="mb-auto block h-1 w-10 bg-brand-400" aria-hidden="true"></span>
                                        <span>
                                            <span class="block text-lg font-semibold leading-snug text-white">All metals &amp; minerals</span>
                                            <span class="mt-1 block text-xs text-white/75">{{ $menuProducts->count() }} products · search and filter the full portfolio.</span>
                                            <span class="mt-5 inline-flex items-center gap-1.5 bg-brand-400 px-4 py-2.5 text-sm font-semibold text-ink transition-all group-hover:gap-2.5">View all <x-svg-icon name="arrow-right" class="size-4" /></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route($item['route']) }}"
                           @class(['relative flex items-center px-3 text-[15px] font-medium transition xl:px-4', 'font-semibold text-ink' => $isActive, 'text-slate-700 hover:text-ink' => ! $isActive])>
                            {{ $item['label'] }}
                            @if ($isActive)<span class="absolute inset-x-3 bottom-0 h-[3px] xl:inset-x-4 bg-brand-500"></span>@endif
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('contact') }}#enquiry" class="btn-gold btn-sm hidden md:inline-flex">Get a Quote</a>
                <button type="button" class="flex size-10 items-center justify-center text-ink ring-1 ring-line lg:hidden"
                        x-on:click="mobileOpen = true" aria-label="Open menu">
                    <x-svg-icon name="menu" class="size-5" />
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile menu --}}
    <div x-cloak x-show="mobileOpen" class="fixed inset-0 z-[70] lg:hidden" role="dialog" aria-modal="true">
        <div x-show="mobileOpen" x-transition.opacity class="absolute inset-0 bg-ink/40" x-on:click="mobileOpen = false"></div>
        <div x-show="mobileOpen"
             x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col overflow-y-auto bg-white text-ink">
            <div class="flex h-[5.25rem] items-center justify-between border-b border-line px-5">
                <img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="{{ $company }}" class="h-9 w-auto">
                <button type="button" class="flex size-10 items-center justify-center ring-1 ring-line" x-on:click="mobileOpen = false" aria-label="Close menu">
                    <x-svg-icon name="x" class="size-5" />
                </button>
            </div>
            <nav class="flex-1" x-data="{ productsOpen: {{ request()->routeIs('metals.*') ? 'true' : 'false' }}, aboutOpen: {{ request()->routeIs('about', 'values', 'foundation', 'gallery') ? 'true' : 'false' }} }">
                @foreach ($nav as $item)
                    @if (! empty($item['children']))
                        <button type="button" x-on:click="aboutOpen = ! aboutOpen"
                                class="flex w-full items-center justify-between border-b border-line px-5 py-4 text-left text-base font-semibold">
                            {{ $item['label'] }}
                            <x-svg-icon name="chevron-down" class="size-5 transition" x-bind:class="{ 'rotate-180': aboutOpen }" />
                        </button>
                        <div x-show="aboutOpen" x-collapse class="border-b border-line bg-paper py-2">
                            @foreach ($item['children'] as $child)
                                <a href="{{ route($child['route']) }}" class="block px-5 py-2.5 text-sm font-medium text-slate-700 hover:text-ink">{{ $child['label'] }}</a>
                            @endforeach
                        </div>
                    @elseif (! empty($item['dropdown']))
                        <button type="button" x-on:click="productsOpen = ! productsOpen"
                                class="flex w-full items-center justify-between border-b border-line px-5 py-4 text-left text-base font-semibold">
                            {{ $item['label'] }}
                            <x-svg-icon name="chevron-down" class="size-5 transition" x-bind:class="{ 'rotate-180': productsOpen }" />
                        </button>
                        <div x-show="productsOpen" x-collapse class="border-b border-line bg-paper py-2">
                            @foreach ($dropdownProducts as $menuProduct)
                                <a href="{{ route('metals.show', $menuProduct) }}" class="flex items-center gap-3 px-5 py-2.5 text-sm text-slate-700 hover:text-ink">
                                    <img src="{{ $menuProduct->imageUrl() }}" alt="" loading="lazy" class="size-10 shrink-0 object-cover">
                                    {{ $menuProduct->name }}
                                </a>
                            @endforeach
                            <a href="{{ route('metals.index') }}" class="block px-5 py-2.5 text-sm font-semibold text-ink">View all products &rarr;</a>
                        </div>
                    @else
                        <a href="{{ route($item['route']) }}" class="block border-b border-line px-5 py-4 text-base font-semibold {{ request()->routeIs($item['active']) ? 'text-ink' : '' }}">{{ $item['label'] }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="space-y-4 p-5">
                @include('plugins._slot', ['pluginSlot' => 'translate'])
                <div class="grid gap-2 text-sm">
                    @if ($phoneNg)<a href="{{ $tel($phoneNg) }}" class="text-slate-700"><span class="text-slate-400">Nigeria</span> &nbsp;{{ $phoneNg }}</a>@endif
                    @if ($phoneUs)<a href="{{ $tel($phoneUs) }}" class="text-slate-700"><span class="text-slate-400">USA</span> &nbsp;{{ $phoneUs }}</a>@endif
                </div>
                <a href="{{ route('contact') }}#enquiry" x-on:click="mobileOpen = false" class="btn-gold w-full">Get a Quote</a>
            </div>
        </div>
    </div>

    <main>
        {{ $slot }}
    </main>

    @include('plugins._slot', ['pluginSlot' => 'ad-footer'])
    @include('plugins._slot', ['pluginSlot' => 'footer'])

    {{-- Footer --}}
    <footer class="border-t-4 border-brand-400 bg-paper text-[15px] text-slate-600">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="grid gap-12 pb-14 pt-16 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <img src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="{{ $company }}" class="h-10 w-auto" loading="lazy">
                    <p class="mt-6 max-w-sm leading-relaxed">{{ \App\Models\Setting::get('about_intro') }}</p>
                    @if ($profileUrl = \App\Support\SiteFiles::profileUrl())
                        <a href="{{ $profileUrl }}" download class="mt-6 inline-flex items-center gap-2 font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4"><span class="flex size-9 items-center justify-center bg-brand-400"><x-svg-icon name="document" class="size-5 text-ink" /></span> Download company profile (PDF)</a>
                    @endif
                    @if ($socials)
                        <div class="mt-6 flex flex-wrap gap-2">
                            @foreach ($socials as $label => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}"
                                   class="flex size-10 items-center justify-center bg-ink text-white transition hover:bg-brand-400 hover:text-ink">
                                    <x-social-icon :name="$label" class="size-[18px]" />
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-ink">Corporate</h3>
                    <ul class="mt-5 space-y-3">
                        <li><a href="{{ route('about') }}" class="transition hover:text-ink">About us</a></li>
                        <li><a href="{{ route('values') }}" class="transition hover:text-ink">Our values</a></li>
                        <li><a href="{{ route('foundation') }}" class="transition hover:text-ink">Foundation</a></li>
                        <li><a href="{{ route('gallery') }}" class="transition hover:text-ink">Gallery</a></li>
                        <li><a href="{{ route('news.index') }}" class="transition hover:text-ink">News</a></li>
                        <li><a href="{{ route('metals.index') }}" class="transition hover:text-ink">Products</a></li>
                        <li><a href="{{ route('contact') }}" class="transition hover:text-ink">Contact</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-ink">Products</h3>
                    <ul class="mt-5 space-y-3">
                        @foreach ($menuProducts as $menuProduct)
                            <li><a href="{{ route('metals.show', $menuProduct) }}" class="transition hover:text-ink">{{ $menuProduct->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="space-y-6 lg:col-span-3">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-ink">Offices</h3>
                    <div>
                        <p class="font-semibold text-ink">Nigeria</p>
                        <p class="mt-1 leading-relaxed">{{ \App\Models\Setting::get('address_ng') }}</p>
                        @if ($phoneNg)<a href="{{ $tel($phoneNg) }}" class="mt-1 block font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ $phoneNg }}</a>@endif
                        @if ($wa = \App\Models\Setting::get('whatsapp_ng'))<a href="https://wa.me/{{ preg_replace('/\D/', '', $wa) }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1.5 font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4"><x-social-icon name="WhatsApp" class="size-4 text-[#1DA851]" /> WhatsApp {{ $wa }}</a>@endif
                    </div>
                    <div>
                        <p class="font-semibold text-ink">United States</p>
                        <p class="mt-1 leading-relaxed">{{ \App\Models\Setting::get('address_us') }}</p>
                        @if ($phoneUs)<a href="{{ $tel($phoneUs) }}" class="mt-1 block font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ $phoneUs }}</a>@endif
                        @if ($wa = \App\Models\Setting::get('whatsapp_us'))<a href="https://wa.me/{{ preg_replace('/\D/', '', $wa) }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1.5 font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4"><x-social-icon name="WhatsApp" class="size-4 text-[#1DA851]" /> WhatsApp {{ $wa }}</a>@endif
                    </div>
                    @if ($email)
                        <a href="mailto:{{ $email }}" class="block font-semibold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ $email }}</a>
                    @endif
                </div>
            </div>

            <div class="flex flex-col items-center justify-between gap-4 border-t border-line py-6 text-xs sm:flex-row">
                <div>
                    <p>&copy; {{ date('Y') }} {{ $company }}. All rights reserved.</p>
                    @if ($legalLine = \App\Models\Setting::get('legal_line'))<p class="mt-1 text-slate-500">{{ $legalLine }}</p>@endif
                </div>
                <div class="flex flex-col items-center gap-2 sm:items-end">
                    <p class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
                        <a href="{{ route('privacy') }}" class="transition hover:text-ink">Privacy Policy</a>
                        <a href="{{ route('terms') }}" class="transition hover:text-ink">Terms of Use</a>
                        <a href="{{ route('sitemap') }}" class="transition hover:text-ink">Sitemap</a>
                    </p>
                    <p class="font-semibold text-ink">{{ $tagline }}</p>
                </div>
            </div>
        </div>
    </footer>

    @include('plugins._slot', ['pluginSlot' => 'bottom'])
    @livewireScripts
    <script>
        // Keep the address bar clean: after jumping to a section (e.g. /contact#enquiry → the enquiry form),
        // remove the "#enquiry" part from the address. The page still scrolls to the right place.
        (function () {
            function clean() {
                if (!location.hash || !window.history || !history.replaceState) return;
                setTimeout(function () {
                    history.replaceState(history.state, '', location.pathname + location.search);
                }, 900); // after the smooth scroll has found the section
            }
            clean();
            window.addEventListener('hashchange', clean);
            document.addEventListener('livewire:navigated', clean);
            document.addEventListener('click', function (event) {
                var link = event.target.closest && event.target.closest('a[href*="#"]');
                if (link) setTimeout(clean, 50);
            });
        })();
    </script>
</body>
</html>
