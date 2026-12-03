{{-- Endless ticker of what we trade. Pass $items (array of strings). --}}
@if (! empty($items))
    <section class="border-b border-line bg-ink py-7 text-white" aria-label="What we trade">
        <div class="zz-marquee">
            @foreach ([false, true] as $copy)
                <div class="zz-marquee__row" @if ($copy) aria-hidden="true" @endif>
                    @foreach ($items as $item)
                        <span class="flex items-center gap-[var(--gap)] whitespace-nowrap text-2xl font-semibold tracking-tight sm:text-3xl">
                            <span class="{{ $loop->odd ? 'text-white' : 'text-transparent [-webkit-text-stroke:1.2px_rgb(255_255_255/0.75)]' }}">{{ $item }}</span>
                            <span class="size-2.5 rotate-45 bg-brand-400" aria-hidden="true"></span>
                        </span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endif
