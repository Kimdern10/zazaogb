<article class="group relative flex h-full flex-col">
    <div class="aspect-[16/10] overflow-hidden bg-paper">
        <img src="{{ $post->thumbUrl() }}" alt="" loading="lazy" decoding="async" class="size-full object-cover transition duration-500 group-hover:scale-[1.04]">
    </div>
    <p class="mt-5 text-sm text-slate-500">{{ $post->dateLabel() }}</p>
    <h3 class="mt-2 text-xl font-semibold leading-snug tracking-tight text-ink">
        <a href="{{ route('news.show', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
    </h3>
    @if ($post->excerpt)
        <p class="mt-2 line-clamp-3 text-[15px] leading-relaxed text-slate-500">{{ $post->excerpt }}</p>
    @endif
    <span class="mt-4 self-start border-b-2 border-brand-400 pb-0.5 text-sm font-semibold text-ink transition group-hover:border-ink">Read more</span>
</article>
