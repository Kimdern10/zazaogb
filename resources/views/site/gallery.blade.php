<x-layouts::site title="Gallery" description="Photos from ZazaOGB Metals and Minerals.">
    @include('site.partials.page-hero', [
        'eyebrow' => \App\Models\Setting::get('banner_gallery_eyebrow'),
        'heading' => \App\Models\Setting::get('banner_gallery_heading'),
        'text' => \App\Models\Setting::get('banner_gallery_text'),
        'crumbs' => ['Gallery' => null],
    ])

    <section class="bg-white py-20 sm:py-24"
             x-data="{ open: false, index: 0, items: @js($images->getCollection()->map(fn ($i) => ['src' => $i->url(), 'caption' => (string) $i->caption])->values()),
                       show(i) { this.index = i; this.open = true },
                       next() { this.index = (this.index + 1) % this.items.length },
                       prev() { this.index = (this.index - 1 + this.items.length) % this.items.length } }"
             x-on:keydown.escape.window="open = false" x-on:keydown.arrow-right.window="open && next()" x-on:keydown.arrow-left.window="open && prev()">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            @if ($images->isEmpty())
                <div class="mx-auto max-w-xl py-16 text-center">
                    <p class="text-2xl font-semibold text-ink">Photos coming soon</p>
                    <p class="mt-3 text-slate-500">We're putting our gallery together. Check back shortly.</p>
                </div>
            @else
                <div class="columns-1 gap-4 sm:columns-2 lg:columns-3">
                    @foreach ($images as $i => $image)
                        <button type="button" x-on:click="show({{ $i }})" class="group relative mb-4 block w-full overflow-hidden break-inside-avoid text-left">
                            <img src="{{ $image->thumbUrl() }}" alt="{{ $image->caption }}" loading="lazy" decoding="async" class="w-full transition duration-500 group-hover:scale-[1.03]">
                            @if ($image->caption)
                                <span class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/70 to-transparent p-4 pt-10 text-sm font-medium text-white opacity-0 transition group-hover:opacity-100">{{ $image->caption }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
                <div class="mt-16">@include('site.partials.pagination', ['paginator' => $images])</div>
            @endif
        </div>

        {{-- Full-screen viewer --}}
        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-[80] flex items-center justify-center bg-black/90 p-4" role="dialog" aria-modal="true" x-on:click.self="open = false">
            <button type="button" x-on:click="open = false" class="absolute right-4 top-4 flex size-11 items-center justify-center bg-white/10 text-white hover:bg-white/20" aria-label="Close"><x-svg-icon name="x" class="size-6" /></button>
            <button type="button" x-on:click="prev()" class="absolute left-4 flex size-11 items-center justify-center bg-brand-400 text-ink" aria-label="Previous photo"><x-svg-icon name="chevron-left" class="size-6" /></button>
            <figure class="max-h-full max-w-5xl">
                <img :src="items[index]?.src" alt="" class="max-h-[80vh] w-auto object-contain">
                <figcaption class="mt-3 text-center text-sm text-white/80" x-text="items[index]?.caption"></figcaption>
            </figure>
            <button type="button" x-on:click="next()" class="absolute right-4 flex size-11 items-center justify-center bg-brand-400 text-ink" aria-label="Next photo"><x-svg-icon name="chevron-right" class="size-6" /></button>
        </div>
    </section>

    @include('site.partials.enquiry-form')
</x-layouts::site>
