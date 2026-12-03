<x-layouts::site :title="$title" :description="$intro">
    @include('site.partials.page-hero', [
        'eyebrow' => 'Legal',
        'heading' => $title,
        'text' => $intro,
        'crumbs' => [$title => null],
    ])

    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-12 lg:px-8">
            <aside class="lg:col-span-3">
                <div class="lg:sticky lg:top-28">
                    @if ($updated)
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Last updated</p>
                        <p class="mt-1 font-semibold text-ink">{{ $updated }}</p>
                    @endif
                    <nav class="mt-8 flex flex-col gap-3 border-t border-line pt-6 text-sm">
                        <a href="{{ route('privacy') }}" @class(['font-semibold text-ink' => request()->routeIs('privacy'), 'text-slate-500 hover:text-ink' => ! request()->routeIs('privacy')])>Privacy Policy</a>
                        <a href="{{ route('terms') }}" @class(['font-semibold text-ink' => request()->routeIs('terms'), 'text-slate-500 hover:text-ink' => ! request()->routeIs('terms')])>Terms of Use</a>
                        <a href="{{ route('contact') }}" class="text-slate-500 hover:text-ink">Questions? Contact us</a>
                    </nav>
                </div>
            </aside>
            <article class="rich-text max-w-3xl text-[17px] leading-relaxed text-slate-600 lg:col-span-9">
                {!! $html !!}
            </article>
        </div>
    </section>
</x-layouts::site>
