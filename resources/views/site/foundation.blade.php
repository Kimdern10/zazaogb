@php
    $foundationParagraphs = array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) \App\Models\Setting::get('foundation_text')))));
@endphp
<x-layouts::site :title="\App\Models\Setting::get('foundation_title')">
    @include('site.partials.page-hero', [
        'eyebrow' => 'Foundation',
        'heading' => \App\Models\Setting::get('foundation_title'),
        'text' => \App\Models\Setting::get('foundation_intro'),
        'crumbs' => ['Foundation' => null],
        'photo' => 'foundation',
    ])

    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto grid max-w-7xl items-start gap-14 px-5 lg:grid-cols-12 lg:px-8">
            <div class="space-y-6 text-lg leading-relaxed text-slate-700 lg:col-span-7">
                @foreach ($foundationParagraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <div class="lg:col-span-5">
                <x-site-photo name="foundation" label="{{ \App\Models\Setting::get('foundation_title') }}" class="aspect-[4/3] w-full" />
                <div class="border-x border-b border-line p-6">
                    <p class="font-semibold text-ink">Want to partner with us on a community project?</p>
                    <a href="{{ route('contact') }}#enquiry" class="btn-gold mt-4">Get in touch <x-svg-icon name="arrow-right" class="size-4" /></a>
                </div>
            </div>
        </div>
    </section>

    @php $galleryPreview = \App\Models\GalleryImage::ordered()->take(4); @endphp
    @if ($galleryPreview->isNotEmpty())
        <section class="border-t border-line bg-paper py-20">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <h2 class="section-title">From our gallery</h2>
                    <a href="{{ route('gallery') }}" class="btn-light self-start sm:self-auto">See the gallery <x-svg-icon name="arrow-right" class="size-4" /></a>
                </div>
                <div class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($galleryPreview as $image)
                        <img src="{{ $image->url() }}" alt="{{ $image->caption }}" loading="lazy" class="aspect-square w-full object-cover">
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts::site>
