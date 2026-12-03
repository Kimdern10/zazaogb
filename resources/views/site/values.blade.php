<x-layouts::site title="Our Values">
    @include('site.partials.page-hero', [
        'eyebrow' => \App\Models\Setting::get('banner_values_eyebrow'),
        'heading' => \App\Models\Setting::get('banner_values_heading'),
        'text' => \App\Models\Setting::get('banner_values_text'),
        'crumbs' => ['Our Values' => null],
    ])

    <section class="bg-white py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="grid gap-px border border-line bg-line md:grid-cols-2 lg:grid-cols-3">
                @foreach (\App\Models\Setting::list('values_items') as $i => ['icon' => $icon, 'title' => $value, 'text' => $text])
                    <div class="bg-white p-10" data-reveal style="--delay: {{ ($i % 3) * 80 }}ms" x-data x-intersect.once="$el.classList.add('is-visible')">
                        <div class="flex items-center justify-between">
                            <span class="flex size-12 items-center justify-center bg-brand-400"><x-svg-icon :name="$icon" class="size-6 text-ink" /></span>
                            <span class="text-sm font-semibold text-slate-400">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3 class="mt-8 text-2xl font-semibold tracking-tight text-ink">{{ $value }}</h3>
                        <p class="mt-3 leading-relaxed text-slate-500">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('site.partials.enquiry-form')
</x-layouts::site>
