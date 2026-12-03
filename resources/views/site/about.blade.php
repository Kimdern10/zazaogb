<x-layouts::site title="About Us">
    @include('site.partials.page-hero', [
        'eyebrow' => \App\Models\Setting::get('banner_about_eyebrow'),
        'heading' => \App\Models\Setting::get('banner_about_heading'),
        'text' => \App\Models\Setting::get('about_intro'),
        'crumbs' => ['About' => null],
    ])

    <section class="bg-white py-24 sm:py-28">
        <div class="mx-auto grid max-w-7xl items-start gap-16 px-5 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7" data-reveal x-data x-intersect.once="$el.classList.add('is-visible')">
                <p class="kicker">Our story</p>
                <h2 class="section-title mt-6">About {{ \App\Models\Setting::get('company_name') }}</h2>
                <div class="mt-8 space-y-5 text-lg leading-relaxed text-slate-600">
                    @foreach (array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) \App\Models\Setting::get('about_text')))) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('metals.index') }}" class="btn-primary">Our products <x-svg-icon name="arrow-right" class="size-4" /></a>
                    <a href="{{ route('values') }}" class="btn-light">Our values</a>
                    @if ($profileUrl = \App\Support\SiteFiles::profileUrl())
                        <a href="{{ $profileUrl }}" download class="btn-light"><x-svg-icon name="document" class="size-4" /> Company profile (PDF)</a>
                    @endif
                </div>
            </div>
            <div class="lg:col-span-4 lg:col-start-9" data-reveal style="--delay: 120ms" x-data x-intersect.once="$el.classList.add('is-visible')">
                <div class="flex items-center justify-center border border-line bg-white px-8 py-12">
                    <img src="{{ asset('images/zazaogb-logo-full-light.svg') }}" alt="{{ \App\Models\Setting::get('company_name') }}" class="w-full max-w-xs">
                </div>
                <div class="grid grid-cols-3 border-x border-b border-line">
                    @foreach ([[\App\Models\Product::menu()->count(), 'Products'], [2, 'Offices'], [6, 'Steps']] as $i => [$num, $label])
                        <div @class(['p-5 text-center', 'border-l border-line' => $i > 0])>
                            <p class="text-3xl font-semibold text-ink">{{ $num }}</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('site.partials.procedures')

    <section class="bg-white py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mb-14 max-w-2xl" data-reveal x-data x-intersect.once="$el.classList.add('is-visible')">
                <p class="kicker">Our offices</p>
                <h2 class="section-title mt-6">Where to find us</h2>
            </div>
            @include('site.partials.offices')
        </div>
    </section>

    @include('plugins._slot', ['pluginSlot' => 'certifications'])

    @include('site.partials.enquiry-form')
</x-layouts::site>
