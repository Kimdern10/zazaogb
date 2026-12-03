<x-layouts::site title="Products" description="Gold, copper cathode, Millberry copper wire scrap, aluminum ingots, titanium, lithium, magnesium and manganese sourced from verified producers.">
    @include('site.partials.page-hero', [
        'eyebrow' => \App\Models\Setting::get('banner_products_eyebrow'),
        'heading' => \App\Models\Setting::get('banner_products_heading'),
        'text' => \App\Models\Setting::get('banner_products_text'),
        'crumbs' => ['Products' => null],
    ])

    <section class="bg-paper py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <livewire:pages::site.product-explorer />
        </div>
    </section>

    <section class="bg-white py-24">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="grid gap-px border border-line bg-line md:grid-cols-3">
                @foreach (\App\Models\Setting::list('product_groups') as ['key' => $key, 'label' => $groupLabel, 'icon' => $icon, 'text' => $groupText])
                    <a href="{{ route('metals.index', ['group' => $key]) }}" class="group bg-white p-10 transition hover:bg-paper">
                        <span class="flex size-12 items-center justify-center bg-brand-400"><x-svg-icon :name="$icon" class="size-6 text-ink" /></span>
                        <h3 class="mt-8 text-xl font-semibold text-ink">{{ $groupLabel }}</h3>
                        <p class="mt-3 leading-relaxed text-slate-500">{{ $groupText }}</p>
                        <span class="link-more mt-8">Browse <x-svg-icon name="arrow-right" class="size-4" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @include('site.partials.enquiry-form')
</x-layouts::site>
