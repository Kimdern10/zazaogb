@php
    $aboutParagraphs = array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) \App\Models\Setting::get('about_text')))));
    $reveal = 'x-data x-intersect.once="$el.classList.add(\'is-visible\')"';
    $tel = fn (?string $phone) => 'tel:'.preg_replace('/[^\d+]/', '', (string) $phone);
    $phoneNg = \App\Models\Setting::get('phone_ng');
@endphp
<x-layouts::site>
    {{-- ============ Hero: slow-moving photo slideshow ============ --}}
    @php
        $heroSlides = collect(['hero', 'hero-2', 'hero-3'])->map(fn ($n) => \App\Support\StockPhotos::resolve($n, 1600))->filter()->values();
    @endphp
    <section class="relative isolate overflow-hidden bg-ink"
             x-data="{ slide: 0, total: {{ \App\Support\SiteFiles::heroVideoSources() ? 0 : $heroSlides->count() }}, timer: null,
                       start() { if (this.total > 1 && ! window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.timer = setInterval(() => this.slide = (this.slide + 1) % this.total, 7000) },
                       go(i) { this.slide = i; clearInterval(this.timer); this.start() } }"
             x-init="start()">
        @if ($heroVideoSources = \App\Support\SiteFiles::heroVideoSources())
            {{-- With your own video: its first frame shows instantly (on phones too), so the video starts with no visible jump. --}}
            @php $heroPoster = \App\Support\SiteFiles::heroPosterUrl(); @endphp
            {{-- The video plays on phones too, using a smaller copy to save mobile data.
                 "Data saver" and "reduce motion" keep the still frame instead. --}}
            @if ($heroPoster)
                <img src="{{ $heroPoster }}" alt="" fetchpriority="high" class="absolute inset-0 -z-20 size-full object-cover">
            @else
                <img src="{{ \App\Support\StockPhotos::resolve('hero', 1280) }}"
                     srcset="{{ \App\Support\StockPhotos::resolve('hero', 640) }} 640w, {{ \App\Support\StockPhotos::resolve('hero', 828) }} 828w, {{ \App\Support\StockPhotos::resolve('hero', 1080) }} 1080w, {{ \App\Support\StockPhotos::resolve('hero', 1280) }} 1280w"
                     sizes="100vw" alt="" fetchpriority="high" class="absolute inset-0 -z-20 size-full object-cover">
            @endif
            <video class="absolute inset-0 -z-20 size-full object-cover" style="opacity: 0; transition: opacity .5s" muted loop playsinline autoplay preload="none" aria-hidden="true" data-hero-video
                   data-sources='@json($heroVideoSources)' data-phone-sources='@json(\App\Support\SiteFiles::heroVideoPhoneSources())'></video>
            <script>
                (function () {
                    var video = document.querySelector('[data-hero-video]');
                    if (!video) return;
                    var saveData = navigator.connection && navigator.connection.saveData;
                    if (saveData || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    var phone = !window.matchMedia('(min-width: 768px)').matches;
                    var sources = [];
                    try { sources = JSON.parse(video.dataset[phone ? 'phoneSources' : 'sources']) || []; } catch (e) {}
                    sources.forEach(function (url) {
                        var source = document.createElement('source');
                        source.src = url;
                        source.type = url.indexOf('.webm') > -1 ? 'video/webm' : 'video/mp4';
                        video.appendChild(source);
                    });
                    video.muted = true; // phones only autoplay silent videos
                    // Fade in once it is really playing, so the still frame underneath never flickers.
                    video.addEventListener('playing', function () { video.style.opacity = '1'; }, { once: true });
                    video.load();
                    var play = video.play();
                    if (play && play.catch) play.catch(function () {}); // e.g. iPhone Low Power Mode: the still frame stays
                })();
            </script>
            @php $heroSlides = collect(); @endphp
        @endif
        @foreach ($heroSlides as $i => $slideUrl)
            <img src="{{ $slideUrl }}" alt="" @if ($i > 0) loading="lazy" @endif
                 class="hero-slide absolute inset-0 -z-20 size-full object-cover transition-opacity duration-[1500ms]"
                 style="opacity: {{ $i === 0 ? 1 : 0 }}"
                 :style="'opacity:' + (slide === {{ $i }} ? 1 : 0)">
        @endforeach
        <div class="absolute inset-0 -z-10 bg-linear-to-r from-[#0a0c10]/85 via-[#0a0c10]/55 to-[#0a0c10]/10" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-linear-to-t from-[#0a0c10]/60 to-transparent" aria-hidden="true"></div>

        <div class="mx-auto flex min-h-[38rem] max-w-7xl flex-col justify-center px-5 py-28 text-white sm:min-h-[calc(100svh-8rem)] lg:px-8">
            <div class="max-w-3xl" x-data="{ show: false }" x-init="requestAnimationFrame(() => show = true)">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-brand-400 transition duration-700 sm:text-sm" :class="show ? 'opacity-100' : 'opacity-0'">{{ \App\Models\Setting::get('hero_eyebrow') }}</p>
                <h1 class="mt-6 text-5xl font-semibold leading-[1.02] tracking-tight sm:text-6xl xl:text-[5.25rem]">
                    <span class="block transition duration-1000" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'">{{ \App\Models\Setting::get('hero_line_1') }}</span>
                    <span class="block text-brand-400 transition delay-150 duration-1000" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'">{{ \App\Models\Setting::get('hero_line_2') }}</span>
                    <span class="block transition delay-300 duration-1000" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'">{{ \App\Models\Setting::get('hero_line_3') }}</span>
                </h1>
                <p class="mt-7 max-w-xl text-lg leading-relaxed text-white/90 transition delay-500 duration-1000 sm:text-xl" :class="show ? 'opacity-100' : 'opacity-0'">{{ \App\Models\Setting::get('hero_text') }}</p>
                <div class="mt-10 flex flex-wrap gap-3 transition delay-700 duration-1000" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                    <a href="{{ route('metals.index') }}" class="btn-gold px-7 py-4">Explore our products <x-svg-icon name="arrow-right" class="size-4" /></a>
                    <a href="#enquiry" class="btn-outline-light px-7 py-4">Submit an enquiry</a>
                </div>
            </div>

            @if ($heroSlides->count() > 1)
                <div class="mt-16 flex items-center gap-3" role="tablist" aria-label="Background photos">
                    @foreach ($heroSlides as $i => $slideUrl)
                        <button type="button" x-on:click="go({{ $i }})" :aria-selected="slide === {{ $i }}" aria-label="Photo {{ $i + 1 }}"
                                class="h-1 rounded-full transition-all duration-500" :class="slide === {{ $i }} ? 'w-12 bg-brand-400' : 'w-6 bg-white/40 hover:bg-white/70'"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ============ Key facts ============ --}}
    <div class="border-b border-line bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-2 px-5 lg:grid-cols-4 lg:px-8">
            @foreach (collect(range(1, 4))->map(fn ($n) => [
                \App\Models\Setting::get("stat_{$n}_value") ?: ($n === 1 ? (string) $products->count() : ''),
                \App\Models\Setting::get("stat_{$n}_label"),
            ])->filter(fn ($stat) => filled($stat[0]))->values() as $i => [$figure, $label])
                <div @class(['py-8 lg:py-10', 'lg:border-l lg:border-line lg:pl-8' => $i > 0, 'border-l border-line pl-6' => $i % 2 === 1])>
                    @if (is_numeric($figure))
                        <p class="text-3xl font-semibold tracking-tight text-ink sm:text-4xl"
                           x-data="{ n: 0, run() { const t0 = performance.now(), target = {{ (int) $figure }}; const f = (t) => { const p = Math.min((t - t0) / 1400, 1); this.n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(f) }; requestAnimationFrame(f) } }"
                           x-intersect.once="run()"><span x-text="n">{{ $figure }}</span></p>
                    @else
                        <p class="text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ $figure }}</p>
                    @endif
                    <p class="mt-1 text-sm text-slate-500 sm:text-[15px]">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ============ Ticker: what we trade ============ --}}
    @include('site.partials.marquee', ['items' => $products->pluck('name')->merge(['SGS inspected', 'Ethical sourcing', 'Worldwide shipping'])->unique()->take(16)->values()->all()])

    {{-- ============ Trust / standards ============ --}}
    @php $trustItems = \App\Models\Product::splitList(\App\Models\Setting::get('trust_items')); @endphp
    @if ($trustItems)
        <section class="border-b border-line bg-paper">
            <div class="mx-auto grid max-w-7xl items-center gap-8 px-5 py-12 lg:grid-cols-12 lg:px-8">
                <h2 class="text-xl font-semibold leading-snug tracking-tight text-ink lg:col-span-3">{{ \App\Models\Setting::get('trust_title') }}</h2>
                <ul class="grid gap-x-8 gap-y-4 sm:grid-cols-2 lg:col-span-9 lg:grid-cols-3">
                    @foreach ($trustItems as $trustItem)
                        <li class="flex items-center gap-3 text-[15px] font-medium text-ink">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-400"><x-svg-icon name="check" class="size-4 text-ink" stroke="2.5" /></span>
                            {{ $trustItem }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ============ Who we are ============ --}}
    <section class="bg-white py-24 sm:py-28">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 lg:grid-cols-2 lg:gap-20 lg:px-8" data-reveal {!! $reveal !!}>
            <div>
                <p class="kicker">Who we are</p>
                <h2 class="section-title mt-5">Your trusted bridge between mines and markets</h2>
            </div>
            <div>
                @foreach (array_slice($aboutParagraphs, 0, 2) as $paragraph)
                    <p class="mb-5 text-lg leading-relaxed text-slate-600">{{ $paragraph }}</p>
                @endforeach
                <div class="mt-3 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn-light">More about us <x-svg-icon name="arrow-right" class="size-4" /></a>
                    @if ($profileUrl = \App\Support\SiteFiles::profileUrl())
                        <a href="{{ $profileUrl }}" download class="btn-gold"><x-svg-icon name="document" class="size-4" /> Download company profile</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ============ Products ============ --}}
    <section class="bg-white pb-24 sm:pb-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between" data-reveal {!! $reveal !!}>
                <div>
                    <p class="kicker">Our portfolio</p>
                    <h2 class="section-title mt-5">Metals &amp; minerals</h2>
                </div>
                <a href="{{ route('metals.index') }}" class="btn-light self-start sm:self-auto">View all products <x-svg-icon name="arrow-right" class="size-4" /></a>
            </div>
            <div class="mt-14 grid gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    @include('site.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ Why ZazaOGB: photo + text ============ --}}
    <section class="grid bg-paper lg:grid-cols-2">
        <x-site-photo name="why" label="Inspection and verification" class="min-h-80 size-full lg:min-h-[36rem]" />
        <div class="flex flex-col justify-center px-5 py-20 sm:px-12 lg:px-20" data-reveal {!! $reveal !!}>
            <p class="kicker">Why ZazaOGB</p>
            <h2 class="section-title mt-5">Built for serious, secure commodity trade</h2>
            <p class="mt-6 text-lg leading-relaxed text-slate-600">From the first Letter of Intent to final delivery, every step is documented, verified and inspected.</p>
            <ul class="mt-8 divide-y divide-[#dcd9d2] border-y border-[#dcd9d2]">
                @foreach ([
                    'Verified buyers and suppliers (KYC/KYB)',
                    'Structured LOI, FCO and SPA contracts',
                    'Independent assay and inspection',
                    'Teams in Lagos and Pennsylvania',
                ] as $point)
                    <li class="flex items-center gap-4 py-4 font-medium text-ink"><span class="h-[3px] w-5 shrink-0 bg-brand-500" aria-hidden="true"></span>{{ $point }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ============ Foundation: Small Actions, Lasting Impact ============ --}}
    @if (filled(\App\Models\Setting::get('foundation_text')))
        <section class="grid border-t border-line bg-paper lg:grid-cols-2">
            <div class="order-2 flex flex-col justify-center px-5 py-20 sm:px-12 lg:order-1 lg:px-20" data-reveal {!! $reveal !!}>
                <p class="kicker">Foundation</p>
                <h2 class="section-title mt-6">{{ \App\Models\Setting::get('foundation_title') }}</h2>
                <p class="mt-6 text-lg leading-relaxed text-slate-600">{{ \App\Models\Setting::get('foundation_intro') }}</p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('foundation') }}" class="btn-gold">Our foundation <x-svg-icon name="arrow-right" class="size-4" /></a>
                    <a href="{{ route('gallery') }}" class="btn-light">View gallery</a>
                </div>
            </div>
            <x-site-photo name="foundation" label="" class="order-1 min-h-80 size-full lg:order-2 lg:min-h-[34rem]" />
        </section>
    @endif

    @include('site.partials.procedures')

    {{-- ============ Advert space (Google AdSense / Banner Ads plugins) ============ --}}
    @include('plugins._slot', ['pluginSlot' => 'ad-home'])

    {{-- ============ Offices ============ --}}
    <section class="bg-white pb-24 sm:pb-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div data-reveal {!! $reveal !!}>
                <p class="kicker">Global presence</p>
                <h2 class="section-title mt-5">Two continents, one team</h2>
            </div>
            <div class="mt-14">
                @include('site.partials.offices')
            </div>
        </div>
    </section>

    {{-- ============ Closing photo band ============ --}}
    <section class="relative isolate overflow-hidden bg-[#3a3c40]">
        <x-site-photo name="cta" label="Shipping and logistics" class="absolute inset-0 -z-20 size-full" />
        <div class="absolute inset-0 -z-10 bg-[#0a0c10]/60" aria-hidden="true"></div>
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-5 py-24 text-white lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <h2 class="max-w-2xl text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">Have a requirement? Let's source it.</h2>
            <div class="flex flex-wrap gap-3">
                <a href="#enquiry" class="btn-gold">Submit an enquiry <x-svg-icon name="arrow-right" class="size-4" /></a>
                @if ($phoneNg)<a href="{{ $tel($phoneNg) }}" class="btn bg-white text-ink hover:bg-paper">Call us</a>@endif
            </div>
        </div>
    </section>

    {{-- ============ News ============ --}}
    @if (! empty($posts) && $posts->isNotEmpty())
        <section class="border-t border-line bg-white py-24 sm:py-28">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between" data-reveal {!! $reveal !!}>
                    <div>
                        <p class="kicker">News &amp; market updates</p>
                        <h2 class="section-title mt-5">Latest from ZazaOGB</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="btn-light self-start sm:self-auto">All news <x-svg-icon name="arrow-right" class="size-4" /></a>
                </div>
                <div class="mt-14 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        @include('site.partials.post-card', ['post' => $post])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('plugins._slot', ['pluginSlot' => 'certifications'])
    @include('site.partials.faq')
    @include('site.partials.enquiry-form')
</x-layouts::site>
