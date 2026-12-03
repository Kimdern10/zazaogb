{{-- Page not found. Uses the normal website layout so visitors keep the menu. Text: Admin → Company & Theme → Error page. --}}
@php
    $notFoundTitle = \App\Models\Setting::get('error_404_title') ?: 'We couldn\'t find that page';
    $notFoundText = \App\Models\Setting::get('error_404_text') ?: 'The page may have moved or no longer exists.';
    $notFoundProducts = \App\Models\Product::menu()->take(6);
@endphp
<x-layouts::site title="Page not found">
    <section class="relative isolate overflow-hidden bg-paper">
        <div class="pointer-events-none absolute -right-10 top-1/2 -z-10 -translate-y-1/2 select-none text-[16rem] font-semibold leading-none tracking-tighter text-ink/[0.04] sm:text-[24rem]" aria-hidden="true">404</div>
        <div class="mx-auto max-w-7xl px-5 py-24 sm:py-32 lg:px-8">
            <p class="kicker">Error 404</p>
            <h1 class="mt-6 max-w-3xl text-4xl font-semibold leading-[1.06] tracking-tight text-ink sm:text-5xl lg:text-6xl">{{ $notFoundTitle }}</h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">{{ $notFoundText }}</p>
            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ route('home') }}" class="btn-primary">Back to the home page <x-svg-icon name="arrow-right" class="size-4" /></a>
                <a href="{{ route('metals.index') }}" class="btn-light">Our products</a>
                <a href="{{ route('contact') }}" class="btn-light">Contact us</a>
            </div>

            @if ($notFoundProducts->isNotEmpty())
                <div class="mt-20 border-t border-line pt-10">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Popular products</p>
                    <div class="mt-6 grid gap-px overflow-hidden border border-line bg-line sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($notFoundProducts as $item)
                            <a href="{{ route('metals.show', $item) }}" class="group flex items-center gap-4 bg-white px-5 py-4 transition hover:bg-paper">
                                <span class="metal-tile flex size-10 shrink-0 items-center justify-center text-xs font-semibold" style="--tile: {{ $item->tileColor() }}">{{ $item->symbol() }}</span>
                                <span class="flex-1 font-semibold text-ink">{{ $item->name }}</span>
                                <x-svg-icon name="chevron-right" class="size-4 text-slate-300 transition group-hover:text-ink" />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts::site>
