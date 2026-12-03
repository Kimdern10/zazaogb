<x-layouts::site title="Contact Us">
    @include('site.partials.page-hero', [
        'eyebrow' => \App\Models\Setting::get('banner_contact_eyebrow'),
        'heading' => \App\Models\Setting::get('banner_contact_heading'),
        'text' => \App\Models\Setting::get('banner_contact_text'),
        'crumbs' => ['Contact' => null],
    ])

    @include('site.partials.enquiry-form')

    <section class="bg-white py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            @include('site.partials.offices')
            @include('plugins._slot', ['pluginSlot' => 'contact'])
        </div>
    </section>

    @include('site.partials.faq')
</x-layouts::site>
