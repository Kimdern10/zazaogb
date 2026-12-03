<article class="group relative flex h-full flex-col">
    <a href="{{ route('metals.show', $product) }}" class="relative block aspect-[4/3] overflow-hidden bg-paper" tabindex="-1" aria-hidden="true">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-[1.04]">
        @else
            <div class="metal-tile flex size-full items-center justify-center" style="--tile: {{ $product->tileColor() }}">
                <span class="text-6xl font-semibold tracking-tight">{{ $product->symbol() }}</span>
            </div>
        @endif
    </a>
    <p class="mt-5 self-start bg-brand-400 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-ink">{{ $product->categoryLabel() }}</p>
    <h3 class="mt-2 text-xl font-semibold tracking-tight text-ink">
        <a href="{{ route('metals.show', $product) }}" class="after:absolute after:inset-0">{{ $product->name }}</a>
    </h3>
    @if ($product->summary)
        <p class="mt-2 line-clamp-2 text-[15px] leading-relaxed text-slate-500">{{ $product->summary }}</p>
    @endif
    @php $quoteConfig = \App\Models\Plugin::active('quote-buttons'); @endphp
    <div class="mt-auto flex flex-wrap items-center gap-x-5 gap-y-3 pt-4">
        <span class="border-b-2 border-brand-500 pb-0.5 text-sm font-semibold text-ink transition group-hover:border-ink">Learn more</span>
        @if ($quoteConfig)
            <a href="{{ route('metals.show', $product) }}#enquiry" class="relative z-10 inline-flex items-center gap-1.5 bg-ink px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-400 hover:text-ink">
                <x-svg-icon name="document" class="size-3.5" /> {{ $quoteConfig['button'] ?: 'Request a quote' }}
            </a>
        @endif
    </div>
</article>
