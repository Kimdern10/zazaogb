<x-layouts::site title="News & Market Updates" description="News and market updates from ZazaOGB Metals and Minerals.">
    @include('site.partials.page-hero', [
        'eyebrow' => \App\Models\Setting::get('banner_news_eyebrow'),
        'heading' => \App\Models\Setting::get('banner_news_heading'),
        'text' => \App\Models\Setting::get('banner_news_text'),
        'crumbs' => ['News' => null],
    ])

    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            @if ($posts->isEmpty())
                <div class="mx-auto max-w-xl py-16 text-center">
                    <p class="text-2xl font-semibold text-ink">No updates yet</p>
                    <p class="mt-3 text-slate-500">Check back soon for news from our team.</p>
                </div>
            @else
                <div class="grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        @include('site.partials.post-card', ['post' => $post])
                    @endforeach
                </div>
                <div class="mt-16">@include('site.partials.pagination', ['paginator' => $posts])</div>
            @endif
        </div>
    </section>

    @include('site.partials.enquiry-form')
</x-layouts::site>
