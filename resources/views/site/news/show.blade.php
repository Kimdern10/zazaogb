<x-layouts::site :title="$post->title" :description="$post->excerpt" :image="$post->imageUrl()">
    <article>
        <header class="border-b border-line bg-paper">
            <div class="mx-auto max-w-3xl px-5 pb-12 pt-12 sm:pt-16">
                <nav class="flex flex-wrap items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('news.index') }}" class="hover:text-ink">News</a>
                </nav>
                <p class="kicker mt-10">{{ $post->dateLabel() }}</p>
                <h1 class="mt-5 text-4xl font-semibold leading-[1.1] tracking-tight text-ink sm:text-5xl">{{ $post->title }}</h1>
                @if ($post->excerpt)
                    <p class="mt-6 text-xl leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
                @endif
            </div>
        </header>

        <div class="mx-auto max-w-5xl px-5 pt-12">
            <img src="{{ $post->imageUrl() }}" alt="" fetchpriority="high" decoding="async" class="aspect-[16/8] w-full object-cover">
        </div>

        <div class="mx-auto max-w-3xl px-5 py-14">
            <div class="rich-text text-lg leading-relaxed text-slate-700">{!! $post->bodyHtml() !!}</div>
            @include('plugins._slot', ['pluginSlot' => 'ad-article'])
            <div class="mt-10 border-t border-line pt-8">
                <a href="{{ route('news.index') }}" class="link-more"><x-svg-icon name="arrow-left" class="size-4" /> All news</a>
            </div>
        </div>
    </article>

    @if ($more->isNotEmpty())
        <section class="border-t border-line bg-white py-20">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <p class="kicker">More updates</p>
                <div class="mt-10 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($more as $morePost)
                        @include('site.partials.post-card', ['post' => $morePost])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.partials.enquiry-form')
</x-layouts::site>
